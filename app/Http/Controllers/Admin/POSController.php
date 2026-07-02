<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Brian2694\Toastr\Facades\Toastr;
use App\Scopes\RestaurantScope;
use App\Models\Zone;
use App\Models\Vehicle;
use App\Models\User;
use App\Models\Restaurant;
use App\Models\OrderDetail;
use App\Models\Order;
use App\Models\Food;
use App\Models\Category;
use App\Models\BusinessSetting;
use App\Jobs\SendScheduledOrderNotification;
use App\Http\Controllers\Controller;
use App\CentralLogics\Helpers;
use App\CentralLogics\CustomerLogic;
use App\Models\Admin;

class POSController extends Controller
{
    public function index(Request $request)
    {
        $time = Carbon::now()->toTimeString();
        $zone_id = $request->query('zone_id', null);
        $restaurant_id = $request->query('restaurant_id', null);
        $zone = is_numeric($zone_id) ? Zone::findOrFail($zone_id) : null;
        $restaurant_data = Restaurant::active()->with('restaurant_sub')->where('zone_id', $zone_id)->find($restaurant_id);
        $category = $request->query('category_id', 0);
        $categories = Category::active()->get();
        $keyword = $request->query('keyword', false);
        $key = explode(' ', $keyword);

        if ($request->session()->has('cart')) {
            $cart = $request->session()->get('cart', collect([]));
            if (!isset($cart['restaurant_id']) || $cart['restaurant_id'] != $restaurant_id) {
                session()->forget('cart');
                session()->forget('address');
            }
        }

        $products = Food::withoutGlobalScope(RestaurantScope::class)->active()->when($category, function ($query) use ($category) {
            $query->whereHas('category', function ($q) use ($category) {
                return $q->whereId($category)->orWhere('parent_id', $category);
            });
        })
            ->where(['restaurant_id' => $restaurant_id])
            ->when(isset($zone), function ($query) use ($zone) {
                return $query->whereIn('restaurant_id', $zone->restaurants->pluck('id'));
            })
            ->when($keyword, function ($query) use ($key) {
                return $query->where(function ($q) use ($key) {
                    foreach ($key as $value) {
                        $q->orWhere('name', 'like', "%{$value}%");
                    }
                });
            })->available($time)
            ->latest()->paginate(10);

        session()->forget('address');

        return view('admin-views.pos.index', compact('categories', 'products', 'category', 'keyword', 'restaurant_data', 'zone'));
    }

    public function quick_view(Request $request)
    {
        $product = Food::withoutGlobalScope(RestaurantScope::class)->with('restaurant')->findOrFail($request->product_id);
        return response()->json([
            'success' => 1,
            'view' => view('admin-views.pos._quick-view-data', compact('product'))->render(),
        ]);
    }


    public function quick_view_card_item(Request $request)
    {
        $product = Food::withoutGlobalScope(RestaurantScope::class)->findOrFail($request->product_id);
        //dd($product);
        $item_key = $request->item_key;
        $cart_item = session()->get('cart')[$item_key];

        return response()->json([
            'success' => 1,
            'view' => view('admin-views.pos._quick-view-cart-item', compact('product', 'cart_item', 'item_key'))->render(),
        ]);
    }

    public function variant_price(Request $request)
    {
        $product = Food::withoutGlobalScope(RestaurantScope::class)->with('restaurant')->where(['id' => $request->id])->first();
        $price = $product->price;
        $addon_price = 0;

        if ($request['addon_id']) {
            foreach ($request['addon_id'] as $id) {
                $addon_price += $request['addon-price' . $id] * $request['addon-quantity' . $id];
            }
        }
        $product_variations = json_decode($product->variations, true);
        if ($request->variations && count($product_variations)) {

            $price_total =  $price + Helpers::variation_price($product_variations, $request->variations);
            $price = $price_total - Helpers::product_discount_calculate($product, $price_total, $product->restaurant);
        } else {
            $price = $product->price - Helpers::product_discount_calculate($product, $product->price, $product->restaurant);
        }
        return array('price' => Helpers::format_currency(($price * $request->quantity) + $addon_price));
    }

