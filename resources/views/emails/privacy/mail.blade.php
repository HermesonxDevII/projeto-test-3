@component('mail::message')
# Pedido de exclusão de dados

@component('mail::panel')
    <div style="font-size: 16px"><strong>Nome:</strong> {{ $name }}</div>
    <div style="font-size: 16px"><strong>E-mail:</strong> {{ $email }}</div>
    <div style="font-size: 16px"><strong>Telefone:</strong> {{ $phone }}</div>
@endcomponent

{{ config('app.name') }}
@endcomponent
