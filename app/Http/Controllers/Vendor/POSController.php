<?php

namespace App\Http\Controllers\Vendor;

use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Brian2694\Toastr\Facades\Toastr;
use App\Models\Vehicle;
use App\Models\User;
use App\Models\Order;
use App\Models\Food;
use App\Models\DeliveryMan;
use App\Models\DeliveryHistory;
use App\Models\BusinessSetting;
use App\Jobs\SendScheduledOrderNotification;
use App\Http\Controllers\Controller;
use App\CentralLogics\Helpers;
use App\Models\Admin;
use App\Models\Restaurant;

class POSController extends Controller
{
    public function index(Request $request)
    {

        $total_orders = Order::where(['restaurant_id' => Helpers::get_restaurant_id()])
            ->HasSubscriptionToday()
            ->Notpos()
            ->count();

        $outgoing_orders = Order::where(['order_status' => 'picked_up', 'restaurant_id' => Helpers::get_restaurant_id()])
            ->HasSubscriptionToday()
            ->Notpos()
            ->count();

        $delivered_orders = Order::where(['order_status' => 'delivered', 'restaurant_id' => Helpers::get_restaurant_id()])
            ->HasSubscriptionToday()
            ->Notpos()
            ->count();
        session()->forget('address');

        return view('vendor-views.pos.index', compact('total_orders', 'outgoing_orders', 'delivered_orders'));
    }