    private function _national_address($building_number, $zipcode, $additional_number)
    {
        $api_url = 'https://apina.address.gov.sa/NationalAddress/v3.1/Address/address-fixed-params';
        $request_body = [
            "buildingnumber" => $building_number,
            "zipcode" => $zipcode,
            "additionalnumber" => $additional_number,
            'format' => 'json',
            'encode' => 'utf8'
        ];

        $response = Http::withHeaders([
            'api_key' => env('SA_NATIONAL_ADDRESS_API_KEY')
        ])->get($api_url, $request_body);

        $error = null;
        $addresses = null;

        if ($response->ok()) {
            $response_json = $response->json();
            $totalResults = intval($response_json['totalSearchResults'] ?? 0);

            if ($totalResults > 0)
                $addresses = $response_json['Addresses'];
            else
                $error = translate('Invalid address');
        } else
            $error = "Error while calling national address api: " . $response['message'];

        return compact('error', 'addresses');
    }

    public function getNationalAddress(Request $request)
    {

        ['addresses' => $addresses, 'error' => $error] = $this->_national_address(
            $request->building_number,
            $request->zipcode,
            $request->additional_number
        );

        if (!$error) {
            $address = $addresses[0];
            return [
                "lat" => $address['Latitude'],
                "lng" => $address['Longitude'],
            ];
        }

        return response()->json([
            'data' => 'getaddress_error',
            'message' => $error,
        ], 400);
    }

    public function addToCart(Request $request)
    {
        $product = Food::with('restaurant')->withoutGlobalScope(RestaurantScope::class)->where(['id' => $request->id])->first();
        $data = array();
        $data['id'] = $product->id;
        $str = '';
        $variations = [];
        $price = 0;
        $addon_price = 0;
        $variation_price = 0;

        $product_variations = json_decode($product->variations, true);
        if ($request->variations && count($product_variations)) {
            foreach ($request->variations  as $key => $value) {

                if ($value['required'] == 'on' &&  isset($value['values']) == false) {
                    return response()->json([
                        'data' => 'variation_error',
                        'message' => translate('Please select items from') . ' ' . $value['name'],
                    ]);
                }
                if (isset($value['values'])  && $value['min'] != 0 && $value['min'] > count($value['values']['label'])) {
                    return response()->json([
                        'data' => 'variation_error',
                        'message' => translate('Please select minimum ') . $value['min'] . translate(' For ') . $value['name'] . '.',
                    ]);
                }
                if (isset($value['values']) && $value['max'] != 0 && $value['max'] < count($value['values']['label'])) {
                    return response()->json([
                        'data' => 'variation_error',
                        'message' => translate('Please select maximum ') . $value['max'] . translate(' For ') . $value['name'] . '.',
                    ]);
                }
            }
            $variation_data = Helpers::get_varient($product_variations, $request->variations);
            $variation_price = $variation_data['price'];
            $variations = $request->variations;
        }
        $data['variations'] = $variations;
        $data['variant'] = $str;

        $price = $product->price + $variation_price;
        $data['variation_price'] = $variation_price;
        $data['quantity'] = $request['quantity'];
        $data['price'] = $price;
        $data['name'] = $product->name;
        $data['discount'] = Helpers::product_discount_calculate($product, $price, $product->restaurant);
        $data['image'] = $product->image;
        $data['add_ons'] = [];
        $data['add_on_qtys'] = [];

        if ($request['addon_id']) {
            foreach ($request['addon_id'] as $id) {
                $addon_price += $request['addon-price' . $id] * $request['addon-quantity' . $id];
                $data['add_on_qtys'][] = $request['addon-quantity' . $id];
            }
            $data['add_ons'] = $request['addon_id'];
        }

        $data['addon_price'] = $addon_price;

        if ($request->session()->has('cart')) {
            $cart = $request->session()->get('cart', collect([]));
            if (isset($request->cart_item_key)) {
                $cart[$request->cart_item_key] = $data;
                $data = 2;
            } else {
                $cart->push($data);
            }
        } else {
            $cart = collect([$data, 'restaurant_id' => $product->restaurant_id]);
            $request->session()->put('cart', $cart);
        }

        return response()->json([
            'data' => $data
        ]);
    }

