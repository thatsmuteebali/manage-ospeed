@extends('layouts.vendor.app')

@section('title', translate('messages.pos'))

@push('css_or_js')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <style>
        .select2-selection {
            border-radius: 50px !important;
            border-color: var(--primary) !important;
        }

        .payment-option {
            width: 30%;
            max-width: 150px;
            transition: .2s ease-out transform;
            transform-origin: bottom;
            height: 90px;
            object-fit: cover;
        }

        .payment-option-icon {
            width: 100%;
        }

        .payment-option.active {
            transform: scale(1.2);
        }

        #amount,
        #fixed_delivery_fee {
            border: 1px solid var(--accent);
            padding: .2rem .4rem;
            background: transparent;
            border-radius: 50px;
        }

        .invoice-input {
            background: transparent;
            border: 0;
            color: var(--accent);
            text-align: end;
        }
    </style>
@endpush

@section('content')
    <div class="content container-fluid">
        @php($restaurant_data = \App\CentralLogics\Helpers::get_restaurant_data())
        <div>
            <form action="{{ route('vendor.pos.order') }}" method="POST">
                @csrf
                <div class="container animate__animated" id="customer-select-container">

                    {{-- Choose Customer --}}
                    <section class="mt-5">
                        <div class="d-flex flex-column align-items-center">
                            <div class="w-50 d-flex mb-4">
                                <select name="customer_id" id="customer" class="customer-select"
                                    data-placeholder="Select Client">
                                </select>
                            </div>
                            <a href="{{ route('vendor.customers.create') }}"
                                class="btn btn-secondary btn-lg px-7 py-4">{{ translate('New Client') }}</a>
                        </div>
                    </section>


                    {{-- Company progress --}}
                    <section class="mt-10">
                        <h3>{{ translate('Result Company Progress') }}</h3>
                        <div class="d-flex justify-content-center mt-4">
                            <div class="d-flex mr-10">
                                <img src="{{ asset('assets/admin/img/icons-13.webp') }}" alt="">
                                <div class="ml-3">
                                    <dt class="">{{ translate('Total Orders') }}</dt>
                                    <dd class="text-center">
                                        <span class="lead text-dark">{{ $total_orders }}</span> </br />
                                        <small class="text-muted d-block"
                                            style="margin-top: -4px;">{{ translate('Orders') }}</small>
                                    </dd>
                                </div>
                            </div>

                            <div class="d-flex mr-10">
                                <img src="{{ asset('assets/admin/img/icons-14.webp') }}" alt="">
                                <div class="ml-3">
                                    <dt class="">{{ translate('Out Going') }}</dt>
                                    <dd class="text-center">
                                        <span class="lead text-dark">{{ $outgoing_orders }}</span> </br />
                                        <small class="text-muted d-block"
                                            style="margin-top: -4px;">{{ translate('Orders') }}</small>
                                    </dd>
                                </div>
                            </div>

                            <div class="d-flex mr-10">
                                <img src="{{ asset('assets/admin/img/icons-15.webp') }}" alt="">
                                <div class="ml-3">
                                    <dt class="">{{ translate('Delivered') }}</dt>
                                    <dd class="text-center">
                                        <span class="lead text-dark">{{ $delivered_orders }}</span> </br />
                                        <small class="text-muted d-block"
                                            style="margin-top: -4px;">{{ translate('Orders') }}</small>
                                    </dd>
                                </div>
                            </div>
                        </div>
                    </section>

                </div>

                <div class="container animate__animated d-none" id="pos-container">
                    <div class="d-flex justify-content-between align-items-center">
                        <button class="btn btn-danger" id="cancel_invoice"
                            type="button">{{ translate('Cancel') }}</button>
                        <div>
                            <div class="d-flex justify-content-between" style="width: 350px">
                                <h5>{{ translate('Schedule Order') }}</h5>
                                <div class="custom-control custom-switch">
                                    <input type="checkbox" class="custom-control-input" id="scheduled" name="scheduled">
                                    <label class="custom-control-label" for="scheduled"></label>
                                </div>
                            </div>

                            <div style="display: none" id="schedule_time_wrapper">
                                <div class="form-group">
                                    <input type="datetime" class="form-control" id="schedule_time" name="schedule_time">
                                    <input type="hidden" name="scheduled_utc_time" id="scheduled_utc_time">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row justify-content-between mt-10">
                        <div class="col-md-5" id= "order_info_wrapper">
                            <fieldset class="checkbox-group">
                                <div class="checkbox">
                                    <label class="checkbox-wrapper">
                                        <input type="checkbox" class="checkbox-input" name="reask_location"
                                            id="reask_location" />
                                        <span class="checkbox-tile">
                                            <span class="checkbox-icon">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50"
                                                    aria-label="WhatsApp" role="img" viewBox="0 0 512 512"
                                                    fill="#000000">
                                                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                                        stroke-linejoin="round"></g>
                                                    <g id="SVGRepo_iconCarrier">
                                                        <rect width="512" height="512" rx="15%" fill="#25d366">
                                                        </rect>
                                                        <path fill="#25d366" stroke="#ffffff" stroke-width="26"
                                                            d="M123 393l14-65a138 138 0 1150 47z"></path>
                                                        <path fill="#ffffff"
                                                            d="M308 273c-3-2-6-3-9 1l-12 16c-3 2-5 3-9 1-15-8-36-17-54-47-1-4 1-6 3-8l9-14c2-2 1-4 0-6l-12-29c-3-8-6-7-9-7h-8c-2 0-6 1-10 5-22 22-13 53 3 73 3 4 23 40 66 59 32 14 39 12 48 10 11-1 22-10 27-19 1-3 6-16 2-18">
                                                        </path>
                                                    </g>
                                                </svg>
                                            </span>
                                            <span
                                                class="checkbox-label">{{ translate('Customer Location Required from WhatsApp') }}</span>
                                        </span>
                                    </label>
                                </div>
                            </fieldset>
                            <div id="customer-address"></div>
                            <div class="d-flex justify-content-between align-items-baseline mt-2">
                                <label class="payment-option active">
                                    <input type="radio" name="payment_method" value="cash_on_delivery" hidden checked>
                                    <img src="{{ asset('assets/admin/img/200x200/cash_on_delivery_icon.png') }}"
                                        alt="image" class="payment-option-icon" />
                                </label>

                                <label class="payment-option">
                                    <input type="radio" name="payment_method" value="pos" hidden>
                                    <img src="{{ asset('assets/admin/img/200x200/pos_icon.png') }}" alt="image"
                                        class="payment-option-icon" />
                                </label>

                                <label class="payment-option">
                                    <input type="radio" name="payment_method" value="credit_card" hidden>
                                    <img src="{{ asset('assets/admin/img/200x200/online_payment_icon.png') }}"
                                        alt="image" class="payment-option-icon" />
                                </label>

                                <label class="payment-option">
                                    <input type="radio" name="payment_method" value="paid" hidden>
                                    <img src="{{ asset('assets/admin/img/200x200/paid_icon.webp') }}" alt="image"
                                        class="payment-option-icon" />
                                </label>
                            </div>
                        </div>
                        <div class="col-md-5 bg-dark-grey position-relative rounded px-0 py-3 invoice"
                            id="invoice-wrapper">
                            <h3 class="container">{{ translate('Invoice') }}</h3>
                            <img class="position-absolute right-0 top-0" style="z-index: 10; transform: translateY(-70px)"
                                src="{{ asset('assets/admin/img/200x200/img4.webp') }}" />
                            <div class="container mt-7">
                                <div class="d-flex justify-content-between align-items-center">
                                    <dt>{{ translate('Amount') }}</dt>
                                    <input type="text" placeholder="Enter Amount" id="amount" name="amount">
                                </div>

                                <input type="checkbox" class="d-none" name="is_delivery_fee_fixed"
                                    id="is_delivery_fee_fixed">
                                <div id="delivery_vat_wrapper">
                                    <ul class="nav nav-tabs" id="delivery_tabs" role="tablist">
                                        <li class="nav-item">
                                            <a class="nav-link active" id="default_delivery-tab" data-toggle="tab"
                                                href="#default_delivery" role="tab"
                                                aria-controls="default_delivery-tab"
                                                aria-selected="true">{{ _('Speed Delivery') }}</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" id="fixed_delivery-tab" data-toggle="tab"
                                                href="#fixed_delivery" role="tab" aria-controls="fixed_delivery-tab"
                                                aria-selected="false">{{ _('Fixed Delivery') }}</a>
                                        </li>
                                    </ul>
                                    <div class="tab-content">
                                        <div class="tab-pane fade show active" id="default_delivery" role="tabpanel"
                                            aria-labelledby="default_delivery">
                                            <div class="d-flex justify-content-between mt-3">
                                                <dt>{{ translate('Delivery Charge') }}</dt>

                                                <input class="invoice-input" id="delivery_fee" name="delivery_fee"
                                                    readonly />
                                            </div>

                                            <div class="d-flex justify-content-between mt-3">
                                                <dt>{{ translate('Vat (15%)') }}</dt>

                                                <input class="invoice-input" id="tax" name="tax" readonly />
                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="fixed_delivery" role="tabpanel"
                                            aria-labelledby="fixed_delivery">
                                            <div class="d-flex justify-content-between align-items-center mt-3">
                                                <dt>{{ translate('Delivery Fee') }}</dt>
                                                <input type="text" placeholder="Enter Delivery Fee"
                                                    id="fixed_delivery_fee" name="fixed_delivery_fee">
                                            </div>
                                        </div>

                                    </div>

                                </div>

                            </div>
                            <hr />

                            <div class="d-flex justify-content-between container mt-5">
                                <dt>{{ translate('Total') }}</dt>
                                <input class="invoice-input" id="total" name="total" readonly />
                            </div>
                        </div>
                        <div class="clear-fix">
                        </div>
                        <div class="col-md-5" id="request_driver_container">
                            <button id="request_driver_btn"
                                class="btn btn-secondary btn-lg w-100 mt-5">{{ translate('Request Driver') }}</button>
                        </div>
                    </div>

                </div>

            </form>

        </div>

    </div>


    @php($order = \App\Models\Order::find(session()->get('order_id')))

    @if (session()->has('order_id'))
    @php(session()->forget('order_id'))
