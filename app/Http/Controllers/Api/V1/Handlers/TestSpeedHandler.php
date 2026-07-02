<?php

namespace App\Http\Controllers\Api\V1\Handlers;

use App\Models\DeliveryMan;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TestSpeedHandler {

    public $validation_error_status = 400;
    public $store_success_status = 201;
    public $cancellation_error_status = 409;
    public $update_success_status = 200;
    public $destroy_success_status = 204;
    public $vendor_email = 'testspeed@gmail.com';

    private $data;

    public function __construct($data) {
        $this->data = $data;
    }

    public function get_store_validator()
    {
        return [
            'client_order_id' => 'required',
            'sender.name' => 'required|string',
            'sender.phone_number' => 'required|string',
            'sender.location.address' => 'required|string',
            'sender.location.latitude' => 'required|numeric',
            'sender.location.longitude' => 'required|numeric',
            'sender.notes' => 'nullable|string',

            'recipient.name' => 'required|string',
            'recipient.phone_number' => 'required|string',
            'recipient.location.address' => 'required|string',
            'recipient.location.latitude' => 'required|numeric',
            'recipient.location.longitude' => 'required|numeric',
            'recipient.notes' => 'nullable|string',

            'amount' => 'required|numeric',
            'payment_method' => 'required|string|in:PAID,UNPAID',
            'callback_token' => 'required|string',
        ];
    }

    public function get_client_order_id() {
        return $this->data['client_order_id'];
    }

    public function get_store_response(Order $order, DeliveryMan $delivery_men)
    {
        $PAYMENT_METHOD = [
            'paid' => 'PAID',
            'unpaid' => 'CASH_ON_DELIVERY'
        ];

        return [
            'sender' => $this->data['sender'],
            'recipient' => $this->data['recipient'],
            'amount' => $order->order_amount,
            'payment_method' => $PAYMENT_METHOD[$order->payment_status],
            'order_id' => $order->id,
            'status' => self::get_order_status($order),
            'driver' => [
                'id' => $delivery_men->id,
                'name' => $delivery_men->name,
                'phone_number' => $delivery_men->phone
            ],
            'timestamp' => Carbon::parse($order->created_at)->timestamp
        ];
    }

    public function get_third_party_order_id()
    {
        return $this->data['order_number'];
    }

    public function get_update_validator()
    {
        return [
            'payment_method' => 'nullable|string|in:CASH_ON_DELIVERY,PAID',
            'amount' => 'nullable|numeric'
        ];
    }

    public function get_update_response(Order $order)
    {
        return [];
    }

    public function get_destroy_validator()
    {
        return [
            'reason' => 'required|string',
        ];
    }

    public function get_destroy_response(Order $order)
    {
        return [];
    }

    public function get_validation_error($validator)
    {
        $error = 'Invalid request payload. ';
        foreach ($validator->errors()->messages() as $field => $errorMessages) {
            $error = $error . implode("\\n - ", $errorMessages);
        }

        return ['message' => $error];
    }


    public function get_user_details()
    {
        $recipient_name = explode(" ", $this->data['recipient']['name']);

        return [
            'f_name' => $recipient_name[0],
            'l_name' => implode(" ", array_slice($recipient_name, 1)),
            'latitude' => $this->data['recipient']['location']['latitude'],
            'longitude' => $this->data['recipient']['location']['longitude'],
            'address' => $this->data['recipient']['location']['address'],
            'phone' => $this->data['recipient']['phone_number'],
            'notes' => isset($this->data['recipient']['notes']) ? $this->data['recipient']['notes'] : ''
        ];
    }

    public function get_webhook_callback_token()
    {
        return $this->data['callback_token'];
    }

    public function get_restaurant_details()
    {
        return [
            'phone' => $this->data['sender']['phone_number'],
            'name' => $this->data['sender']['name'],
            'latitude' => $this->data['sender']['location']['latitude'],
            'longitude' => $this->data['sender']['location']['longitude'],
            'address' => $this->data['sender']['location']['address'],
            'notes' => isset($this->data['sender']['notes']) ? $this->data['sender']['notes'] : ''
        ];
    }



    public function get_order_amount()
    {
        return $this->data['amount'];
    }

    public function get_payment_status()
    {
        return $this->data['payment_method'] == 'PAID' ? 'paid' : 'unpaid';
    }

    public function get_payment_method()
    {
        return $this->data['payment_method'] == 'PAID' ? 'paid' : 'cash_on_delivery';
    }

    public static function get_order_status(Order $order)
    {
        $order_statuses = [
            'accepted' => 'ASSIGNED',
            'confirmed' => 'ASSIGNED',
            'processing' => 'ASSIGNED',
            'handover' => 'ASSIGNED',
            'picked_up' => 'PICKED_UP',
            'refund_request_canceled' => 'DONE',
            'delivered' => 'DONE',
            'canceled' => 'CANCELLED',
            'refunded' => 'CANCELLED',
            'refund_requested' => 'CANCELLED',
            'failed' => 'CANCELLED',
        ];

        return $order_statuses[$order->order_status];
    }

    public static function get_cancelled_by(Order $order) {
        $cancellation_source = [
            'deliveryman' => 'DELIVERY PARTNER',
            'customer' => 'CLIENT'
        ];
        
        return $cancellation_source[$order->canceled_by];
    }

    public static function call_webhook($order) {
        $order_status = self::get_order_status($order);
        $dm = $order->delivery_man;
        $webhook_url = env('SHWARMER_CALLBACK');



        $payload = [
            'order_id' => $order->id,
            'status' => $order_status,
            'driver' => [
                'id' => $dm->id,
                'name' => $dm->name,
                'phone_number' => $dm->phone
            ],
            'timestamp' => \Carbon\Carbon::parse($order->updated_at)->timestamp
        ];

        if ($order_status == 'CANCELLED') {
            $payload['cancellation'] = [
                'reason' => $order->cancellation_reason,
                'source' =>  self::get_cancelled_by($order)
            ];
        }

        // Log::info("webhook_url", $webhook_url);
        // Log::info("order", json_encode($order));
        // Log::info('payload', json_encode($payload));

        if(!$webhook_url){
            return;
        }

        dispatch(function() use($webhook_url, $payload, $order) { 
            $res = Http::withToken($order->webhook_callback_token)->post($webhook_url, $payload);
            Log::info("\nShwarmer Event ($webhook_url): \nToken: " . $order->webhook_callback_token . "\nPayload: " . json_encode($payload));
        })->delay(now()->addSeconds(15));
    }

    public function get_cancellation_reason()
    {
        return $this->data['reason'];
    }

}
