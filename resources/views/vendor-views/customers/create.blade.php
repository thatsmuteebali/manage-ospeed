@extends('layouts.vendor.app')

@section('title', translate('messages.pos'))

@push('css_or_js')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@18.1.1/build/css/intlTelInput.css">
    <style>

        #map {
            min-height: 400px
        }
    </style>
@endpush

@section('content')
    <div class="content container-fluid">
        @php($restaurant_data = \App\CentralLogics\Helpers::get_restaurant_data())
        <div class="d-flex flex-wrap">
            <div class="container">

                {{-- New Customer Form --}}
                <section class="mt-3">
                    <form id="customer_store" action={{ route('vendor.customers.store') }} method="POST">
                        @csrf
                        <h1 class="h3">New Customer</h1>

                        <div class="row mt-5">
                            <div class="col-12 col-lg-6">
                                <div class="form-group">
                                    <label class="input-label">{{ translate('full_name') }} <span
                                            class="input-label-secondary text-danger">*</span></label>
                                    <input type="text" name="full_name" class="form-control"
                                        value="{{ old('full_name') }}" placeholder="John Smith" required>
                                    @error('full_name')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-12 col-lg-6">
                                <div class="form-group">
                                    <label class="input-label"
                                        for="whatsapp_number">{{ translate('messages.contact_whatsapp_number') }}<span
                                            class="input-label-secondary text-danger">*</span></label>
                                    <input type="hidden" id="whatsapp_number" class="form-control"
                                        placeholder="Phone Number" name="whatsapp_number">
                                    <input type="tel" id="whatsapp_number_iti" class="form-control" />
                                </div>
                            </div>
                        </div>
                        <input type="hidden" name="distance" id="distance">
                        <input type="hidden" value="{{ $restaurant_data->id }}" name="restaurant" />
                        <input type="hidden" value="{{ $restaurant_data->zone_id }}" name="zone" />
                        <div class="row">
                            <div class="col-12 col-lg-6">
                                <div class="form-group">
                                    <label class="input-label">{{ translate('Invoice No.') }}</label>
                                    <input type="text" name="invoice_no" class="form-control"
                                        value="{{ old('invoice_no') }}">
                                </div>
                            </div>
                            <div class="col-12 col-lg-6">
                                <div class="form-group">
                                    <label class="input-label">{{ translate('Remarks') }}</label>
                                    <input type="text" name="remarks" class="form-control" value="{{ old('remarks') }}">
                                </div>
                            </div>

                        </div>

                        <hr />
                        <h5>{{ translate('Customer Location (Mandatory)') }}</h5>
                        <div id="delivery_address">
                            <div class="form-group">
                                <label class="input-label" for="">{{ translate('messages.House') }}<span
                                        class="input-label-secondary text-danger">*</span></label>
                                <input type="text" class="form-control" name="house" id="house"
                                    placeholder="{{ translate('messages.Ex :') }} 45/C">
                            </div>
                            <div class="form-group">
                                <label class="input-label" for="">{{ translate('messages.Floor') }}</label>
                                <input type="text" class="form-control" name="floor" id="floor"
                                    placeholder="{{ translate('messages.Ex :') }} 1A">
                            </div>

                            <input type="hidden" id="longitude" name="longitude" readonly>
                            <input type="hidden" id="latitude" name="latitude" readonly>
                            <input type="hidden" id="delivery_customer_id" name="delivery_customer_id" value=""
                                readonly>
                            <div class="form-group">
                                <label class="input-label" for="">{{ translate('messages.address') }}<span
                                    class="input-label-secondary text-danger">*</span></label>
                                <input name="address" id="address" class="form-control" cols="30" rows="3"
                                    readonly placeholder="{{ translate('messages.Ex :') }} address"
                                    value="{{ isset($old['address']) ? $old['address'] : '' }}" />
                            </div>

                            <div class="overflow-hidden pos-map">
                                <div class="d-flex justify-content-between">
                                    <span
                                        class="text-danger">{{ translate('* pin the address in the map to calculate delivery fee') }}</span>
                                    <input type="text" class="border-0 text-right" name="delivery_fee" id="delivery_fee"
                                        readonly>
                                </div>
                                <input id="pac-input" style="width: 80%; margin-top: .4rem"
                                    class="controls rounded initial-8"
                                    title="{{ translate('messages.search_your_location_here') }}" type="text"
                                    placeholder="{{ translate('messages.search_here') }}" />
                                <div class="mb-2 h-100" id="map"></div>
                            </div>

                        </div>

                        <div class="mt-5 text-center">
                            <button type="submit" id="submit_new_customer"
                                class="btn btn-secondary btn-lg px-5">{{ translate('Add customer') }}</button>
                        </div>
                    </form>

                </section>

            </div>

        </div>

    </div>




