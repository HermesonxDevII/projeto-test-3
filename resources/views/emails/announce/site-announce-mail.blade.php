@component('mail::message')
# Novo pedido de anúncio

<div><strong>Nome:</strong> {{ $name }}</div>
<div><strong>E-mail:</strong> {{ $email }}</div>
<div><strong>Telefone:</strong> {{ $phone }}</div>
<div><strong>Tipo do imóvel:</strong> {{ $property_type }}</div>
<div><strong>Quartos:</strong> {{ $qt_bedrooms }}</div>
<div><strong>Cidade:</strong> {{ $city }}</div>
<div><strong>Bairro:</strong> {{ $district }}</div>

{{ config('app.name') }}
@endcomponent

