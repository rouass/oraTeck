<x-mail::message>

# {{ __('emails.invitation.greeting', ['name' => $name]) }}

{{ __('emails.invitation.body') }}

<x-mail::button :url="$url">
    {{ __('emails.invitation.action') }}
</x-mail::button>

{{ __('emails.invitation.thanks') }}<br>
{{ config('app.name') }}
</x-mail::message>