    public function listDeliveryInfo(Request $request)
    {
        $validation_rules = [
            'customer_id' => 'required',
        ];

        $validator = Validator::make($request->all(), $validation_rules);
        if ($validator->fails())
            return response()->json(['errors' => Helpers::error_processor($validator)]);

        session()->forget('address');


        $user  = User::find($request->customer_id);
        $address = $user->address;
        $decoded_address = $address ? json_decode($address, true) : null;
        if ($decoded_address)
            session()->put('address', $decoded_address);



        return response()->json([
            'data' => $decoded_address,
            'whatsapp_set' => !!$user->whatsapp_number,
            'view' => view('admin-views.pos._address', ['address' => $decoded_address])->render(),
        ]);
    }

    public function storeDeliveryInfo(Request $request)
    {
        $validated_data = $request->validate([
            'delivery_customer_id' => 'required',
            'address' => 'required',
            'delivery_fee' => 'required',
            'contact_person_name' => 'required',
            'contact_person_number' => 'required',
            'house' => 'required',
            'floor' => 'required',
            'latitude' => 'required',
            'longitude' => 'required',
            'distance' => 'required',
            'additional_address_info' => ''
        ]);

        $user = User::find($request->delivery_customer_id);
        unset($validated_data['delivery_customer_id']);
        $address = json_encode($validated_data);
        $user->address = $address;
        $user->save();
        session()->put('address', $validated_data);
        return [
                'address' => $address,
                'view' => view('admin-views.pos._address', ['address' => $validated_data])->render()
            ];
    }

    public function setWhatsapp(Request $request)
    {
        $validation_rules = [
            'customer_id' => 'required',
            'whatsapp_number' => 'required'
        ];

        $validator = Validator::make($request->all(), $validation_rules);
        if ($validator->fails())
            return response()->json(['errors' => Helpers::error_processor($validator)]);

        $request->merge([
            'whatsapp_number' => str_replace([' ', '-', '_'], '', '966' . $request['whatsapp_number'])
        ]);

        $validation_rules = [
            'whatsapp_number' => 'unique:users',
        ];

        $validator = Validator::make($request->all(), $validation_rules);
        if ($validator->fails())
            return response()->json(['errors' => Helpers::error_processor($validator)]);



        User::where('id', $request->customer_id)
            ->update([
                'whatsapp_number' => $request->whatsapp_number
            ]);


        return response()->json([
            'success' => true
        ]);
    }


    public function cart_items(Request $request)
    {
        $restaurant_data = Restaurant::with('zone')->find($request->restaurant_id);
        $zone = $restaurant_data->zone;
        return view('admin-views.pos._cart', compact('restaurant_data', 'zone'));
    }

    //removes from Cart
    public function removeFromCart(Request $request)
    {
        if ($request->session()->has('cart')) {
            $cart = $request->session()->get('cart', collect([]));
            $cart->forget($request->key);
            $request->session()->put('cart', $cart);
        }

        return response()->json([], 200);
    }

    //updated the quantity for a cart item
    public function updateQuantity(Request $request)
    {
        $cart = $request->session()->get('cart', collect([]));
        $cart = $cart->map(function ($object, $key) use ($request) {
            if ($key == $request->key) {
                $object['quantity'] = $request->quantity;
            }
            return $object;
        });
        $request->session()->put('cart', $cart);
        return response()->json([], 200);
    }

    //empty Cart
    public function emptyCart(Request $request)
    {
        session()->forget('cart');
        session()->forget('address');
        return response()->json([], 200);
    }

    public function update_tax(Request $request)
    {
        $cart = $request->session()->get('cart', collect([]));
        $cart['tax'] = $request->tax;
        $request->session()->put('cart', $cart);
        return back();
    }

    public function update_paid(Request $request)
    {
        $cart = $request->session()->get('cart', collect([]));
        $cart['paid'] = $request->paid;
        $request->session()->put('cart', $cart);
        return back();
    }

    public function update_discount(Request $request)
    {
        $cart = $request->session()->get('cart', collect([]));
        $cart['discount'] = $request->discount;
        $cart['discount_type'] = $request->type;
        $request->session()->put('cart', $cart);
        return back();
    }