    public function listDeliveryInfo(Request $request)
    {
        $validation_rules = [
            'customer_id' => 'required',
        ];

        $validator = Validator::make($request->all(), $validation_rules);
        if ($validator->fails())
            return response()->json(['errors' => Helpers::error_processor($validator)]);

        $user  = User::find($request->customer_id);
        $address = $user->address;
        $decoded_address = $address ? json_decode($address, true) : null;

        return response()->json([
            'address' => $decoded_address,
            'view' => view('vendor-views.pos._address', ['address' => $decoded_address])->render(),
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

    public function resetAddress(Request $request)
    {
        session()->forget('address');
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


    public function quick_view(Request $request)
    {
        $product = Food::findOrFail($request->product_id);

        return response()->json([
            'success' => 1,
            'view' => view('vendor-views.pos._quick-view-data', compact('product'))->render(),
        ]);
    }

    public function quick_view_card_item(Request $request)
    {
        $product = Food::findOrFail($request->product_id);
        $item_key = $request->item_key;
        $cart_item = session()->get('cart')[$item_key];

        return response()->json([
            'success' => 1,
            'view' => view('vendor-views.pos._quick-view-cart-item', compact('product', 'cart_item', 'item_key'))->render(),
        ]);
    }

    public function variant_price(Request $request)
    {
        $product = Food::find($request->id);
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
            $price = $price_total - Helpers::product_discount_calculate($product, $price_total, Helpers::get_restaurant_data());
        } else {
            $price = $product->price - Helpers::product_discount_calculate($product, $product->price, Helpers::get_restaurant_data());
        }
        return array('price' => Helpers::format_currency(($price * $request->quantity) + $addon_price));
    }


    public function addToCart(Request $request)
    {
        $product = Food::find($request->id);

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
        $data['discount'] = Helpers::product_discount_calculate($product, $price, Helpers::get_restaurant_data());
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
            $cart = collect([$data]);
            $request->session()->put('cart', $cart);
        }

        return response()->json([
            'data' => $data
        ]);
    }

    public function cart_items()
    {
        return view('vendor-views.pos._cart');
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

    public function update_discount(Request $request)
    {
        $cart = $request->session()->get('cart', collect([]));
        $cart['discount'] = $request->discount;
        $cart['discount_type'] = $request->type;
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

    public function get_customers(Request $request)
    {
        $key = explode(' ', $request['q']);
        $data = User::whereNotNull('restaurant_id')
            ->whereNotNull('zone_id')
            ->where('zone_id', $request->zone_id)
            ->where('restaurant_id', $request->restaurant_id)
            ->where(function ($q) use ($key) {
                foreach ($key as $value) {
                    $q->orWhere('f_name', 'like', "%{$value}%")
                        ->orWhere('l_name', 'like', "%{$value}%")
                        ->orWhere('phone', 'like', "%{$value}%");
                }
            })
            ->limit(8)
            ->get([DB::raw('id, CONCAT(f_name, " ", l_name, " (", phone ,")") as text')]);

        $data[] = (object)['id' => -1, 'text' => translate('messages.walk_in_customer')];

        $reversed = $data->toArray();

        $data = array_reverse($reversed);


        return response()->json($data);
    }

    private function get_nearest_delivery_man($restaurant_latitude, $restaurant_longitude)
    {
        $activeDeliveryMen = DeliveryMan::select('id')
            ->where('active', 1)
            ->where('status', 1)
            ->where('current_orders', '<', config('dm_maximum_orders'));

        $nearestDeliveryMan = DeliveryHistory::select('delivery_man_id')
            ->whereIn('delivery_man_id', $activeDeliveryMen)
            ->whereIn('id', function ($query) {
                $query->select(DB::raw('MAX(id)'))
                    ->from('delivery_histories')
                    ->groupBy('delivery_man_id');
            })
            ->whereNull('order_id')
            ->orderBy(DB::raw('6371 * ACOS(
                COS(RADIANS(' . $restaurant_latitude . ')) * COS(RADIANS(latitude)) * COS(RADIANS(longitude) - RADIANS(' . $restaurant_longitude . ')) +
                SIN(RADIANS(' . $restaurant_latitude . ')) * SIN(RADIANS(latitude))
            )'))
            ->first();

        $dm = DeliveryMan::select('id', DB::Raw('CONCAT(f_name, \' \', l_name) AS name'), 'phone AS phone_number', 'fcm_token')
            ->where('id', $nearestDeliveryMan->delivery_man_id)->first();

        return $dm;
    }


    public function place_order(Request $request)
    {
        if (!$request->payment_method) {
            Toastr::error(translate('No payment method selected'));
            return back();
        }

        if (!$request->total) {
            Toastr::error(translate('Total price is required.'));
            return back();
        }

        if ($request->is_delivery_fee_fixed == 'on' && !is_numeric($request->fixed_delivery_fee)) {
            Toastr::error(translate('Fixed Delivery Fee must be numeric'));
            return back();
        }

        // if($request->session()->has('cart'))
        // {
        //     if(count($request->session()->get('cart')) < 1)
        //     {
        //         Toastr::error(translate('messages.cart_empty_warning'));
        //         return back();
        //     }
        // }
        // else
        // {
        //     Toastr::error(translate('messages.cart_empty_warning'));
        //     return back();
        // }

        // $addressReachable = false;

        // if($request->user_id){
        //     $addressReachable = $request->session()->has('address') && $request->delivery_fee;
        //     if ($addressReachable) {
        //         $address = $request->session()->get('address');
        //     }
        //     $user = User::find($request->user_id);

        //     if (((!$addressReachable) || $request->type == 'credit_card') && (!$user->whatsapp_number)) {
        //         Toastr::error(translate('messages.no_whatsapp_set'));
        //         return back();
        //     }
        // }


        $restaurant = Helpers::get_restaurant_data();



        $rest_sub = $restaurant->restaurant_sub;
        if ($restaurant->restaurant_model == 'subscription' && isset($rest_sub)) {
            if ($rest_sub->max_order != "unlimited" && $rest_sub->max_order <= 0) {
                Toastr::error(translate('messages.You_have_reached_the_maximum_number_of_orders'));
                return back();
            }
        } elseif ($restaurant->restaurant_model == 'unsubscribed') {
            Toastr::error(translate('messages.You_are_not_subscribed_or_your_subscription_has_expired'));
            return back();
        }



        // $cart = $request->session()->get('cart');
        $user = User::find($request->customer_id);
        if ($request->reask_location) {
            $user->address = null;
            $user->save();
        }



        // $total_addon_price = 0;
        // $product_price = $request->amount;
        // $restaurant_discount_amount = 0;

        // $order_details = [];
        $order = new Order();
        $order->payment_status = ($request->payment_method == 'wallet' ||  $request->payment_method == 'paid' || ($request->customer_id == -1)) ? 'paid' : 'unpaid';
        if ($request->customer_id != -1) {
            // $order->order_status = $request->payment_method == 'wallet' ? 'confirmed' : 'pending';
            $order->order_status = 'confirmed';
            $order->order_type = 'delivery';
        } else {
            $order->order_status = 'delivered';
            $order->order_type = 'take_away';
        }

        $user_address = isset($user->address) ? json_decode($user->address) : null;

        $order->order_sub_total = $request->amount;
        $order->delivered = ($order->order_status ==  'delivered' || $request->customer == -1) ?  now() : null;
        $order->restaurant_id = $restaurant->id;
        $order->user_id = $request->customer_id == -1 ? null : $request->customer_id;

        Helpers::update_order_status($user_address, $restaurant, $order);

        $order->delivery_charge = $user_address ? $user_address->delivery_fee : 0;
        $order->original_delivery_charge = $user_address ? $user_address->delivery_fee : 0;
        $order->fixed_delivery_fee = $request->is_delivery_fee_fixed == 'on' ? $request->fixed_delivery_fee : null;
        $order->delivery_address = isset($user_address) ? json_encode($user_address) : null;
        $order->checked = 1;
        $order->zone_id = $restaurant->zone_id;
        $order->created_at = now();
        $order->updated_at = now();
        $order->otp = rand(1000, 9999);

        $scheduledTime = Carbon::parse($request->schedule_time);
        if ($request->scheduled) {
            $order->schedule_at = $scheduledTime->copy()->toDateTimeString();
            $order->scheduled = 1;
        } else {
            $order->schedule_at = now();
        }

        // if ($order->order_type == 'delivery' && $order->customer_id != -1) {
        //     $dm = $this->get_nearest_delivery_man($restaurant->latitude, $restaurant->longitude);
        //     if (!$dm) {
        //         Toastr::error(translate('No Deliveryman Available'));
        //         return back();
        //     }

        //     $dm->current_orders = $dm->current_orders + 1;
        //     $dm->save();

        //     $order->delivery_man_id = $dm->id;
        //     $order->order_status = 'picked_up';
        // }

        // foreach ($cart as $c) {
        //     if(is_array($c))
        //     {
        //         $product = Food::find($c['id']);
        //         if ($product) {
        //             $price = $c['price'];
        //             $product->tax = $restaurant->tax;
        //             $product = Helpers::product_data_formatting($product);
        //             $addon_data = Helpers::calculate_addon_price(\App\Models\AddOn::whereIn('id',$c['add_ons'])->get(), $c['add_on_qtys']);

        //             $variation_data = Helpers::get_varient($product->variations, $c['variations']);
        //             $variations = $variation_data['variations'];
        //             $or_d = [
        //                 'food_id' => $c['id'],
        //                 'item_campaign_id' => null,
        //                 'food_details' => json_encode($product),
        //                 'quantity' => $c['quantity'],
        //                 'price' => $price,
        //                 'tax_amount' => Helpers::tax_calculate($product, $price),
        //                 'discount_on_food' => Helpers::product_discount_calculate($product, $price, $restaurant),
        //                 'discount_type' => 'discount_on_product',
        //                 // 'variant' => json_encode($c['variant']),
        //                 'variation' => json_encode($variations),
        //                 // 'variation' => json_encode(count($c['variations']) ? Helpers::get_varient($product->variations,$c['variations']) : []),
        //                 'add_ons' => json_encode($addon_data['addons']),
        //                 'total_add_on_price' => $addon_data['total_add_on_price'],
        //                 'created_at' => now(),
        //                 'updated_at' => now()
        //             ];
        //             $total_addon_price += $or_d['total_add_on_price'];
        //             $product_price += $price*$or_d['quantity'];
        //             $restaurant_discount_amount += $or_d['discount_on_food']*$or_d['quantity'];
        //             $order_details[] = $or_d;
        //         }
        //     }
        // }

        $order->discount_on_product_by = 'vendor';
        $restaurant_discount = Helpers::get_restaurant_discount($restaurant);
        if (isset($restaurant_discount)) {
            $order->discount_on_product_by = 'admin';
        }
        // if (isset($cart['discount'])) {
        //     $restaurant_discount_amount += $cart['discount_type'] == 'percent' && $cart['discount'] > 0 ? ((($product_price + $total_addon_price - $restaurant_discount_amount) * $cart['discount']) / 100) : $cart['discount'];
        // }
        // $total_price = $product_price + $total_addon_price - $restaurant_discount_amount;
        // $tax = isset($cart['tax']) ? $cart['tax'] : $restaurant->tax;
        // $total_tax_amount= ($tax > 0)?(($total_price * $tax)/100):0;

        $order->tax_status = 'excluded';

        $tax_included = BusinessSetting::where(['key' => 'tax_included'])->first() ?  BusinessSetting::where(['key' => 'tax_included'])->first()->value : 0;
        if ($tax_included ==  1) {
            $order->tax_status = 'included';
        }

        // $total_tax_amount = Helpers::product_tax($total_price, $tax, $order->tax_status == 'included');
        $total_tax_amount = $order->delivery_charge * .15;
        $tax_a = $order->tax_status == 'included' ? 0 : $total_tax_amount;
        try {
            // $order->restaurant_discount_amount = $restaurant_discount_amount;
            $order->restaurant_discount_amount = 0;

            $order->total_tax_amount = $total_tax_amount;

            // $tax_a=$total_tax_amount;
            // $order->tax_status = 'excluded' ;
            // $tax_included =BusinessSetting::where(['key'=>'tax_included'])->first() ?  BusinessSetting::where(['key'=>'tax_included'])->first()->value : 0;
            // if ($tax_included ==  1){
            //     $tax_a=0;
            //     $order->tax_status = 'included';
            // }

            // $order->order_amount = $total_price + $tax_a + $order->delivery_charge;
            $order->order_amount = $request->total;

            $order->adjusment = $request->amount ? $request->amount : $order->order_amount;
            $order->payment_method = $request->payment_method ??  'cash_on_delivery';

            $max_cod_order_amount = BusinessSetting::where('key', 'max_cod_order_amount')->first();
            $max_cod_order_amount_value =  $max_cod_order_amount ? $max_cod_order_amount->value : 0;
            if ($max_cod_order_amount_value > 0 && $order->payment_method == 'cash_on_delivery' && $order->order_amount > $max_cod_order_amount_value) {
                Toastr::error(translate('messages.You can not Order more then ') . $max_cod_order_amount_value . Helpers::currency_symbol() . ' ' . translate('messages.on COD order.'));
                return back();
            }

            $order->save();

            if ($request->scheduled) {
                SendScheduledOrderNotification::dispatch($order)
                    ->delay($scheduledTime->copy()->subMinutes(60));
            }
            // if ($order->order_type == 'delivery') {
            // $data = [
            //     'title' => translate('messages.order_push_title'),
            //     'description' => translate('messages.new_order_push_description'),
            //     'order_id' => $order->id,
            //     'image' => '',
            //     'type' => 'assign',
            // ];
            // Helpers::send_push_notif_to_device($restaurant->vendor->firebase_token, $data);
            // DB::table('user_notifications')->insert([
            //     'data' => json_encode($data),
            //     'vendor_id' => $restaurant->vendor_id,
            //     'created_at' => now(),
            //     'updated_at' => now()
            // ]);

            // Helpers::send_push_notif_to_device($dm->fcm_token, $data);
            // }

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
                                        "text" => url('/') . "/delivery-address/$order->id"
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

            if ($restaurant->restaurant_model == 'subscription' && isset($rest_sub)) {
                if ($rest_sub->max_order != "unlimited" && $rest_sub->max_order > 0) {
                    $rest_sub->decrement('max_order', 1);
                    // if ( $rest_sub->max_order <= 0 ){
                    //     $restaurant->update(['status' => 0]);
                    // }
                }
            }
            if ((!$request->scheduled) && (!Helpers::send_order_notification($order))) {
                Toastr::warning(translate('messages.push_notification_faild'));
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
            session()->put('order_id', $order->id);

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
            ->where('restaurant_id', \App\CentralLogics\Helpers::get_restaurant_id())
            ->latest()
            ->paginate(config('default_pagination'));

        return view('vendor-views.pos.order.list', compact('orders'));
    }

    public function search(Request $request)
    {
        $key = explode(' ', $request['search']);
        $orders = Order::where(['restaurant_id' => Helpers::get_restaurant_id()])->where(function ($q) use ($key) {
            foreach ($key as $value) {
                $q->orWhere('id', 'like', "%{$value}%")
                    ->orWhere('order_status', 'like', "%{$value}%")
                    ->orWhere('transaction_reference', 'like', "%{$value}%");
            }
        })->pos()->limit(100)->get();
        return response()->json([
            'view' => view('vendor-views.pos.order.partials._table', compact('orders'))->render()
        ]);
    }

    public function order_details($id)
    {
        $order = Order::with('details')->where(['id' => $id, 'restaurant_id' => Helpers::get_restaurant_id()])->first();
        if (isset($order)) {
            return view('vendor-views.pos.order.order-view', compact('order'));
        } else {
            Toastr::info('No more orders!');
            return back();
        }
    }

    public function generate_invoice($id)
    {
        $order = Order::where('id', $id)->first();

        return response()->json([
            'success' => 1,
            'view' => view('vendor-views.pos.order.invoice', compact('order'))->render(),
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

        $request->validate($validation_rules);
        $phone = str_replace(' ', '', $request['whatsapp_number']);

        $userAlreadyExists = User::where('phone', $phone)->exists();
        if ($userAlreadyExists)
            return response()->json([
                'errors' => [['code' => 'whatsapp_number', 'message' => 'Phone Already taken']]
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

        $response = ['success' => true];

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

    // public function customer_store(Request $request)
    // {
    //     $request->validate([
    //         'full_name' => 'required',
    //         'whatsapp_number' => 'required|size:9',
    //         'invoice_no' => 'nullable',
    //         'remarks' => 'nullable',
    //         'restaurant' => 'required',
    //         'zone' => 'required'
    //     ]);

    //     $phone = '+966' . $request['whatsapp_number'];

    //     $userAlreadyExists = User::where('phone', $phone)->exists();
    //     if ($userAlreadyExists) {
    //         Toastr::error('Phone number already taken!');
    //         return back();
    //     }

    //     $name = explode(" ", $request['full_name']);
    //     User::create([
    //         'f_name' => $name[0],
    //         'l_name' => implode(" ", array_slice($name, 1)),
    //         'phone' => $phone,
    //         'whatsapp_number' => $phone,
    //         'remarks' => $request['remarks'],
    //         'invoice_no' => $request['invoice_no'],
    //         'restaurant_id' => $request['restaurant'],
    //         'zone_id' => $request['zone'],
    //         'password' => bcrypt('password'),
    //     ]);
    //     try {
    //         if (config('mail.status')) {
    //             Mail::to($request->email)->send(new \App\Mail\CustomerRegistration($request->f_name . ' ' . $request->l_name,true));
    //         }
    //     } catch (\Exception $ex) {
    //         info($ex);
    //     }
    //     Toastr::success(translate('customer_added_successfully'));
    //     return back();
    // }
    public function extra_charge(Request $request)
    {
        $distance_data = $request->distancMileResult ?? 1;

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
