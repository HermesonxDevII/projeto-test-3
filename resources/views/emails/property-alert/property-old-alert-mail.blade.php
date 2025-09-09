
<style>
    .d-flex {
        display: flex;
    }

    .justify-content-center {
        justify-content: center;
    }

    .justify-content-between {
        justify-content: space-between;
    }

    .align-items-center {
        align-items: center;
    }

    .title {
        text-align: center;
        font-size: 1.2em;
        color: #000;
        margin-bottom: 42px;
    }

    .property {
        margin-bottom: 20px;
    }

    .property a {
        text-decoration: none;
    }

    .property-card {
        display: flex;
    }

    .card-img-top {
        border-top-left-radius: 0.75rem;
        border-top-right-radius: 0;
        border-bottom-left-radius: 0.75rem;
        border-bottom-right-radius: 0;
        height: 100%;
        width: 400px;
        max-height: 204px;
        object-fit: cover;
    }

    .info-card {
        width: 100%;
        border: 1.5px solid #F1F1F3;
        border-top-right-radius: .75rem;
        border-bottom-right-radius: .75rem;
    }

    .info-container {
        padding: 1.5rem 1.875rem 1.5rem 2.125rem;
    }

    .imovel-type {
        font-weight: 500;
        font-size: .875rem;
        color: #5F5C6B;
        margin: 0;
    }

    .imovel-card-price {
        margin: 1.125rem 0 0.375rem;
        font-weight: 500;
        font-size: 18px;
        color: #000;
    }

    .imovel-card-location {
        font-weight: normal;
        font-size: .875rem;
        line-height: 130%;
        color: #5F5C6B;
    }

    .imovel-info {
        display: inline-flex;
        gap: 1.125rem;
    }

    .imovel-info li {
        font-weight: normal;
        font-size: 1rem;
        line-height: 130%;
        color: #5F5C6B;
    }

    .gap-1 {
        gap: 0.25rem!important;
    }

    .d-inline-flex {
        display: inline-flex!important;
    }

    .list-inline {
        padding-left: 0;
        list-style: none;
    }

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

    .bottom {
        border-top: 1px solid #DFDFDF;
        margin-top: 25px;
        padding-top: 32px;
    }

    .bottom .link {
        color: #5F5C6B;
        text-decoration: none;
    }

    .email-footer {
        display: flex;
        justify-content: space-between;
    }

    .social-networks-content {
        display: flex;
        justify-content: space-between;
    }

    .footer {
        display: none;
    }

    @media (max-width: 575px) {
        .property-card {
            flex-direction: column;
        }

        .property-card .imovel-img img {
            width: 100% !important;
            border-top-left-radius: 0.75rem !important;
            border-top-right-radius: 0.75rem !important;
            border-bottom-left-radius: 0 !important;
            border-bottom-right-radius: 0 !important;
        }

        .property-card .info-card {
            border-top-left-radius: 0 !important;
            border-top-right-radius: 0 !important;
            border-bottom-left-radius: 0.75rem !important;
            border-bottom-right-radius: 0.75rem !important;
        }

        .property-card .info-card .info-container {
            padding: 1.25rem 1.375rem .5rem !important;
        }

        .email-footer {
            flex-direction: column;
            gap: 1.5rem;
            text-align: center;
        }

        .social-networks-content {
            justify-content: center !important;
            gap: 2rem;
        }
    }
</style>
@component('mail::message')
<h2 class="title">Solicitação de visita no site!</h2>
<?php 
    $finalidade = $data["finalidade_id"];
    if($finalidade=="1"){
        $finalidade = "VENDA";
    }elseif($finalidade=="2"){
        $finalidade = "LOCACAO";
    }else{
        $finalidade = "MISTO";
    }
?>
<div class="property">
    <p>Imóvel: <?php echo  $data["imovel_id"] ?></p>
    <p>Finalidade: <?php echo  $finalidade ?></p>
    <p>Nome: <?php echo  $data["name"] ?></p>
    <p>E-mail: <?php echo  $data["email"] ?></p>
    <p>Telefone: <?php echo  $data["phone"] ?></p>
    <p>Obs: <?php echo  $data["obs"] ?></p>
</div>
@endcomponent
