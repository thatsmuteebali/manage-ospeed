<div class="d-flex flex-wrap justify-content-between statistics--title-area">
    <div class="statistics--title pr-sm-3">
        <h4 class="m-0 mr-1">
            {{ translate('order_statistics') }}
        </h4>
        @php($params = session('dash_params'))
        @if ($params['zone_id'] != 'all')
            @php($zone_name = \App\Models\Zone::where('id', $params['zone_id'])->first()->name)
        @else
            @php($zone_name = translate('All'))
        @endif
        <span class="badge badge-soft--info my-2">{{ translate('messages.zone') }} : {{ $zone_name }}</span>
    </div>
    @php($restaurants = session('restaurants'))
    <div class="statistics--select" style="gap:20px">
        <select class="custom-select" name="restaurant" id="restaurant" onchange="order_stats_update()">
            <option value="">--Select a Restaurant--</option>
            @foreach ($restaurants as $restaurant)
            <option value="{{$restaurant->id}}" @if($restaurant->id == $params['restaurant']) selected @endif>
                {{ $restaurant->name }}
            </option>    
            @endforeach
        </select>
        <select class="custom-select" name="statistics_type" onchange="order_stats_update()">
            <option value="overall" {{ $params['statistics_type'] == 'overall' ? 'selected' : '' }}>
                {{ translate('messages.Overall Statistics') }}
            </option>
            <option value="today" {{ $params['statistics_type'] == 'today' ? 'selected' : '' }}>
                {{ translate("messages.Today's Statistics") }}
            </option>
            <option value="last_7_days" {{ $params['statistics_type'] == 'last_7_days' ? 'selected' : '' }}>
                Last 7 Days
            </option>
            <option value="last_month" {{ $params['statistics_type'] == 'last_month' ? 'selected' : '' }}>
                Last Month
            </option>
        </select>
    </div>
</div>

<div class="row g-2">
    <div class="col-xl-3 col-sm-6">
        <div class="resturant-card dashboard--card bg--2 cursor-pointer"
            onclick="location.href='{{ route('admin.order.list', ['delivered']) }}'">

            <h4 class="title">{{ $data['delivered'] }}</h4>
            <span class="subtitle">{{ translate('messages.delivered') }} {{ translate('messages.orders') }}</span>
            <img class="resturant-icon" src="{{ asset('/assets/admin/img/dashboard/1.png') }}" alt="dashboard">
        </div>
    </div>
    <div class="col-xl-3 col-sm-6">
        <div class="resturant-card dashboard--card bg--3 cursor-pointer"
            onclick="location.href='{{ route('admin.order.list', ['canceled']) }}'">
            <h4 class="title">{{ $data['canceled'] }}</h4>
            <span class="subtitle">{{ translate('messages.canceled') }} {{ translate('messages.orders') }}</span>
            <img class="resturant-icon" src="{{ asset('/assets/admin/img/dashboard/2.png') }}" alt="dashboard">
        </div>
    </div>
    <div class="col-xl-3 col-sm-6">
        <div class="resturant-card dashboard--card bg--5 cursor-pointer"
            onclick="location.href='{{ route('admin.order.list', ['refunded']) }}'">
            <h4 class="title">{{ $data['refunded'] }}</h4>
            <span class="subtitle">{{ translate('messages.refunded') }} {{ translate('messages.orders') }}</span>
            <img class="resturant-icon" src="{{ asset('/assets/admin/img/dashboard/3.png') }}" alt="dashboard">
        </div>
    </div>
    <div class="col-xl-3 col-sm-6">
        <div class="resturant-card dashboard--card bg--14 cursor-pointer"
            onclick="location.href='{{ route('admin.order.list', ['failed']) }}'">
            <h4 class="title">{{ $data['refund_requested'] }}</h4>
            <span class="subtitle">{{ translate('messages.payment') }} {{ translate('messages.failed') }}
                {{ translate('messages.orders') }}</span>
            <img class="resturant-icon" src="{{ asset('/assets/admin/img/dashboard/4.png') }}" alt="dashboard">
        </div>
    </div>
</div>
