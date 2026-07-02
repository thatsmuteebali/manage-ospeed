<?php

namespace App\CentralLogics;

use Illuminate\Support\Facades\Http;


class NationalAddressLogic
{


    public static function national_address($building_number, $zipcode, $additional_number)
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
            $totalResults = intval($data['totalSearchResults'] ?? 0);

            if ($totalResults > 0)
                $addresses = $response_json['Addresses'];
            else
                $error = translate('Invalid address');
        } else
            $error = "Error while calling national address api: " . $response['message'];

        return compact('error', 'addresses');
    }
}
