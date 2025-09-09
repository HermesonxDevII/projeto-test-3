<section id="imovel-ad">
    <div class="row align-items-center">
        <div class="col-lg-6">
            <div class="imovel-ad-text">
                <h2 class="imovel-ad-title title-3">Anuncie seu imóvel gratuitamente</h2>
                <h3 class="imovel-ad-subtitle subtitle-3">
                    Aqui na Mirantte o anúncio do seu imóvel é gratuito e cheio de vantagens:
                </h3>

                <div class="facilities-group d-flex flex-column gap-4">
                    <div class="facilities-item d-flex align-items-lg-center gap-lg-3 gap-2">
                        <svg
                            width="30"
                            height="30"
                            viewBox="0 0 30 30"
                            fill="none"
                            xmlns="http://www.w3.org/2000/svg"
                        >
                            <path
                                d="M8.75 27.5H5C4.33696 27.5 3.70107 27.2366 3.23223 26.7678C2.76339 26.2989 2.5 25.663 2.5 25V16.25C2.5 15.587 2.76339 14.9511 3.23223 14.4822C3.70107 14.0134 4.33696 13.75 5 13.75H8.75M17.5 11.25V6.25C17.5 5.25544 17.1049 4.30161 16.4017 3.59835C15.6984 2.89509 14.7446 2.5 13.75 2.5L8.75 13.75V27.5H22.85C23.4529 27.5068 24.038 27.2955 24.4974 26.905C24.9568 26.5145 25.2596 25.9711 25.35 25.375L27.075 14.125C27.1294 13.7667 27.1052 13.4009 27.0042 13.0528C26.9031 12.7048 26.7276 12.3829 26.4898 12.1094C26.252 11.8359 25.9576 11.6174 25.627 11.469C25.2963 11.3206 24.9374 11.2459 24.575 11.25H17.5Z"
                                stroke="#B30101"
                                stroke-width="2"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            />
                        </svg>
                        <div class="d-flex flex-column flex-1">
                            <h4 class="facilities-item-title">Grátis, rápido e fácil</h4>
                            <p class="facilities-item-description">
                                Seja para alugar ou vender, em poucos passos o seu imóvel pode estar aqui.
                            </p>
                        </div>
                    </div>
                    <div class="facilities-item d-flex align-items-lg-center gap-lg-3 gap-2">
                        <svg
                            width="30"
                            height="30"
                            viewBox="0 0 30 30"
                            fill="none"
                            xmlns="http://www.w3.org/2000/svg"
                        >
                            <path
                                d="M23.75 13.75H6.25C4.86929 13.75 3.75 14.8693 3.75 16.25V25C3.75 26.3807 4.86929 27.5 6.25 27.5H23.75C25.1307 27.5 26.25 26.3807 26.25 25V16.25C26.25 14.8693 25.1307 13.75 23.75 13.75Z"
                                stroke="#B30101"
                                stroke-width="2"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            />
                            <path
                                d="M8.75 13.75V8.75C8.75 7.0924 9.40848 5.50269 10.5806 4.33058C11.7527 3.15848 13.3424 2.5 15 2.5C16.6576 2.5 18.2473 3.15848 19.4194 4.33058C20.5915 5.50269 21.25 7.0924 21.25 8.75V13.75"
                                stroke="#B30101"
                                stroke-width="2"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            />
                        </svg>
                        <div class="d-flex flex-column flex-1">
                            <h4 class="facilities-item-title">Seguro e sem burocracia</h4>
                            <p class="facilities-item-description">
                                Nossa plataforma é completamente segura e fazemos de tudo para simplificar para você.
                            </p>
                        </div>
                    </div>
                    <div class="facilities-item d-flex align-items-lg-center gap-lg-3 gap-2">
                        <svg
                            width="30"
                            height="30"
                            viewBox="0 0 30 30"
                            fill="none"
                            xmlns="http://www.w3.org/2000/svg"
                        >
                            <path
                                d="M25 7.5L11.25 21.25L5 15"
                                stroke="#B30101"
                                stroke-width="2"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            />
                        </svg>
                        <div class="d-flex flex-column flex-1">
                            <h4 class="facilities-item-title">Divulgação estratégica e eficiente</h4>
                            <p class="facilities-item-description">
                                Além do nosso site, seu imóvel será divulgado nos principais portais mobiliários e nas redes sociais Facebook e Instagram.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="imovel-ad-btns-group">
                    <a
                        href="{{ route('site.announce.index') }}"
                        class="imovel-ad-btn btn btn-lg btn-main rounded-pill"
                    > Vender meu imóvel </a>
                    
                    <a
                        href="{{ route('site.administration.index') }}"
                        class="imovel-ad-btn btn btn-lg btn-main rounded-pill"
                    > Anunciar meu imóvel </a>
                </div>
            </div>
        </div>

        <div class="col-lg-6 d-flex">
            <img
                class="img-main ms-auto me-lg-5 me-auto"
                src="{{ asset('assets/img/anuncie-seu-imovel_1.png') }}"
                alt="Homem usando computador"
                loading="lazy"
                width="473"
                height="496"
            >
        </div>
    </div>
</section>