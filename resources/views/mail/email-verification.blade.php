<x-mail::message>
# Bienvenue

Bonjour {{$name}}.

<x-mail::button :url="''">
Cliquer ici
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
