<?php
$address = session()->get('address');
?>
{{-- <div class="d-flex flex-row initial-47">
    <table class="table table-align-middle">
        <thead class="thead-light border-0 text-center">
            <tr>
                <th class="py-2" scope="col">{{translate('messages.item')}}</th>
                <th class="py-2" scope="col" class="text-center">{{translate('messages.qty')}}</th>
                <th class="py-2" scope="col">{{translate('messages.price')}}</th>
                <th class="py-2" scope="col">{{translate('messages.delete')}}</th>
            </tr>
        </thead>
        <tbody>
        <?php

        ?>
        @if (session()->has('cart') && count(session()->get('cart')) > 0)
            <?php
            $cart = session()->get('cart');
            if (isset($cart['tax'])) {
                $tax = $cart['tax'];
            }
            if (isset($cart['discount'])) {
                $discount = $cart['discount'];
                $discount_type = $cart['discount_type'];
            }
            ?>
            @foreach (session()->get('cart') as $key => $cartItem)
            @if (is_array($cartItem))
                <?php
                $variation_price += $cartItem['variation_price'];
                $product_subtotal = $cartItem['price'] * $cartItem['quantity'];
                $discount_on_product += $cartItem['discount'] * $cartItem['quantity'];
                $subtotal += $product_subtotal;
                $addon_price += $cartItem['addon_price'];
                ?>
            <tr>
                <td class="media cart--media align-items-center cursor-pointer" onclick="quickViewCartItem({{$cartItem['id']}}, {{$key}})">
                    <img class="avatar avatar-sm mr-2" src="{{asset('storage/product')}}/{{$cartItem['image']}}"
                            onerror="this.src='{{asset('assets/admin/img/160x160/img2.jpg')}}'" alt="{{$cartItem['name']}} image">
                    <div class="media-body">
                        <h5 class="text-hover-primary mb-0">{{Str::limit($cartItem['name'], 10)}}</h5>
                        <small>{{Str::limit($cartItem['variant'], 20)}}</small>
                    </div>
                </td>
                <td class="align-items-center text-center">
                    <input type="number" data-key="{{$key}}" class="w-50px text-center" value="{{$cartItem['quantity']}}" min="1" onkeyup="updateQuantity(event)" class="rounded border">
                </td>
                <td class="text-center px-0 py-1">
                    <div class="btn">
                        {{\App\CentralLogics\Helpers::format_currency($product_subtotal)}}
                    </div> <!-- price-wrap .// -->
                </td>
                <td class="align-items-center">
                    <div class="btn--container justify-content-center">
                        <a href="javascript:removeFromCart({{ $key }})"
                        class="btn btn-sm btn--danger action-btn btn-outline-danger"> <i class="tio-delete-outlined"></i></a>
                    </div>
                </td>
            </tr>
            @endif
            @endforeach
        @endif
        </tbody>
    </table>
</div> --}}

<?php
$subtotal = 0;
$addon_price = 0;
$tax = \App\CentralLogics\Helpers::get_restaurant_data()->tax;
$discount = 0;
$discount_type = 'amount';
$discount_on_product = 0;
$variation_price = 0;
$delivery_fee_set = isset($address['delivery_fee']);
$delivery_fee = $delivery_fee_set ? $address['delivery_fee'] : 0;

$total = $subtotal + $addon_price;
$discount_amount = $discount_type == 'percent' && $discount > 0 ? (($total - $discount_on_product) * $discount) / 100 : $discount;
$total -= $discount_amount + $discount_on_product;
$tax_included = \App\Models\BusinessSetting::where(['key' => 'tax_included'])->first() ? \App\Models\BusinessSetting::where(['key' => 'tax_included'])->first()->value : 0;
$total_tax_amount = $tax > 0 ? ($total * $tax) / 100 : 0;
$total_tax_amount = $total_tax_amount + $delivery_fee * 0.15;

$tax_a = $total_tax_amount;
if ($tax_included == 1) {
    $tax_a = 0;
}
$total = $total;
if (isset($cart['paid'])) {
    $paid = $cart['paid'];
    $change = $total + $tax_a - $paid;
} else {
    $paid = $total + $tax_a;
    $change = 0;
}

