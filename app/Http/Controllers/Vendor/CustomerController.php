<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\BusinessSetting;
use App\Models\User;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;


class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $maps_key = BusinessSetting::where('key', 'map_api_key')->first()->value;
        return view('vendor-views.customers.create', compact('maps_key'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validation_rules = [
            'full_name' => 'required',
            'whatsapp_number' => 'required|unique:users,whatsapp_number',
            'invoice_no' => 'nullable',
            'remarks' => 'nullable',
            'restaurant' => 'required',
            'zone' => 'required',
            'address' => 'nullable',
            'delivery_fee' => 'required',
            'house' => 'required',
            'floor' => 'nullable',
            'latitude' => 'required',
            'longitude' => 'required',
            'distance' => 'required'
        ];

        $request->validate($validation_rules);


        $name = explode(" ", $request['full_name']);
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
            'contact_person_number' => $request['whatsapp_number']
        ]);

        User::create([
            'f_name' => $name[0],
            'l_name' => implode(" ", array_slice($name, 1)),
            'phone' => $request['whatsapp_number'],
            'whatsapp_number' => $request['whatsapp_number'],
            'remarks' => $request['remarks'],
            'invoice_no' => $request['invoice_no'],
            'restaurant_id' => $request['restaurant'],
            'zone_id' => $request['zone'],
            'password' => bcrypt('@$#@NHF15FR6324:"}"|:L{":'),
            'address' => json_encode($address_data)
        ]);

        Toastr::success(translate('customer_added_successfully'));
        return redirect()->route('vendor.pos.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
