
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
<h2 class="title">Encontramos novos imóveis para você!</h2>

@foreach($properties as $property)

<div class="property">
<a href="{{ $property->show_link }}" class="stretched-link" target="_blank" rel="noopener noreferrer">
<div class="property-card">
<div class="imovel-img">
<img src="https://s3-sa-east-1.amazonaws.com/miranttebr/fotos/{{$property->first_image}}" class="card-img-top" alt="..." loading="lazy">
</div>

<div class="info-card">
<div class="info-container">
<div class="d-flex justify-content-between align-items-center">
<h6 class="imovel-type">{{ $property->categoria_tipo_imovel_nome }}</h6>
</div>

<h6 class="imovel-card-price">R$ {{ $property->valor_venda_ou_locacao }}</h6>
<p class="imovel-card-location">{{ $property->cidade->nome }}, {{ $property->bairro->nome }}</p>

<ul class="imovel-info list-inline">
<li class="d-inline-flex align-items-center gap-1">
<svg width="17" height="17" viewBox="0 0 18 15" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1 4.42297V14.2691" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M11.4614 0.730713V4.42302" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M9.61523 2.5769H13.3075" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M1 9.34607H15.7692C16.4492 9.34607 17 9.89684 17 10.5768V14.2691" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M1 11.8076H17" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M1 6.88452V9.34606H5.30769C5.30769 7.98668 4.20554 6.88452 2.84615 6.88452H1Z" stroke="#5F5C6B" stroke-width="1.2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/></svg>
{{ $property->dormitorios || '-' }}
</li>
<li class="d-inline-flex align-items-center gap-1">
<svg width="16" height="16" viewBox="0 0 12 15" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M10.3333 8.43332H1.93333C1.42 8.43332 1 8.01332 1 7.49998C1 6.98665 1.42 6.56665 1.93333 6.56665H10.3333C10.8467 6.56665 11.2667 6.98665 11.2667 7.49998C11.2667 8.01332 10.8467 8.43332 10.3333 8.43332Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M10.3331 8.43335C10.3331 10.7667 8.46644 12.6333 6.13311 12.6333C3.79977 12.6333 1.93311 10.7667 1.93311 8.43335" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M8.79337 11.7L9.40003 14.5H2.8667L3.47337 11.7" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M9.86657 6.56667H2.3999V2.36667C2.3999 1.34 3.2399 0.5 4.26657 0.5H7.9999C9.02657 0.5 9.86657 1.34 9.86657 2.36667V6.56667Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M4.2666 2.3667H5.19993" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/></svg>
{{ $property->wc || '-' }}
</li>
<li class="d-inline-flex align-items-center gap-1">
<svg width="18" height="18" viewBox="0 0 18 19" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M14.6104 13.6562H2.92285C2.33848 13.6562 1.86035 13.1219 1.86035 12.4688V10.0938C1.86035 8.7875 2.8166 7.71875 3.98535 7.71875H13.5479C14.7166 7.71875 15.6729 8.7875 15.6729 10.0938V12.4688C15.6729 13.1219 15.1947 13.6562 14.6104 13.6562Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M14.0791 7.71875H3.4541L4.5166 4.9875C4.83535 4.15625 5.5791 3.5625 6.4291 3.5625H11.051C11.901 3.5625 12.6447 4.15625 13.0166 4.9875L14.0791 7.71875Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M5.5791 13.6562H2.3916V14.8438C2.3916 15.4969 2.86973 16.0312 3.4541 16.0312H4.5166C5.10098 16.0312 5.5791 15.4969 5.5791 14.8438V13.6562Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M15.1416 13.6562H11.9541V14.8438C11.9541 15.4969 12.4322 16.0312 13.0166 16.0312H14.0791C14.6635 16.0312 15.1416 15.4969 15.1416 14.8438V13.6562Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M1.86035 7.125H3.6666" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M14.0791 7.125H15.6729" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M11.4229 13.6562H6.11035L6.8541 11.9344C7.01348 11.5188 7.38535 11.2812 7.81035 11.2812H9.66973C10.0947 11.2812 10.4666 11.5188 10.626 11.9344L11.4229 13.6562Z" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M3.4541 10.6875H5.04785" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M12.4854 10.6875H14.0791" stroke="#5F5C6B" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/></svg>
{{ $property->vagas || '-' }}
</li>
<li class="d-inline-flex align-items-center gap-1">
<svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg"><mask id="path-1-inside-1" fill="white"><rect x="3.7085" y="0.395874" width="9.76666" height="9.76666" rx="1"/></mask><rect x="3.7085" y="0.395874" width="9.76666" height="9.76666" rx="1" stroke="#5F5C6B" stroke-width="2.4" mask="url(#path-1-inside-1)"/><path d="M1.2666 2.83752V11.6042C1.2666 12.1565 1.71432 12.6042 2.2666 12.6042H11.0333" stroke="#5F5C6B" stroke-width="1.2"/></svg>
{{ $property->area_util ? $property->area_util . 'm²' : '' }}
</li>
</ul>
</div>
</div>
</div>
</a>
</div>
@endforeach

