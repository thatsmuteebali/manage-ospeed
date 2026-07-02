@extends('layouts.vendor.app')

@section('title', translate('Order Details'))
@section('content')
    <div class="container d-flex flex-column align-items-center justify-content-center mt-5">
        @php
            if (isset($order)) {
                $address = json_decode($order->delivery_address, true);
            }

        @endphp

        <h2 class="mb-3">{{ translate('Real-time Order Tracking') }}</h2>
        <div class="mb-3">
            <form action="{{ route('vendor.order.tracking') }}" method="GET">
                <div class="input-group" style="width: 500px !important;">
                    <input type="text" class="form-control" required name="tracking_id"
                        placeholder="{{ translate('Enter Order Tracking Id') }}" value={{ $trackingId }}>
                    <button class="ml-1 btn btn-primary" type="submit">{{ translate('Track') }}</button>
                </div>
            </form>
        </div>

        {{-- Check if address is set and the order status is one of the specified values --}}
        {{-- @if (isset($address['address']) && in_array($order->order_status, ['confirmed', 'picked_up', 'handover', 'accepted']))
            <div class="hs-unfold mt-2">
                <button class="btn order--details-btn-sm btn--primary btn-outline-primary btn--sm" data-toggle="modal"
                    data-target="#locationModal"><i class="tio-poi-outlined"></i>
                    <span class="ml-1">{{ translate('messages.show_locations_on_map') }}</span>
                </button>
            </div>
        @endif --}}

        <!--Show locations on map Modal -->
        @if (isset($order))
            <div class="mt-3" style="height: 400px !important; width: 75% !important;">
                <div id="location_map_canvas" class="h-100"></div>
            </div>
        @endif
    </div>


    <!-- End Modal -->
    <div class="mb-2 h-200px d-none" id="map"></div>



    <!-- End Content -->