$total = $total + $delivery_fee;
?>
<form action="{{ route('vendor.pos.order') }}" id='order_place' method="post">
    @csrf
    <input type="hidden" name="user_id" id="customer_id">
    <div class="box p-3">
        <dl class="row">
            <dt class="col-6">{{ translate('messages.subtotal') }} : </dt>
            <dd class="col-6 text-right">
                <div class="form-group">
                    <input type="text" class="form-control" name="total_price" id="totalValueInput"
                        value="{{ $subtotal }}" oninput='handleTotalValueChange()'>
                </div>
            </dd>
            {{--
            <dt class="col-6 font-regular">{{ translate('messages.addon') }}:</dt>
            <dd class="col-6 text-right">{{ \App\CentralLogics\Helpers::format_currency($addon_price) }}</dd> --}}

            {{-- <dt class="col-6 font-regular">{{ translate('messages.subtotal') }}

                @if ($tax_included == 1)
                    ({{ translate('messages.TAX_Included') }})
                @endif
                :
            </dt>
            <dd class="col-6 text-right">{{ \App\CentralLogics\Helpers::format_currency($subtotal + $addon_price) }}
            </dd> --}}


            <dt class="col-6 font-regular">{{ translate('messages.discount') }} :</dt>
            <dd class="col-6 text-right">-
                {{ \App\CentralLogics\Helpers::format_currency(round($discount_on_product, 2)) }}</dd>


            <dt class="col-6 font-regular">{{ translate('messages.extra_discount') }} :</dt>
            <dd class="col-6 text-right"><button class="btn btn-sm" type="button" data-toggle="modal"
                    data-target="#add-discount"><i class="tio-edit"></i></button>-
                {{ \App\CentralLogics\Helpers::format_currency(round($discount_amount, 2)) }}</dd>
            @if ($delivery_fee_set)
                <dt class="col-6">{{ translate('messages.delivery_fee') }} :</dt>
                <dd class="col-6 text-right" id="delivery_price">
                    {{ \App\CentralLogics\Helpers::format_currency($delivery_fee, 2) }}
                </dd>
            @endif
            {{-- @if ($tax_included != 1)
            <dt class="col-6 font-regular">{{ translate('messages.vat/tax') }}:</dt>
            <dd class="col-6 text-right"> --}}
            {{-- <button class="btn btn-sm" type="button" data-toggle="modal" data-target="#add-tax"><i class="tio-edit"></i></button>
                + --}}
            {{-- {{\App\CentralLogics\Helpers::format_currency(round($total_tax_amount,2))}}
            </dd>
            @endif --}}
            <dd class="col-12">
                <hr class="m-0">
            </dd>
            <dt class="col-6 font-regular">{{ translate('Total') }}: </dt>
            <dd class="col-6 text-right h4 b" id="totalValueDisplay">
                {{ \App\CentralLogics\Helpers::format_currency(round($total + $tax_a, 2)) }} </dd>
        </dl>
        <div class="pos--payment-options mt-3 mb-3">
            <h5 class="mb-3">{{ translate('messages.Payment Method') }}</h5>
            <ul>

                <li>
                    <label>
                        <input type="radio" name="type" value="cash" hidden="" checked>
                        <span> <i class="tio-money"></i> {{ translate('Cash') }}</span>
                    </label>
                </li>
                <li>
                    <label>
                        <input type="radio" name="type" value="credit_card" hidden="">
                        <span> <i class="tio-credit-card"></i> {{ translate('Credit Card') }}</span>
                    </label>
                </li>
                <li>
                    <label>
                        <input type="radio" name="type" value="pos" hidden>
                        <span><i class="tio-money"></i> {{ translate('POS') }}</span>
                    </label>
                </li>

            </ul>

            @if ($address)
                <h5 class="mt-2">{{ translate('Actions') }}</h5>
                <div>
                    <fieldset class="checkbox-group">
                        <div class="checkbox">
                            <label class="checkbox-wrapper">
                                <input type="checkbox" class="checkbox-input" name="reask_location"
                                    id="reask_location" />
                                <span class="checkbox-tile">
                                    <span class="checkbox-icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50"
                                            aria-label="WhatsApp" role="img" viewBox="0 0 512 512" fill="#000000">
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
                                    <span class="checkbox-label">Customer Location Required from WhatsApp</span>
                                </span>
                            </label>
                        </div>
                    </fieldset>
                </div>
            @endif
        </div>

        <div class="pos--payment-options mt-3 mb-3">
            <div class="d-flex justify-content-between">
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


        <div class="row button--bottom-fixed g-1 bg-white">
            <div class="col-sm-6">
                <button type="submit" class="btn  btn--primary btn-sm btn-block">{{ translate('place_order') }}
                </button>
            </div>
            <div class="col-sm-6">
                <a href="#" class="btn btn--reset btn-sm btn-block"
                    onclick="emptyCart()">{{ translate('Clear Cart') }}</a>
            </div>
        </div>
        {{-- <div class="row pt-2 button--bottom-fixed g-1 bg-white">
            <div class="col-md-6">
                <a href="#" class="btn btn--danger btn-sm btn-block" onclick="emptyCart()"><i
                        class="fa fa-times-circle "></i> {{translate('messages.cancel')}} </a>
            </div>
            <div class="col-md-6">
                <button type="submit" class="btn  btn--primary btn-sm btn-block"><i class="fa fa-shopping-bag"></i>
                    {{translate('messages.order')}} </button>
            </div>
        </div> --}}
    </div>