<div class="d-flex justify-content-center align-items-center">
<a class="btn btn-main" href="{{ route('site.home.index') }}">
Buscar novos imóveis
</a>
</div>

<div class="bottom">
<div class="email-footer">
<div>
<div><a class="link" target="_blank" href="{{ route('user.dashboard.index') }}">Modificar ou criar novos avisos</a></div>
<div style="margin-top:15px"><a class="link" target="_blank" href="{{ route('user.dashboard.index') }}">Excluir avisos</a></div>
</div>
<div>
<span>Acompanhe nas redes</span>
<div class="social-networks-content" style="margin-top:20px">
<a target="_blank" href="#">
<svg width="23" height="16" viewBox="0 0 23 16" fill="#CF2929" xmlns="http://www.w3.org/2000/svg"><path d="M22.0622 7.93106C22.0622 7.87688 22.0622 7.81533 22.0597 7.74392C22.0572 7.54447 22.0523 7.32041 22.0474 7.08156C22.0277 6.39458 21.9932 5.71006 21.9391 5.06494C21.8652 4.17605 21.7568 3.4349 21.6091 2.87842C21.4532 2.29769 21.1476 1.76805 20.7229 1.34244C20.2981 0.916822 19.7691 0.610147 19.1887 0.453062C18.4918 0.265928 17.1277 0.1502 15.2071 0.0787934C14.2936 0.0443213 13.3161 0.0221605 12.3386 0.00984903C11.9963 0.00492444 11.6787 0.0024623 11.393 0H10.6691C10.3835 0.0024623 10.0659 0.00492444 9.72361 0.00984903C8.74608 0.0221605 7.76854 0.0443213 6.85503 0.0787934C4.93444 0.152662 3.56787 0.26839 2.8735 0.453062C2.29289 0.609762 1.76367 0.916307 1.33886 1.34198C0.914051 1.76765 0.608581 2.2975 0.453063 2.87842C0.302862 3.4349 0.196984 4.17605 0.123115 5.06494C0.0689443 5.71006 0.0344721 6.39458 0.0147737 7.08156C0.00738685 7.32041 0.00492455 7.54447 0.00246226 7.74392C0.00246226 7.81533 0 7.87688 0 7.93106V8.06894C0 8.12311 -3.76083e-08 8.18467 0.00246226 8.25608C0.00492455 8.45552 0.00984915 8.67959 0.0147737 8.91844C0.0344721 9.60542 0.0689443 10.2899 0.123115 10.9351C0.196984 11.8239 0.305325 12.5651 0.453063 13.1216C0.768236 14.301 1.69406 15.2318 2.8735 15.5469C3.56787 15.7341 4.93444 15.8498 6.85503 15.9212C7.76854 15.9557 8.74608 15.9778 9.72361 15.9901C10.0659 15.9951 10.3835 15.9975 10.6691 16H11.393C11.6787 15.9975 11.9963 15.9951 12.3386 15.9901C13.3161 15.9778 14.2936 15.9557 15.2071 15.9212C17.1277 15.8473 18.4943 15.7316 19.1887 15.5469C20.3681 15.2318 21.2939 14.3035 21.6091 13.1216C21.7593 12.5651 21.8652 11.8239 21.9391 10.9351C21.9932 10.2899 22.0277 9.60542 22.0474 8.91844C22.0548 8.67959 22.0572 8.45552 22.0597 8.25608C22.0597 8.18467 22.0622 8.12311 22.0622 8.06894V7.93106ZM20.2893 8.05909C20.2893 8.1108 20.2893 8.16743 20.2869 8.23392C20.2844 8.42598 20.2795 8.63773 20.2745 8.86673C20.2573 9.5217 20.2228 10.1767 20.1711 10.7849C20.1046 11.5777 20.0111 12.2278 19.8954 12.6636C19.7427 13.2324 19.2945 13.683 18.7282 13.8332C18.2111 13.9711 16.9086 14.0819 15.1382 14.1484C14.2419 14.1828 13.2767 14.205 12.3139 14.2173C11.9766 14.2222 11.6639 14.2247 11.3832 14.2247H10.679L9.74823 14.2173C8.78547 14.205 7.82271 14.1828 6.92398 14.1484C5.15359 14.0794 3.84857 13.9711 3.33395 13.8332C2.76762 13.6805 2.31948 13.2324 2.16682 12.6636C2.05109 12.2278 1.95753 11.5777 1.89104 10.7849C1.83934 10.1767 1.80733 9.5217 1.78763 8.86673C1.78024 8.63773 1.77778 8.42351 1.77532 8.23392C1.77532 8.16743 1.77285 8.10834 1.77285 8.05909V7.9409C1.77285 7.8892 1.77285 7.83256 1.77532 7.76608C1.77778 7.57402 1.7827 7.36226 1.78763 7.13327C1.80486 6.4783 1.83934 5.82333 1.89104 5.21514C1.95753 4.42228 2.05109 3.77224 2.16682 3.33641C2.31948 2.76762 2.76762 2.31702 3.33395 2.16682C3.85103 2.02893 5.15359 1.91813 6.92398 1.85165C7.82025 1.81717 8.78547 1.79501 9.74823 1.7827C10.0856 1.77778 10.3983 1.77532 10.679 1.77532H11.3832L12.3139 1.7827C13.2767 1.79501 14.2395 1.81717 15.1382 1.85165C16.9086 1.92059 18.2136 2.02893 18.7282 2.16682C19.2945 2.31948 19.7427 2.76762 19.8954 3.33641C20.0111 3.77224 20.1046 4.42228 20.1711 5.21514C20.2228 5.82333 20.2548 6.4783 20.2745 7.13327C20.2819 7.36226 20.2844 7.57648 20.2869 7.76608C20.2869 7.83256 20.2893 7.89166 20.2893 7.9409V8.05909ZM8.83964 11.2995L14.5522 7.97538L8.83964 4.70052V11.2995Z"/></svg>
</a>

