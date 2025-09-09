<style>
.btn {
    display: inline-block;
    font-weight: 400;
    line-height: 1.5;
    color: #212529;
    text-align: center;
    text-decoration: none;
    vertical-align: middle;
    cursor: pointer;
    -webkit-user-select: none;
    -moz-user-select: none;
    user-select: none;
    background-color: transparent;
    border: 1px solid transparent;
    padding: 0.375rem 0.75rem;
    font-size: 1rem;
    border-radius: 0.25rem;
    transition: color .15s ease-in-out,background-color .15s ease-in-out,border-color .15s ease-in-out,box-shadow .15s ease-in-out;
}

.btn-main {
    background-color: #CF2929;
    color: #FFF;
    font-weight: 500;
    margin-top: 15px;
    border-radius: 50px;
    padding: 12px 28px;
}
</style>

@component('mail::message')
# Confirmação de identidade

Clique no botão abaixo para confirmar a sua identidade e ter acesso aos seus imóveis no painel:

<div style="width:100%; text-align:center">
<a class="btn btn-main" href="{{$confirmationUrl}}">
Confirmar
</a>
</div>

@endcomponent
