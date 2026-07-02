<?php

namespace App\Http\Controllers\Api\V1;

use App\CentralLogics\Helpers;
use App\Http\Controllers\Api\V1\Handlers\BaseHandler;
use App\Http\Controllers\Controller;
use App\Models\DeliveryHistory;
use App\Models\DeliveryMan;
use App\Models\Order;
use App\Models\Restaurant;
use App\Models\User;
use App\Models\Vendor;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Api\V1\Handlers\SpeedliveHandler;

class DeliveryServiceController extends Controller
{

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

        $dm = DeliveryMan::where('id', $nearestDeliveryMan->delivery_man_id)
            ->first();

        return $dm;
    }

    private function order_assigned_push_to_delivery_man(DeliveryMan $delivery_man, Order $order)
    {
        $data = [
            'title' =>translate('messages.order_push_title'),
            'description' => translate('messages.order_assigned_to_dm'),
            'order_id' => $order->id,
            'image' => '',
            'type'=> 'order_status'
        ];
        Helpers::send_push_notif_to_device($delivery_man->fcm_token, $data);
    }

    function get_route_distance($origin_lat, $origin_lon, $dest_lat, $dest_lon, $api_key) {
        $url = "https://maps.googleapis.com/maps/api/directions/json?origin=$origin_lat,$origin_lon&destination=$dest_lat,$dest_lon&key=$api_key";

        $response = file_get_contents($url);
        $data = json_decode($response, true);

        if ($data["status"] == "OK") {
            $distance = $data["routes"][0]["legs"][0]["distance"]["value"]; // Distance in meters
            return $distance / 1000; // Convert meters to kilometers
        } else {
            echo "Error: " . $data["status"];
            return null;
        }
    }

    public function store(Request $request)
    {
        $vendor = $request->vendor;

        $handler = new SpeedliveHandler($request);

        $validator = Validator::make($request->all(), $handler->get_store_validator());

        if ($validator->fails())
            return response()->json($handler->get_validation_error($validator), $handler->validation_error_status);

        $third_party_order_id = $handler->get_third_party_order_id();
         // Check For Unique Order Third Party Id
         $checkOrderThirdPartyId = Order::where('third_party_order_id', $third_party_order_id)->first();

         if(!is_null($checkOrderThirdPartyId)){
             return response()->json(["message" => "An Order Already Exists Against this order id: $third_party_order_id"], 400);
         }



        $user_details = $handler->get_user_details();
        $user = User::updateOrCreate([
            'phone' => $user_details['phone']
        ], [
            'f_name' => $user_details['f_name'],
            'l_name' => $user_details['l_name'],
        ]);
        $user->order_count = $user->order_count + 1;
        $user->save();


        $restaurant_details = $handler->get_restaurant_details();
        $restaurant = Restaurant::updateOrCreate(
            [
                'vendor_id' => $vendor->id,
                'name' => $restaurant_details['name'],
            ],
            [
                'phone' => $restaurant_details['phone'],
                'latitude' => $restaurant_details['latitude'],
                'longitude' => $restaurant_details['longitude'],
                'address' => $restaurant_details['address']
            ]
        );

        $dm = $this->get_nearest_delivery_man($restaurant_details['latitude'], $restaurant_details['longitude']);
        if (!$dm)
            return response()->json(['message' => 'No Deliveryman available'], 422);

        $dm->current_orders = $dm->current_orders + 1;
        $dm->save();


        $delivery_address = json_encode([
            'contact_person_name' => $user_details['f_name'] . ' ' . $user_details['l_name'],
            'contact_person_number' => $user_details['phone'],
            'address' => $user_details['address'],
            'longitude' => $user_details['longitude'],
            'latitude' => $user_details['latitude']
        ]);

        $order = Order::create([
            'client_order_id' => $handler->get_client_order_id(),
            'user_id' => $user->id,
            'order_amount' => $handler->get_order_amount(),
            'payment_status' => $handler->get_payment_status(),
            'order_status' => 'pending',
            'payment_method' => $handler->get_payment_method(),
            'delivery_man_id' => $dm->id,
            'order_note' => $user_details['notes'],
            'restaurant_note' => $restaurant_details['notes'],
            'order_type' => 'delivery',
            'restaurant_id' => $restaurant->id,
            'handover' => now(),
            'delivery_address' => $delivery_address,
            'restaurant_discount_amount' => 0.00,
            'webhook_callback_token' => $handler->get_webhook_callback_token(),
            'schedule_at' => now(),
            'third_party_order_id' => $handler->get_third_party_order_id(),
        ]);


        $origin_lat =$restaurant->latitude;
        $origin_lon = $restaurant->longitude;

        $address = json_decode($delivery_address);


        $dest_lat = $address->latitude;
        $dest_lon = $address->longitude;

        $api_key = config('app.google_map_api');

        $distance = $this->get_route_distance($origin_lat, $origin_lon, $dest_lat, $dest_lon, $api_key);

        if ($distance !== null) {
            $order->distance = $distance;
        } else {
            $order->distance = 0;
        }

        $order->save();

        $order->delivery_man = $dm;
        $handler::call_webhook($order, $request->all(), false);

        Helpers::send_order_notification($order);

        unset($order->delivery_man);
        $order->update(['order_status' => 'handover']);
        $order->refresh();
        $handler::call_webhook($order, $request->all(), true, true);

        return response()->json($handler->get_store_response($order, $dm), $handler->store_success_status);
    }

    public function getOrderDetail(Request $request, $order_id)
    {
        $order = Order::with('delivery_man')
            ->where('id', $order_id)
            ->whereHas('restaurant', function ($q) use ($request) {
                $q->where('vendor_id', $request->vendor->id);
            })
            ->first();

        if (!$order)
            return response()->json(['message' => 'Order not found.'], 404);

        return response()->json($order, 200);
    }

    public function update(Request $request, $order_id)
    {
        // $handler_class = isset(BaseHandler::Handler[$request->vendor->email]) ? BaseHandler::Handler[$request->vendor->email] : null;
        // if (!$handler_class)
        //     return response()->json([
        //         'message' => 'Sorry, we could not authorize you as delivery partner. Contact with the administators.'
        //     ], 400);

        $handler = new SpeedliveHandler($request);

        $order = Order::with('delivery_man')
            ->where('id', $order_id)
            ->whereHas('restaurant', function ($q) use ($request) {
                $q->where('vendor_id', $request->vendor->id);
            })
            ->first();
        if (!$order)
            return response()->json(['message' => 'Order not found.'], 404);

        $validator = Validator::make($request->all(), $handler->get_update_validator());

        if ($validator->fails())
            return response()->json($handler->get_validation_error($validator), $handler->validation_error_status);

        $order->update([
            'payment_status' => $handler->get_payment_status(),
            'order_amount' => $handler->get_order_amount()
        ]);


        $handler::call_webhook($order, $request, false);

        return response()->json($handler->get_update_response($order), $handler->update_success_status);
    }

    public function destroy(Request $request, $order_id)
    {
        $handler = new SpeedliveHandler($request);

        $order = Order::with('delivery_man')->where('id', $order_id)->whereHas('restaurant', function ($q) use ($request) {
            $q->where('vendor_id', $request->vendor->id);
        })->first();
        if (!$order)
            return response()->json(['message' => 'Order not found.'], 404);

        $validator = Validator::make($request->all(), $handler->get_destroy_validator());

        if ($validator->fails())
            return response()->json($handler->get_validation_error($validator), $handler->validation_error_status);

        if ($order->order_status == 'pending' || $order->order_status == 'failed' || $order->order_status == 'canceled')
            return response()->json([ 'message' => 'Can not cancel at this stage' ], $handler->cancellation_error_status);

        $order->update([
            'order_status' => 'canceled',
            'canceled' => now(),
            'canceled_by' => 'customer',
            'cancellation_reason' => $handler->get_cancellation_reason()
        ]);

        $handler::call_webhook($order, $request, false);
        Helpers::send_order_notification($order);

        return response()->json($handler->get_destroy_response($order), $handler->destroy_success_status);
    }

}

?>