<a target="_blank" href="#">
<svg width="16" height="16" viewBox="0 0 16 16" fill="#CF2929" xmlns="http://www.w3.org/2000/svg"><path d="M0.362012 16H3.36201V4.9H0.362012V16ZM1.86201 0C0.862012 0 0.0620117 0.8 0.0620117 1.8C0.0620117 2.8 0.862012 3.6 1.86201 3.6C2.86201 3.6 3.66201 2.8 3.66201 1.8C3.66201 0.8 2.86201 0 1.86201 0ZM8.46201 6.6V4.9H5.46201V16H8.46201V10.3C8.46201 7.1 12.562 6.9 12.562 10.3V16H15.562V9.2C15.562 3.8 9.86201 4 8.46201 6.6Z"/></svg>
</a>

<a target="_blank" href="https://www.facebook.com/Mirantte/">
<svg width="10" height="16" viewBox="0 0 10 16" fill="#CF2929" xmlns="http://www.w3.org/2000/svg"><path d="M8.56951 8.9995L9.01401 6.104H6.23551V4.225C6.23551 3.433 6.62351 2.6605 7.86801 2.6605H9.13101V0.1955C9.13101 0.1955 7.98501 0 6.88901 0C4.60101 0 3.10551 1.387 3.10551 3.8975V6.1045H0.562012V9H3.10551V16H6.23551V9L8.56951 8.9995Z"/></svg>
</a>

