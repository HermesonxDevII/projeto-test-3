@component('mail::message')
# Novo contato

<div><strong>Nome:</strong> {{ $name }}</div>
<div><strong>E-mail:</strong> {{ $email }}</div>
<div><strong>Telefone:</strong> {{ $phone }}</div>

@component('mail::panel')
   {{ $message }}
@endcomponent

{{ config('app.name') }}
@endcomponent
