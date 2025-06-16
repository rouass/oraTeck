<x-mail::message>
# {{ $content['subject'] }}

Cher/Chère {{ $patientName }},

{{ $content['body'] }}

**Votre clé d'accès :** `{{ $content['access_key'] }}`

Veuillez conserver cette clé d'accès en sécurité car vous en aurez besoin pour accéder à vos dossiers médicaux et aux fonctionnalités du portail.

**Important :**
- Ne partagez pas cette clé avec qui que ce soit
- Contactez-nous si vous perdez votre clé d'accès

Cordialement,<br>
{{ $content['signature'] }}
</x-mail::message>