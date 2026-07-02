<?php
$address = session()->get('address');

$subtotal = 0;
$addon_price = 0;
$tax = isset($restaurant_data) ? $restaurant_data->tax : 0;
$discount = 0;
$discount_type = 'amount';
$discount_on_product = 0;
$variation_price = 0;
// if(session()->get('address') && count(session()->get('address'))>0 && isset(session()->get('address')['delivery_fee'])){
//     $delivery_fee = session()->get('address')['delivery_fee'];
// }else{
$delivery_fee_set = isset($address['delivery_fee']);
// dd($delivery_fee_set);
$delivery_fee = $delivery_fee_set ? $address['delivery_fee'] : 0;
// }
$total = $subtotal + $addon_price;

$total = $total - $discount_on_product;
$tax_included = \App\Models\BusinessSetting::where(['key' => 'tax_included'])->first() ? \App\Models\BusinessSetting::where(['key' => 'tax_included'])->first()->value : 0;
$total_tax_amount = $tax > 0 ? ($total * $tax) / 100 : 0;
$total_tax_amount = $total_tax_amount + $delivery_fee * 0.15;
$total = $total + $delivery_fee;
$tax_a = $total_tax_amount;
?>

<div class="box p-3">
    <form action="{{ route('admin.pos.order') }}?restaurant_id={{ isset($restaurant_data) ? $restaurant_data->id : '' }}"
        id='order_place' method="post" onkeydown="return event.key != 'Enter';">
        @csrf
        <dl class="row">
            <dt class="col-6">{{ translate('messages.subtotal') }} : </dt>
            <dd class="col-6 text-right">
                <div class="form-group">
                    <input type="text" class="form-control" name="total_price" id="totalValueInput"
                        value="{{ $subtotal }}" oninput='handleTotalValueChange()'>
                </div>
            </dd>
            {{--
        <dt class="col-6">{{ translate('messages.Variation') }}:</dt>
        <dd class="col-6 text-right">{{ \App\CentralLogics\Helpers::format_currency($variation_price ) }}</dd> --}}
            {{-- <dt class="col-6">{{ translate('messages.addon') }}:</dt>
            <dd class="col-6 text-right">{{ \App\CentralLogics\Helpers::format_currency($addon_price) }}</dd> --}}

            {{-- <dt class="col-6">{{ translate('messages.subtotal') }}
            @php($tax_a=$total_tax_amount)
            @if ($tax_included == 1)
            ({{ translate('messages.TAX_Included') }})
            @php($tax_a=0)
            @endif
            :</dt>
        <dd class="col-6 text-right">{{ \App\CentralLogics\Helpers::format_currency($subtotal + $addon_price) }}</dd> --}}

            <dt class="col-6">{{ translate('messages.discount') }} :</dt>
            <dd class="col-6 text-right">
                -{{ \App\CentralLogics\Helpers::format_currency(round($discount_on_product, 2)) }}
            </dd>

            @if ($delivery_fee_set)
                <dt class="col-6">{{ translate('messages.delivery_fee') }} :</dt>
                <dd class="col-6 text-right" id="delivery_price">
                    {{ \App\CentralLogics\Helpers::format_currency($delivery_fee, 2) }}
                </dd>
            @endif

            @if ($tax_included != 1)
                <dt class="col-6">{{ translate('messages.tax') }} : </dt>
                <dd class="col-6 text-right">
                    + {{ \App\CentralLogics\Helpers::format_currency(round($total_tax_amount, 2)) }}
                </dd>
            @endif
            <dt class="col-6 pr-0">
                <hr class="mt-0" />
            </dt>
            <dt class="col-6 pl-0">
                <hr class="mt-0" />
            </dt>
            <dt class="col-6">{{ translate('Total') }}: </dt>
            <dd class="col-6 text-right h4 b" id="totalValueDisplay">
                {{ \App\CentralLogics\Helpers::format_currency(round($total + $tax_a, 2)) }} </dd>
        </dl>
        <!-- Static Data -->

        <input type="hidden" name="user_id" id="customer_id">
        <div class="pos--payment-options mt-3 mb-3">
            <h5 class="mb-3">{{ translate('Payment Method') }}</h5>
            <ul>
                @php($cod = \App\CentralLogics\Helpers::get_business_settings('cash_on_delivery'))
                @if ($cod['status'])
                    <li>
                        <label>
                            <input type="radio" name="type" value="cash_on_delivery" hidden checked>
                            <span><i class="tio-money"></i> {{ translate('Cash') }}</span>
                        </label>
                    </li>
                @endif
                @php($credit_card = \App\CentralLogics\Helpers::get_business_settings('digital_payment'))
                @if ($credit_card['status'])
                    <li>
                        <label>
                            <input type="radio" name="type" value="credit_card" hidden>
                            <span><i class="tio-credit-card"></i> {{ translate('Credit Card') }}</span>
                        </label>
                    </li>
                @endif
                @php($wallet = \App\CentralLogics\Helpers::get_business_settings('wallet_status'))
                @if ($wallet)
                    <li>
                        <label>
                            <input type="radio" name="type" value="wallet" hidden>
                            <span>{{ translate('Wallet') }}</span>
                        </label>
                    </li>
                @endif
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

        <!-- Static Data -->
        <div class="row button--bottom-fixed g-1 bg-white">
            <div class="col-sm-6">
                <button type="submit"
                    class="btn  btn--primary btn-sm btn-block">{{ translate('messages.place_order') }} </button>
            </div>
            <div class="col-sm-6">
                <a href="#" class="btn btn--reset btn-sm btn-block"
                    onclick="emptyCart()">{{ translate('Clear Cart') }}</a>
            </div>
        </div>
    </form>
</div>


<div class="modal fade" id="add-discount" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header border-bottom py-3 bg-light">
                <h5 class="modal-title">{{ translate('messages.update_discount') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ route('admin.pos.discount') }}" method="post" class="row">
                    @csrf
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
                    <div class="form-group col-sm-6">
                        <label for="">{{ translate('messages.discount') }}</label>
                        <input type="number" class="form-control" name="discount" min="0"
                            id="discount_input" value="{{ $discount }}"
                            max="{{ $discount_type == 'percent' ? 100 : 1000000000 }}">
                    </div>
                    <div class="form-group col-sm-12 text-right mb-0">
                        <button class="btn btn-sm btn--primary"
                            type="submit">{{ translate('messages.submit') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="add-tax" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header border-bottom py-3 bg-light">
                <h5 class="modal-title">{{ translate('Update tax') }}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ route('admin.pos.tax') }}" method="POST" class="row" id="order_submit_form">
                    @csrf
                    <div class="form-group col-12">
                        <label for="">{{ translate('messages.tax') }}(%)</label>
                        <input type="number" class="form-control" name="tax" min="0">
                    </div>

                    <div class="form-group col-sm-12 text-right mb-0">
                        <button class="btn btn-sm btn--primary"
                            type="submit">{{ translate('messages.submit') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>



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
</script>
