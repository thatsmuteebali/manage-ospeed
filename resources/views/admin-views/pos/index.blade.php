@extends('layouts.admin.app')

@section('title', translate('messages.pos'))

@push('css_or_js')
    <link rel="stylesheet" href="{{ asset('assets/plugins/intltelinput/css/intlTelInput.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>


    <style>
        .flatpickr-day.today:not(.selected) {
            background: transparent !important;
            color: #333 !important;
            border: 1px solid #333 !important;
        }
    </style>
@endpush

@section('content')

        <!-- Content -->
<div class="initial-51">
    <!-- ========================= SECTION CONTENT ========================= -->
    <section class="section-content padding-y-sm bg-default mt-1">
        <div class="container-fluid content">
            <div class="d-flex flex-wrap">
                <div class="card padding-y-sm card h-100 w-100">
                    {{-- <div class="card-header bg-light border-0">
                        <h5 class="card-title">
                            <span class="card-header-icon">
                                <i class="tio-fastfood"></i>
                            </span>
                            <span>
                                {{translate('food_section')}}
                            </span>
                        </h5>
                    </div> --}}
                    <div class="card-header border-0 pt-4 ">
                        <div class="w-100">
                            <div class="row g-3 ">
                                <div class="col-sm-6">
                                    <select name="zone_id" class="form-control js-select2-custom h--45x"
                                        onchange="set_zone_filter('{{ url()->full() }}',this.value,'zone_id')"
                                        id="zone_id">
                                        <option value="" selected disabled>{{ translate('Select Zone') }} <span>*</span></option>
                                        @foreach (\App\Models\Zone::active()->orderBy('name')->get() as $z)
                                            <option value="{{ $z['id'] }}"
                                                {{ isset($zone) && $zone->id == $z['id'] ? 'selected' : '' }}>
                                                {{ $z['name'] }}
                                            </option>
                                        @endforeach

                                    </select>
                                </div>
                                <div class="col-sm-6">
                                    <select name="restaurant_id" onchange="set_restaurant_filter('{{ url()->full() }}',this.value,'restaurant_id')" data-placeholder="{{ translate('messages.select') }} {{ translate('messages.restaurant') }}" class="form-control js-select2-custom h--45x" id="restaurant_id" disabled>

                                        <option value="">{{ translate('Select a restaurant') }}</option>
                                        @foreach (\App\Models\Restaurant::active()->orderBy('name')->where('zone_id',request('zone_id'))->get() as $restaurant)
                                            <option value="{{ $restaurant['id'] }}" {{ request('restaurant_id') && request('restaurant_id')==$restaurant->id? 'selected':''}}>
                                                {{ $restaurant->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="card w-100">
                                    <div class="card-header bg-light border-0 m-1">
                                        <h5 class="card-title">
                                            <span class="card-header-icon">
                                                <i class="tio-money-vs"></i>
                                            </span>
                                            <span>
                                                {{translate('messages.billing_section')}}
                                            </span>
                                        </h5>
                                    </div>
                                    <div class="w-100">
                                        <div class="d-flex flex-wrap flex-row p-2 add--customer-btn">
                                            <select id="customer" @if(!$restaurant_data) disabled @endif  name="customer_id"
                                                    data-placeholder="{{ translate('messages.select_customer') }}"
                                                    class="js-data-example-ajax form-control">
                                                </select>
                                            <button class="btn btn--primary rounded font-regular" id="add_new_customer"
                                                type="button" data-toggle="modal" {{ !$restaurant_data ? "disabled" : "" }} data-target="#add-customer"
                                                title="Add Customer">
                                                {{ translate('Add new customer') }}
                                            </button>
                                        </div>
                                    </div>
                                    <div class="pos--delivery-options card">
                                        <div class="p-4 card mb-1">
                                            <h5 class="card-title mb-0 d-flex justify-content-between align-items-center">
                                                <div>
                                                    <span class="card-title-icon">
                                                        <i class="tio-user"></i>
                                                    </span>
                                                    <span>{{ translate('Delivery Infomation') }} <small>({{ translate('Home Delivery') }})</small></span>
                                                </div>

                                            </h5>
                                        </div>
                                        <div class="pos--delivery-options-info d-flex flex-wrap" id="del-add">
                                            @include('admin-views.pos._address')
                                        </div>
                                    </div>
                                    <div class='w-100' id="cart">
                                        @include('admin-views.pos._cart', ['restaurant_data ' => $restaurant_data])
                                    </div>
                                </div>
                                {{-- <div class="col-sm-6">
                                    <select name="category" id="category" class="form-control js-select2-custom mx-1 h--45x"
                                        title="{{ translate('Select') }} {{ translate('Category') }}"
                                        onchange="set_category_filter(this.value)" disabled>
                                        <option value="" selected>{{ translate('Select Categories') }}</option>
                                        <option value="">{{ translate('All Categories') }}</option>
                                        @foreach ($categories as $item)
                                            <option value="{{ $item->id }}"
                                                {{ $category == $item->id ? 'selected' : '' }}>
                                                {{ Str::limit($item->name, 20, '...') }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-sm-6">
                                    <form id="search-form" class="mw-100">
                                        <!-- Search -->
                                        <div class="input-group input-group-merge input-group-flush w-100">
                                            <div class="input-group-prepend pl-2">
                                                <div class="input-group-text">
                                                    <i class="tio-search"></i>
                                                </div>
                                            </div>
                                            <input id="datatableSearch" type="search"
                                                value="{{ $keyword ? $keyword : '' }}" name="search"
                                                class="form-control flex-grow-1 pl-5 border rounded h--45x"
                                                placeholder="{{ translate('Ex : Search Food Name') }}"
                                                aria-label="{{ translate('messages.search_here') }}" disabled>
                                        </div>
                                        <!-- End Search -->
                                    </form>
                                </div> --}}
                            </div>
                        </div>
                    </div>
                    {{-- <div class="card-body d-flex flex-column justify-content-center" id="items">
                        <!-- Please Make a condition that if no data then row also disapear -->
                        @if(!$products->isEmpty())
                        <div class="row g-3 mb-auto">
                            @foreach ($products as $product)
                                <div class="order--item-box item-box col-auto">
                                    @include('admin-views.pos._single_product', [
                                        'product' => $product,
                                        'restaurant_data ' => $restaurant_data,
                                    ])
                                </div>
                            @endforeach
                        </div>
                        @else
                        <!-- Static -->
                        <div class="my-auto">
                            <div class="search--no-found">
                                <img src="{{asset('/assets/admin/img/search-icon.png')}}" alt="img">
                                <p>
                                    {{translate('messages.food_search_text_pos')}}
                                </p>
                            </div>
                        </div>
                        <!-- Static -->
                    @endif
                    </div>
                    <div class="card-footer border-0 pt-0">
                        {!! $products->withQueryString()->links() !!}
                    </div> --}}
                </div>
                {{-- <div class="order--pos-left">
                </div> --}}
                {{-- <div class="order--pos-right">

                </div> --}}
            </div>
        </div><!-- container //  -->
    </section>

    <!-- End Content -->
    <div class="modal fade" id="quick-view" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content" id="quick-view-modal">
            </div>
        </div>
    </div>



    @php($order = \App\Models\Order::with(['details', 'restaurant' => function ($query) {
        return $query->withCount('orders');
    }, 'customer' => function ($query) {
        return $query->withCount('orders');
    }, 'details.food' => function ($query) {
        return $query->withoutGlobalScope(\App\Scopes\RestaurantScope::class);
    }])->find(session('last_order')))
    @if ($order)
        @php(session(['last_order' => false]))
        <div class="modal fade" id="print-invoice" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">{{ translate('messages.print') }} {{ translate('messages.invoice') }}
                        </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body row ff-emoji">
                        <div class="col-md-12">
                            <center>
                                <input type="button" class="btn text-white btn--primary non-printable"
                                    onclick="printDiv('printableArea')"
                                    value="{{ translate('Proceed, If thermal printer is ready.') }}" />
                                <a href="{{ url()->previous() }}" class="btn btn-danger non-printable">{{ translate('messages.back') }}</a>
                            </center>
                            <hr class="non-printable">
                        </div>
                        <div id="printableArea" class="col-12">
                            @include('admin-views.pos.order.invoice')
                        </div>

                    </div>
                </div>
            </div>
        </div>
    @endif
    @if($restaurant_data)
    <div class="modal fade" id="add-customer" tabindex="-1">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header bg-light py-3">
                    <h4 class="modal-title">{{ translate('add_new_customer') }}</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="customer_store">
                        @csrf
                        <h5>{{ translate('Customer Information') }}</h5>
                        <div class="row">
                            <div class="col-12 col-lg-6">
                                <div class="form-group">
                                    <label class="input-label">{{ translate('full_name') }} <span
                                            class="input-label-secondary text-danger">*</span></label>
                                    <input type="text" name="full_name" class="form-control"
                                        value="{{ old('full_name') }}"
                                        placeholder="John Smith" required>
                                </div>
                            </div>
                            <input type="hidden" name="distance" id="distance">


                            <div class="col-12 col-lg-6">

                                <div class="form-group">
                                    <label class="input-label"
                                        for="whatsapp_number">{{ translate('messages.contact_whatsapp_number') }}<span
                                                    class="input-label-secondary text-danger">*</span></label>
                                    <input type="text" id="whatsapp_number" class="form-control" placeholder="Phone Number" name="whatsapp_number">
                                </div>
                            </div>

                        </div>
                        <input type="hidden" value="{{$restaurant_data->id}}" name="restaurant" />
                        <input type="hidden" value="{{$restaurant_data->zone_id}}" name="zone" />
                        <div class="row">
                            <div class="col-12 col-lg-6">
                                <div class="form-group">
                                    <label class="input-label">{{ translate('Invoice No.') }}</label>
                                    <input type="text" name="invoice_no" class="form-control"
                                        value="{{ old('invoice_no') }}"
                                        >
                                </div>
                            </div>
                            <div class="col-12 col-lg-6">
                                <div class="form-group">
                                    <label class="input-label">{{ translate('Remarks') }}</label>
                                    <input type="text" name="remarks" class="form-control"
                                        value="{{ old('remarks') }}">
                                </div>
                            </div>
                        </div>
                        <hr />
                        <h5>{{ translate('Customer Location (Optional)') }}</h5>
                        <div class="row" id="delivery_address">
                            <div class="col-12 col-lg-5">

                                <div class="form-group">
                                    <label class="input-label" for="">{{ translate('messages.House') }}<span
                                                    class="input-label-secondary text-danger">*</span></label>
                                    <input type="text" class="form-control" name="house" id="house" placeholder="{{ translate('messages.Ex :') }} 45/C">
                                </div>
                                <div class="form-group">
                                    <label class="input-label" for="">{{ translate('messages.Floor') }}<span
                                                    class="input-label-secondary text-danger">*</span></label>
                                    <input type="text" class="form-control" name="floor" id="floor"   placeholder="{{ translate('messages.Ex :') }} 1A">
                                </div>

                                <input type="hidden" id="longitude" name="longitude"
                                    readonly >
                                <input type="hidden" id="latitude" name="latitude"
                                readonly>
                                <input type="hidden" id="delivery_customer_id" name="delivery_customer_id"
                                    value="" readonly>
                                <div class="form-group">
                                    <label class="input-label" for="">{{ translate('messages.address') }}</label>
                                    <input name="address" id="address" class="form-control" cols="30" rows="3" readonly placeholder="{{ translate('messages.Ex :') }} address" value="{{ isset($old['address']) ? $old['address'] : '' }}" />
                                </div>
                            </div>

                            <div class="col-12 col-lg-7 overflow-hidden pos-map">
                                <div class="d-flex justify-content-between">
                                    <span class="text-danger">{{ translate('Pin the map to calculate delivery fee')}}</span>
                                    <input type="text" class="border-0 text-right" name="delivery_fee" id="delivery_fee" readonly>
                                </div>
                                <input id="pac-input" style="width: 80%; margin-top: .4rem" class="controls rounded initial-8"
                                    title="{{ translate('messages.search_your_location_here') }}" type="text"
                                    placeholder="{{ translate('messages.search_here') }}" />
                                <div class="mb-2 h-100" id="map"></div>
                            </div>


                        </div>

                        <div class="btn--container justify-content-end mt-2">
                            <button type="submit" id="submit_new_customer" class="btn btn--primary">{{ translate('Add customer') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>


<div class="modal fade" id="update-delivery-address" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-light border-bottom py-3">
                <h5 class="modal-title flex-grow-1 text-center">{{ translate('Delivery Information') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id='delivery_address_store'>
                    @csrf

                    <div class="d-flex justify-content-stretch" id="delivery_address">
                        <div class="mr-4 w-50">
                            <div class="form-group">
                                <label class="input-label"
                                    for="">{{ translate('messages.contact_person_name') }}<span
                                                class="input-label-secondary text-danger">*</span></label>
                                <input type="text" class="form-control" name="contact_person_name" id="contact_person_name"
                                    placeholder="{{ translate('messages.Ex :') }} Jhone">
                            </div>
                            <div class="form-group">
                                <label class="input-label"
                                    for="">{{ translate('Contact Number') }}<span
                                                class="input-label-secondary text-danger">*</span></label>
                                <input type="tel" class="form-control" name="contact_person_number"id="contact_person_number"
                                     placeholder="{{ translate('messages.Ex :') }} +3264124565">
                            </div>
                            <div class="form-group">
                                <label class="input-label" for="">{{ translate('messages.House') }}<span
                                                class="input-label-secondary text-danger">*</span></label>
                                <input type="text" class="form-control" name="house" id="house" placeholder="{{ translate('messages.Ex :') }} 45/C">
                            </div>
                            <div class="form-group">
                                <label class="input-label" for="">{{ translate('messages.Floor') }}<span
                                                class="input-label-secondary text-danger">*</span></label>
                                <input type="text" class="form-control" name="floor" id="floor"   placeholder="{{ translate('messages.Ex :') }} 1A">
                            </div>

                            <input type="hidden" id="longitude" name="longitude"
                                 readonly >
                            <input type="hidden" id="latitude" name="latitude"
                               readonly>
                            <input type="hidden" id="delivery_customer_id" name="delivery_customer_id"
                                value="" readonly>
                            <div class="form-group">
                                <label class="input-label" for="">{{ translate('messages.address') }}</label>
                                <input name="address" id="address" class="form-control" cols="30" rows="3" readonly placeholder="{{ translate('messages.Ex :') }} address" value="{{ isset($old['address']) ? $old['address'] : '' }}" />
                            </div>
                        </div>

                        <div class="flex-grow-1 overflow-hidden">
                            <input id="pac-input" class="controls rounded initial-8"
                                title="{{ translate('messages.search_your_location_here') }}" type="text"
                                placeholder="{{ translate('messages.search_here') }}" />
                            <div class="mb-2 h-100" id="map"></div>
                        </div>


                    </div>



                    <div class="w-100 mt-3">
                        <button class="btn btn-sm btn--primary" type="button" onclick="deliveryAdressStore()">
                            {{  translate('Update') }} {{ translate('messages.Delivery address') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('script_2')
    <script src="https://maps.googleapis.com/maps/api/js?key={{ \App\Models\BusinessSetting::where('key', 'map_api_key')->first()->value }}&libraries=places&callback=initMap&v=3.49"></script>
    <script src="{{ asset('assets/plugins/intltelinput/js/intlTelInput.js') }}"></script>
    <script>
        $("#order_place").on('keydown', function(e) {
            if (e.keyCode === 13) {
                e.preventDefault();
            }
        })
    </script>
    <script>
        $(document).on('ready', function() {
            @if ($order)
                $('#print-invoice').modal('show');
            @endif

            var whatsappNumberInput = $('#whatsapp_number');
            whatsappNumberInput.intlTelInput({
                initialCountry: "sa",
                separateDialCode: true,
            });
        });

        function set_zone_filter(url, id) {
            var nurl = new URL(url);
            nurl.searchParams.set('zone_id', id);
            location.href = nurl;
        }

        function set_restaurant_filter(url, id) {
            var nurl = new URL(url);
            nurl.searchParams.set('restaurant_id', id);
            location.href = nurl;
        }

        function printDiv(divName) {

            if($('html').attr('dir') === 'rtl') {
                $('html').attr('dir', 'ltr')
                var printContents = document.getElementById(divName).innerHTML;
                var originalContents = document.body.innerHTML;
                document.body.innerHTML = printContents;
                $('.initial-38-1').attr('dir', 'rtl')
                window.print();
                document.body.innerHTML = originalContents;
                $('html').attr('dir', 'rtl')
                location.reload();
            }else{
                var printContents = document.getElementById(divName).innerHTML;
                var originalContents = document.body.innerHTML;
                document.body.innerHTML = printContents;
                window.print();
                document.body.innerHTML = originalContents;
                location.reload();
            }

        }

        function set_category_filter(id) {
            var nurl = new URL('{!! url()->full() !!}');
            nurl.searchParams.set('category_id', id);
            location.href = nurl;
        }
        function getUrlParameter(sParam) {
            var sPageURL = window.location.search.substring(1);
            var sURLVariables = sPageURL.split('&');
            for (var i = 0; i < sURLVariables.length; i++) {
                var sParameterName = sURLVariables[i].split('=');
                if (sParameterName[0] == sParam) {
                    return sParameterName[1];
                }
            }
        }
        function checkZone() {
            var zone = getUrlParameter('zone_id');
            if(zone){
                $('#restaurant_id').prop("disabled", false);
            }
        }

        checkZone();
        function checkRestZone() {
            var zone = getUrlParameter('zone_id');
            var restaurant_id = getUrlParameter('restaurant_id');
            if(zone && restaurant_id){
                $('#category').prop("disabled", false);
                $('#datatableSearch').prop("disabled", false);
            }
        }

        checkRestZone();

        $('#search-form').on('submit', function(e) {
            e.preventDefault();
            var keyword = $('#datatableSearch').val();
            var nurl = new URL('{!! url()->full() !!}');
            nurl.searchParams.set('keyword', keyword);
            location.href = nurl;
        });

        function addon_quantity_input_toggle(e) {
            var cb = $(e.target);
            if (cb.is(":checked")) {
                cb.siblings('.addon-quantity-input').css({
                    'visibility': 'visible'
                });
            } else {
                cb.siblings('.addon-quantity-input').css({
                    'visibility': 'hidden'
                });
            }
        }

        function set_filter(url, id, filter_by) {
            var nurl = new URL(url);
            nurl.searchParams.set(filter_by, id);
            location.href = nurl;
        }

        function quickView(product_id) {
            $.get({
                url: '{{ route('admin.pos.quick-view') }}',
                dataType: 'json',
                data: {
                    product_id: product_id
                },
                beforeSend: function() {
                    $('#loading').show();
                },
                success: function(data) {
                    //console.log("success...")
                    $('#quick-view').modal('show');
                    $('#quick-view-modal').empty().html(data.view);
                },
                complete: function() {
                    $('#loading').hide();
                },
            });
        }

        function quickViewCartItem(product_id, item_key) {
            $.get({
                url: '{{ route('admin.pos.quick-view-cart-item') }}',
                dataType: 'json',
                data: {
                    product_id: product_id,
                    item_key: item_key
                },
                beforeSend: function() {
                    $('#loading').show();
                },
                success: function(data) {
                    console.log("success...")
                    $('#quick-view').modal('show');
                    $('#quick-view-modal').empty().html(data.view);
                },
                complete: function() {
                    $('#loading').hide();
                },
            });
        }

        function checkAddToCartValidity() {
            // var names = {};
            // $('#add-to-cart-form input:radio').each(function() { // find unique names
            //     names[$(this).attr('name')] = true;
            // });

            // var count = 0;
            // $.each(names, function() { // then count them
            //     count++;
            // });

            // if ($('#add-to-cart-form input:radio:checked').length == count || $('#add-to-cart-form input:checkbox:checked').length == count ) {
            //     return true;
            // }
            var numberNotChecked = $('#add-to-cart-form input:checkbox:checked').length;
            var numberNotChecked2 = $('#add-to-cart-form input:radio:checked').length;

            if( numberNotChecked> 0 || numberNotChecked2 > 0){
                return true;
            }
            return false;
        }

        function cartQuantityInitialize() {
            $('.btn-number').click(function(e) {
                e.preventDefault();

                var fieldName = $(this).attr('data-field');
                var type = $(this).attr('data-type');
                var input = $("input[name='" + fieldName + "']");
                var currentVal = parseInt(input.val());

                if (!isNaN(currentVal)) {
                    if (type == 'minus') {

                        if (currentVal > input.attr('min')) {
                            input.val(currentVal - 1).change();
                        }
                        if (parseInt(input.val()) == input.attr('min')) {
                            $(this).attr('disabled', true);
                        }

                    } else if (type == 'plus') {

                        if (currentVal < input.attr('max')) {
                            input.val(currentVal + 1).change();
                        }
                        if (parseInt(input.val()) == input.attr('max')) {
                            $(this).attr('disabled', true);
                        }

                    }
                } else {
                    input.val(0);
                }
            });

            $('.input-number').focusin(function() {
                $(this).data('oldValue', $(this).val());
            });

            $('.input-number').change(function() {
                minValue = parseInt($(this).attr('min'));
                maxValue = parseInt($(this).attr('max'));
                valueCurrent = parseInt($(this).val());

                var name = $(this).attr('name');
                if (valueCurrent >= minValue) {
                    $(".btn-number[data-type='minus'][data-field='" + name + "']").removeAttr('disabled')
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Cart',
                        text: 'Sorry, the minimum value was reached'
                    });
                    $(this).val($(this).data('oldValue'));
                }
                if (valueCurrent <= maxValue) {
                    $(".btn-number[data-type='plus'][data-field='" + name + "']").removeAttr('disabled')
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Cart',
                        text: 'Sorry, stock limit exceeded.'
                    });
                    $(this).val($(this).data('oldValue'));
                }
            });
            $(".input-number").keydown(function(e) {
                // Allow: backspace, delete, tab, escape, enter and .
                if ($.inArray(e.keyCode, [46, 8, 9, 27, 13, 190]) !== -1 ||
                    // Allow: Ctrl+A
                    (e.keyCode == 65 && e.ctrlKey === true) ||
                    // Allow: home, end, left, right
                    (e.keyCode >= 35 && e.keyCode <= 39)) {
                    // let it happen, don't do anything
                    return;
                }
                // Ensure that it is a number and stop the keypress
                if ((e.shiftKey || (e.keyCode < 48 || e.keyCode > 57)) && (e.keyCode < 96 || e.keyCode > 105)) {
                    e.preventDefault();
                }
            });
        }

        function getVariantPrice() {
            if ($('#add-to-cart-form input[name=quantity]').val() > 0 && checkAddToCartValidity()) {
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
                    }
                });
                $.ajax({
                    type: "POST",
                    url: '{{ route('admin.pos.variant_price') }}',
                    data: $('#add-to-cart-form').serializeArray(),
                    success: function(data) {
                        if(data.error == 'quantity_error'){
                            toastr.error(data.message);
                        }
                            else{
                        $('#add-to-cart-form #chosen_price_div').removeClass('d-none');
                        $('#add-to-cart-form #chosen_price_div #chosen_price').html(data.price);
                    }
                    }
                });
            }
        }

        function addToCart(form_id = 'add-to-cart-form') {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
                }
            });
            $.post({
                url: '{{ route('admin.pos.add-to-cart') }}',
                data: $('#' + form_id).serializeArray(),
                beforeSend: function() {
                    $('#loading').show();
                },
                success: function(data) {
                    if (data.data == 1) {
                        Swal.fire({
                            icon: 'info',
                            title: 'Cart',
                            text: "{{ translate('messages.product_already_added_in_cart') }}"
                        });
                        return false;
                    } else if (data.data == 2) {
                        updateCart();
                        Swal.fire({
                            icon: 'info',
                            title: 'Cart',
                            text: "{{ translate('messages.product_has_been_updated_in_cart') }}"
                        });
                        return false;
                    } else if (data.data == 0) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Cart',
                            text: 'Sorry, product out of stock.'
                        });
                        return false;
                    }
                    else if (data.data == 'variation_error') {
                        Swal.fire({
                            icon: 'error',
                            title: 'Cart',
                            text: data.message
                        });
                        return false;
                    }
                    $('.call-when-done').click();
                    toastr.success('{{ translate('messages.product_has_been_added_in_cart') }}', {
                        CloseButton: true,
                        ProgressBar: true
                    });

                    updateCart();
                },
                complete: function() {
                    $('#loading').hide();
                }
            });
        }



        function payableAmount(form_id = 'payable_store_amount') {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
                }
            });
            $.post({
                url: '{{ route('admin.pos.paid') }}',
                data: $('#' + form_id).serializeArray(),
                beforeSend: function() {
                    $('#loading').show();
                },
                success: function(data) {
                    // if (data.data) {
                    //     $('#del-add').empty().html(data.view);
                    // }
                    updateCart();
                    $('.call-when-done').click();
                },
                complete: function() {
                    $('#loading').hide();
                    $('#insertPayableAmount').modal('hide');
                }
            });
        }

        function removeFromCart(key) {
            $.post('{{ route('admin.pos.remove-from-cart') }}', {
                _token: '{{ csrf_token() }}',
                key: key
            }, function(data) {
                if (data.errors) {
                    for (var i = 0; i < data.errors.length; i++) {
                        toastr.error(data.errors[i].message, {
                            CloseButton: true,
                            ProgressBar: true
                        });
                    }
                } else {
                    updateCart();
                    toastr.info('{{ translate('messages.item_has_been_removed_from_cart') }}', {
                        CloseButton: true,
                        ProgressBar: true
                    });
                }

            });
        }

        function emptyCart() {
            $.post('{{ route('admin.pos.emptyCart') }}', {
                _token: '{{ csrf_token() }}'
            }, function(data) {
                $('#del-add').empty();
                updateCart();
                toastr.info('{{ translate('messages.item_has_been_removed_from_cart') }}', {
                    CloseButton: true,
                    ProgressBar: true
                });
            });
        }

        function updateCart() {
            $.post('<?php echo e(route('admin.pos.cart_items')); ?>?restaurant_id={{ request('restaurant_id') }}', {
                _token: '<?php echo e(csrf_token()); ?>'
            }, function(data) {
                $('#cart').empty().html(data);
                initScheduleDelivery();
            });
        }

        $(function() {
            $(document).on('click', 'input[type=number]', function() {
                this.select();
            });
        });


        function updateQuantity(e) {
            var element = $(e.target);
            var minValue = parseInt(element.attr('min'));
            // maxValue = parseInt(element.attr('max'));
            var valueCurrent = parseInt(element.val());

            var key = element.data('key');
            if (valueCurrent >= minValue) {
                $.post('{{ route('admin.pos.updateQuantity') }}', {
                    _token: '{{ csrf_token() }}',
                    key: key,
                    quantity: valueCurrent
                }, function(data) {
                    updateCart();
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Cart',
                    text: 'Sorry, the minimum value was reached'
                });
                element.val(element.data('oldValue'));
            }

            // Allow: backspace, delete, tab, escape, enter and .
            if (e.type == 'keydown') {
                if ($.inArray(e.keyCode, [46, 8, 9, 27, 13, 190]) !== -1 ||
                    // Allow: Ctrl+A
                    (e.keyCode == 65 && e.ctrlKey === true) ||
                    // Allow: home, end, left, right
                    (e.keyCode >= 35 && e.keyCode <= 39)) {
                    // let it happen, don't do anything
                    return;
                }
                // Ensure that it is a number and stop the keypress
                if ((e.shiftKey || (e.keyCode < 48 || e.keyCode > 57)) && (e.keyCode < 96 || e.keyCode > 105)) {
                    e.preventDefault();
                }
            }

        };

        // INITIALIZATION OF SELECT2
        // =======================================================
        $('.js-select2-custom').each(function() {
            var select2 = $.HSCore.components.HSSelect2.init($(this));
        });

        $('#customer').select2({
            @if($restaurant_data)
            ajax: {
                url: '{{ route('admin.pos.customers') }}',
                data: function(params) {
                    return {
                        q: params.term, // search term
                        page: params.page,
                        restaurant: {{ $restaurant_data->id }},
                        zone: {{ $restaurant_data->zone_id }}
                    };
                },
                processResults: function(data) {
                    return {
                        results: data
                    };
                },
                __port: function(params, success, failure) {
                    var $request = $.ajax(params);
                    $request.then(success);
                    $request.fail(failure);
                    return $request;
                }
            }
            @endif
        });

        let selectedCustomer = null;
        let whatsapp_set = false;
        let addressSet = false;
        let marker;
        let map;
        let infoWindow;
        let deliveryCharge;
        let distance;
        const latInput = $('#latitude');
        const lngInput = $('#longitude');
        const houseInput = $('#house');
        const floorInput = $('#floor');
        const addressInput = $('#address');
        const person_name = $('#contact_person_name');
        const person_number = $('#contact_person_number');
        const deliveryCustomerId = $('#delivery_customer_id');


        @if ($restaurant_data)
        $('#customer_store').submit(async function(e) {
            e.preventDefault();
            $('#loading').show();

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            });
            $.post({
                url: '{{ route('admin.pos.customer-store')  }}',
                data: [
                    ...$('#customer_store').serializeArray(),
                    {
                        name: 'delivery_fee', value: $('#delivery_fee').val()
                    },
                    {
                        name: 'distance', value: $('#distance').val()
                    }
                ],
                success: function(data) {
                    // Reset Customer Information

                    toastr.success(`Customer Added successfully.`, {
                            CloseButton: true,
                            ProgressBar: true
                        });
                    $("#customer_store input:not([type=hidden])").val('');
                    $('.call-when-done').click();
                },
                error: function({ responseJSON: data }) {
                    if (data.errors) {
                        for (var i = 0; i < data.errors.length; i++) {
                            if (['distance', 'delivery_fee'].includes(data.errors[i].code))
                                continue;
                            toastr.error(data.errors[i].message, {
                                CloseButton: true,
                                ProgressBar: true
                            });
                        }
                    } else {
                        toastr.error(`Something went wrong.`, {
                                CloseButton: true,
                                ProgressBar: true
                            });
                    }
                },
                complete: function() {
                    $('#loading').hide();
                    $('#add-customer').modal('hide');
                }
            });
        })
        @endif


        function calculateDelivery(coordinates) {
            @if($restaurant_data)
                return new Promise((res, rej) => {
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
                                const origin1 = { lat: {{$restaurant_data['latitude']}}, lng: {{$restaurant_data['longitude']}} };
                                const origin2 = "{{$restaurant_data->address}}";
                                const destinationA = address;
                                const destinationB = { lat: parseFloat(coordinates['lat']), lng: parseFloat(coordinates['lng']) };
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
                                    var distanceMile = distancMeter/1000;
                                    distance = Math.round((distanceMile + Number.EPSILON) * 100) / 100;
                                    const delivery_charge = 15 + Math.max(((distanceMile - 7) * 1), 0);
                                    const addressData = {
                                        ...serializeAddressComponents(results[0].address_components),
                                        ...coordinates,
                                        latlng,
                                        formatted_address: results[0].formatted_address,
                                    };
                                     fillAddressData(addressData);
                                    document.getElementById('distance').value = distance;
                                    document.getElementById('delivery_fee').value = delivery_charge;

                                    return res(true);
                                }).catch(er => console.log(er));

                            }
                        }
                    });
                })
            @endif
        }

        function serializeAddressComponents(components=[]) {
            return components.reduce((result, current) => {
                    current.types.forEach(type => result[type] = current.long_name);
                    return result;
                }, {});
        }

        function setWhatsapp() {
            $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                });
                $.post({
                    url: '{{ route('admin.pos.set-whatsapp') }}',
                    data: JSON.stringify({ customer_id: selectedCustomer, whatsapp_number: $('#whatsapp_number').val() }),
                    contentType: 'application/json',
                    beforeSend: function() {
                        $('#loading').show();
                    },
                    success: async function(data) {
                        if (data.errors) {
                            for (var i = 0; i < data.errors.length; i++) {
                                toastr.error(data.errors[i].message, {
                                    CloseButton: true,
                                    ProgressBar: true
                                });
                            }
                        } else {
                            toastr.success(`Whatsapp updated successfully.`, {
                                    CloseButton: true,
                                    ProgressBar: true
                                });
                            $('#delivery_address').css('display', 'none');
                             $('#whatsapp_number').val('');
                             whatsapp_set  = true;
                        }
                        $('.call-when-done').click();
                    },
                    complete: function() {
                        $('#set-user-whatsapp').modal('hide');
                        $('#loading').hide();

                    }
                });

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

        function fillAddressData(addressData) {
            const { route,
                    subpremise,
                    premise,room,
                    floor,
                    lat,
                    lng,
                    formatted_address,
                    street_number,
                    latlng} = addressData;

            const latInput = document.querySelector('#latitude');
            const lngInput = document.querySelector('#longitude');
            const houseInput = document.querySelector('#house');
            const floorInput = document.querySelector('#floor');
            const addressInput = document.querySelector('#address');

            const house =subpremise || premise || '';
            const floorValue = room || floor || '';

            highlightLocation(latlng, house, floorValue, formatted_address);

            latInput.value = lat;
            lngInput.value = lng;
            houseInput.value = house;
            floorInput.value = floorValue;
            addressInput.value = formatted_address;
        }

        function initMap() {
            map = new google.maps.Map(document.getElementById('map'), {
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
                    calculateDelivery(location);
            });




            marker = new google.maps.Marker({ map });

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
                            google.maps.event.addListener(m, 'click', e => calculateDelivery(e.latLng.toJSON()));
                        });
                    },
                });
            @endif
        }


        window.addEventListener('load', initMap);
        $('#delivery_address').click(function() {
            if (addressSet || whatsapp_set){
                $('#delivery_customer_id').val(selectedCustomer);
                $('#update-delivery-address').modal();
            }
            else
                $('#set-user-whatsapp').modal();
        });

        $("#customer").change(function() {
            const customer_id = $(this).val();
            selectedCustomer = customer_id;
            whatsapp_set  = false;
            addressSet = false;

            // get address view,
            // conditionally show button, if not address set, allow popup show which set whats app number field. pick that in place order
            if (customer_id) {
                $('#customer_id').val(customer_id);

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                });
                $.get({
                    url: '{{ route('admin.pos.get-delivery-address') }}',
                    data: { customer_id },
                    beforeSend: function() {
                        $('#loading').show();
                    },
                    success: async function(data) {
                        if (data.errors) {
                            for (var i = 0; i < data.errors.length; i++) {
                                toastr.error(data.errors[i].message, {
                                    CloseButton: true,
                                    ProgressBar: true
                                });
                            }
                            $('#loading').hide();
                        } else {
                            const address = data.data;
                            whatsapp_set = data.whatsapp_set;

                            $('#del-add').empty().html(data.view);
                            @if($restaurant_data)
                                updateCart();
                            @endif
                            $('#delivery_address').css('display', 'block');

                            if (address) {
                                addressSet = await calculateDelivery({ lat: address.latitude, lng: address.longitude });
                                if (!addressSet)
                                    $('#del-add').empty();
                                else {
                                    latInput.val(address?.latitude !== null ? address.latitude : '');
                                    lngInput.val(address?.longitude !== null ? address.longitude : '');
                                    houseInput.val(address?.house);
                                    addressInput.val(address?.address);
                                    floorInput.val(address?.floor);
                                    person_name.val(address?.contact_person_name);
                                    person_number.val(address?.contact_person_number);
                                    deliveryCustomerId.val(selectedCustomer);
                                }
                            }

                            // $('#delivery_address').css('display', (addressSet || whatsapp_set) ? 'initial' : 'none');

                            $('[name="type"]').change(function() {
                                if (!selectedCustomer)
                                    $('#delivery_address').css('display', 'none');
                            });

                            $('#loading').hide();
                        }
                        $('.call-when-done').click();
                    }
                });
            } else {
                latInput.val('');
                lngInput.val('');
                houseInput.val('');
                floorInput.val('');
                addressInput.val('');
                deliveryCustomerId.val('');
            }
        });



        $('#delivery_address').on('click', function() {
            // initMap();
        });

        function initScheduleDelivery() {
            const scheduleTimeInput = $('#schedule_time');

        flatpickr(scheduleTimeInput, {
            enableTime: true,
            minDate: "today",
            onChange: function (selectedDates, dateStr, instance) {
                const selectedDate = new Date(dateStr).toISOString();
                $('#scheduled_utc_time').val(selectedDate);
            }
        });

        $('#scheduled').on('change', function() {
            $('#schedule_time_wrapper').toggle();
        });

        }

        initScheduleDelivery();


        // window.onload = initMap;
    </script>

@endpush

