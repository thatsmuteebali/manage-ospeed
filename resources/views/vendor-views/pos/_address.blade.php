@if (isset($address))
<div class="d-flex justify-content-between align-items-center">
    <p class="fs-3 mb-0">{{ $address['contact_person_name'] }}</p>
    {{-- <button class="btn fw-bold">Edit</button> --}}
</div>
<p>{{ $address['contact_person_number'] }}</p>
<p class="mb-0">{{ $address['address']}}</p>
@else
<p>{{ translate('Address not found!') }}<p>
@endif
