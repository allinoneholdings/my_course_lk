{{-- <x-mail::message>
# Introduction

The body of your message.

<x-mail::button :url="''">
Button Text
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message> --}}
@component('vendor.mail.html.message')
    <h2 style="text-align: center;">{{ $details['title'] }}</h2>
    <p style="font-size: 12px;font-family:Arial, sans-serif;font-weight: 600">Please change the password immediately after login</p>
    {!! $details['body'] !!}
@endcomponent
