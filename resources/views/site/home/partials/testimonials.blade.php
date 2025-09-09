<section id="testimonials">
    <h3 class="title-3 imovel-ad-title">O que dizem sobre nós</h3>
    <h3 class="subtitle-3">Compradores, vendedores e inquilinos satisfeitos com o nosso trabalho.</h3>

    <div class="testimonial-group main-carousel-style">
        @foreach ($testimonials as $testimonial)
            <div class="d-flex justify-content-center align-items-center">
                <div class="testimonial-item">
                    <img
                        src="./assets/img/icons/citation-circle.svg"
                        alt=""
                        loading="lazy"
                    />

                    <p class="testimonial-item-text"> {{ $testimonial->testimonial }} </p>
                    <p class="testimonial-item-author"> {{ $testimonial->name }} </p>
                </div>
            </div>
        @endforeach
    </div>
</section>