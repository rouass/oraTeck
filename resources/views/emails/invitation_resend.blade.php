
@component('mail::message')
# {{ $content['subject'] }}

{{ $content['body'] }}

@component('mail::button', ['url' => route($content['button_url'], $content['button_params'])])
{{ $content['button_text'] }}
@endcomponent

{{ $content['expiration_notice'] }}

{{ $content['signature'] }}<br>
{{ $content['signature_name'] }}
@endcomponent