@endsection

@push('script_2')
    <script src="https://maps.googleapis.com/maps/api/js?key={{ $maps_key }}&libraries=places&callback=initMap&v=3.49">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@18.1.1/build/js/intlTelInput.min.js"></script>


    <script>
        function serializeAddressComponents(components = []) {
            return components.reduce((result, current) => {
                current.types.forEach(type => result[type] = current.long_name);
                return result;
            }, {});
        }

        function fillAddressData(addressData) {
            const {
                route,
                subpremise,
                premise,
                room,
                floor,
                lat,
                lng,
                formatted_address,
                street_number,
                latlng
            } = addressData;

            const latInput = document.querySelector('#latitude');
            const lngInput = document.querySelector('#longitude');
            const houseInput = document.querySelector('#house');
            const floorInput = document.querySelector('#floor');
            const addressInput = document.querySelector('#address');

            const house = subpremise || premise || '';
            const floorValue = room || floor || '';

            highlightLocation(latlng, house, floorValue, formatted_address);


            latInput.value = lat;
            lngInput.value = lng;
            houseInput.value = house;
            floorInput.value = floorValue;
            addressInput.value = formatted_address;
        }

        function highlightLocation(latlng, house, floor, formatted_address) {
            if (infoWindow) {
                infoWindow.close();
                infoWindow = null;
            }

            infoWindow = new google.maps.InfoWindow({
                content: `<div style="max-width: 210px">
                            ${house ? `<p> House: ${house}</p>` : ''}
                            ${floor ? `<p> Floor: ${floor}</p>` : ''}
                            <p> Address: ${formatted_address}</p>
                          </div>`
            });
            infoWindow.open(map, marker);

            if (marker) {
                marker.setPosition(latlng);
                map.setZoom(13);
                map.setCenter(latlng);
            }
        }

        function handleLocationChange(coordinates) {
            @if ($restaurant_data)
                return new Promise((res, rej) => {
                    var geocoder = geocoder = new google.maps.Geocoder();
                    var latlng = new google.maps.LatLng(coordinates['lat'], coordinates['lng']);
                    geocoder.geocode({
                        'latLng': latlng
                    }, function(results, status) {
                        if (status == google.maps.GeocoderStatus.OK) {
                            if (results[0]) {
                                var address = results[0].formatted_address;

                                // initialize services
                                const geocoder = new google.maps.Geocoder();
                                const service = new google.maps.DistanceMatrixService();
                                // build request
                                const origin1 = {
                                    lat: {{ $restaurant_data['latitude'] }},
                                    lng: {{ $restaurant_data['longitude'] }}
                                };
                                const origin2 = "{{ $restaurant_data->address }}";
                                const destinationA = address;
                                const destinationB = {
                                    lat: parseFloat(coordinates['lat']),
                                    lng: parseFloat(coordinates['lng'])
                                };
                                const request = {
                                    origins: [origin1, origin2],
                                    destinations: [destinationA, destinationB],
                                    travelMode: google.maps.TravelMode.DRIVING,
                                    unitSystem: google.maps.UnitSystem.METRIC,
                                    avoidHighways: false,
                                    avoidTolls: false,
                                };
                                // get distance matrix response
                                service.getDistanceMatrix(request).then((response) => {

                                    // put response
                                    const raw_distance = response.rows[0]?.elements[0]?.distance;
                                    if (!raw_distance) {
                                        alert(`Location not reachable`);
                                        return res(false);
                                    }
                                    var distancMeter = raw_distance['value'];
                                    var distanceMile = distancMeter / 1000;
                                    distance = Math.round((distanceMile + Number.EPSILON) * 100) /
                                        100;
                                    const delivery_charge = 15 + Math.max(((distanceMile - 7) * 1),
                                        0);
                                    const addressData = {
                                        ...serializeAddressComponents(results[0]
                                            .address_components),
                                        ...coordinates,
                                        latlng,
                                        formatted_address: results[0].formatted_address,
                                    };
                                    fillAddressData(addressData);
                                    document.getElementById('distance').value = distance;
                                    document.getElementById('delivery_fee').value = parseFloat(delivery_charge).toFixed(2);
                                    return res(true);
                                }).catch(er => console.log(er));

                            }
                        }
                    });
                })
            @endif
        }


        const whatsappNumberIti = window.intlTelInput(document.querySelector('#whatsapp_number_iti'), {
            initialCountry: "sa",
            preferredCountries: ['sa'],
            separateDialCode: true,
            utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@18.1.1/build/js/utils.js",
        });


        $('#customer_store').on('submit', function() {
            const fullNumber = whatsappNumberIti.getNumber(intlTelInputUtils.numberFormat.E164);
            $('#whatsapp_number').val(fullNumber);
        });

        const map = new google.maps.Map(document.getElementById('map'), {
            zoom: 13,
            center: {
                lat: {{ $restaurant_data ? $restaurant_data['latitude'] : '23.757989' }},
                lng: {{ $restaurant_data ? $restaurant_data['longitude'] : '90.360587' }}
            },
            disableDefaultUI: true
        });


        const searchInput = document.getElementById("pac-input");
        const searchBox = new google.maps.places.SearchBox(searchInput);
        map.controls[google.maps.ControlPosition.TOP_CENTER].push(searchInput);
        map.addListener("bounds_changed", () => {
            searchBox.setBounds(map.getBounds());
        });

        searchInput.addEventListener('blur', () => {
            searchInput.setAttribute('placeholder', 'Search here.')
        });

        google.maps.event.addDomListener(searchInput, 'keydown', function(event) {
            if (event.keyCode === 13) {
                event.preventDefault();
            }
        });

        searchBox.addListener("places_changed", () => {
            const location = searchBox.getPlaces()[0]?.geometry?.location.toJSON()
            if (location)
                handleLocationChange(location)
        });


        marker = new google.maps.Marker({
            map
        });

        let zonePolygon = null;

        //get current location block
        let infoWindow = new google.maps.InfoWindow();
        // Try HTML5 geolocation.

        //-----end block------
        let markers = [];
        const bounds = new google.maps.LatLngBounds();
        @if ($restaurant_data)
            $.get({
                url: '{{ url('/') }}/admin/zone/get-coordinates/{{ $restaurant_data->zone_id }}',
                dataType: 'json',
                success: function(data) {
                    zonePolygon = new google.maps.Polygon({
                        paths: data.coordinates,
                        strokeColor: "#FF0000",
                        strokeOpacity: 0.8,
                        strokeWeight: 2,
                        fillColor: 'white',
                        fillOpacity: 0,
                    });
                    zonePolygon.setMap(map);
                    zonePolygon.getPaths().forEach(function(path) {
                        path.forEach(function(latlng) {
                            bounds.extend(latlng);
                            map.fitBounds(bounds);
                        });
                    });
                    map.setCenter(data.center);
                    [map, zonePolygon].forEach(m => {
                        google.maps.event.addListener(m, 'click', e => handleLocationChange(e.latLng
                            .toJSON()));
                    });
                },
            });
        @endif
    </script>
@endpush