@endsection
@push('script_2')
    <script
        src="https://maps.googleapis.com/maps/api/js?key={{ \App\Models\BusinessSetting::where('key', 'map_api_key')->first()->value }}&libraries=places&callback=initMap&v=3.45.8">
    </script>
    <script>
        var deliveryMan = <?php echo json_encode($deliveryMen); ?>;
        var map = null;

        var myLatlng = new google.maps.LatLng({{ isset($order->restaurant) ? $order->restaurant->latitude : 0 }},
            {{ isset($order->restaurant) ? $order->restaurant->longitude : 0 }});
        var dmbounds = new google.maps.LatLngBounds(null);
        var locationbounds = new google.maps.LatLngBounds(null);
        var dmMarkers = [];
        dmbounds.extend(myLatlng);
        locationbounds.extend(myLatlng);
        var myOptions = {
            center: myLatlng,
            zoom: 13,
            mapTypeId: google.maps.MapTypeId.ROADMAP,

            panControl: true,
            mapTypeControl: false,
            panControlOptions: {
                position: google.maps.ControlPosition.RIGHT_CENTER
            },
            zoomControl: true,
            zoomControlOptions: {
                style: google.maps.ZoomControlStyle.LARGE,
                position: google.maps.ControlPosition.RIGHT_CENTER
            },
            scaleControl: false,
            streetViewControl: false,
            streetViewControlOptions: {
                position: google.maps.ControlPosition.RIGHT_CENTER
            }
        };


        $(document).ready(function() {

            // Re-init map before show modal
            $('#myModal').on('shown.bs.modal', function(event) {
                var button = $(event.relatedTarget);
                $("#dmassign-map").css("width", "100%");
                $("#map_canvas").css("width", "100%");
            });

            function initializegLocationMap() {
                map = new google.maps.Map(document.getElementById("location_map_canvas"), myOptions);

                var infowindow = new google.maps.InfoWindow();

                @if (isset($order) && $order->customer && isset($address))
                    var marker = new google.maps.Marker({
                        position: new google.maps.LatLng({{ $address['latitude'] }},
                            {{ $address['longitude'] }}),
                        map: map,
                        title: "{{ $order->customer->f_name }} {{ $order->customer->l_name }}",
                        icon: "{{ asset('assets/admin/img/customer_location.png') }}"
                    });

                    google.maps.event.addListener(marker, 'click', (function(marker) {
                        return function() {
                            infowindow.setContent(
                                "<div class='float--left'><img class='js--design-1' src='{{ asset('storage/profile/' . $order->customer->image) }}'></div><div class='float--right p--10px'><b>{{ $order->customer->f_name }} {{ $order->customer->l_name }}</b><br/>{{ $address['address'] }}</div>"
                            );
                            infowindow.open(map, marker);
                        }
                    })(marker));
                    locationbounds.extend(marker.getPosition());
                @endif
                @if (isset($order) && $order->delivery_man && $order->dm_last_location)
                    var dmmarker = new google.maps.Marker({
                        position: new google.maps.LatLng({{ $order->dm_last_location['latitude'] }},
                            {{ $order->dm_last_location['longitude'] }}),
                        map: map,
                        title: "{{ $order->delivery_man->f_name }}  {{ $order->delivery_man->l_name }}",
                        icon: "{{ asset('assets/admin/img/delivery_boy_map.png') }}"
                    });

                    google.maps.event.addListener(dmmarker, 'click', (function(dmmarker) {
                        return function() {
                            infowindow.setContent(
                                "<div class='float--left'><img class='js--design-1' src='{{ asset('storage/delivery-man/' . $order->delivery_man->image) }}'></div><div class='float--right p--10px'><b>{{ $order->delivery_man->f_name }}  {{ $order->delivery_man->l_name }}</b><br/> {{ $order->dm_last_location['location'] }}</div>"
                            );
                            infowindow.open(map, dmmarker);
                        }
                    })(dmmarker));
                    locationbounds.extend(dmmarker.getPosition());
                @endif

                @if (isset($order) && $order->restaurant)
                    var Retaurantmarker = new google.maps.Marker({
                        position: new google.maps.LatLng({{ $order->restaurant->latitude }},
                            {{ $order->restaurant->longitude }}),
                        map: map,
                        title: "{{ Str::limit($order->restaurant->name, 15, '...') }}",
                        icon: "{{ asset('assets/admin/img/restaurant_map.png') }}"
                    });

                    google.maps.event.addListener(Retaurantmarker, 'click', (function(Retaurantmarker) {
                        return function() {
                            infowindow.setContent(
                                "<div class='float--left'><img class='js--design-1' src='{{ asset('storage/restaurant/' . $order->restaurant->logo) }}'></div><div class='float--right p--10px'><b>{{ Str::limit($order->restaurant->name, 15, '...') }}</b><br/> {{ $order->restaurant->address }}</div>"
                            );
                            infowindow.open(map, Retaurantmarker);
                        }
                    })(Retaurantmarker));
                    locationbounds.extend(Retaurantmarker.getPosition());
                @endif

                google.maps.event.addListenerOnce(map, 'idle', function() {
                    map.fitBounds(locationbounds);
                });
            }


            initializegLocationMap();

            setInterval(() => {
                $.ajax({
                    url: "{{ route('vendor.order.tracking', $trackingId) }}",
                    method: 'get',
                    success: function(res) {
                        initializegLocationMap();

                    },
                    error: function(xhr) {
                        console.log(xhr.responseText);
                    }
                })
            }, 10000);



            $('.dm_list').on('click', function() {
                var id = $(this).data('id');
                map.panTo(dmMarkers[id].getPosition());
                map.setZoom(13);
                dmMarkers[id].setAnimation(google.maps.Animation.BOUNCE);
                window.setTimeout(() => {
                    dmMarkers[id].setAnimation(null);
                }, 3);
            });
        })
    </script>
@endpush
