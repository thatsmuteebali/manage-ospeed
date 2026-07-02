{{-- @extends('layouts.landing.app') --}}
@extends('layouts.blank')
@section('title', translate('messages.deliveryman_registration'))

@push('css_or_js')
<style>
    body {
        background: var(--white) !important;
        direction: {{ session()->get('landing_site_direction') ?? 'ltr' }};
    }

    .wrapper {
        width: 80%;
        margin: auto;
        margin-top: 2rem;
    }

    #map-wrapper {
        height: 70vh;
        position: relative;
    }

    .map_actions {
        position: absolute;
        bottom: 6%;
        right: 6%;
        display: flex;
        flex-direction: column;
    }

    .map_actions  button {
        border-radius: 1rem;
        margin-bottom: .5rem;
        border: 1px solid #333 !important;
    }

    #pac-input {
        width: 60%;
        padding: 1rem 1rem;
        font-size: .8rem;
        margin-top: .5rem;
        display: none;
        transition: transform .2s ease-out;
    }
    #pac-input:focus,
    #pac-input:hover{
        transform: scale(1.1);
    }
    </style>
@endpush
@section('content')
@include('layouts.partials._header')
<div class="wrapper">
<form id='delivery_address_store' action="{{ route('set-delivery-address', [ $order->id ]) }}" method="POST" >
    @csrf
<div id="accordion">
    <div class="card">
      <div class="card-header" id="headingOne">
        <h5 class="mb-0">
          <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
            {{ translate('mark address') }}
          </button>
        </h5>
      </div>

      <div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-parent="#accordion">
        <div class="card-body">
            <?php
            if(session()->has('address')) {
                $old = session()->get('address');
            }else {
                $old = null;
            }
        ?>


                <div class="row" style="min-height: 70vh" id="delivery_address">
                    <div class="col-12">
                        <div class="d-flex justify-content-between">
                            <span class="text-primary">
                                {{ translate('* pin the address in the map to calculate delivery fee') }}
                            </span>
                            <div>
                                <input type="hidden" name="distance" id="distance">
                                <input type="hidden" name="delivery_fee" id="delivery_fee" value="{{ isset($old['delivery_fee']) ? $old['delivery_fee'] : '' }}">
                                <input type="hidden" name="latitude" id="latitude" >
                                <input type="hidden" name="longitude" id="longitude">
                            </div>
                        </div>
                        <div id="map-wrapper">
                            <input id="pac-input" class="controls rounded initial-8"
                                title="{{ translate('messages.search_your_location_here') }}" type="text"
                                placeholder="{{ translate('messages.search_here') }}" />
                            <div class="mb-2 h-100" id="map"></div>
                            <div class="map_actions">
                                <button class="btn btn-sm btn--primary" type="button" id="get-national-address">
                                {{ translate('national address') }}
                                </button>
                                <button class="btn btn-sm btn--reset" id="setCurrentLocationBtn" type="button" onclick="setCurrentLocation()">
                                    {{ translate('locate me') }}
                                </button>
                            </div>
                        </div>
                        <button class="btn btn-sm btn--primary mt-2" type="button" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                            {{ translate('next') }}
                        </button>
                    </div>
                </div>
        </div>
      </div>
    </div>
    <div class="card">
      <div class="card-header" id="headingTwo">
        <h5 class="mb-0">
          <button class="btn btn-link collapsed" type="button" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
            {{ translate('confirm details') }}
          </button>
        </h5>
      </div>
      <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordion">
        <div class="card-body">
            <div class="row" id="delivery_address">
                <div class="col-12">
                    @php
                        $order_contact = json_decode($order->delivery_address);
                    @endphp
                    <div class="form-group">
                        <label class="input-label"
                            for="">{{ translate('Name') }} <span
                                        class="input-label-secondary text-danger">*</span></label>
                        <input type="text" class="form-control" id="contact_person_name" name="contact_person_name"
                            value="{{ $order_contact->contact_person_name ?? ( $order->customer ? $order->customer->f_name . ' ' . $order->customer->l_name : '' ) }}">
                    </div>

                    <div class="form-group">
                        <label class="input-label"
                            for="">{{ translate('phone no') }}<span
                                        class="input-label-secondary text-danger">*</span></label>
                        <input type="text" class="form-control" id="contact_person_number" name="contact_person_number"
                            value="{{ $order_contact->contact_person_number ?? ( $order->customer ? $order->customer->phone  : '' )  }}">
                    </div>

                    <input type="hidden" name="road" id="road">

                    <div class="form-group">
                        <label class="input-label"
                            for="">{{ translate('Address') }}<span
                                        class="input-label-secondary text-danger">*</span></label>
                        <input type="text" class="form-control" id="address" name="address">
                    </div>

                    <div class="form-group">
                        <label class="input-label"
                            for="">{{ translate('House') }}<span
                                        class="input-label-secondary text-danger">*</span></label>
                        <input type="text" class="form-control" id="house" name="house">
                    </div>

                    <div class="form-group">
                        <label class="input-label"
                            for="">{{ translate('Floor') }}<span
                                        class="input-label-secondary text-danger">*</span></label>
                        <input type="text" class="form-control" id="floor" name="floor">
                    </div>

                    <div class="form-group">
                        <label class="input-label"
                            for="">{{ translate('Additional Address info (optional)') }}</label>
                        <input type="text" class="form-control" id="additional_address_info" name="additional_address_info">
                    </div>

                    <button class="btn btn-sm btn--primary mt-2" type="submit" >
                        {{ translate('Checkout') }}
                    </button>
                </div>
            </div>
        </div>
      </div>
    </div>

  </div>

    </form>