</form>
<div class="modal fade" id="insertPayableAmount" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-light border-bottom py-3">
                <h5 class="modal-title">{{ translate('messages.payment') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id='payable_store_amount'>
                    @csrf
                    <div class="row">
                        <div class="form-group col-12">
                            <label class="input-label"
                                for="">{{ translate('messages.amount') }}({{ \App\CentralLogics\Helpers::currency_symbol() }})</label>
                            <input type="number" class="form-control" name="paid" min="0" step="0.01"
                                value="{{ $paid }}">
                        </div>
                    </div>
                    <div class="form-group col-12 mb-0">
                        <div class="btn--container justify-content-end">
                            <button class="btn btn-sm btn--primary" type="button" onclick="payableAmount()">
                                {{ translate('messages.submit') }}
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="add-discount" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{ translate('messages.update_discount') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ route('vendor.pos.discount') }}" method="post" class="row">
                    @csrf
                    <div class="form-group col-sm-6">
                        <label for="">{{ translate('messages.discount') }}</label>
                        <input type="number" class="form-control" name="discount" min="0"
                            id="discount_input" value="{{ $discount }}"
                            max="{{ $discount_type == 'percent' ? 100 : 1000000000 }}">
                    </div>
                    <div class="form-group col-sm-6">
                        <label for="">{{ translate('messages.type') }}</label>
                        <select name="type" class="form-control" id="discount_input_type"
                            onchange="document.getElementById('discount_input').max=(this.value=='percent'?100:1000000000);">
                            <option value="amount" {{ $discount_type == 'amount' ? 'selected' : '' }}>
                                {{ translate('messages.amount') }}({{ \App\CentralLogics\Helpers::currency_symbol() }})
                            </option>
                            <option value="percent" {{ $discount_type == 'percent' ? 'selected' : '' }}>
                                {{ translate('messages.percent') }}(%)</option>
                        </select>
                    </div>
                    <div class="form-group col-sm-12">
                        <button class="btn btn-sm btn--primary"
                            type="submit">{{ translate('messages.submit') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- <div class="modal fade" id="add-tax" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{translate('messages.update_tax')}}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{route('vendor.pos.tax')}}" method="POST" class="row" id="order_submit_form">
                    @csrf
                    <div class="form-group col-12">
                        <label for="">{{translate('messages.tax')}}(%)</label>
                        <input type="number" class="form-control" name="tax" min="0">
                    </div>

                    <div class="form-group col-sm-12">
                        <button class="btn btn-sm btn--primary" type="submit">{{translate('messages.submit')}}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div> --}}


<script>
    var form = document.getElementById('order_place');

    function handleTotalValueChange() {
        const totalValueInput = document.getElementById('totalValueInput')
        const totalValueDisplay = document.getElementById('totalValueDisplay')
        const totalValue = parseFloat(totalValueInput.value || 0);
        if (isNaN(totalValue)) return;
        const total = {{ $addon_price - $discount_on_product + $total_tax_amount + $delivery_fee }} + totalValue;
        totalValueDisplay.innerText = total;
    }
    form.addEventListener('submit', (event) => {
        event.preventDefault();
        var customer_id = document.getElementById('customer');
        if (customer_id.value) {
            console.log(customer_id.value);
            document.getElementById('customer_id').value = customer_id.value;
        }
        form.submit();
    })
    // $('#order_place').submit(function(event) {
    // event.preventDefault();
    //     if($('#customer').val())
    //     {
    //         console.log($('#customer').val());
    //         $(this).append('<input type="hidden" name="user_id" value="'+$('#customer').val()+'" /> ');
    //     }
    //     return true;
    // });
</script>
