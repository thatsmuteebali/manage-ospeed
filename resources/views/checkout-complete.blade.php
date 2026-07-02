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
    <h1 class="text-center mt-4">Your order has been placed successfully.</h1>
@endsection
