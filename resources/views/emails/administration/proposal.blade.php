@component('mail::message')
# Solicitação de proposta

<div><strong>Nome:</strong> {{ $name }}</div>
<div><strong>E-mail:</strong> {{ $email }}</div>
<div><strong>Telefone:</strong> {{ $phone }}</div>
<div><strong>Endereço:</strong> {{ $addressStreet }}</div>
<div><strong>Número:</strong> {{ $addressNumber }}</div>
<div><strong>Bairro:</strong> {{ $addressDistrict }}</div>
<div><strong>Cidade:</strong> {{ $addressCity }}</div>

@component('mail::panel')
   {{ $description }}
@endcomponent

{{ config('app.name') }}
@endcomponent
