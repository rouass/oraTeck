
<x-mail::message>
# {{ $content['subject'] }}

{{ $content['body'] }}


<x-mail::button :url="$content['button_url']">
{{ $content['expiration_notice'] }}
</x-mail::button>
{{ $content['signature'] }}<br>
</x-mail::message>
