@php
    $max_processing_time = explode('-', $order['restaurant']['delivery_time'])[0];
@endphp
@extends('layouts.vendor.app')

@section('title', translate('messages.Order Details'))
<style>
    .select2-container--open {
        z-index: 99999999999999;
    }
</style>
@section('content')
    <?php $campaign_order = isset($order->details[0]->campaign) ? true : false;
    $reasons = \App\Models\OrderCancelReason::where('status', 1)
        ->where('user_type', 'restaurant')
        ->get();
    $subscription = isset($order->subscription_id) ? true : false;
    $tax_included = 0;
    ?>
    <div class="content container-fluid item-box-page">

        <div class="page-header d-print-none">

            <h1 class="page-header-title text-capitalize">
                <div class="card-header-icon d-inline-flex mr-2 img">
                    <img src="{{ asset('assets/admin/img/orders.png') }}" alt="public">
                </div>
                <span>
                    {{ translate('messages.Order Details') }}
                </span>
                <div class="d-flex ml-auto">
                    <a class="btn btn-icon btn-sm btn-soft-primary rounded-circle mr-1"
                        href="{{ route('vendor.order.details', [$order['id'] - 1]) }}" data-toggle="tooltip"
                        data-placement="top" title="{{ translate('Previous order') }}">
                        <i class="tio-chevron-left m-0"></i>
                    </a>
                    <a class="btn btn-icon btn-sm btn-soft-primary rounded-circle"
                        href="{{ route('vendor.order.details', [$order['id'] + 1]) }}" data-toggle="tooltip"
                        data-placement="top" title="{{ translate('Next order') }}">
                        <i class="tio-chevron-right m-0"></i>
                    </a>
                </div>
            </h1>
        </div>


        <div class="row g-1" id="printableArea">
            <div class="col-lg-8 order-print-area-left">
                <!-- Card -->
                <div class="card mb-3 mb-lg-5">
                    <!-- Header -->
                    <div class="card-header border-0 align-items-start flex-wrap">
                        <div class="order-invoice-left">
                            <h1 class="page-header-title mt-2">
                                <span class="font--max-sm">{{ translate('messages.order') }} {{ translate('id') }}
                                    {{ translate('#') }}{{ $order['id'] }}</span>
                                <!-- Static -->
                                {{-- <span class="badge badge-soft-primary px-2 ml-2">{{translate('pos')}}</span> --}}
                                @if ($order->edited)
                                    <span class="badge badge-soft-danger text-capitalize my-2 ml-2">
                                        {{ translate('messages.edited') }}
                                    </span>
                                @endif
                                <!-- Static -->
                                <div
                                    class="d-sm-none d-flex flex-wrap ml-auto align-items-center justify-content-end initial-39-2">
                                    {{-- @if (!$subscription && !$editing && in_array($order->order_status, ['pending', 'confirmed', 'processing', 'accepted']))
                                        @if ($order->restaurant)
                                            <button class="btn bn--primary btn-outline-primary m-1 print--btn"
                                                type="button" onclick="edit_order()">
                                                <i class="tio-edit"></i> <span>{{ translate('messages.edit') }}
                                                    {{ translate('messages.order') }}</span>
                                            </button>
                                        @endif
                                    @endif --}}
                                    <a class="btn btn--primary m-1 print--btn"
                                        href={{ route('admin.order.generate-invoice', [$order['id']]) }}>
                                        <i class="tio-print mr-1"></i> <span>{{ translate('messages.print') }}
                                            {{ translate('messages.invoice') }}</span>
                                    </a>
                                </div>
                            </h1>
                            <span class="mt-2 d-block">
                                <i class="tio-date-range"></i>
                                {{ date('d M Y ' . config('timeformat'), strtotime($order['created_at'])) }}

                            </span>
                            @if ($subscription)
                                <span>
                                    <strong class="text-primary"> {{ translate('messages.subscription_order') }}</strong>
                                </span>
                                <br>
                            @endif
                            @if ($order->schedule_at && ($order->scheduled || $subscription))
                                <span class="text-capitalize d-block mt-1">
                                    {{ translate('messages.scheduled_at') }}
                                    : <label  class="fz-10px badge badge-soft-primary">{{ date('d M Y ' . config('timeformat'), strtotime($order['schedule_at'])) }}</label>
                                </span
                            @endif
                            @if (isset($order->restaurant))
                                <h6 class="mt-2 pt-1 mb-2">
                                    <i class="tio-shop"></i>
                                    {{ translate('messages.restaurant') }} : <label
                                        class="badge badge-soft-info font-regular m-0">{{ Str::limit($order->restaurant->name, 25, '...') }}</label>
                                </h6>
                            @else
                                <h6 class="mt-2 pt-1 mb-2">
                                    <i class="tio-shop"></i>
                                    {{ translate('messages.restaurant') }} : <label
                                        class="badge badge-soft-danger font-regular m-0">{{ Str::limit(translate('messages.Restaurant deleted!'), 25, '...') }}</label>
                                </h6>
                            @endif
                            <h6 class="m-0">
                                @if ($campaign_order)
                                    <span class="badge badge-soft-primary ml-sm-3">
                                        {{ translate('messages.campaign_order') }}
                                    </span>
                                @endif
                            </h6>
                            <h6 class="mt-2 pt-1 mb-2">
                                <i class="tio-shop"></i>
                                {{ translate('messages.Tracking_Id') }} : <label
                                    class="badge badge-soft-info font-regular m-0"><a href="{{ route('vendor.order.tracking', $order->tracking_id) }}">{{ $order->tracking_id }}</a></label>
                            </h6>
                            @php
                                $address = json_decode($order->delivery_address, true);
                                // dd($order);
                            @endphp

                            @if (isset($address['address']) && in_array($order->order_status, ['confirmed', 'picked_up', 'handover', 'accepted']))
                                <div class="hs-unfold mt-2">
                                    <button class="btn order--details-btn-sm btn--primary btn-outline-primary btn--sm"
                                        data-toggle="modal" data-target="#locationModal"><i class="tio-poi-outlined"></i>
                                        <span class="ml-1">{{ translate('messages.show_locations_on_map') }}</span>
                                    </button>
                                    {{-- @if ($refund == true && $order->payment_status == 'paid' && $order->order_status != 'refunded' && isset($order->restaurant))
                                        <button class="btn order--details-btn-sm btn--warning btn-outline-warning btn--sm mt-2"
                                            onclick="route_alert('{{ route('admin.order.status', ['id' => $order['id'], 'order_status' => 'refunded']) }}','{{ translate('messages.you_want_to_refund_this_order', ['amount' => $refund_amount . ' ' . \App\CentralLogics\Helpers::currency_code()]) }}', '{{ translate('messages.are_you_sure_want_to_refund') }}')"><i
                                                class="tio-money"></i> <span class="ml-1">{{ translate('messages.refund_this_order') }}</span> </button>
                                    @endif --}}
                                </div>
                            @endif
                            <div class="order--note mt-3">
                                @if ($order['cancellation_reason'])
                                    <h6 class="text-capitalize my-2 ml-2">
                                        <span class="text-danger">{{ translate('messages.Cancelled_By') }} :</span>
                                        {{ $order['canceled_by'] }}
                                    </h6>
                                    <h6 class="my-2 ml-2">
                                        <span class="text-danger">{{ translate('messages.order_cancellation_reason') }}
                                            :</span>
                                        {{ $order['cancellation_reason'] }}
                                    </h6>
                                @endif
                                @if ($order['cancellation_note'] != null)
                                    <h6 class="my-2 ml-2">
                                        <strong class="text--title">{{ translate('messages.cancellation_note') }}
                                            :</strong>
                                        <span>{{ $order['cancellation_note'] }}</span>
                                    </h6>
                                @endif
                                @if ($order['order_note'] != null)
                                    <h6 class="my-2 ml-2">
                                        <strong class="text--title">{{ translate('messages.note') }} :</strong>
                                        <span>{{ $order['order_note'] }}</span>
                                    </h6>
                                @endif
                            </div>
                        </div>
                        <div class="order-invoice-right">
                            <div class="d-none d-sm-flex flex-wrap ml-auto align-items-center justify-content-end m-n-5rem">
                                <a class="btn btn--primary m-2 print--btn"
                                    href="{{ route('vendor.order.generate-invoice', [$order['id']]) }}">
                                    <i class="tio-print mr-1"></i> {{ translate('messages.print') }}
                                    {{ translate('messages.bill') }}
                                </a>
                            </div>
                            <div class="text-right mt-3 order-invoice-right-contents text-capitalize">
                                @if (isset($order->subscription))
                                    <h6>
                                        <span>{{ translate('messages.Subscription_status') }} :</span>
                                        @if ($order->subscription->status == 'active')
                                            <span class="badge badge-soft-success ">
                                                <span
                                                    class="legend-indicator bg-success"></span>{{ translate('messages.' . $order->subscription->status) }}
                                            </span>
                                        @elseif ($order->subscription->status == 'paused')
                                            <span class="badge badge-soft-primary">
                                                <span
                                                    class="legend-indicator bg-danger"></span>{{ translate('messages.' . $order->subscription->status) }}
                                            </span>
                                        @else
                                            <span class="badge badge-soft-primary ">
                                                <span
                                                    class="legend-indicator bg-info"></span>{{ translate('messages.' . $order->subscription->status) }}
                                            </span>
                                        @endif
                                    </h6>
                                @endif

                                <h6>
                                    <span>{{ translate('Status') }} :</span>

                                    @if (isset($order->subscription) && $order->subscription->status != 'canceled')
                                        @php
                                            $order->order_status = $order->subscription_log ? $order->subscription_log->order_status : $order->order_status;
                                        @endphp
                                    @endif
                                    @if ($order['order_status'] == 'pending')
                                        <span class="badge badge-soft-info ml-2 ml-sm-3">
                                            {{ translate('messages.pending') }}
                                        </span>
                                    @elseif($order['order_status'] == 'confirmed')
                                        <span class="badge badge-soft-info ml-2 ml-sm-3">
                                            {{ translate('messages.confirmed') }}
                                        </span>
                                    @elseif($order['order_status'] == 'processing')
                                        <span class="badge badge-soft-warning ml-2 ml-sm-3">
                                            {{ translate('messages.cooking') }}
                                        </span>
                                    @elseif($order['order_status'] == 'picked_up')
                                        <span class="badge badge-soft-warning ml-2 ml-sm-3">
                                            {{ translate('messages.out_for_delivery') }}
                                        </span>
                                    @elseif($order['order_status'] == 'delivered')
                                        <span class="badge badge-soft-success ml-2 ml-sm-3">
                                            {{ translate('messages.delivered') }}
                                        </span>
                                    @else
                                        <span class="badge badge-soft-danger ml-2 ml-sm-3">
                                            {{ translate(str_replace('_', ' ', $order['order_status'])) }}
                                        </span>
                                    @endif

                                </h6>
                                <h6>
                                    <span>
                                        {{ translate('messages.payment') }} {{ translate('messages.method') }} :</span>
                                    <strong>
                                        {{ translate(str_replace('_', ' ', $order['payment_method'])) }}</strong>
                                </h6>
                                <h6>
                                    <span>{{ translate('Order Type') }} :</span>
                                    <strong
                                        class="text--title">{{ translate(str_replace('_', ' ', $order['order_type'])) }}</strong>
                                </h6>
                                <h6>
                                    <span>{{ translate('Payment Status') }} :</span>
                                    @if ($order['payment_status'] == 'paid')
                                        <strong class="text-success">
                                            {{ translate('messages.paid') }}
                                        </strong>
                                    @else
                                        <strong class="text-danger">
                                            {{ translate('messages.unpaid') }}
                                        </strong>
                                    @endif
                                </h6>
                            </div>
                        </div>
                    </div>
                    <!-- End Header -->

                    <!-- Body -->
                    <div class="card-body p-0">
                        <?php
                        $total_addon_price = 0;
                        $product_price = 0;
                        $restaurant_discount_amount = 0;
                        $product_price = 0;
                        $total_addon_price = 0;
                        ?>
                        <div class="table-responsive">
                            <table
                                class="table table-borderless table-thead-bordered table-nowrap card-table dataTable no-footer mb-0">
                                <thead class="thead-light">
                                    <tr>
                                        <th>{{ translate('Item Details') }}</th>
                                        <th>{{ translate('Addons') }}</th>
                                        <th class="text-right">{{ translate('Price') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($order->details as $key => $detail)
                                        @if (isset($detail->food_id))
                                            @php($detail->food = json_decode($detail->food_details, true))
                                            <tr>
                                                <td>
                                                    <div class="media">
                                                        <a class="avatar mr-3 cursor-pointer initial-80"
                                                            href="{{ route('vendor.food.view', $detail->food['id']) }}">
                                                            <img class="img-fluid rounded initial-80"
                                                                src="{{ asset('storage/product') }}/{{ $detail->food['image'] }}"
                                                                onerror="this.src='{{ asset('assets/admin/img/100x100/1.png') }}'"
                                                                alt="Image Description">
                                                        </a>
                                                        <div class="media-body">
                                                            <div>
                                                                <strong>
                                                                    {{ Str::limit($detail->food['name'], 25, '...') }}</strong><br>

                                                                @if (count(json_decode($detail['variation'], true)) > 0)
                                                                    @foreach (json_decode($detail['variation'], true) as $variation)
                                                                        @if (isset($variation['name']) && isset($variation['values']))
                                                                            <span class="d-block text-capitalize">
                                                                                <strong>
                                                                                    {{ $variation['name'] }} -
                                                                                </strong>
                                                                            </span>
                                                                            @foreach ($variation['values'] as $value)
                                                                                <span class="d-block text-capitalize">
                                                                                    &nbsp; &nbsp; {{ $value['label'] }} :
                                                                                    <strong>{{ \App\CentralLogics\Helpers::format_currency($value['optionPrice']) }}</strong>
                                                                                </span>
                                                                            @endforeach
                                                                        @else
                                                                            @if (isset(json_decode($detail['variation'], true)[0]))
                                                                                <strong><u>
                                                                                        {{ translate('messages.Variation') }}
                                                                                        : </u></strong>
                                                                                @foreach (json_decode($detail['variation'], true)[0] as $key1 => $variation)
                                                                                    <div class="font-size-sm text-body">
                                                                                        <span>{{ $key1 }} : </span>
                                                                                        <span
                                                                                            class="font-weight-bold">{{ $variation }}</span>
                                                                                    </div>
                                                                                @endforeach
                                                                            @endif
                                                                        @break
                                                                    @endif
                                                                @endforeach
                                                            @endif

                                                            <div>
                                                                <strong>{{ translate('messages.Price') }} :</strong>
                                                                {{ \App\CentralLogics\Helpers::format_currency($detail['price']) }}
                                                            </div>
                                                            <div>
                                                                <strong>{{ translate('messages.Qty') }} :</strong>
                                                                {{ $detail['quantity'] }}
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                @foreach (json_decode($detail['add_ons'], true) as $key2 => $addon)
                                                    <div class="font-size-sm text-body">
                                                        <span>{{ Str::limit($addon['name'], 25, '...') }} : </span>
                                                        <span class="font-weight-bold">
                                                            {{ $addon['quantity'] }} x
                                                            {{ \App\CentralLogics\Helpers::format_currency($addon['price']) }}
                                                        </span>
                                                    </div>
                                                    @php($total_addon_price += $addon['price'] * $addon['quantity'])
                                                @endforeach
                                            </td>
                                            <td>
                                                <div class="text-right">
                                                    @php($amount = $detail['price'] * $detail['quantity'])
                                                    <h5>
                                                        {{ \App\CentralLogics\Helpers::format_currency($amount) }}
                                                    </h5>
                                                </div>
                                            </td>
                                        </tr>
                                        @php($product_price += $amount)
                                        @php($restaurant_discount_amount += $detail['discount_on_food'] * $detail['quantity'])
                                    @elseif(isset($detail->item_campaign_id))
                                        @php($detail->campaign = json_decode($detail->food_details, true))
                                        <tr>
                                            <td>
                                                <div class="media">
                                                    <div class="avatar avatar-xl mr-3">
                                                        <img class="img-fluid rounded initial-80"
                                                            src="{{ asset('storage/campaign') }}/{{ $detail->campaign['image'] }}"
                                                            onerror="this.src='{{ asset('assets/admin/img/100x100/1.png') }}'"
                                                            alt="Image Description">
                                                    </div>
                                                    <div class="media-body">
                                                        <div>
                                                            <strong>
                                                                {{ Str::limit($detail->campaign['name'], 25, '...') }}</strong><br>
                                                            @if (count(json_decode($detail['variation'], true)) > 0)
                                                                @foreach (json_decode($detail['variation'], true) as $variation)
                                                                    @if (isset($variation['name']) && isset($variation['values']))
                                                                        <span class="d-block text-capitalize">
                                                                            <strong>
                                                                                {{ $variation['name'] }} -
                                                                            </strong>
                                                                        </span>
                                                                        @foreach ($variation['values'] as $value)
                                                                            <span class="d-block text-capitalize">
                                                                                &nbsp; &nbsp; {{ $value['label'] }} :
                                                                                <strong>{{ \App\CentralLogics\Helpers::format_currency($value['optionPrice']) }}</strong>
                                                                            </span>
                                                                        @endforeach
                                                                    @else
                                                                        @if (isset(json_decode($detail['variation'], true)[0]))
                                                                            <strong><u>
                                                                                    {{ translate('messages.Variation') }}
                                                                                    : </u></strong>
                                                                            @foreach (json_decode($detail['variation'], true)[0] as $key1 => $variation)
                                                                                <div class="font-size-sm text-body">
                                                                                    <span>{{ $key1 }} : </span>
                                                                                    <span
                                                                                        class="font-weight-bold">{{ $variation }}</span>
                                                                                </div>
                                                                            @endforeach
                                                                        @endif
                                                                    @break
                                                                @endif
                                                            @endforeach
                                                        @endif
                                                        <div>
                                                            <strong>{{ translate('messages.Price') }} : </strong>
                                                            <span>{{ \App\CentralLogics\Helpers::format_currency($detail['price']) }}</span>
                                                        </div>
                                                        <div>
                                                            <strong>{{ translate('messages.Qty') }} : </strong>
                                                            <span>
                                                                {{ $detail['quantity'] }}
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            @foreach (json_decode($detail['add_ons'], true) as $key2 => $addon)
                                                <div class="font-size-sm text-body">
                                                    <span>{{ Str::limit($addon['name'], 20, '...') }} : </span>
                                                    <span class="font-weight-bold">
                                                        {{ $addon['quantity'] }} x
                                                        {{ \App\CentralLogics\Helpers::format_currency($addon['price']) }}
                                                    </span>
                                                </div>
                                                @php($total_addon_price += $addon['price'] * $addon['quantity'])
                                            @endforeach
                                        </td>
                                        <td>
                                            @php($amount = $detail['price'] * $detail['quantity'])
                                            <h5 class="text-right">
                                                {{ \App\CentralLogics\Helpers::format_currency($amount) }}</h5>
                                        </td>
                                    </tr>
                                    @php($product_price += $amount)
                                    @php($restaurant_discount_amount += $detail['discount_on_food'] * $detail['quantity'])
                                @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <?php

                $coupon_discount_amount = $order['coupon_discount_amount'];

                $total_price = $product_price + $total_addon_price - $restaurant_discount_amount - $coupon_discount_amount;

                $total_tax_amount = $order['total_tax_amount'];

                $restaurant_discount_amount = $order['restaurant_discount_amount'];
                $tax_included = \App\Models\BusinessSetting::where(['key' => 'tax_included'])->first() ? \App\Models\BusinessSetting::where(['key' => 'tax_included'])->first()->value : 0;
                ?>
                <div class="px-4">
                    <div class="row justify-content-md-end mb-3">
                        <div class="col-md-9 col-lg-8">
                            <dl class="row text-sm-right">
                                {{-- <dt class="col-sm-6">{{ translate('messages.items') }} {{ translate('messages.price') }}:
                                        </dt>
                                        <dd class="col-sm-6">
                                            {{ \App\CentralLogics\Helpers::format_currency($product_price) }}</dd>
                                        <dt class="col-sm-6">{{ translate('messages.addon') }} {{ translate('messages.cost') }}:
                                        </dt>
                                        <dd class="col-sm-6">
                                            {{ \App\CentralLogics\Helpers::format_currency($total_addon_price) }}
                                            <hr>
                                        </dd> --}}

                                <dt class="col-sm-6">{{ translate('messages.subtotal') }}
                                    @if ($order->tax_status == 'included' || $tax_included == 1)
                                        ({{ translate('messages.TAX_Included') }})
                                    @endif
                                    :
                                </dt>
                                <dd class="col-sm-6">
                                    {{ \App\CentralLogics\Helpers::format_currency($order->order_sub_total) }}
                                </dd>
                                {{-- <dt class="col-sm-6">{{ translate('messages.discount') }}:</dt> --}}
                                {{-- <dd class="col-sm-6">
                                            - {{ \App\CentralLogics\Helpers::format_currency($restaurant_discount_amount) }}
                                        </dd>
                                        <dt class="col-sm-6">{{ translate('messages.coupon') }}
                                            {{ translate('messages.discount') }}:
                                        </dt> --}}
                                {{-- <dd class="col-sm-6">
                                            - {{ \App\CentralLogics\Helpers::format_currency($coupon_discount_amount) }}</dd> --}}
                                @if (($order->tax_status == 'excluded' || $order->tax_status == null) && $order['fixed_delivery_fee'] === null)
                                    <dt class="col-sm-6">{{ translate('messages.vat/tax') }}:</dt>
                                    <dd class="col-sm-6">
                                        +
                                        {{ \App\CentralLogics\Helpers::format_currency($total_tax_amount) }}
                                    </dd>
                                @endif
                                {{--
                                        <dt class="col-sm-6">{{ translate('messages.delivery_man_tips') }}

                                        </dt>
                                        <dd class="col-sm-6">
                                            @php($dm_tips = $order['dm_tips'])
                                            + {{ \App\CentralLogics\Helpers::format_currency($dm_tips) }}

                                        </dd> --}}
                                <dt class="col-sm-6">{{ translate('messages.delivery') }}
                                    {{ translate('messages.fee') }}:
                                </dt>
                                <dd class="col-sm-6">
                                    @php($del_c = $order['fixed_delivery_fee'] === null ? $order['delivery_charge'] : $order['fixed_delivery_fee'])
                                    + {{ \App\CentralLogics\Helpers::format_currency($del_c) }}
                                    <hr>
                                </dd>

                                <dt class="col-sm-6">{{ translate('messages.total') }}:</dt>
                                <dd class="col-sm-6">
                                    {{ \App\CentralLogics\Helpers::format_currency($order['order_amount']) }}
                                </dd>
                            </dl>
                            <!-- End Row -->
                        </div>
                    </div>
                </div>
                <!-- End Row -->
            </div>
            <!-- End Body -->
        </div>
        <!-- End Card -->
    </div>

    <div class="col-lg-4 order-print-area-right">
        <!-- Card -->

        <div class="card mb-2">
            <!-- Header -->
            <div class="card-header border-0 py-0">
                <h4 class="card-header-title border-bottom py-3 m-0  w-100 text-center">
                    {{ translate('Order Setup') }}</h4>
            </div>
            <!-- End Header -->
            <!-- Body -->

            <div class="card-body">
                <!-- Unfold -->
                @php($order_delivery_verification = (bool) \App\Models\BusinessSetting::where(['key' => 'order_delivery_verification'])->first()->value)
                @php($restaurant = \App\CentralLogics\Helpers::get_restaurant_data())
                @if (false)
                <div class="order-btn-wraper">
                    @if ($order['order_status'] == 'pending')
                        <a class="btn w-100 mb-3 btn-sm btn--primary"
                            onclick="order_status_change_alert('{{ route('vendor.order.status', ['id' => $order['id'], 'order_status' => 'confirmed']) }}','{{ translate('Change status to confirmed ?') }}')"
                            href="javascript:">
                            {{ translate('Confirm Order') }}
                        </a>
                        @if (config('canceled_by_restaurant'))
                            <a class="btn w-100 mb-3 btn-sm btn-outline-danger btn--danger mt-3"
                                onclick="cancelled_status()">{{ translate('Cancel Order') }}</a>
                        @endif
                    @elseif ($order['order_status'] == 'confirmed' || $order['order_status'] == 'accepted')
                        <a class="btn btn-sm btn--primary w-100 mb-3"
                            onclick="order_status_change_alert('{{ route('vendor.order.status', ['id' => $order['id'], 'order_status' => 'processing']) }}','{{ translate('Change status to cooking ?') }}', verification = false, {{ $max_processing_time }})"
                            href="javascript:">{{ translate('messages.Proceed_for_cooking') }}</a>
                    @elseif ($order['order_status'] == 'processing')
                        <a class="btn btn-sm btn--primary w-100 mb-3"
                            onclick="order_status_change_alert('{{ route('vendor.order.status', ['id' => $order['id'], 'order_status' => 'handover']) }}','{{ translate('Change status to ready for handover ?') }}')"
                            href="javascript:">{{ translate('messages.make_ready_for_handover') }}</a>
                    @elseif (
                        $order['order_status'] == 'handover' &&
                            ($order['order_type'] == 'take_away' ||
                                (($restaurant->restaurant_model == 'commission' && $restaurant->self_delivery_system) ||
                                    ($restaurant->restaurant_model == 'subscription' &&
                                        isset($restaurant->restaurant_sub) &&
                                        $restaurant->restaurant_sub->self_delivery == 1))))
                        <a class="btn btn-sm btn--primary w-100 mb-3"
                            onclick="order_status_change_alert('{{ route('vendor.order.status', ['id' => $order['id'], 'order_status' => 'delivered']) }}','{{ translate('Change status to delivered (payment status will be paid if not) ?') }}', {{ $order_delivery_verification ? 'true' : 'false' }})"
                            href="javascript:">{{ translate('messages.maek_delivered') }}</a>
                    @endif
                </div>
                @endif
                <!-- End Unfold -->
                @if ($order['order_type'] != 'take_away')
                    @if ($order->delivery_man)
                        <h5 class="card-title mb-3">
                            <span class="card-header-icon">
                                <i class="tio-user"></i>
                            </span>
                            <span>
                                {{ translate('Delivery Man Information') }}
                            </span>
                        </h5>
                        <div class="media align-items-center deco-none customer--information-single"
                            href="javascript:">
                            <div class="avatar avatar-circle">
                                <img class="avatar-img  initial-81"
                                    onerror="this.src='{{ asset('assets/admin/img/160x160/img3.png') }}'"
                                    src="{{ asset('storage/delivery-man/' . $order->delivery_man->image) }}"
                                    alt="Image Description">
                            </div>
                            <div class="media-body">
                                <span class="fz--14px text--title font-semibold text-hover-primary d-block">
                                    {{ $order->delivery_man['f_name'] . ' ' . $order->delivery_man['l_name'] }}
                                </span>
                                <span class="d-block">
                                    <strong class="text--title font-semibold">
                                        {{ $order->delivery_man->orders_count }}
                                    </strong>
                                    {{ translate('messages.orders') }}
                                </span>
                                <span class="d-block">
                                    <a class="text--title font-semibold"
                                        href="tel:{{ $order->delivery_man['phone'] }}">
                                        <strong>
                                            {{ $order->delivery_man['email'] }}
                                        </strong>
                                    </a>
                                </span>
                                <span class="d-block">
                                    <strong class="text--title font-semibold">
                                    </strong>
                                    {{ $order->delivery_man['phone'] }}
                                </span>
                            </div>
                        </div>

                        @if ($order['order_type'] != 'take_away')
                            <hr>
                            @php($address = $order->dm_last_location)
                            <div class="d-flex justify-content-between align-items-center">
                                <h5>{{ translate('messages.last') }} {{ translate('messages.location') }}
                                </h5>
                            </div>
                            @if (isset($address))
                                <span class="d-block">
                                    <a target="_blank"
                                        href="http://maps.google.com/maps?z=12&t=m&q=loc:{{ $address['latitude'] }}+{{ $address['longitude'] }}">
                                        <i class="tio-poi"></i> {{ $address['location'] }}<br>
                                    </a>
                                </span>
                            @else
                                <span class="d-block text-lowercase qcont">
                                    {{ translate('messages.location') . ' ' . translate('messages.not_found') }}
                                </span>
                            @endif
                        @endif
                    @else
                        <div class="py-3 w-100 text-center mt-3">
                            <span class="d-block text-capitalize qcont">
                                <i class="tio-security-warning"></i>
                                {{ translate('messages.deliveryman') . ' ' . translate('messages.not_found') }}
                            </span>
                        </div>
                    @endif
                @endif
            </div>
        </div>
  
        <div class="card">
            <div class="card-body">
                <h5 class="card-title mb-3">
                    <span class="card-header-icon">
                        <i class="tio-user"></i>
                    </span>
                    <span>
                        {{ translate('messages.customer') }} {{ translate('messages.info') }}
                    </span>
                </h5>
                @if ($order->customer)
                    <div class="media align-items-center deco-none customer--information-single"
                        href="javascript:">
                        <div class="avatar avatar-circle">
                            <img class="avatar-img  initial-81"
                                onerror="this.src='{{ asset('assets/admin/img/resturant-panel/customer.png') }}'"
                                src="{{ asset('storage/profile/' . $order->customer->image) }}"
                                alt="Image Description">
                        </div>
                        <div class="media-body">
                            <span class="fz--14px text--title font-semibold text-hover-primary d-block">
                                {{ $order->customer['f_name'] . ' ' . $order->customer['l_name'] }}
                            </span>
                            <span class="d-block">
                                <strong class="text--title font-semibold">
                                    {{ $order->customer->orders_count }}
                                </strong>
                                {{ translate('Orders') }}
                            </span>
                            <span class="d-block">
                                <a class="text--title font-semibold" href="tel:{{ $order->customer['phone'] }}">
                                    <strong>
                                        {{ $order->customer['phone'] }}
                                    </strong>
                                </a>
                            </span>
                            <span class="d-block">
                                <strong class="text--title font-semibold">
                                </strong>
                                {{ $order->customer['email'] }}
                            </span>
                        </div>
                    </div>
                @elseif($order->customer == null)
                    Walkin Customer
                @else
                    {{ translate('messages.customer_not_found') }}
                @endif
            </div>
        </div>
        @if ($order->delivery_address)
            <div class="card mt-2">
                <div class="card-body">
                    @php($address = json_decode($order->delivery_address, true))
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title">
                            <span class="card-header-icon">
                                <i class="tio-user"></i>
                            </span>
                            <span>
                                {{ translate('messages.delivery') }} {{ translate('messages.info') }}
                            </span>
                        </h5>
                        {{-- @if (isset($address))
                                    <a class="link" data-toggle="modal" data-target="#shipping-address-modal"
                                        href="javascript:"><i class="tio-edit"></i></a>
                                @endif --}}
                    </div>
                    @if (isset($address))
                        <span class="delivery--information-single mt-3">
                            <span class="name">{{ translate('messages.name') }}:</span>
                            <span class="info">{{ $address['contact_person_name'] }}</span>
                            <span class="name">{{ translate('messages.contact') }}:</span>
                            <a class="info" href="tel:{{ $address['contact_person_number'] }}">
                                {{ $address['contact_person_number'] }}
                            </a>
                            <span class="name">{{ translate('Road') }}:</span>
                            <span class="info">{{ isset($address['road']) ? $address['road'] : '' }}</span>
                            <span class="name">{{ translate('House') }}:</span>
                            <span class="info">{{ isset($address['house']) ? $address['house'] : '' }}</span>
                            <span class="name">{{ translate('Floor') }}:</span>
                            <span class="info">{{ isset($address['floor']) ? $address['floor'] : '' }}</span>
                            <span class="mt-2 d-flex w-100">
                                <span><i class="tio-poi text--title"></i></span>
                                @if ($order['order_type'] != 'take_away' && isset($address['address']))
                                    @if (isset($address['latitude']) && isset($address['longitude']))
                                        <a target="_blank" class="info pl-2"
                                            href="http://maps.google.com/maps?z=12&t=m&q=loc:{{ $address['latitude'] }}+{{ $address['longitude'] }}">
                                            {{ $address['address'] }}
                                        </a>
                                    @else
                                        <span class="info pl-2">
                                            {{ $address['address'] }}
                                        </span>
                                    @endif
                                @endif
                            </span>
                        </span>
                    @endif
                </div>
            </div>
        @endif
    </div>
</div>
<!-- End Row -->
</div>
<!-- Modal -->
<div id="shipping-address-modal" class="modal fade" tabindex="-1" role="dialog"
    aria-labelledby="exampleModalTopCoverTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <!-- Header -->
            <div class="modal-top-cover bg-dark text-center">
                <figure class="position-absolute right-0 bottom-0 left-0 mb-n-1">
                    <svg preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg" x="0px" y="0px"
                        viewBox="0 0 1920 100.1">
                        <path fill="#fff" d="M0,0c0,0,934.4,93.4,1920,0v100.1H0L0,0z" />
                    </svg>
                </figure>

                <div class="modal-close">
                    <button type="button" class="btn btn-icon btn-sm btn-ghost-light" data-dismiss="modal"
                        aria-label="Close">
                        <svg width="16" height="16" viewBox="0 0 18 18" xmlns="http://www.w3.org/2000/svg">
                            <path fill="currentColor"
                                d="M11.5,9.5l5-5c0.2-0.2,0.2-0.6-0.1-0.9l-1-1c-0.3-0.3-0.7-0.3-0.9-0.1l-5,5l-5-5C4.3,2.3,3.9,2.4,3.6,2.6l-1,1 C2.4,3.9,2.3,4.3,2.5,4.5l5,5l-5,5c-0.2,0.2-0.2,0.6,0.1,0.9l1,1c0.3,0.3,0.7,0.3,0.9,0.1l5-5l5,5c0.2,0.2,0.6,0.2,0.9-0.1l1-1 c0.3-0.3,0.3-0.7,0.1-0.9L11.5,9.5z" />
                        </svg>
                    </button>
                </div>
            </div>
            <!-- End Header -->

            <div class="modal-top-cover-icon">
                <span class="icon icon-lg icon-light icon-circle icon-centered shadow-soft">
                    <i class="tio-location-search"></i>
                </span>
            </div>

            @if (isset($address))
                <form action="{{ route('admin.order.update-shipping', [$order['id']]) }}" method="post">
                    @csrf
                    <div class="modal-body">
                        <div class="row mb-3">
                            <label for="requiredLabel" class="col-md-2 col-form-label input-label text-md-right">
                                {{ translate('messages.type') }}
                            </label>
                            <div class="col-md-10 js-form-message">
                                <input type="text" class="form-control" name="address_type"
                                    value="{{ isset($address['address_type']) ? $address['address_type'] : '' }}"
                                    required>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="requiredLabel" class="col-md-2 col-form-label input-label text-md-right">
                                {{ translate('messages.contact') }}
                            </label>
                            <div class="col-md-10 js-form-message">
                                <input type="text" class="form-control" name="contact_person_number"
                                    value="{{ isset($address['contact_person_number']) ? $address['contact_person_number'] : '' }}"
                                    required>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="requiredLabel" class="col-md-2 col-form-label input-label text-md-right">
                                {{ translate('messages.name') }}
                            </label>
                            <div class="col-md-10 js-form-message">
                                <input type="text" class="form-control" name="contact_person_name"
                                    value="{{ isset($address['contact_person_name']) ? $address['contact_person_name'] : '' }}"
                                    required>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="requiredLabel" class="col-md-2 col-form-label input-label text-md-right">
                                {{ translate('House') }}
                            </label>
                            <div class="col-md-10 js-form-message">
                                <input type="text" class="form-control" name="house"
                                    value="{{ isset($address['house']) ? $address['house'] : '' }}" required>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="requiredLabel" class="col-md-2 col-form-label input-label text-md-right">
                                {{ translate('Floor') }}
                            </label>
                            <div class="col-md-10 js-form-message">
                                <input type="text" class="form-control" name="floor"
                                    value="{{ isset($address['floor']) ? $address['floor'] : '' }}" required>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="requiredLabel" class="col-md-2 col-form-label input-label text-md-right">
                                {{ translate('Road') }}
                            </label>
                            <div class="col-md-10 js-form-message">
                                <input type="text" class="form-control" name="road"
                                    value="{{ isset($address['road']) ? $address['road'] : '' }}" required>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="requiredLabel" class="col-md-2 col-form-label input-label text-md-right">
                                {{ translate('address') }}
                            </label>
                            <div class="col-md-10 js-form-message">
                                <input type="text" class="form-control" name="address"
                                    value="{{ isset($address['address']) ? $address['address'] : $address['whatsapp_number'] }}">
                            </div>
                        </div>
                        @if (isset($address['address']))
                            <div class="row mb-3">
                                <label for="requiredLabel" class="col-md-2 col-form-label input-label text-md-right">
                                    {{ translate('latitude') }}
                                </label>
                                <div class="col-md-4 js-form-message">
                                    <input type="text" class="form-control" name="latitude" id="latitude"
                                        value="{{ $address['latitude'] }}">
                                </div>
                                <label for="requiredLabel" class="col-md-2 col-form-label input-label text-md-right">
                                    {{ translate('messages.longitude') }}
                                </label>
                                <div class="col-md-4 js-form-message">
                                    <input type="text" class="form-control" name="longitude" id="longitude"
                                        value="{{ $address['longitude'] }}">
                                </div>
                            </div>
                        @endif
                        <div class="mb-3">
                            <input id="pac-input" class="controls rounded initial-8"
                                title="{{ translate('messages.search_your_location_here') }}" type="text"
                                placeholder="{{ translate('messages.search_here') }}" />
                            <div class="mb-2 h-200px" id="map"></div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-white"
                            data-dismiss="modal">{{ translate('messages.close') }}</button>
                        <button type="submit" class="btn btn-primary">{{ translate('messages.save') }}
                            {{ translate('messages.changes') }}</button>
                    </div>
                </form>
            @endif
        </div>
    </div>
</div>
<!-- End Modal -->


<!-- End Content -->
<!--Show locations on map Modal -->
<div class="modal fade" id="locationModal" tabindex="-1" role="dialog" aria-labelledby="locationModalLabel">
<div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
        <div class="modal-header">
            <h4 class="modal-title" id="locationModalLabel">{{ translate('messages.location') }}
                {{ translate('messages.data') }}</h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                    aria-hidden="true">&times;</span></button>
        </div>
        <div class="modal-body">
            <div class="row">
                <div class="col-md-12 modal_body_map">
                    <div class="location-map" id="location-map">
                        <div id="location_map_canvas"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
<!-- End Modal -->

@endsection
@push('script_2')
<script
    src="https://maps.googleapis.com/maps/api/js?key={{ \App\Models\BusinessSetting::where('key', 'map_api_key')->first()->value }}&libraries=places&callback=initMap&v=3.45.8">
</script>
<script>
    function cancelled_status() {
        Swal.fire({
            title: '{{ translate('messages.are_you_sure') }}',
            text: '{{ translate('messages.You_want_to_cancel_this_order_?') }}',
            type: 'warning',
            html: `<select class="form-control js-select2-custom mx-1" name="reason" id="reason">
                        <option value=" ">
                            {{ translate('select_cancellation_reason') }}
                        </option>
                    @foreach ($reasons as $r)
                        <option value="{{ $r->reason }}">
                            {{ $r->reason }}
                        </option>
                    @endforeach
                    </select>`,
            showCancelButton: true,
            cancelButtonColor: 'default',
            confirmButtonColor: '#FC6A57',
            cancelButtonText: '{{ translate('messages.no') }}',
            confirmButtonText: '{{ translate('messages.yes') }}',
            reverseButtons: true,
            onOpen: function() {
                $('.js-select2-custom').select2({
                    minimumResultsForSearch: 5,
                    width: '100%',
                    placeholder: "Select Reason",
                    language: "en",
                });
            }
        }).then((result) => {
            if (result.value) {
                // console.log(result);
                var reason = document.getElementById('reason').value;
                location.href = '{!! route('vendor.order.status', ['id' => $order['id'], 'order_status' => 'canceled']) !!}&reason=' + reason,
                    '{{ translate('Change status to canceled ?') }}';
            }
        })
    }


    function order_status_change_alert(route, message, verification, processing = false) {
        if (verification) {
            Swal.fire({
                title: '{{ translate('Enter order verification code') }}',
                input: 'text',
                inputAttributes: {
                    autocapitalize: 'off'
                },
                showCancelButton: true,
                cancelButtonColor: 'default',
                confirmButtonColor: '#FC6A57',
                confirmButtonText: '{{ translate('messages.submit') }}',
                showLoaderOnConfirm: true,
                preConfirm: (otp) => {
                    location.href = route + '&otp=' + otp;
                    // .then(response => {
                    //     if (!response.ok) {
                    //     throw new Error(response.statusText)
                    //     }
                    //     return response.json()
                    // })
                    // .catch(error => {
                    //     Swal.showValidationMessage(
                    //     `Request failed: ${error}`
                    //     )
                    // })
                },
                allowOutsideClick: () => !Swal.isLoading()
            })
            // .then((result) => {
            // if (result.isConfirmed) {
            //     Swal.fire({
            //     title: `${result.value.login}'s avatar`,
            //     imageUrl: result.value.avatar_url
            //     })
            // }
            // })
        } else if (processing) {
            Swal.fire({
                //text: message,
                title: '{{ translate('messages.Are you sure ?') }}',
                type: 'warning',
                showCancelButton: true,
                cancelButtonColor: 'default',
                confirmButtonColor: '#FC6A57',
                cancelButtonText: '{{ translate('messages.Cancel') }}',
                confirmButtonText: '{{ translate('messages.submit') }}',
                inputPlaceholder: "{{ translate('Enter processing time') }}",
                input: 'text',
                html: message + '<br/>' +
                    '<label>{{ translate('Enter Processing time in minutes') }}</label>',
                inputValue: processing,
                preConfirm: (processing_time) => {
                    location.href = route + '&processing_time=' + processing_time;
                },
                allowOutsideClick: () => !Swal.isLoading()
            })
        } else {
            Swal.fire({
                title: '{{ translate('messages.Are you sure ?') }}',
                text: message,
                type: 'warning',
                showCancelButton: true,
                cancelButtonColor: 'default',
                confirmButtonColor: '#FC6A57',
                cancelButtonText: '{{ translate('messages.No') }}',
                confirmButtonText: '{{ translate('messages.Yes') }}',
                reverseButtons: true
            }).then((result) => {
                if (result.value) {
                    location.href = route;
                }
            })
        }
    }

    function last_location_view() {
        toastr.warning('{{ translate('Only available when order is out for delivery!') }}', {
            CloseButton: true,
            ProgressBar: true
        });
    }
</script>
<script>
    var deliveryMan = <?php echo json_encode($deliveryMen ?? ''); ?>;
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

    function initializeGMap() {

        map = new google.maps.Map(document.getElementById("map_canvas"), myOptions);

        var infowindow = new google.maps.InfoWindow();

        @if ($order->restaurant)
            var Restaurantmarker = new google.maps.Marker({
                position: new google.maps.LatLng(
                    {{ isset($order->restaurant) ? $order->restaurant->latitude : 0 }},
                    {{ isset($order->restaurant) ? $order->restaurant->longitude : 0 }}),
                map: map,
                title: "{{ isset($order->restaurant) ? Str::limit($order->restaurant->name, 15, '...') : '' }}",
                icon: "{{ asset('assets/admin/img/restaurant_map.png') }}"
            });

            google.maps.event.addListener(Restaurantmarker, 'click', (function(Restaurantmarker) {
                return function() {
                    infowindow.setContent(
                        "<div class='float--left'><img class='js--design-1' src='{{ asset('storage/restaurant/' . $order->restaurant->logo) }}'></div><div class='text-break float--right p--10px'><b>{{ Str::limit($order->restaurant->name, 15, '...') }}</b><br/> {{ $order->restaurant->address }}</div>"
                    );
                    infowindow.open(map, Restaurantmarker);
                }
            })(Restaurantmarker));
        @endif
        map.fitBounds(dmbounds);
        for (var i = 0; i < deliveryMan.length; i++) {
            if (deliveryMan[i].lat) {
                // var contentString = "<div class='float--left'><img class='js--design-1' src='{{ asset('storage/delivery-man') }}/"+deliveryMan[i].image+"'></div><div class=' float--right p--10px'><b>"+deliveryMan[i].name+"</b><br/> "+deliveryMan[i].location+"</div>";
                var point = new google.maps.LatLng(deliveryMan[i].lat, deliveryMan[i].lng);
                dmbounds.extend(point);
                map.fitBounds(dmbounds);
                var marker = new google.maps.Marker({
                    position: point,
                    map: map,
                    title: deliveryMan[i].location,
                    icon: "{{ asset('assets/admin/img/delivery_boy_map.png') }}"
                });
                dmMarkers[deliveryMan[i].id] = marker;
                google.maps.event.addListener(marker, 'click', (function(marker, i) {
                    return function() {
                        infowindow.setContent(
                            "<div class='float--left'><img class='js--design-1' src='{{ asset('storage/delivery-man') }}/" +
                            deliveryMan[i].image +
                            "'></div><div class='float--right p--10px'><b>" + deliveryMan[i]
                            .name + "</b><br/> " + deliveryMan[i].location + "</div>");
                        infowindow.open(map, marker);
                    }
                })(marker, i));
            }

        };
    }

    function initMap() {
        let map = new google.maps.Map(document.getElementById("map"), {
            zoom: 13,
            center: {
                lat: {{ isset($order->restaurant) ? $order->restaurant->latitude : '23.757989' }},
                lng: {{ isset($order->restaurant) ? $order->restaurant->longitude : '90.360587' }}
            }
        });

        let zonePolygon = null;

        //get current location block
        let infoWindow = new google.maps.InfoWindow();
        // Try HTML5 geolocation.
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(
                (position) => {
                    myLatlng = {
                        lat: position.coords.latitude,
                        lng: position.coords.longitude,
                    };
                    infoWindow.setPosition(myLatlng);
                    infoWindow.setContent("Location found.");
                    infoWindow.open(map);
                    map.setCenter(myLatlng);
                },
                () => {
                    handleLocationError(true, infoWindow, map.getCenter());
                }
            );
        } else {
            // Browser doesn't support Geolocation
            handleLocationError(false, infoWindow, map.getCenter());
        }
        //-----end block------
        const input = document.getElementById("pac-input");
        const searchBox = new google.maps.places.SearchBox(input);
        map.controls[google.maps.ControlPosition.TOP_CENTER].push(input);
        let markers = [];
        const bounds = new google.maps.LatLngBounds();
        searchBox.addListener("places_changed", () => {
            const places = searchBox.getPlaces();

            if (places.length == 0) {
                return;
            }
            // Clear out the old markers.
            markers.forEach((marker) => {
                marker.setMap(null);
            });
            markers = [];
            // For each place, get the icon, name and location.
            places.forEach((place) => {
                if (!place.geometry || !place.geometry.location) {
                    console.log("Returned place contains no geometry");
                    return;
                }
                console.log(place.geometry.location);
                if (!google.maps.geometry.poly.containsLocation(
                        place.geometry.location,
                        zonePolygon
                    )) {
                    toastr.error('{{ translate('messages.out_of_coverage') }}', {
                        CloseButton: true,
                        ProgressBar: true
                    });
                    return false;
                }

                document.getElementById('latitude').value = place.geometry.location.lat();
                document.getElementById('longitude').value = place.geometry.location.lng();

                const icon = {
                    url: place.icon,
                    size: new google.maps.Size(71, 71),
                    origin: new google.maps.Point(0, 0),
                    anchor: new google.maps.Point(17, 34),
                    scaledSize: new google.maps.Size(25, 25),
                };
                // Create a marker for each place.
                markers.push(
                    new google.maps.Marker({
                        map,
                        icon,
                        title: place.name,
                        position: place.geometry.location,
                    })
                );

                if (place.geometry.viewport) {
                    // Only geocodes have viewport.
                    bounds.union(place.geometry.viewport);
                } else {
                    bounds.extend(place.geometry.location);
                }
            });
            map.fitBounds(bounds);
        });
        @if ($order->restaurant)
            $.get({
                url: '{{ url('/') }}/admin/zone/get-coordinates/{{ $order->restaurant->zone_id }}',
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
                    google.maps.event.addListener(zonePolygon, 'click', function(mapsMouseEvent) {
                        infoWindow.close();
                        // Create a new InfoWindow.
                        infoWindow = new google.maps.InfoWindow({
                            position: mapsMouseEvent.latLng,
                            content: JSON.stringify(mapsMouseEvent.latLng.toJSON(), null,
                                2),
                        });
                        var coordinates = JSON.stringify(mapsMouseEvent.latLng.toJSON(), null, 2);
                        var coordinates = JSON.parse(coordinates);

                        document.getElementById('latitude').value = coordinates['lat'];
                        document.getElementById('longitude').value = coordinates['lng'];
                        infoWindow.open(map);
                    });
                },
            });
        @endif

    }
    initMap();

    $(document).ready(function() {

        // Re-init map before show modal
        $('#myModal').on('shown.bs.modal', function(event) {
            var button = $(event.relatedTarget);
            $("#dmassign-map").css("width", "100%");
            $("#map_canvas").css("width", "100%");
        });

        // Trigger map resize event after modal shown
        $('#myModal').on('shown.bs.modal', function() {
            initializeGMap();
            google.maps.event.trigger(map, "resize");
            map.setCenter(myLatlng);
        });

        $('#shipping-address-modal').on('shown.bs.modal', function() {
            initMap();
        });


        function initializegLocationMap() {
            map = new google.maps.Map(document.getElementById("location_map_canvas"), myOptions);

            var infowindow = new google.maps.InfoWindow();

            @if ($order->customer && isset($address['address']))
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
            @if ($order->delivery_man && $order->dm_last_location)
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

            @if ($order->restaurant)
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

        // Re-init map before show modal
        $('#locationModal').on('shown.bs.modal', function(event) {
            initializegLocationMap();
        });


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