    public function get_customers(Request $request)
    {
        $key = explode(' ', $request['q']);
        $data = User::whereNotNull('restaurant_id')
            ->whereNotNull('zone_id')
            ->where('restaurant_id', $request->restaurant)
            ->where('zone_id', $request->zone)
            ->where(function ($q) use ($key) {
                foreach ($key as $value) {
                    $q->orWhere('f_name', 'like', "%{$value}%")
                        ->orWhere('l_name', 'like', "%{$value}%")
                        ->orWhere('phone', 'like', "%{$value}%");
                }
            })
            ->limit(8)
            ->get([DB::raw('id, CONCAT(f_name, " ", l_name, " (", phone ,")") as text')]);

        return response()->json($data);
    }



    public function place_order(Request $request)
    {
        if (!$request->user_id) {
            Toastr::error(translate('messages.no_customer_selected'));
            return back();
        }
        if (!$request->type) {
            Toastr::error(translate('No payment method selected'));
            return back();
        }

        if (!$request->total_price) {
            Toastr::error(translate('Total price is required.'));
            return back();
        }


        // if ($request->session()->has('cart')) {
        //     if (count($request->session()->get('cart')) < 2) {
        //         Toastr::error(translate('messages.cart_empty_warning'));
        //         return back();
        //     }
        // } else {
        //     Toastr::error(translate('messages.cart_empty_warning'));
        //     return back();
        // }

        // $addressReachable = $request->session()->has('address') && $request->delivery_fee;
        // if ($addressReachable) {
        //     $address = $request->session()->get('address');
        // }

        $user = User::find($request->user_id);
        if ($request->reask_location) {
            $user->address = null;
            $user->save();

        }


        // if (((!$addressReachable) || $request->type == 'credit_card') && (!$user->whatsapp_number)) {
        //     Toastr::error(translate('messages.no_whatsapp_set'));
        //     return back();
        // }

        // if ($request->session()->has('address')) {
        //     $address = $request->session()->get('address');
        // $address['whatsapp_number'] = str_replace([' ', '-', '_'], '', '966' . $address['whatsapp_number']);
        // } else {
        //     Toastr::error(translate('messages.please_add_valid_delivery_info'));
        // if (!isset($address['delivery_fee'])) {
        //     return back();
        // }
        // Toastr::error(translate('messages.delivery_information_warning'));
        //     return back();
        // }
        if ($request->type == 'wallet' && Helpers::get_business_settings('wallet_status', false) != 1) {
            Toastr::error(translate('messages.customer_wallet_disable_warning'));
        }
        $restaurant = Restaurant::find($request->restaurant_id);
        if (!$restaurant) {
            Toastr::error(translate('messages.Sorry_the_restaurant_is_not_available'));
            return back();
        }

        $rest_sub = $restaurant->restaurant_sub;
        if ($restaurant->restaurant_model == 'subscription' && isset($rest_sub)) {
            if ($rest_sub->max_order != "unlimited" && $rest_sub->max_order <= 0) {
                Toastr::error(translate('messages.The_restaurant_has_reached_the_maximum_number_of_orders'));
                return back();
            }
        } elseif ($restaurant->restaurant_model == 'unsubscribed') {
            Toastr::error(translate('messages.The_restaurant_is_not_subscribed_or_subscription_has_expired'));
            return back();
        }

        $cart = $request->session()->get('cart');
        $total_addon_price = 0;
        $product_price = $request->total_price;
        $restaurant_discount_amount = 0;

        $order_details = [];
        $order = new Order();

        $order->order_sub_total = $product_price;
        $order->zone_id = $restaurant->zone_id;
        $order->payment_status = $request->type == 'wallet' ? 'paid' : 'unpaid';
        $order->order_status = $request->type == 'wallet' ? 'confirmed' : 'pending';
        $order->order_type = 'delivery';
        $order->user_id = $request->user_id;
        $order->restaurant_id = $restaurant->id;

        // Check if frontend send delivery fee, save it

        $user_address = isset($user->address) ? json_decode($user->address) : null;

        $order->distance = $user_address ? $user_address->distance : 0;
        $order->delivery_charge = $user_address ? $user_address->delivery_fee : 0;
        $order->original_delivery_charge = $user_address ? $user_address->delivery_fee : 0;
        $order->delivery_address = isset($user_address) ? json_encode($user_address):null;
        $order->checked = 1;
        $order->created_at = now();
        $order->updated_at = now();
        $order->otp = rand(1000, 9999);

        $scheduledTime = Carbon::parse($request->schedule_time);
        if ($request->scheduled) {
            $order->schedule_at = $scheduledTime->toDateTimeString();
            $order->scheduled = 1;
        } else {
            $order->schedule_at = now();
        }

        // foreach ($cart as $c) {
        //     if (is_array($c)) {
        //         $product = Food::withoutGlobalScope(RestaurantScope::class)->with('restaurant')->find($c['id']);
        //         // dd($product->variations);
        //         if ($product) {
        //             $price = $c['price'];
        //             $product->tax = $product->restaurant->tax;
        //             $product = Helpers::product_data_formatting($product);
        //             $addon_data = Helpers::calculate_addon_price(\App\Models\AddOn::withOutGlobalScope(App\Scopes\RestaurantScope::class)->whereIn('id', $c['add_ons'])->get(), $c['add_on_qtys']);

        //             $variation_data = Helpers::get_varient($product->variations, $c['variations']);
        //             $variations = $variation_data['variations'];
        //             $or_d = [
        //                 'food_id' => $c['id'],
        //                 'item_campaign_id' => null,
        //                 'food_details' => json_encode($product),
        //                 'quantity' => $c['quantity'],
        //                 'price' => $price,
        //                 'tax_amount' => Helpers::tax_calculate($product, $price),
        //                 'discount_on_food' => Helpers::product_discount_calculate($product, $price, $product->restaurant),
        //                 'discount_type' => 'discount_on_product',
        //                 // 'variant' => json_encode($c['variant']),
        //                 'variation' => json_encode($variations),
        //                 // 'variation' => json_encode(count($c['variations']) ? $c['variations'] : []),
        //                 'add_ons' => json_encode($addon_data['addons']),
        //                 'total_add_on_price' => $addon_data['total_add_on_price'],
        //                 'created_at' => now(),
        //                 'updated_at' => now()
        //             ];
        //             $total_addon_price += $or_d['total_add_on_price'];
        //             $product_price += $price * $or_d['quantity'];
        //             $restaurant_discount_amount += $or_d['discount_on_food'] * $or_d['quantity'];
        //             $order_details[] = $or_d;
        //         }
        //     }
        // }


        $order->discount_on_product_by = 'vendor';
        $restaurant_discount = Helpers::get_restaurant_discount($restaurant);
        if (isset($restaurant_discount)) {
            $order->discount_on_product_by = 'admin';
        }

        if (isset($cart['discount'])) {
            $restaurant_discount_amount += $cart['discount_type'] == 'percent' && $cart['discount'] > 0 ? ((($product_price + $total_addon_price - $restaurant_discount_amount) * $cart['discount']) / 100) : $cart['discount'];
        }

        $total_price = $product_price + $total_addon_price - $restaurant_discount_amount;
        $tax = isset($cart['tax']) ? $cart['tax'] : $restaurant->tax;
        // $total_tax_amount = ($tax > 0) ? (($total_price * $tax) / 100) : 0;


        $order->tax_status = 'excluded';

        $tax_included = BusinessSetting::where(['key' => 'tax_included'])->first() ?  BusinessSetting::where(['key' => 'tax_included'])->first()->value : 0;
        if ($tax_included ==  1) {
            $order->tax_status = 'included';
        }

        $total_tax_amount = Helpers::product_tax($total_price, $tax, $order->tax_status == 'included');
        $total_tax_amount = $order->delivery_charge * .15;
        $tax_a = $order->tax_status == 'included' ? 0 : $total_tax_amount;

        try {
            $order->restaurant_discount_amount = $restaurant_discount_amount;
            $order->total_tax_amount = $total_tax_amount;

            // $tax_a=$total_tax_amount;
            // $order->tax_status = 'excluded' ;
            // $tax_included =BusinessSetting::where(['key'=>'tax_included'])->first() ?  BusinessSetting::where(['key'=>'tax_included'])->first()->value : 0;
            // if ($tax_included ==  1){
            //     $tax_a=0;
            //     $order->tax_status = 'included';
            // }

            $order->order_amount = $total_price + $tax_a + $order->delivery_charge;


            $order->payment_method = $request->type ??  'cash_on_delivery';
            $order->adjusment = $order->order_amount;

            $max_cod_order_amount = BusinessSetting::where('key', 'max_cod_order_amount')->first();
            $max_cod_order_amount_value =  $max_cod_order_amount ? $max_cod_order_amount->value : 0;
            if ($max_cod_order_amount_value > 0 && $order->payment_method == 'cash_on_delivery' && $order->order_amount > $max_cod_order_amount_value) {
                Toastr::error(translate('messages.You can not Order more then ') . $max_cod_order_amount_value . Helpers::currency_symbol() . ' ' . translate('messages.on COD order.'));
                return back();
            }

            if ($request->type == 'wallet') {
                if ($request->user_id) {

                    $customer = User::find($request->user_id);
                    if ($customer->wallet_balance < $order->order_amount) {
                        Toastr::error(translate('messages.insufficient_wallet_balance'));
                        return back();
                    } else {
                        CustomerLogic::create_wallet_transaction($order->user_id, $order->order_amount, 'order_place', $order->id);
                    }
                } else {
                    Toastr::error(translate('messages.no_customer_selected'));
                    return back();
                }
            };
            $order->save();

            if ($request->scheduled) {
                SendScheduledOrderNotification::dispatch($order)
                    ->delay($scheduledTime->copy()->subMinutes(60));
            }

            if (isset($user->whatsapp_number) && (!$user_address) || $order->payment_method == 'credit_card') {
                $api_url = 'https://graph.facebook.com/v17.0/' . env('WHATSAPP_PHONE_ID') . '/messages';
                $request_body = [
                    'messaging_product' => 'whatsapp',
                    'to' => $user->whatsapp_number,
                    'type' => 'template',
                    'template' => [
                        'name' => 'template',
                        'language' => ["code" => "en"],
                        "components" => [
                            [
                                "type" => "body",
                                "parameters" => [
                                    [
                                        "type" => "text",
                                        "text" => url('/'). "/delivery-address/$order->id"
                                    ]
                                ]
                            ]
                        ]
                    ]
                ];

                Http::withHeaders([
                    'Authorization' => 'Bearer ' . env('WHATSAPP_API_KEY')
                ])->post($api_url, $request_body);
            }

            // foreach ($order_details as $key => $item) {
            //     $order_details[$key]['order_id'] = $order->id;
            // }
            // OrderDetail::insert($order_details);
            session()->forget('cart');
            session()->forget('address');
            session(['last_order' => $order->id]);

            if ($restaurant->restaurant_model == 'subscription' && isset($rest_sub)) {
                if ($rest_sub->max_order != "unlimited" && $rest_sub->max_order > 0) {
                    $rest_sub->decrement('max_order', 1);
                    // if ( $rest_sub->max_order <= 0 ){
                    //     $restaurant->update(['status' => 0]);
                    // }
                }
            }
            $admins = Admin::all();
            foreach ($admins as $admin) {
                if ($order->scheduled) {
                    $admin->order()->syncWithoutDetaching([$order->id => ['scheduled' => 1]]);
                } else {
                    $admin->order()->syncWithoutDetaching([$order->id => ['scheduled' => 0]]);
                }
            }
            Toastr::success(translate('messages.order_placed_successfully'));
            return back();
        } catch (\Exception $e) {
            info($e);
        }
        Toastr::warning(translate('messages.failed_to_place_order'));
        return back();
    }

