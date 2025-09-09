@component('mail::message')
{!! $content !!}
@component('mail::button', ['url' => $resetPasswordUrl])
{!! $buttonText !!}
@endcomponent

{{ config('app.name') }}
@endcomponent