</div>

  @endsection



@push('css_or_js')
    <script src="https://maps.googleapis.com/maps/api/js?key={{ \App\Models\BusinessSetting::where('key', 'map_api_key')->first()->value }}&libraries=places&callback=initMap&v=3.49">
    </script>
    <script>
        var extra_charge =0;
        let marker;
        let map;
        let infoWindow;

        function serializeAddressComponents(components=[]) {
            return components.reduce((result, current) => {
                    current.types.forEach(type => result[type] = current.long_name);
                    return result;
                }, {});
        }

        function fillAddressData(addressData) {
            const { route,
                    subpremise,
                    premise,room,
                    floor,
                    lat,
                    lng,
                    formatted_address,
                    street_number} = addressData;

            const latInput = document.querySelector('#latitude');
            const lngInput = document.querySelector('#longitude');
            const roadInput = document.querySelector('#road');
            const houseInput = document.querySelector('#house');
            const floorInput = document.querySelector('#floor');
            const addressInput = document.querySelector('#address');

            const road = street_number || route || '';
            const house =subpremise || premise || '';
            const floorValue = room || floor || '';
            if (infoWindow) {
                infoWindow.close();
                infoWindow = null;
            }

            infoWindow = new google.maps.InfoWindow({
                content: `<div style="max-width: 210px">
                            ${house ? `<p> House: ${house}</p>` : ''}
                            ${floorValue ? `<p> Floor: ${floorValue}</p>` : ''}
                            ${road ? `<p> Road: ${road}</p>` : ''}
                            <p> Address: ${formatted_address}</p>
                          </div>`
            });
            infoWindow.open(map, marker);

            latInput.value = lat;
            lngInput.value = lng;
            roadInput.value = road;
            houseInput.value = house;
            floorInput.value = floorValue;
            addressInput.value = formatted_address;
        }

        function initMap() {
            map = new google.maps.Map(document.getElementById('map'), {
                zoom: 13,
                center: {
                    lat: {{ $order->restaurant ? $order->restaurant['latitude'] : '23.757989' }},
                    lng: {{ $order->restaurant ? $order->restaurant['longitude'] : '90.360587' }}
                }
            });


            const searchInput = document.getElementById("pac-input");
            const searchBox = new google.maps.places.SearchBox(searchInput);
            map.controls[google.maps.ControlPosition.TOP_CENTER].push(searchInput);
            map.addListener("bounds_changed", () => {
                searchBox.setBounds(map.getBounds());
            });

            const getNationalAddressBtn = document.querySelector('#get-national-address');
            getNationalAddressBtn.addEventListener('click', () => {
                searchInput.focus();
                searchInput.setAttribute('placeholder', 'Enter Short code.')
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
                    calculateDelivery(location)
            });




            marker = new google.maps.Marker({ map });

            let zonePolygon = null;

            //get current location block
            let infoWindow = new google.maps.InfoWindow();
            // Try HTML5 geolocation.

            //-----end block------
            let markers = [];
            const bounds = new google.maps.LatLngBounds();
            @if ($order->restaurant)
                $.get({
                    url: '{{ url('/') }}/admin/zone/get-coordinates/{{ $order->zone_id }}',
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
                            google.maps.event.addListener(m, 'click', e => calculateDelivery(e.latLng.toJSON()));
                        });
                    },
                });
            @endif
        }

        function calculateDelivery(coordinates) {
            validAddress = false;
            @if($order->restaurant)
                var geocoder = geocoder = new google.maps.Geocoder();
                var latlng = new google.maps.LatLng( coordinates['lat'], coordinates['lng'] ) ;
                geocoder.geocode({ 'latLng': latlng }, function (results, status) {
                    if (status == google.maps.GeocoderStatus.OK) {
                        if (results[0]) {
                            var address = results[0].formatted_address;
                            // initialize services
                            const geocoder = new google.maps.Geocoder();
                            const service = new google.maps.DistanceMatrixService();
                            // build request
                            const origin1 = { lat: {{$order->restaurant['latitude']}}, lng: {{$order->restaurant['longitude']}} };
                            const origin2 = "{{$order->restaurant->address}}";
                            const destinationA = address;
                            const destinationB = { lat: coordinates['lat'], lng: coordinates['lng'] };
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
                                const distance = response.rows[0]?.elements[0]?.distance;
                                if (!distance) {
                                    return alert(`Location not reachable`);
                                }
                                var distancKm = distance['value'] / 1000;
                                document.getElementById('distance').value = Math.round((distancKm + Number.EPSILON) * 100) / 100;
                                const delivery_charge = 15 + Math.max(((distancKm - 7) * 1), 0);
                                const addressData = {
                                ...serializeAddressComponents(results[0].address_components),
                                ...coordinates,
                                formatted_address: results[0].formatted_address,
                                };
                                marker.setPosition(coordinates);
                                map.setCenter(coordinates);
                                map.setZoom(13);
                                fillAddressData(addressData);
                                document.getElementById('delivery_fee').value = delivery_charge;
                            })

                        }
                    }
                });
            @endif
        }


        function setCurrentLocation() {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    (position) => {
                        myLatlng = {
                            lat: position.coords.latitude,
                            lng: position.coords.longitude,
                        };
                        const searchInput = document.querySelector('#pac-input');
                        searchInput.value = '';
                        calculateDelivery(myLatlng);
                    }
                );
            } else {
                alert(`Your browser does not support geolocation`);
            }
        }

        window.onload = () => {
            initMap();
        };

    </script>
@endpush