    public function order_list()
    {
        $orders = Order::with(['customer'])
            ->where('order_type', 'pos')
            ->latest()
            ->paginate(config('default_pagination'));
        //dd($orders);
        return view('admin-views.pos.order.list', compact('orders'));
    }



    public function search(Request $request)
    {
        $key = explode(' ', $request['search']);
        $orders = Order::where(function ($q) use ($key) {
            foreach ($key as $value) {
                $q->orWhere('id', 'like', "%{$value}%")
                    ->orWhere('order_status', 'like', "%{$value}%")
                    ->orWhere('transaction_reference', 'like', "%{$value}%");
            }
        })->pos()->limit(100)->get();
        return response()->json([
            'view' => view('admin-views.pos.order.partials._table', compact('orders'))->render()
        ]);
    }

    public function order_details($id)
    {
        $order = Order::with(['details', 'restaurant' => function ($query) {
            return $query->withCount('orders');
        }, 'customer' => function ($query) {
            return $query->withCount('orders');
        }, 'details.food' => function ($query) {
            return $query->withoutGlobalScope(RestaurantScope::class);
        }])->where(['id' => $id])->first();
        //dd($order);
        if (isset($order)) {
            return view('admin-views.pos.order.order-view', compact('order'));
        } else {
            Toastr::info('No more orders!');
            return back();
        }
    }

