<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Restaurant;
use App\Models\User;
use App\Models\Zone;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;

class DeliveryAddressController extends Controller
{
    public function index(int $order_id)
    {
        $order = Order::with([ 'restaurant' ])
            ->findOrFail($order_id);

        if ($order->distance != 0)
            return redirect()->route('checkout', compact("order"));

        return view("delivery-address", compact("order"));
    }

    public function _national_address($building_number, $zipcode, $additional_number)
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


    public function setAddress(Request $request, Order $order)
    {
        // Address already set.
        if ($order->distance != 0)
            abort(404);

        $validated_data = request()->validate([
            'address' => 'required',
            'delivery_fee' => 'required',
            'contact_person_name' => 'required',
            'contact_person_number' => 'required',
            'house' => 'required',
            'floor' => 'required',
            'latitude' => 'required',
            'longitude' => 'required',
            'road' => '',
            'distance' => 'required',
            'additional_address_info' => ''
        ]);

        $delivery_tax = $validated_data['delivery_fee'] * 0.15;
        $order->update([
            'delivery_charge' => $validated_data['delivery_fee'],
            'original_delivery_charge' => $validated_data['delivery_fee'],
            'delivery_address' => json_encode($validated_data),
            'distance' => $validated_data['distance'],
            'total_tax_amount' => $order->total_tax_amount + $delivery_tax,
            'order_amount' => $order->fixed_delivery_fee === null ? $order->order_amount + $validated_data['delivery_fee'] + $delivery_tax : $order->order_amount
        ]);
        $order->save();

        User::where('id', $order->user_id)
            ->update([
                'address' => json_encode($validated_data)
            ]);


        if ($order->payment_method === 'credit_card')
            return redirect()->route('checkout', compact("order"));

        return view('checkout-complete');
    }


    public function getCheckout(Order $order)
    {
        $checkout_success_url = route('checkout-success', ["order" => $order->id]);

        // Delivery address not set or payment type not credit card.
        if ($order->distance == 0 || $order->payment_method != 'credit_card')
            return abort(404);

        // already paid..
        if ($order->payment_status == 'paid')
            return view('checkout-complete');

        return view('checkout', compact("order", "checkout_success_url"));
    }

    public function checkoutSuccess(Request $request, $order_id)
    {
        $api_url = 'https://api.moyasar.com/v1/payments/' . $request->id;
        $response = Http::withBasicAuth(env('MOYASAR_API_KEY'), "")->get($api_url);

        $data = $response->json();
        if ($response->ok() && $data['status'] == 'paid') {
            $order = Order::find($data['description']);
            // $order_amount_match = floatval($data['amount']) == floatval($order->order_amount * 100);
            // if ($order_amount_match) {
            $order->update([
                'payment_status' => 'paid'
            ]);
            return view('checkout-complete');
            // }
        }

        $error = $data['status'] == 'failed' ? $data['source']['message'] : 'Something went wrong.';

        Toastr::error($error);
        return redirect()->route('checkout', ["order" => $order_id]);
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
}
