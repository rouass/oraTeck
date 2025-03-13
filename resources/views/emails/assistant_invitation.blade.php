<x-mail::message>
# Introduction

# Hello {{ $name }},

You have been invited to join our system as an assistant.

Please click the button below to verify your email and set your password.
<x-mail::button :url="''">
Accept Invitation
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>