<a target="_blank" href="https://www.instagram.com/mirantteimobiliaria/">
<svg width="17" height="16" viewBox="0 0 17 16" fill="#CF2929" xmlns="http://www.w3.org/2000/svg"><path d="M8.13135 0C5.95658 0 5.68554 0.0105013 4.83444 0.0465058C3.97983 0.0885111 3.40176 0.221028 2.89169 0.419052C2.35786 0.620588 1.8744 0.936125 1.47502 1.34367C1.06634 1.74212 0.750623 2.22584 0.5504 2.76035C0.352375 3.27041 0.219859 3.84848 0.177853 4.70309C0.139349 5.55469 0.131348 5.82523 0.131348 8C0.131348 10.1748 0.141849 10.4458 0.177853 11.2969C0.219859 12.149 0.352375 12.7296 0.5504 13.2397C0.751935 13.7735 1.06747 14.257 1.47502 14.6563C1.87346 15.065 2.35719 15.3807 2.89169 15.5809C3.40176 15.7765 3.98233 15.9115 4.83444 15.9535C5.68604 15.992 5.95658 16 8.13135 16C10.3061 16 10.5772 15.9895 11.4283 15.9535C12.2804 15.9115 12.8609 15.776 13.371 15.5809C13.9048 15.3794 14.3883 15.0639 14.7877 14.6563C15.1969 14.2583 15.5127 13.7745 15.7123 13.2397C15.9078 12.7296 16.0428 12.149 16.0848 11.2969C16.1233 10.4453 16.1313 10.1748 16.1313 8C16.1313 5.82523 16.1208 5.55419 16.0848 4.70309C16.0428 3.85098 15.9073 3.26741 15.7123 2.76035C15.5108 2.22651 15.1952 1.74305 14.7877 1.34367C14.3897 0.934462 13.9058 0.618667 13.371 0.419052C12.8609 0.221028 12.2804 0.0885111 11.4283 0.0465058C10.5767 0.008001 10.3061 0 8.13135 0ZM8.13135 1.44018C10.2671 1.44018 10.5221 1.45068 11.3663 1.48669C12.1448 1.52319 12.5689 1.65321 12.8504 1.76322C13.1985 1.8917 13.5135 2.09619 13.7726 2.3618C14.0377 2.61974 14.2414 2.93404 14.3686 3.28141C14.4786 3.56295 14.6087 3.987 14.6452 4.7656C14.6812 5.6097 14.6917 5.86523 14.6917 8.0005C14.6917 10.1358 14.6812 10.3913 14.6422 11.2354C14.6002 12.014 14.4701 12.4381 14.3606 12.7196C14.2091 13.0951 14.0401 13.3577 13.7611 13.6417C13.5011 13.9056 13.1863 14.1092 12.8389 14.2378C12.5609 14.3478 12.1308 14.4778 11.3492 14.5143C10.5006 14.5503 10.2506 14.5608 8.10935 14.5608C5.96808 14.5608 5.71855 14.5503 4.86894 14.5113C4.09034 14.4693 3.66079 14.3393 3.37925 14.2298C2.99921 14.0783 2.73867 13.9092 2.45964 13.6302C2.1781 13.3487 1.99908 13.0806 1.86106 12.7081C1.74905 12.4301 1.62103 12 1.57953 11.2184C1.55103 10.3798 1.53752 10.1198 1.53752 7.9885C1.53752 5.85823 1.55103 5.5977 1.57953 4.74859C1.62103 3.967 1.74905 3.53794 1.86106 3.25891C1.99908 2.87836 2.1786 2.61833 2.45964 2.33679C2.73817 2.05826 2.99921 1.87823 3.37925 1.73722C3.66079 1.6277 4.07984 1.49769 4.86144 1.45868C5.71005 1.42818 5.96008 1.41718 8.09834 1.41718L8.13135 1.44018ZM8.13135 3.89399C7.59195 3.89379 7.0578 3.99989 6.55943 4.20621C6.06105 4.41254 5.60822 4.71505 5.22681 5.09646C4.8454 5.47787 4.54289 5.93071 4.33656 6.42908C4.13023 6.92746 4.02414 7.4616 4.02433 8.001C4.02414 8.5404 4.13023 9.07454 4.33656 9.57292C4.54289 10.0713 4.8454 10.5241 5.22681 10.9055C5.60822 11.2869 6.06105 11.5895 6.55943 11.7958C7.0578 12.0021 7.59195 12.1082 8.13135 12.108C8.67074 12.1082 9.20489 12.0021 9.70327 11.7958C10.2016 11.5895 10.6545 11.2869 11.0359 10.9055C11.4173 10.5241 11.7198 10.0713 11.9261 9.57292C12.1325 9.07454 12.2386 8.5404 12.2384 8.001C12.2386 7.4616 12.1325 6.92746 11.9261 6.42908C11.7198 5.93071 11.4173 5.47787 11.0359 5.09646C10.6545 4.71505 10.2016 4.41254 9.70327 4.20621C9.20489 3.99989 8.67074 3.89379 8.13135 3.89399ZM8.13135 10.6678C6.65716 10.6678 5.46451 9.47518 5.46451 8.001C5.46451 6.52682 6.65716 5.33417 8.13135 5.33417C9.60553 5.33417 10.7982 6.52682 10.7982 8.001C10.7982 9.47518 9.60553 10.6678 8.13135 10.6678ZM13.364 3.72997C13.3637 3.98483 13.2623 4.22917 13.082 4.40929C12.9017 4.58941 12.6572 4.69059 12.4024 4.69059C12.2764 4.69059 12.1516 4.66577 12.0352 4.61754C11.9187 4.56931 11.8129 4.49863 11.7238 4.40952C11.6347 4.32041 11.564 4.21462 11.5158 4.0982C11.4676 3.98177 11.4428 3.85699 11.4428 3.73097C11.4428 3.60495 11.4676 3.48016 11.5158 3.36374C11.564 3.24731 11.6347 3.14152 11.7238 3.05241C11.8129 2.9633 11.9187 2.89262 12.0352 2.84439C12.1516 2.79617 12.2764 2.77135 12.4024 2.77135C12.9309 2.77135 13.364 3.2014 13.364 3.72997Z"/></svg>
</a>

