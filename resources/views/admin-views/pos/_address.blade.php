@if (isset($address))

<ul>
    <li>
        <span>{{ translate('Name') }}</span>
        <strong>{{ $address['contact_person_name'] }}</strong>
    </li>
    <li>
        <span>{{ translate('contact') }}</span>
        <strong>{{  $address['contact_person_number'] }}</strong>
    </li>
</ul>
<div class="location">
    <i class="tio-poi"></i>
    <span>
        {{ isset($address['address']) ?$address['address'] :  $address['whatsapp_number']  }}
    </span>
</div>
@endif
