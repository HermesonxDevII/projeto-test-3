@component('mail::message')
# Solicitação de modificações no imóvel

<p>Código do imóvel: {{ $property->id }}</p>

<p>O cliente enviou a seguinte mensagem solicitando modificações nos dados do imóvel:</p>

@component('mail::panel')
   {{ $message }}
@endcomponent

@endcomponent
