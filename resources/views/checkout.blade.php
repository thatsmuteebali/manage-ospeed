{{-- @extends('layouts.landing.app') --}}
@extends('layouts.blank')
@section('title', translate('messages.deliveryman_registration'))

@push('css_or_js')
<style>
    body {
        background: var(--white) !important;
        width: 80%;
        margin: auto;
    }

    </style>
    <link rel="stylesheet" href="https://cdn.moyasar.com/mpf/1.7.3/moyasar.css" />

    <!-- Moyasar Scripts -->
    <script src="https://polyfill.io/v3/polyfill.min.js?features=fetch"></script>
    <script src="https://cdn.moyasar.com/mpf/1.7.3/moyasar.js"></script>
@endpush

@section('content')

    <div class="mysr-form mt-5"></div>
@endsection

@push('css_or_js')
    <script>
        window.onload = () => {
            Moyasar.init({
                element: '.mysr-form',
                amount: {{ $order->order_amount }} * 100,
                currency: 'SAR',
                description: "{{ $order->id }}",
                metadata: {
                    firstName: '{{ $order->customer->f_name }}',
                    lastName: '{{ $order->customer->l_name }}',
                    phone: '{{ $order->customer->phone }}',
                },
                publishable_api_key: '{{ env('MOYASAR_PUBLISHABLE_KEY') }}',
                callback_url: "{{ $checkout_success_url }}",
                methods: ['creditcard'],
            })
        }
    </script>
@endpush