@endif


    @if ($order)
        <div class="modal fade" id="print-invoice" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">{{ translate('messages.print') }} {{ translate('messages.bill') }}
                        </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body row ff-emoji">
                        <div class="col-md-12">
                            <center>
                                <input type="button" class="btn btn-secondary non-printable"
                                    onclick="printDiv('printableArea')"
                                    value="{{ translate('messages.Proceed, If thermal printer is ready.') }}" />
                                <a href="{{ url()->previous() }}"
                                    class="btn btn-danger non-printable">{{ translate('messages.back') }}</a>
                            </center>
                            <hr class="non-printable">
                        </div>
                        <div class="col-12" id="printableArea">
                            @include('vendor-views.pos.order.invoice')
                        </div>

                    </div>
                </div>
            </div>
        </div>
    @endif


@endsection

@push('script_2')
    <script>
        const customerSelect = $('#customer');
        const amountInput = $('#amount');
        const deliveryFeeInput = $('#delivery_fee');
        const fixedDeliveryFeeInput = $('#fixed_delivery_fee');
        const taxInput = $('#tax');
        const totalInput = $('#total');
        let isDeliveryFeeFixed = false;

        function calculateTotal() {
            const amount = parseFloat(amountInput.val()) || 0;
            const tax = parseFloat(taxInput.val()) || 0;
            const deliveryFee = parseFloat(deliveryFeeInput.val()) || 0;
            const fixedDeliveryFee = parseFloat(fixedDeliveryFeeInput.val()) || 0;
            let total;

            if (isDeliveryFeeFixed)
                total = !isNaN(amount) ? parseFloat(fixedDeliveryFee + amount).toFixed(2) : 0;
            else
                total = !isNaN(amount) ? parseFloat(deliveryFee + amount + tax).toFixed(2) : 0;

            totalInput.val(total);
        }

        $('form').on('submit', function() {
            $('#request_driver_btn').prop('disabled', true);
        });

        $('#delivery_tabs .nav-link').on('click', function() {
            isDeliveryFeeFixed = $(this).attr('href') == '#fixed_delivery';
            $('#is_delivery_fee_fixed').prop('checked', isDeliveryFeeFixed);
            calculateTotal();
        });

        fixedDeliveryFeeInput.on('change keyup', calculateTotal);
        amountInput.on('change keyup', calculateTotal);

        function resetInvoiceAndCustomer(resetCustomer = true) {
            resetCustomer && customerSelect.val(null).trigger('change');
            amountInput.val(0);
            deliveryFeeInput.val(0);
            totalInput.val(0);
            taxInput.val(0);
        }

        function handleCustomerSelect() {
            const customer_id = $(this).val();
            resetInvoiceAndCustomer(false)

            if (!customer_id) return resetInvoiceAndCustomer();

            // Not Walkin customer
            if (customer_id != -1) {
                $.get({
                    url: '{{ route('vendor.pos.get-delivery-address') }}',
                    data: {
                        customer_id
                    },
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
                            const {
                                view,
                                address
                            } = data;

                            deliveryFee = parseFloat(address?.delivery_fee || 0);
                            deliveryFeeInput.val(deliveryFee);

                            const tax = parseFloat(deliveryFee * 0.15).toFixed(2);
                            taxInput.val(tax);

                            calculateTotal();

                            $('#customer-address').html(view);
                            $('#loading').hide();
                        }
                    }
                });
            }

            $('#order_info_wrapper').css('display', customer_id == -1 ? 'none' : 'block');
            [$('#request_driver_container'), $('#invoice-wrapper')].map(e => {
                customer_id == -1 ?
                    e.removeClass('col-md-5').addClass('col-md-12') :
                    e.removeClass('col-md-12').addClass('col-md-5');
            });

            $('#delivery_vat_wrapper').css('display', customer_id == -1 ? 'none' : 'block');

            $('#customer-select-container').removeClass('animate__bounceIn').addClass('animate__bounceOut');
            setTimeout(() => {
                $('#customer-select-container').addClass('d-none');
                $('#pos-container').removeClass('animate__bounceOut').removeClass('d-none').addClass(
                    'animate__bounceIn');
            }, 1000);
        }

        $('.payment-option').on('click', function() {
            $('.payment-option.active').removeClass('active');
            $(this).addClass('active');
        });

        $('#cancel_invoice').on('click', function() {

            $('#pos-container').removeClass('animate__bounceIn').addClass('animate__bounceOut');
            setTimeout(() => {
                $('#pos-container').addClass('d-none');
                $('#customer-select-container').removeClass('animate__bounceOut').removeClass('d-none')
                    .addClass('animate__bounceIn');
            }, 1000);


            resetInvoiceAndCustomer();
        });

        customerSelect.select2({
            @if ($restaurant_data)
                ajax: {
                    url: '{{ route('vendor.pos.customers') }}',
                    data: function(params) {
                        return {
                            q: params.term, // search term
                            page: params.page,
                            restaurant_id: {{ $restaurant_data->id }},
                            zone_id: {{ $restaurant_data->zone_id }}
                        };
                    },
                    processResults: function(data) {
                        return {
                            results: data
                        };
                    }
                }
            @endif
        });

        customerSelect.change(handleCustomerSelect);

        @if ($order)
            $('#print-invoice').modal('show');
        @endif


        const scheduleTimeInput = $('#schedule_time');

        flatpickr(scheduleTimeInput, {
            enableTime: true,
            minDate: "today",
            onChange: function(selectedDates, dateStr, instance) {
                const selectedDate = new Date(dateStr).toISOString();
                $('#scheduled_utc_time').val(selectedDate);
            }
        });

        $('#scheduled').on('change', function() {
            $('#schedule_time_wrapper').toggle();
        });
    </script>
@endpush
