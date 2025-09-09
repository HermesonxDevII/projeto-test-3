@component('mail::message')
# Novo contato de WhatsApp

<div><strong>Nome:</strong> {{ $name }}</div>
<div><strong>E-mail:</strong> {{ $email }}</div>
<div><strong>Telefone:</strong> {{ $phone }}</div>

<br>

{{ config('app.name') }}
@endcomponent
