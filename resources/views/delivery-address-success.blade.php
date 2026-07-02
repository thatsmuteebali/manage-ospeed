{{-- @extends('layouts.landing.app') --}}
@extends('layouts.blank')
@section('title', 'Order placed')

@push('css_or_js')
<style>
    body { 
        background: var(--white) !important;
    }
    </style>
@endpush

@section('content')
<div class="d-flex justify-content-center py-3">
    <h5 class="modal-title flex-grow-1 text-center">Thank you, your order has been placed</h5>
<div>
@endsection