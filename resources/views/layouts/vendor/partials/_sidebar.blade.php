<div id="sidebarMain" class="d-none">
    <aside
        class="js-navbar-vertical-aside navbar navbar-vertical-aside navbar-vertical navbar-vertical-fixed navbar-expand-xl navbar-bordered">
        <div class="navbar-vertical-container" style="background-color: var(--primary)">
            <!-- Content -->
            <div class="navbar-vertical-content text-capitalize">

                <div class="py-3 text-center">
                    <a class="navbar-brand pt-0 pb-0" href="{{ route('vendor.dashboard') }}" aria-label="Front"
                        class="px-5" class="w-50">
                        <img src="{{ asset('assets/admin/img/Logo-17.webp') }}" alt="Logo" style="width: 60%" />
                    </a>
                </div>

                <ul class="navbar-nav navbar-nav-lg nav-tabs">
                    <!-- Dashboards -->
                    <li class="pt-4"></li>
                    <li class="navbar-vertical-aside-has-menu {{ Request::is('restaurant-panel') ? 'active' : '' }}">
                        <a class="js-navbar-vertical-aside-menu-link nav-link" href="{{ route('vendor.dashboard') }}"
                            title="{{ translate('messages.dashboard') }}">
                            <i class="tio-home-vs-1-outlined nav-icon"></i>
                            <span class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">
                                {{ translate('messages.dashboard') }}
                            </span>
                        </a>
                    </li>
                    <!-- End Dashboards -->

                    @if (\App\CentralLogics\Helpers::employee_module_permission_check('pos'))
                        <!-- POS -->
                        <li
                            class="navbar-vertical-aside-has-menu {{ Request::is('restaurant-panel/pos') ? 'active' : '' }}">
                            <a class="js-navbar-vertical-aside-menu-link nav-link"
                                href="{{ route('vendor.pos.index') }}" title="{{ translate('POS') }}">
                                <i class="tio-shopping nav-icon"></i>
                                <span
                                    class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">{{ translate('messages.pos') }}</span>
                            </a>
                        </li>
                        <!-- End POS -->
                    @endif

                    <!-- Campaign -->

                    <li
                        class="navbar-vertical-aside-has-menu {{ Request::is('restaurant-panel/customers*') ? 'active' : '' }}">
                        <a class="js-navbar-vertical-aside-menu-link nav-link nav-link-toggle" href="javascript:"
                            title="{{ translate('Customers') }}">
                            <i class="tio-image nav-icon"></i>
                            <span
                                class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">{{ translate('messages.customers') }}</span>
                        </a>
                        <ul
                            class="js-navbar-vertical-aside-submenu nav nav-sub {{ Request::is('restaurant-panel/customers*') ? 'd-block' : 'initial-hidden' }}">
                            {{-- <li class="nav-item {{Request::is('restaurant-panel/customers')?'active':''}}">
                                <a class="nav-link " href="{{route('vendor.customers.index')}}" >
                                    <span class="tio-circle nav-indicator-icon"></span>
                                    <span class="text-truncate">{{translate('messages.customers')}}</span>
                                </a>
                            </li> --}}
                            <li
                                class="nav-item {{ Request::is('restaurant-panel/customers/create') ? 'active' : '' }}">
                                <a class="nav-link " href="{{ route('vendor.customers.create') }}">
                                    <span class="tio-circle nav-indicator-icon"></span>
                                    <span class="text-truncate">{{ translate('New Customer') }}</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <!-- End Campaign -->

                    {{-- <li class="nav-item">
                        <small
                            class="nav-subtitle">Promotions</small>
                        <small class="tio-more-horizontal nav-subtitle-replacer"></small>
                    </li> --}}
                    <!-- Campaign -->
                    {{-- @if (\App\CentralLogics\Helpers::employee_module_permission_check('campaign'))
                    <li class="navbar-vertical-aside-has-menu {{Request::is('restaurant-panel/campaign*')?'active':''}}">
                        <a class="js-navbar-vertical-aside-menu-link nav-link nav-link-toggle" href="javascript:" title="{{translate('Campaign')}}">
                            <i class="tio-image nav-icon"></i>
                            <span class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">{{translate('messages.campaign')}}</span>
                        </a>
                        <ul class="js-navbar-vertical-aside-submenu nav nav-sub {{Request::is('restaurant-panel/campaign*')?'d-block':'initial-hidden'}}">
                            <li class="nav-item {{Request::is('restaurant-panel/campaign/list')?'active':''}}">
                                <a class="nav-link " href="{{route('vendor.campaign.list')}}" title="{{translate('messages.basic_campaign')}}">
                                    <span class="tio-circle nav-indicator-icon"></span>
                                    <span class="text-truncate">{{translate('messages.basic_campaign')}}</span>
                                </a>
                            </li>
                            <li class="nav-item {{Request::is('restaurant-panel/campaign/item/list')?'active':''}}">
                                <a class="nav-link " href="{{route('vendor.campaign.itemlist')}}" title="{{translate('messages.food_campaign')}}">
                                    <span class="tio-circle nav-indicator-icon"></span>
                                    <span class="text-truncate">{{translate('food_campaign')}}</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                    @endif --}}
                    <!-- End Campaign -->


                    <!-- Coupon -->
                    {{-- @if (\App\CentralLogics\Helpers::employee_module_permission_check('coupon'))
                <li class="navbar-vertical-aside-has-menu {{ Request::is('restaurant-panel/coupon*') ? 'active' : '' }}">
                <a class="js-navbar-vertical-aside-menu-link nav-link"
                    href="{{ route('vendor.coupon.add-new') }}"
                    title="{{ translate('messages.coupons') }}">
                    <i class="tio-ticket nav-icon"></i>
                    <span
                        class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">{{ translate('messages.coupons') }}</span>
                </a>
                </li>
                @endif --}}
                    <!-- End Coupon -->


                    @if (\App\CentralLogics\Helpers::employee_module_permission_check('order'))
                        <li class="nav-item">
                            <small class="nav-subtitle"
                                title="{{ translate('messages.order') }} {{ translate('messages.section') }}">{{ translate('messages.order') }}
                                {{ translate('messages.management') }}</small>
                            <small class="tio-more-horizontal nav-subtitle-replacer"></small>
                        </li>

                        <!-- Order -->
                        <li
                            class="navbar-vertical-aside-has-menu {{ Request::is('restaurant-panel/order*') && Request::is('restaurant-panel/order/subscription*') == false && Route::is('vendor.order.tracking') == false ? 'active' : '' }}">
                            <a class="js-navbar-vertical-aside-menu-link nav-link nav-link-toggle" href="javascript:"
                                title="{{ translate('messages.orders') }}">
                                <i class="tio-shopping-cart nav-icon"></i>
                                <span class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">
                                    {{ translate('messages.orders') }}
                                </span>
                            </a>


                            @php($data = 0)
                            @php($restaurant = \App\CentralLogics\Helpers::get_restaurant_data())
                            @if (
                                ($restaurant->restaurant_model == 'subscription' &&
                                    isset($restaurant->restaurant_sub) &&
                                    $restaurant->restaurant_sub->self_delivery == 1) ||
                                    ($restaurant->restaurant_model == 'commission' && $restaurant->self_delivery_system == 1))
                                @php($data = 1)
                            @endif
                            <ul
                                class="js-navbar-vertical-aside-submenu nav nav-sub {{ Request::is('restaurant-panel/order*') && Request::is('restaurant-panel/order/subscription*') == false && Route::is('vendor.order.tracking') == false ? 'd-block' : 'initial-hidden' }}">
                                <li
                                    class="nav-item {{ Request::is('restaurant-panel/order/list/all') ? 'active' : '' }}">
                                    <a class="nav-link" href="{{ route('vendor.order.list', ['all']) }}"
                                        title="{{ translate('messages.all') }} {{ translate('messages.order') }}">
                                        <span class="tio-circle nav-indicator-icon"></span>
                                        <span class="text-truncate sidebar--badge-container">
                                            {{ translate('messages.all') }}
                                            <span class="badge badge-soft-info badge-pill ml-1">
                                                {{ \App\Models\Order::whereIn('restaurant_id', \App\CentralLogics\Helpers::get_restaurants_ids())->where(function ($query) use ($data) {
                                                        return $query->whereNotIn(
                                                                'order_status',
                                                                config('order_confirmation_model') == 'restaurant' || $data
                                                                    ? ['failed', 'canceled', 'refund_requested', 'refunded']
                                                                    : ['pending', 'failed', 'canceled', 'refund_requested', 'refunded'],
                                                            )->orWhere(function ($query) {
                                                                return $query->where('order_status', 'pending')->where('order_type', 'take_away');
                                                            });
                                                    })->Notpos()->HasSubscriptionToday()->count() }}
                                            </span>
                                        </span>
                                    </a>
                                </li>
                                <li
                                    class="nav-item {{ Request::is('restaurant-panel/order/list/pending') ? 'active' : '' }}">
                                    <a class="nav-link " href="{{ route('vendor.order.list', ['pending']) }}"
                                        title="{{ translate('messages.pending') }}">
                                        <span class="tio-circle nav-indicator-icon"></span>
                                        <span class="text-truncate sidebar--badge-container">
                                            {{ translate('messages.pending') }}
                                            {{ config('order_confirmation_model') == 'restaurant' || $data ? '' : translate('messages.take_away') }}
                                            <span class="badge badge-soft-success badge-pill ml-1">
                                                @if (config('order_confirmation_model') == 'restaurant' || $data)
                                                    {{ \App\Models\Order::where('order_status', 'pending')->whereIn('restaurant_id', \App\CentralLogics\Helpers::get_restaurants_ids())->Notpos()->HasSubscriptionToday()->OrderScheduledIn(30)->count() }}
                                                @else
                                                    {{ \App\Models\Order::where(['order_status' => 'pending', 'order_type' => 'take_away'])->whereIn('restaurant_id', \App\CentralLogics\Helpers::get_restaurants_ids())->Notpos()->HasSubscriptionToday()->OrderScheduledIn(30)->count() }}
                                                @endif
                                            </span>
                                        </span>
                                    </a>
                                </li>

                                <li
                                    class="nav-item {{ Request::is('restaurant-panel/order/list/confirmed') ? 'active' : '' }}">
                                    <a class="nav-link " href="{{ route('vendor.order.list', ['confirmed']) }}"
                                        title="{{ translate('messages.confirmed') }}">
                                        <span class="tio-circle nav-indicator-icon"></span>
                                        <span class="text-truncate sidebar--badge-container">
                                            {{ translate('messages.confirmed') }}
                                            <span class="badge badge-soft-success badge-pill ml-1">
                                                {{ \App\Models\Order::whereIn('order_status', ['confirmed', 'accepted'])->Notpos()->whereNotNull('confirmed')->whereIn('restaurant_id', \App\CentralLogics\Helpers::get_restaurants_ids())->HasSubscriptionToday()->OrderScheduledIn(30)->count() }}
                                            </span>
                                        </span>
                                    </a>
                                </li>

                                <li
                                    class="nav-item {{ Request::is('restaurant-panel/order/list/cooking') ? 'active' : '' }}">
                                    <a class="nav-link" href="{{ route('vendor.order.list', ['cooking']) }}"
                                        title="{{ translate('messages.cooking') }}">
                                        <span class="tio-circle nav-indicator-icon"></span>
                                        <span class="text-truncate sidebar--badge-container">
                                            {{ translate('messages.cooking') }}
                                            <span class="badge badge-soft-info badge-pill ml-1">
                                                {{ \App\Models\Order::where(['order_status' => 'processing'])->whereIn('restaurant_id', \App\CentralLogics\Helpers::get_restaurants_ids())->HasSubscriptionToday()->Notpos()->count() }}
                                            </span>
                                        </span>
                                    </a>
                                </li>
                                <li
                                    class="nav-item {{ Request::is('restaurant-panel/order/list/ready_for_delivery') ? 'active' : '' }}">
                                    <a class="nav-link"
                                        href="{{ route('vendor.order.list', ['ready_for_delivery']) }}"
                                        title="{{ translate('Ready For Delivery') }}">
                                        <span class="tio-circle nav-indicator-icon"></span>
                                        <span class="text-truncate sidebar--badge-container">
                                            {{ translate('messages.ready_for_delivery') }}
                                            <span class="badge badge-soft-info badge-pill ml-1">
                                                {{ \App\Models\Order::where(['order_status' => 'handover'])->whereIn('restaurant_id', \App\CentralLogics\Helpers::get_restaurants_ids())->HasSubscriptionToday()->Notpos()->count() }}
                                            </span>
                                        </span>
                                    </a>
                                </li>
                                <li
                                    class="nav-item {{ Request::is('restaurant-panel/order/list/food_on_the_way') ? 'active' : '' }}">
                                    <a class="nav-link" href="{{ route('vendor.order.list', ['food_on_the_way']) }}"
                                        title="{{ translate('Food On The Way') }}">
                                        <span class="tio-circle nav-indicator-icon"></span>
                                        <span class="text-truncate sidebar--badge-container">
                                            {{ translate('messages.food_on_the_way') }}
                                            <span class="badge badge-soft-info badge-pill ml-1">
                                                {{ \App\Models\Order::where(['order_status' => 'picked_up'])->whereIn('restaurant_id', \App\CentralLogics\Helpers::get_restaurants_ids())->HasSubscriptionToday()->Notpos()->count() }}
                                            </span>
                                        </span>
                                    </a>
                                </li>
                                <li
                                    class="nav-item {{ Request::is('restaurant-panel/order/list/delivered') ? 'active' : '' }}">
                                    <a class="nav-link " href="{{ route('vendor.order.list', ['delivered']) }}"
                                        title="{{ translate('Delivered') }}">
                                        <span class="tio-circle nav-indicator-icon"></span>
                                        <span class="text-truncate sidebar--badge-container">
                                            {{ translate('messages.delivered') }}
                                            <span class="badge badge-soft-success badge-pill ml-1">
                                                {{ \App\Models\Order::where(['order_status' => 'delivered'])->whereIn('restaurant_id', \App\CentralLogics\Helpers::get_restaurants_ids())->HasSubscriptionToday()->Notpos()->count() }}
                                            </span>
                                        </span>
                                    </a>
                                </li>
                                <li
                                    class="nav-item {{ Request::is('restaurant-panel/order/list/refunded') ? 'active' : '' }}">
                                    <a class="nav-link " href="{{ route('vendor.order.list', ['refunded']) }}"
                                        title="{{ translate('Refunded') }}">
                                        <span class="tio-circle nav-indicator-icon"></span>
                                        <span class="text-truncate sidebar--badge-container">
                                            {{ translate('messages.refunded') }}
                                            <span class="badge badge-soft-danger bg-light badge-pill ml-1">
                                                {{ \App\Models\Order::Refunded()->whereIn('restaurant_id', \App\CentralLogics\Helpers::get_restaurants_ids())->HasSubscriptionToday()->Notpos()->count() }}
                                            </span>
                                        </span>
                                    </a>
                                </li>
                                <li
                                    class="nav-item {{ Request::is('restaurant-panel/order/list/refund_requested') ? 'active' : '' }}">
                                    <a class="nav-link "
                                        href="{{ route('vendor.order.list', ['refund_requested']) }}"
                                        title="{{ translate('refund_requested') }}">
                                        <span class="tio-circle nav-indicator-icon"></span>
                                        <span class="text-truncate sidebar--badge-container">
                                            {{ translate('messages.refund_requested') }}
                                            <span class="badge badge-soft-danger bg-light badge-pill ml-1">
                                                {{ \App\Models\Order::Refund_requested()->whereIn('restaurant_id', \App\CentralLogics\Helpers::get_restaurants_ids())->Notpos()->count() }}
                                            </span>
                                        </span>
                                    </a>
                                </li>
                                <li
                                    class="nav-item {{ Request::is('restaurant-panel/order/list/scheduled') ? 'active' : '' }}">
                                    <a class="nav-link" href="{{ route('vendor.order.list', ['scheduled']) }}"
                                        title="{{ translate('messages.scheduled') }}">
                                        <span class="tio-circle nav-indicator-icon"></span>
                                        <span class="text-truncate sidebar--badge-container">
                                            {{ translate('messages.scheduled') }}
                                            <span class="badge badge-soft-info badge-pill ml-1">
                                                {{ \App\Models\Order::whereIn('restaurant_id', \App\CentralLogics\Helpers::get_restaurants_ids())->Notpos()->HasSubscriptionToday()->Scheduled()->where(function ($q) use ($data) {
                                                        if (config('order_confirmation_model') == 'restaurant' || $data) {
                                                            $q->whereNotIn('order_status', ['failed', 'canceled', 'refund_requested', 'refunded']);
                                                        } else {
                                                            $q->whereNotIn('order_status', ['pending', 'failed', 'canceled', 'refund_requested', 'refunded'])->orWhere(
                                                                function ($query) {
                                                                    $query->where('order_status', 'pending')->where('order_type', 'take_away');
                                                                },
                                                            );
                                                        }
                                                    })->count() }}
                                            </span>
                                        </span>
                                    </a>
                                </li>
                            </ul>
                        </li>

                        <li class="navbar-vertical-aside-has-menu {{ Route::is('vendor.order.tracking') ? 'active' : '' }}">
                            <a class="js-navbar-vertical-aside-menu-link nav-link" href="{{ route('vendor.order.tracking') }}" title="Order Tracking">
                                <i class="fas fa-truck nav-icon"></i>
                                <span class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">
                                    {{ translate('messages.order_tracking') }}
                                </span>
                            </a>
                        </li>

                        {{-- @endif --
                        {{-- @if ($restaurant->order_subscription_active == 1 ||
    \App\Models\Order::where('restaurant_id', \App\CentralLogics\Helpers::get_restaurant_id())->whereNotNull('subscription_id')->count() > 0) --}}
                        {{-- <li class="navbar-vertical-aside-has-menu {{ Request::is('restaurant-panel/order/subscription*') ? 'active' : '' }}">
                        <a class="js-navbar-vertical-aside-menu-link nav-link" href="{{ route('vendor.order.subscription.index') }}" title="{{ translate('messages.order') }} {{ translate('messages.subscriptiona') }}">
                            <i class="tio-appointment nav-icon"></i>
                            <span class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">
                                {{ translate('messages.order') }}  {{ translate('messages.subscription') }} </span>
                        </a>
                    </li> --}}
                        {{-- @endif --}}

                        <!-- End Order -->
                    @endif
                    {{-- <li class="nav-item">
                        <small
                            class="nav-subtitle">{{translate('messages.food')}} {{translate('messages.management')}}</small>
                        <small class="tio-more-horizontal nav-subtitle-replacer"></small>
                    </li> --}}
                    <!-- End AddOn -->
                    {{-- @if (\App\CentralLogics\Helpers::employee_module_permission_check('food'))
                    <li class="navbar-vertical-aside-has-menu {{Request::is('restaurant-panel/category*')?'active':''}}">
                        <a class="js-navbar-vertical-aside-menu-link nav-link nav-link-toggle"
                            href="javascript:" title="{{translate('messages.categories')}}"
                        >
                            <i class="tio-category nav-icon"></i>
                            <span
                                class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">{{translate('messages.categories')}}</span>
                        </a>
                        <ul class="js-navbar-vertical-aside-submenu nav nav-sub {{Request::is('restaurant-panel/category*')?'d-block':'initial-hidden'}}">
                            <li class="nav-item {{Request::is('restaurant-panel/category/list')?'active':''}}">
                                <a class="nav-link " href="{{route('vendor.category.add')}}"
                                    title="{{translate('messages.category')}}">
                                    <span class="tio-circle nav-indicator-icon"></span>
                                    <span class="text-truncate">{{translate('messages.category')}}</span>
                                </a>
                            </li>

                            <li class="nav-item {{Request::is('restaurant-panel/category/sub-category-list')?'active':''}}">
                                <a class="nav-link " href="{{route('vendor.category.add-sub-category')}}"
                                    title="{{translate('messages.sub_category')}}">
                                    <span class="tio-circle nav-indicator-icon"></span>
                                    <span class="text-truncate">{{translate('messages.sub_category')}}</span>
                                </a>
                            </li>
                        </ul>
                    </li> --}}
                    <!-- Food -->
                    {{-- <li class="navbar-vertical-aside-has-menu {{Request::is('restaurant-panel/food*')?'active':''}}">
                        <a class="js-navbar-vertical-aside-menu-link nav-link nav-link-toggle" href="javascript:" title="{{translate('Food')}}"
                        >
                            <i class="tio-premium-outlined nav-icon"></i>
                            <span
                                class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">{{translate('messages.foods')}}</span>
                        </a>
                        <ul class="js-navbar-vertical-aside-submenu nav nav-sub {{Request::is('restaurant-panel/food*')?'d-block':'initial-hidden'}}">
                            <li class="nav-item {{Request::is('restaurant-panel/food/add-new')?'active':''}}">
                                <a class="nav-link " href="{{route('vendor.food.add-new')}}"
                                     title="{{translate('Add New Food')}}">
                                    <span class="tio-circle nav-indicator-icon"></span>
                                    <span
                                        class="text-truncate">{{translate('messages.add')}} {{translate('messages.new')}}</span>
                                </a>
                            </li>
                            <li class="nav-item {{Request::is('restaurant-panel/food/list')?'active':''}}">
                                <a class="nav-link " href="{{route('vendor.food.list')}}"  title="{{translate('Food List')}}">
                                    <span class="tio-circle nav-indicator-icon"></span>
                                    <span class="text-truncate">{{translate('messages.list')}}</span>
                                </a>
                            </li>
                            @if (\App\CentralLogics\Helpers::get_restaurant_data()->food_section)
                            <li class="nav-item {{Request::is('restaurant-panel/food/bulk-import')?'active':''}}">
                                <a class="nav-link " href="{{route('vendor.food.bulk-import')}}"
                                     title="{{translate('Bulk Import')}}">
                                    <span class="tio-circle nav-indicator-icon"></span>
                                    <span class="text-truncate text-capitalize">{{translate('messages.bulk_import')}}</span>
                                </a>
                            </li>
                            <li class="nav-item {{Request::is('restaurant-panel/food/bulk-export')?'active':''}}">
                                <a class="nav-link " href="{{route('vendor.food.bulk-export-index')}}"
                                     title="{{translate('Bulk Export')}}">
                                    <span class="tio-circle nav-indicator-icon"></span>
                                    <span class="text-truncate text-capitalize">{{translate('messages.bulk_export')}}</span>
                                </a>
                            </li>
                            @endif
                        </ul>
                    </li> --}}
                    <!-- End Food -->
                    {{-- @endif --}}
                    <!-- AddOn -->
                    {{-- @if (\App\CentralLogics\Helpers::employee_module_permission_check('addon'))
                    <li class="navbar-vertical-aside-has-menu {{Request::is('restaurant-panel/addon*')?'active':''}}">
                        <a class="js-navbar-vertical-aside-menu-link nav-link"
                            href="{{route('vendor.addon.add-new')}}" title="{{translate('messages.addons')}}"
                        >
                            <i class="tio-add-circle-outlined nav-icon"></i>
                            <span class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">
                                {{translate('messages.addons')}}
                            </span>
                        </a>
                    </li>
                    @endif --}}

                    <!-- DeliveryMan -->
                    {{-- @if (\App\CentralLogics\Helpers::employee_module_permission_check('deliveryman'))
                        <li class="nav-item">
                            <small class="nav-subtitle"
                                   title="{{translate('messages.deliveryman')}} {{translate('messages.section')}}">{{translate('messages.deliveryman')}} {{translate('messages.management')}}</small>
                            <small class="tio-more-horizontal nav-subtitle-replacer"></small>
                        </li>
                        <li class="navbar-vertical-aside-has-menu {{Request::is('restaurant-panel/delivery-man/add')?'active':''}}">
                            <a class="js-navbar-vertical-aside-menu-link nav-link"
                               href="{{route('vendor.delivery-man.add')}}"
                               title="{{translate('messages.add_delivery_man')}}"
                            >
                                <i class="tio-running nav-icon"></i>
                                <span class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">
                                    {{translate('messages.add_delivery_man')}}
                                </span>
                            </a>
                        </li>

                        <li class="navbar-vertical-aside-has-menu {{Request::is('restaurant-panel/delivery-man/list')?'active':''}}">
                            <a class="js-navbar-vertical-aside-menu-link nav-link"
                               href="{{route('vendor.delivery-man.list')}}"
                               title="{{translate('messages.deliveryman')}} {{translate('messages.list')}}"
                            >
                                <i class="tio-filter-list nav-icon"></i>
                                <span class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">
                                    {{translate('messages.deliverymen')}} {{translate('messages.list')}}
                                </span>
                            </a>
                        </li> --}}

                    {{-- <li class="navbar-vertical-aside-has-menu {{Request::is('restaurant-panel/delivery-man/reviews/list')?'active':''}}">
                            <a class="js-navbar-vertical-aside-menu-link nav-link"
                               href="{{route('vendor.delivery-man.reviews.list')}}" title="{{translate('messages.reviews')}}"
                            >
                                <i class="tio-star-outlined nav-icon"></i>
                                <span class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">
                                    {{translate('messages.reviews')}}
                                </span>
                            </a>
                        </li> --}}
                    {{-- @endif --}}
                    <!-- End DeliveryMan -->


                    <!-- Business Section-->
                    {{-- <li class="nav-item">
                        <small class="nav-subtitle"
                                title="{{translate('messages.business')}} {{translate('messages.section')}}">{{translate('messages.business')}} {{translate('messages.management')}}</small>
                        <small class="tio-more-horizontal nav-subtitle-replacer"></small>
                    </li> --}}

                    {{-- @if (\App\CentralLogics\Helpers::employee_module_permission_check('restaurant_setup'))
                    <li class="navbar-vertical-aside-has-menu {{Request::is('restaurant-panel/business-settings/restaurant-setup')?'active':''}}">
                        <a class="nav-link " href="{{route('vendor.business-settings.restaurant-setup')}}" title="{{translate('messages.restaurant')}} {{translate('messages.config')}}"
                        >
                            <span class="tio-settings nav-icon"></span>
                            <span
                                class="text-truncate">{{translate('messages.restaurant')}} {{translate('messages.config')}}</span>
                        </a>
                    </li>
                    @endif --}}

                    {{-- @if (\App\CentralLogics\Helpers::employee_module_permission_check('my_shop'))
                    <li class="navbar-vertical-aside-has-menu {{Request::is('restaurant-panel/restaurant/view')?'active':''}}">
                        <a class="js-navbar-vertical-aside-menu-link nav-link"
                            href="{{route('vendor.shop.view')}}"
                            title="{{translate('My Resturant')}}">
                            <i class="tio-home nav-icon"></i>
                            <span class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">
                                {{translate('messages.my_shop')}}
                            </span>
                        </a>
                    </li> --}}
                    @if (
                        \App\CentralLogics\Helpers::employee_module_permission_check('subscription') &&
                            \App\CentralLogics\Helpers::get_restaurant_data()->restaurant_model != 'commission')
                        <li
                            class="navbar-vertical-aside-has-menu {{ Request::is('restaurant-panel/subscription*') ? 'active' : '' }}">
                            <a class="js-navbar-vertical-aside-menu-link nav-link"
                                href="{{ route('vendor.subscription.subscription') }}"
                                title="{{ translate('My Subscriptions') }}">
                                <i class="tio-crown nav-icon"></i>
                                <span class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">
                                    {{ translate('messages.My Subscriptions') }}
                                </span>
                            </a>
                        </li>
                    @endif
                    {{-- @endif --}}

                    {{-- @if (\App\CentralLogics\Helpers::employee_module_permission_check('bank_info'))
                    <!-- Business Settings -->
                    <li class="navbar-vertical-aside-has-menu {{Request::is('restaurant-panel/profile*')?'active':''}}">
                        <a class="js-navbar-vertical-aside-menu-link nav-link"
                            href="{{route('vendor.profile.bankView')}}"
                            title="{{translate('messages.my')}} {{translate('messages.bank_info')}}">
                            <i class="tio-shop nav-icon"></i>
                            <span class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">
                                {{translate('messages.my')}} {{translate('messages.bank_info')}}
                            </span>
                        </a>
                    </li>
                    @endif --}}


                    {{-- @if (\App\CentralLogics\Helpers::employee_module_permission_check('wallet'))
                    <!-- RestaurantWallet -->
                    <li class="navbar-vertical-aside-has-menu {{Request::is('restaurant-panel/wallet*')?'active':''}}">
                        <a class="js-navbar-vertical-aside-menu-link nav-link" href="{{route('vendor.wallet.index')}}" title="{{translate('messages.my')}} {{translate('messages.wallet')}}"
                        >
                            <i class="tio-table nav-icon"></i>
                            <span
                                class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">{{translate('messages.my')}} {{translate('messages.wallet')}}</span>
                        </a>
                    </li>
                    @endif --}}
                    <!-- End RestaurantWallet -->
                    {{-- @if (\App\CentralLogics\Helpers::employee_module_permission_check('reviews'))
                    <li class="navbar-vertical-aside-has-menu {{Request::is('restaurant-panel/reviews')?'active':''}}">
                        <a class="js-navbar-vertical-aside-menu-link nav-link"
                            href="{{route('vendor.reviews')}}" title="{{translate('messages.reviews')}}"
                        >
                            <i class="tio-star-outlined nav-icon"></i>
                            <span class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">
                                {{translate('messages.reviews')}}
                            </span>
                        </a>
                    </li>
                    @endif --}}
                    <!-- End RestaurantWallet -->
                    {{-- @if (\App\CentralLogics\Helpers::employee_module_permission_check('chat'))
                    <li class="navbar-vertical-aside-has-menu {{Request::is('restaurant-panel/message*')?'active':''}}">
                        <a class="js-navbar-vertical-aside-menu-link nav-link"
                            href="{{route('vendor.message.list')}}" title="{{translate('messages.chat')}}"
                        >
                            <i class="tio-chat nav-icon"></i>
                            <span class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">
                                {{translate('messages.chat')}}
                            </span>
                        </a>
                    </li>
                    @endif --}}
                    <!-- End Business Settings -->

                    <!-- Employee-->
                    <li class="nav-item">
                        <small class="nav-subtitle"
                            title="{{ translate('messages.Report') }} {{ translate('messages.section') }}">{{ translate('messages.Report') }}
                            {{ translate('messages.section') }}</small>
                        <small class="tio-more-horizontal nav-subtitle-replacer"></small>
                    </li>

                    @if (\App\CentralLogics\Helpers::employee_module_permission_check('report'))
                        <li
                            class="navbar-vertical-aside-has-menu {{ Request::is('vendor/report/expense-report') ? 'active' : '' }}">
                            <a class="nav-link " href="{{ route('vendor.report.expense-report') }}"
                                title="{{ translate('messages.expense_report') }}">
                                <span class="tio-money nav-icon"></span>
                                <span class="text-truncate">{{ translate('messages.expense_report') }}</span>
                            </a>
                        </li>
                    @endif
                    <!-- Employee-->
                    {{-- <li class="nav-item">
                        <small class="nav-subtitle" title="{{translate('messages.employee')}} {{translate('messages.section')}}">{{translate('messages.employee')}} {{translate('messages.section')}}</small>
                        <small class="tio-more-horizontal nav-subtitle-replacer"></small>
                    </li> --}}

                    {{-- @if (\App\CentralLogics\Helpers::employee_module_permission_check('custom_role'))
                    <li class="navbar-vertical-aside-has-menu {{Request::is('restaurant-panel/custom-role*')?'active':''}}">
                        <a class="js-navbar-vertical-aside-menu-link nav-link" href="{{route('vendor.custom-role.create')}}"
                        title="{{translate('messages.employee')}} {{translate('messages.Role')}}">
                            <i class="tio-incognito nav-icon"></i>
                            <span
                                class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">{{translate('messages.employee')}} {{translate('messages.Role')}}</span>
                        </a>
                    </li>
                    @endif --}}

                    {{-- @if (\App\CentralLogics\Helpers::employee_module_permission_check('employee'))
                    <li class="navbar-vertical-aside-has-menu {{Request::is('restaurant-panel/employee*')?'active':''}}">
                        <a class="js-navbar-vertical-aside-menu-link nav-link nav-link-toggle" href="javascript:"
                        title="{{translate('messages.employees')}}">
                            <i class="tio-user nav-icon"></i>
                            <span
                                class="navbar-vertical-aside-mini-mode-hidden-elements text-truncate">{{translate('messages.employees')}}</span>
                        </a>
                        <ul class="js-navbar-vertical-aside-submenu nav nav-sub {{Request::is('restaurant-panel/employee*')?'d-block':'initial-hidden'}}">
                            <li class="nav-item {{Request::is('restaurant-panel/employee/add-new')?'active':''}}">
                                <a class="nav-link " href="{{route('vendor.employee.add-new')}}" title="{{translate('messages.add')}} {{translate('messages.new')}} {{translate('messages.Employee')}}">
                                    <span class="tio-circle nav-indicator-icon"></span>
                                    <span class="text-truncate">{{translate('messages.add')}} {{translate('messages.new')}} {{translate('messages.employee')}}</span>
                                </a>
                            </li>
                            <li class="nav-item {{Request::is('restaurant-panel/employee/list')?'active':''}}">
                                <a class="nav-link " href="{{route('vendor.employee.list')}}" title="{{translate('messages.Employee')}} {{translate('messages.list')}}">
                                    <span class="tio-circle nav-indicator-icon"></span>
                                    <span class="text-truncate">{{translate('messages.list')}}</span>
                                </a>
                            </li>

                        </ul>
                    </li>
                    @endif --}}
                    <!-- End Employee -->

                    <li class="nav-item pt-100px">

                    </li>
                </ul>
            </div>
            <!-- End Content -->
        </div>
    </aside>
</div>

<div id="sidebarCompact" class="d-none">

</div>


{{-- <script>
    $(document).ready(function () {
        $('.navbar-vertical-content').animate({
            scrollTop: $('#scroll-here').offset().top
        }, 'slow');
    });
</script> --}}
<audio id = "schedule_notification_audio">
    <source src = "{{ asset('assets/admin/sound/schedule_at.mp3') }}" type = "audio/mpeg">
</audio>
<script>
    $(window).on('load', function() {

        var scheduleNotificationAudio = document.getElementById("schedule_notification_audio");
        $("#closeModel").on('click', function(e) {
            scheduleNotificationAudio.pause();
        })
        setInterval(async () => {
            // $('#schedule_order_modal').modal('show');
            const res = await fetch('{{ route('vendor.order.paid_orders_count') }}');
            const {
                orders_count,
                scheduled_order,
                orders
            } = await res.json();
            let modalCounter = 0;
            console.log("scheduled_order", scheduled_order, "orders", orders)

            function displayOrderInModal(element, modalTitle) {
                modalCounter++;
                const modalId = `schedule_order_modal_${modalCounter}`;
                const modalHtml = `
                        <div class="modal fade" id="${modalId}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" data-backdrop="static">
                            <div class="modal-dialog modal-dialog-centered" role="document">
                                <div class="modal-content">
                                    <div class="modal-header pb-2" style="background-color: #732d83">
                                        <i class="fa-regular fa-clock text-white px-1"></i>
                                        <h4 class="modal-title text-light" id="schedule_order_label">{{ translate('Order Alert') }}</h4>
                                        <button id="closeModel" type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body" id="schedule_order_body">
                                        <h5 id="schedule_order_description" class="font-bold text-dark "></h5>
                                        <h4 class="mt-1 mb-0 font-bold" id="schedule_order_orderId"></h4>
                                        <div class="mt-1 schedule_order_scheduled">
                                            <span class="f ">{{ translate('Schedule at : ') }} </span>
                                            <span class="px-1 text-primary" id="schedule_order_scheduled" style="background-color: #e7f3ff"></span>
                                        </div>
                                        <div class="my-2">
                                            <i class="fa-solid fa-store px-0"></i>
                                            <span>{{ translate('Restaurant : ') }}</span>
                                            <span class="px-1 text-success" id="schedule_order_restaurant" style="background-color: #f3faff"></span>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-primary bg-orange" style="background-color: orange; border-color: orange">
                                            {{ translate('See_Order') }}
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;

                $('body').append(modalHtml);

                scheduleNotificationAudio.pause();
                scheduleNotificationAudio.play();
                const restaurant_name = element.restaurant.name;

                $(`#${modalId} .modal-title`).text(modalTitle);
                $(`#${modalId} #schedule_order_orderId`).text("Order ID #" + element.id);

                if (element.scheduled && element.scheduled_notification_sent == 1) {
                    const formattedDateTime = getFormattedDateTime(element.schedule_at);
                    $(`#${modalId} #schedule_order_scheduled`).text(formattedDateTime);
                    $(`#${modalId} #schedule_order_description`).text(
                        `{{ translate('Hurray ! 🚀🚀 Be ready to have a blast ! You have scheduled an order 🤩') }}`
                    );
                    $(`#${modalId} #schedule_order_label`).text(
                        `{{ translate('Scheduled Order Alert') }}`);
                    $(`#${modalId} .schedule_order_scheduled`)
                        .show();
                } else {
                    if (element.scheduled) {
                        $(`#${modalId} #schedule_order_description`).text(
                            `{{ translate('New Scheduled Order Placed') }}`);
                        const formattedDateTime = getFormattedDateTime(element.schedule_at);
                        $(`#${modalId} #schedule_order_scheduled`).text(formattedDateTime);
                    } else {
                        $(`#${modalId} #schedule_order_description`).text(
                            `{{ translate('New Order Placed') }}`);
                        $(`#${modalId} .schedule_order_scheduled`)
                            .hide();
                    }
                    $(`#${modalId} #schedule_order_label`).text(
                        `{{ translate('New Order Alert') }}`);
                }

                $(`#${modalId} #schedule_order_restaurant`).text(restaurant_name);

                const orderDetailsURL = '{{ route('vendor.order.details', ['id' => ':id']) }}';
                const dynamicURL = orderDetailsURL.replace(':id', element.id);
                $(`#${modalId} .modal-footer .btn-primary`).attr('onclick',
                    `redirectToOrder('${dynamicURL}')`);

                $(`#${modalId}`).modal('show');
            }


            function getFormattedDateTime(schedule_at) {
                let dateTime = new Date(schedule_at);
                let day = dateTime.getDate();
                let month = dateTime.toLocaleString('en-US', {
                    month: 'short'
                });
                let year = dateTime.getFullYear();
                let hours = dateTime.getHours();
                let minutes = dateTime.getMinutes();
                return `${day} ${month} ${year} ${hours}:${minutes.toString().padStart(2, '0')}`;
            }

            // For regular orders
            if (orders && orders.length > 0) {
                orders.forEach(element => {
                    displayOrderInModal(element, 'Order Alert');
                });
            }

            // For scheduled orders
            if (scheduled_order && scheduled_order.length > 0) {
                scheduled_order.forEach(element => {
                    displayOrderInModal(element, 'Scheduled Order Alert');
                });
            }

        }, 3000);
    });
</script>
@push('script_2')
    <script>
        $(window).on('load', function() {
            if ($(".navbar-vertical-content li.active").length) {
                $('.navbar-vertical-content').animate({
                    scrollTop: $(".navbar-vertical-content li.active").offset().top - 150
                }, 100);
            }


        });

        function redirectToOrder(url) {
            window.location.href = url; // Redirects to the specified URL
        }
    </script>

    {{-- <script>
        function redirectToOrder(url) {
            window.location.href = url; // Redirects to the specified URL
        }
        window.onload = () => {
            document.querySelector('#paid_orders_count').innerText = localStorage.getItem('paid_order_count') || 0;

            // $('#schedule_order_modal').modal('show');
        }
        var scheduleNotificationAudio = document.getElementById("schedule_notification_audio");
        $("#closeModel").on('click', function(e) {
            scheduleNotificationAudio.pause();
        })
        setInterval(async () => {
            // $('#schedule_order_modal').modal('show');
            const prevOrders = parseInt(localStorage.getItem('paid_order_count') || 0);
            const res = await fetch('{{ route('admin.order.paid_orders_count') }}');
            const {
                orders_count,
                scheduled_order,
            } = await res.json();
            if (scheduled_order && scheduled_order.length > 0) {
                scheduled_order.forEach(element => {
                    scheduleNotificationAudio.pause();
                    scheduleNotificationAudio.play();
                    const restaurant_name = element.restaurant.name;
                    let dateTime = new Date(element.schedule_at);

                    // Get individual date components
                    let day = dateTime.getDate();
                    let month = dateTime.toLocaleString('en-US', {
                        month: 'short'
                    });
                    let year = dateTime.getFullYear();
                    let hours = dateTime.getHours();
                    let minutes = dateTime.getMinutes();

                    let formattedDateTime =
                        `${day} ${month} ${year} ${hours}:${minutes.toString().padStart(2, '0')}`;


                    $('#schedule_order_orderId').text("Order ID #" + element.id);
                    $('#schedule_order_scheduled').text(formattedDateTime);
                    $('#schedule_order_restaurant').text(restaurant_name);
                    (restaurant_name);

                    const orderDetailsURL = '{{ route('admin.order.details', ['id' => ':id']) }}';
                    const dynamicURL = orderDetailsURL.replace(':id', element.id);
                    $('#schedule_order_modal .modal-footer .btn-primary').attr('onclick',
                        `redirectToOrder('${dynamicURL}')`);

                    return $('#schedule_order_modal').modal('show');
                });
            }

            // document.querySelector('#paid_orders_count').innerText = orders_count;
            // if (orders_count > prevOrders)
            //     playAudio();
            // localStorage.setItem('paid_order_count', orders_count);
        }, 3000);
    </script> --}}
@endpush
