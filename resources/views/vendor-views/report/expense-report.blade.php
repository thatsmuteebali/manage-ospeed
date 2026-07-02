@extends('layouts.vendor.app')

@section('title', translate('messages.expense_report'))

@push('css_or_js')
@endpush

@section('content')
    <div class="content container-fluid">
        <!-- Page Header -->
        <div class="page-header">
            <h1 class="page-header-title">
                <span class="page-header-icon">
                    {{-- <img src="{{ asset('assets/admin/img/report.png') }}" class="w--22" alt=""> --}}
                </span>
                <span>
                    {{ translate('messages.expense_report') }}
                </span>
            </h1>
            <div class="__page-header-txt mt-3">
                {{ translate('messages.vendor_expense_report_discription') }}
            </div>

        </div>
        <!-- End Page Header -->

        <div class="card mb-20">
            <div class="card-body">
                <h4 class="">{{ translate('Search Data') }}</h4>
                <form method="get">
                    <div class="row g-3">
                        <div class="col-sm-6 col-md-3">
                            <select class="form-control" name="filter"
                                onchange="set_time_filter('{{ url()->full() }}',this.value)">
                                <option value="all_time" {{ isset($filter) && $filter == 'all_time' ? 'selected' : '' }}>
                                    {{ translate('messages.All Time') }}</option>
                                <option value="this_year" {{ isset($filter) && $filter == 'this_year' ? 'selected' : '' }}>
                                    {{ translate('messages.This Year') }}</option>
                                <option value="previous_year"
                                    {{ isset($filter) && $filter == 'previous_year' ? 'selected' : '' }}>
                                    {{ translate('messages.Previous Year') }}</option>
                                <option value="this_month"
                                    {{ isset($filter) && $filter == 'this_month' ? 'selected' : '' }}>
                                    {{ translate('messages.This Month') }}</option>
                                <option value="this_week" {{ isset($filter) && $filter == 'this_week' ? 'selected' : '' }}>
                                    {{ translate('messages.This Week') }}</option>
                                <option value="custom" {{ isset($filter) && $filter == 'custom' ? 'selected' : '' }}>
                                    {{ translate('messages.Custom') }}</option>
                            </select>
                        </div>
                        @if (isset($filter) && $filter == 'custom')
                            <div class="col-sm-6 col-md-3">
                                <input type="date" name="from" id="from_date" class="form-control"
                                    placeholder="{{ translate('Start Date') }}"
                                    value={{ $from ? $from  : '' }} required>
                            </div>
                            <div class="col-sm-6 col-md-3">
                                <input type="date" name="to" id="to_date" class="form-control"
                                    placeholder="{{ translate('End Date') }}"
                                    value={{ $to ? $to  : '' }}  required>
                            </div>
                        @endif
                        <div class="col-sm-6 col-md-3 ml-auto">
                            <button type="submit"
                                class="btn btn-primary btn-block h--45px">{{ translate('Filter') }}</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <!-- End Stats -->
        <!-- Card -->
        <div class="card mt-3">
            <!-- Header -->
            <div class="card-header border-0 py-2">
                <div class="search--button-wrapper">
                    <h3 class="card-title">
                        {{ translate('messages.expense') }} {{ translate('messages.lists') }} <span
                            class="badge badge-soft-secondary" id="countItems">{{ $orders->count() }}</span>
                    </h3>
                    <form  class="search-form">
                        <!-- Search -->
                        <div class="input--group input-group input-group-merge input-group-flush">
                            <input name="search" value="{{ request()->search ?? null }}"   type="search" class="form-control" placeholder="{{ translate('Search by Order ID') }}">
                            <button type="submit" class="btn btn--secondary"><i class="tio-search"></i></button>
                        </div>
                        <!-- End Search -->
                    </form>
                    <!-- Static Export Button -->
                    <div class="hs-unfold ml-3">
                        <a class="js-hs-unfold-invoker btn btn-sm btn-white dropdown-toggle btn export-btn font--sm"
                            href="javascript:;"
                            data-hs-unfold-options="{
                                &quot;target&quot;: &quot;#usersExportDropdown&quot;,
                                &quot;type&quot;: &quot;css-animation&quot;
                            }"
                            data-hs-unfold-target="#usersExportDropdown" data-hs-unfold-invoker="">
                            <i class="tio-download-to mr-1"></i> {{ translate('export') }}
                        </a>

                        <div id="usersExportDropdown"
                            class="hs-unfold-content dropdown-unfold dropdown-menu dropdown-menu-sm-right hs-unfold-content-initialized hs-unfold-css-animation animated hs-unfold-reverse-y hs-unfold-hidden">

                            <span class="dropdown-header">{{ translate('download_options') }}</span>
                            <a id="export-excel" class="dropdown-item" href="{{route('vendor.report.expense-export', ['type'=>'excel',request()->getQueryString()])}}">
                                <img class="avatar avatar-xss avatar-4by3 mr-2"
                                    src="{{ asset('assets/admin') }}/svg/components/excel.svg"
                                    alt="Image Description">
                                {{ translate('messages.excel') }}
                            </a>
                            <a id="export-csv" class="dropdown-item" href="{{route('vendor.report.expense-export', ['type'=>'csv',request()->getQueryString()])}}">
                                <img class="avatar avatar-xss avatar-4by3 mr-2"
                                    src="{{ asset('assets/admin') }}/svg/components/placeholder-csv-format.svg"
                                    alt="Image Description">
                                .{{ translate('messages.csv') }}
                            </a>
                        </div>
                    </div>
                    <!-- Static Export Button -->
                </div>
            </div>
            <!-- End Header -->

            <!-- Body -->
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-borderless middle-align __txt-14px">
                        <thead class="thead-light white--space-false">
                            <tr>
                                <th class="text-center" >{{translate('messages.order_id')}}</th>
                                <th class="text-center" >{{ translate('Payment_type') }}</th>
                                <th class="text-center" >{{ translate('Fixed Delivery') }}</th>
                                <th class="text-center" >{{ translate('Delivery fees with (VAT)') }}</th>
                                <th class="text-center" >{{ translate('Food Price') }}</th>
                                <th class="text-center" >{{ translate('Total Amount') }}</th>
                                <th class="text-center" >{{ translate('Customer Phone') }}</th>
                                <th class="border-0 text-right pr-xl-5">
                                    <div class="pr-xl-5">
                                        {{translate('Date & Time')}}
                                    </div>
                                </th>
                            </tr>
                        </thead>
                        <tbody id="set-rows">

                            @foreach ($orders as $order)
                            @php
                                $deliveryWithVat = $order->delivery_charge + $order->total_tax_amount;
                                $deliveryWithVatFormatted = $currency_symbol_position == 'right' ? $deliveryWithVat . ' ' . $currency_symbol : $currency_symbol . ' ' . $deliveryWithVat;

                                $deliveryFeeFixedFormatted = $order->fixed_delivery_fee !== null  ? ($currency_symbol_position == 'right' ? $order->fixed_delivery_fee . ' ' . $currency_symbol : $currency_symbol . ' ' . $order->fixed_delivery_fee) : 'N/A';

                                $foodPrice = $order->order_sub_total;
                                $foodPriceFormatted = $currency_symbol_position == 'right' ? $foodPrice . ' ' . $currency_symbol : $currency_symbol . ' ' . $foodPrice;

                                $totalAmount = $order->order_amount;
                                $totalAmountFormatted = $currency_symbol_position == 'right' ? $totalAmount . ' ' . $currency_symbol : $currency_symbol . ' ' . $totalAmount;
                            @endphp
                            <tr>
                                <td class="text-center" >
                                    <a href="{{route('vendor.order.details',['id'=>$order->id])}}">{{$order->id}}</a>
                                </td>
                                <td class="text-center" >
                                    {{Str::title(translate("messages.{$order->payment_method}"))}}
                                </td>
                                <td class="text-right pr-xl-5">
                                    <div class="pr-xl-5">
                                        {{ $deliveryFeeFixedFormatted }}
                                    </div>
                                </td>
                                <td class="text-right pr-xl-5">
                                    <div class="pr-xl-5">
                                        {{$deliveryWithVatFormatted}}
                                    </div>
                                </td>
                                <td class="text-right pr-xl-5">
                                    <div class="pr-xl-5">
                                        {{ $foodPriceFormatted }}
                                    </div>
                                </td>
                                <td class="text-right pr-xl-5">
                                    <div class="pr-xl-5">
                                        {{$totalAmountFormatted}}
                                    </div>
                                </td>
                                <td class="text-center">
                                    @if($order->user_id == null)
                                        <label class="badge badge-secondary">{{translate('messages.walk_in_customer')}}</label>
                                    @else
                                        @if (isset($order->customer))
                                            {{ $order->customer->phone }}
                                        @else
                                        <label class="badge badge-danger">{{translate('messages.invalid')}} {{translate('messages.customer')}} {{translate('messages.data')}}</label>
                                        @endif
                                    @endif
                                </td>
                                <td class="text-center">
                                    {{\Carbon\Carbon::parse($order->created_at)->format('Y-m-d '.config('timeformat'))}}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <!-- End Table -->


                @if ($orders->count() !== 0)
                    <hr>
                    <div class="page-area">
                        {{-- {!! $orders->links() !!} --}}
                    </div>
                @endif
                @if ($orders->count() === 0)
                    <div class="empty--data">
                        <img src="{{ asset('/assets/admin/svg/illustrations/sorry.svg') }}" alt="public">
                        <h5>
                            {{ translate('no_data_found') }}
                        </h5>
                    </div>
                @endif
            </div>            <!-- End Body -->
        </div>
        <!-- End Card -->
    </div>
@endsection

@push('script')
@endpush

@push('script_2')
    <script>
        $('#from_date,#to_date').change(function() {
            let fr = $('#from_date').val();
            let to = $('#to_date').val();
            if (fr != '' && to != '') {
                if (fr > to) {
                    $('#from_date').val('');
                    $('#to_date').val('');
                    toastr.error('Invalid date range!', Error, {
                        CloseButton: true,
                        ProgressBar: true
                    });
                }
            }

        })

    </script>
@endpush

