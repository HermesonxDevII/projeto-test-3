@component('mail::message')
# Currículo


@component('mail::panel')
    <div style="font-size: 16px"><strong>Nome:</strong> {{ $name }}</div>
    <div style="font-size: 16px"><strong>E-mail:</strong> {{ $email }}</div>
    <div style="font-size: 16px"><strong>Telefone:</strong> {{ $phone }}</div>
    <div style="font-size: 16px"><strong>Mensagem:</strong> {{ $message }}</div>
@endcomponent

## Currículo Anexado

O currículo está anexado a este e-mail. Por favor, verifique o anexo para visualizá-lo.

{{ config('app.name') }}
@endcomponent