<a target="_blank" href="https://twitter.com/mirantte_">
<svg width="20" height="16" viewBox="0 0 20 16" fill="#CF2929" xmlns="http://www.w3.org/2000/svg"><path d="M19.826 1.9006C19.1017 2.21303 18.3136 2.43788 17.5018 2.52545C18.3446 2.02471 18.9758 1.23362 19.2769 0.300601C18.486 0.771108 17.6195 1.10104 16.716 1.27575C16.3383 0.872024 15.8816 0.5504 15.3742 0.330915C14.8668 0.11143 14.3197 -0.00121132 13.7668 9.82343e-06C11.5302 9.82343e-06 9.73134 1.81303 9.73134 4.03788C9.73134 4.3503 9.76921 4.66273 9.83075 4.96332C6.48164 4.78817 3.49466 3.18817 1.50886 0.738471C1.14703 1.3565 0.957415 2.06019 0.959749 2.77634C0.959749 4.17752 1.67217 5.41302 2.75856 6.13965C2.11834 6.11444 1.4931 5.93846 0.933714 5.62604V5.67575C0.933714 7.63787 2.3207 9.26391 4.16922 9.63787C3.82214 9.72803 3.46509 9.77415 3.10649 9.77515C2.84377 9.77515 2.59525 9.74912 2.34436 9.71361C2.85561 11.3136 4.34436 12.4757 6.11714 12.5136C4.73016 13.6 2.99288 14.2391 1.1065 14.2391C0.768034 14.2391 0.455608 14.2272 0.131348 14.1894C1.9207 15.3373 4.04377 16 6.33016 16C13.7526 16 17.8142 9.85089 17.8142 4.51362C17.8142 4.33847 17.8142 4.16332 17.8023 3.98817C18.5881 3.41303 19.2769 2.7006 19.826 1.9006Z"/></svg>
</a>
</div>
</div>
</div>
</div>

@endcomponent