    public function generate_invoice($id)
    {
        $order = Order::with(['details', 'restaurant' => function ($query) {
            return $query->withCount('orders');
        }, 'customer' => function ($query) {
            return $query->withCount('orders');
        }, 'details.food' => function ($query) {
            return $query->withoutGlobalScope(RestaurantScope::class);
        }])->where('id', $id)->first();
        return response()->json([
            'success' => 1,
            'view' => view('admin-views.pos.order.invoice', compact('order'))->render(),
        ]);
    }
    public function customer_store(Request $request)
    {
        $validation_rules = [
            'full_name' => 'required',
            'whatsapp_number' => 'required',
            'invoice_no' => 'nullable',
            'remarks' => 'nullable',
            'restaurant' => 'required',
            'zone' => 'required',
            'address' => 'nullable'
        ];

        if ($request->address)
            $validation_rules = array_merge($validation_rules, [
                'delivery_fee' => 'required',
                'house' => 'required',
                'floor' => 'required',
                'latitude' => 'required',
                'longitude' => 'required',
                'distance' => 'required',
                'additional_address_info' => ''
            ]);

        $validator = Validator::make($request->all(), $validation_rules);
        if ($validator->fails())
            return response()->json(['errors' => Helpers::error_processor($validator)], 400);

        $phone = str_replace(' ', '', $request['whatsapp_number']);

        $userAlreadyExists = User::where('phone', $phone)->exists();
        if ($userAlreadyExists)
            return response()->json([
                'errors' => [ [ 'code' => 'whatsapp_number', 'message' => 'Phone Already taken' ] ]
            ], 409);

        $name = explode(" ", $request['full_name']);
        $user = new User([
            'f_name' => $name[0],
            'l_name' => implode(" ", array_slice($name, 1)),
            'phone' => $phone,
            'whatsapp_number' => $phone,
            'remarks' => $request['remarks'],
            'invoice_no' => $request['invoice_no'],
            'restaurant_id' => $request['restaurant'],
            'zone_id' => $request['zone'],
            'password' => bcrypt('@$#@NHF15FR6324:"}"|:L{":')
        ]);

        $response = [ 'success' => true ];

        if ($request->address) {
            $address_data = array_merge($request->only([
                'address',
                'delivery_fee',
                'house',
                'floor',
                'latitude',
                'longitude',
                'distance',
                'additional_address_info'
            ]), [
                'contact_person_name' => $request->full_name,
                'contact_person_number' => $phone
            ]);

            $user->address = json_encode($address_data);
            // session()->put('address', $address_data);
            $response['address'] = $address_data;
            // $response['view'] = view('admin-views.pos._address', ['address' => $address_data])->render();
        }

        $user->save();
        return $response;
    }


    public function extra_charge(Request $request)
    {
        $distance_data = $request->distancMileResult ?? 1;

        // $data= Vehicle::where('starting_coverage_area','<=' , $distance )->where('maximum_coverage_area','>=', $distance)->first();
        // if(!$data){
        //     $data= Vehicle::where('maximum_coverage_area','>=', $distance)->first();
        //         if(!$data){
        //         $data= Vehicle::orderBy('maximum_coverage_area','DESC')->first();
        //         }
        // }
        $data =  Vehicle::active()->where(function ($query) use ($distance_data) {
            $query->where('starting_coverage_area', '<=', $distance_data)->where('maximum_coverage_area', '>=', $distance_data);
        })
            ->orWhere(function ($query) use ($distance_data) {
                $query->where('starting_coverage_area', '>=', $distance_data);
            })
            ->orderBy('starting_coverage_area')->first();

        $extra_charges = (float) (isset($data) ? $data->extra_charges  : 0);
        return response()->json($extra_charges, 200);
    }
}
