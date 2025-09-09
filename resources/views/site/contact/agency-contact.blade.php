@extends('layouts.site')

@section('title', 'Contato')

@section('css')
<style>  
  header .navbar:not(.opened) .mirantte-header-logo:not(.logo-white) {
    position: absolute;
    width: 1px;
    height: 1px;
    padding: 0;
    margin: -1px;
    overflow: hidden;
    clip: rect(0,0,0,0);
    white-space: nowrap;
    border: 0;
  }
  header .navbar.opened .mirantte-header-logo.logo-white {
    position: absolute;
    width: 1px;
    height: 1px;
    padding: 0;
    margin: -1px;
    overflow: hidden;
    clip: rect(0,0,0,0);
    white-space: nowrap;
    border: 0;
  }

  @media screen and (min-width: 992px) {
    .contact-form-card{
        margin-bottom:-10.625rem !important;
        top: -18.625rem!important;
    }
  }
  @media screen and (min-width: 992px) and (max-width: 1399px)  { 
  .contact-slider .slider-title {
    font-size: 2rem;
    font-weight: 400;
    letter-spacing: .1px;
    line-height: 3.875rem;
    margin-bottom: 0;
    }
  }
  
</style>
@endsection

@section('content')
<section class="slider contact-slider position-relative top-0">

  <img class="main-slider-img" src="../assets/img/contact-slider-img.png" alt="">

  <div class ="slider-content position-absolute w-100">
    <div class="container">
      <div class="row px-lg-0 px-3">
        <div class="col-12">
          <h1 class="slider-title">
            <strong>Gostou de um imóvel?</strong><br>
            Insira as informações abaixo e entraremos em contato.
          </h1>
        </div>
      </div>
    </div>
  </div>  
</section>
<main>
  <div class="container">
    <div class="row px-sm-0 px-3">
      <div class="col-12">
        <section class="contact-form">
          <div class="contact-form-card">
            <nav class="breadcrumb-infos breadcrumb-white" aria-label="breadcrumb">
            </nav>            
              <div class="card-body">
                @include('_partials.alerts')
                <div class="tab-content" id="whatsapp-nav-tabContent">
                    <div class="tab-pane fade show active" id="nav-whatsapp-agency" role="tabpanel" aria-labelledby="nav-whatsapp-agency-tab">     
                        <form id="form-contato" method="POST" action="{{ route('site.contact.send-mail') }}" class="form-ajax">     
                      <div class="alert alert-warning alert-message d-none mt-4"></div>
                        <div class="row g-3">
                            <div class="col-lg-4">
                                
                                    @csrf
                              <label for="name" class="form-label">Nome</label>
                              <input
                                type="text"
                                name="name"
                                class="form-control"
                                id="name"
                                placeholder="Digite seu nome"
                                required
                              >
                              <div class="msg name invalid-feedback"></div>
                            </div>          
                            <div class="col-lg-4">
                              <label for="telephone" class="form-label">Celular (WhatsApp)</label>
                              <input
                                type="tel"
                                name="phoneNumber"
                                class="form-control phone"
                                id="telephone"
                                placeholder="Digite seu telefone"
                                required
                              >

                              <div class="msg phoneNumber invalid-feedback"></div>
                            </div>
                            <div class="col-lg-4">
                              <label for="email" class="form-label">Email</label>
                              <input
                                type="email"
                                name="email"
                                class="form-control"
                                id="email"
                                placeholder="Digite seu email"
                                required
                              >

                              <div class="msg email invalid-feedback"></div>

                            </div>
                          </div>
                      <div class="d-flex flex-lg-row flex-column justify-content-lg-end mt-5">
                        <button type="submit" class="btn btn-main px-5 rounded-pill nextStepBtn_">Prosseguir</button>
                      </div>
                    </div>
                </form>  
                    <div class="tab-pane fade" id="nav-whatsapp-info" role="tabpanel" aria-labelledby="nav-whatsapp-info-tab">         
                      <div class="alert alert-success alert-message d-none mt-4"></div>          
                      <form
                        class="whatsapp-send-contact-form form-ajax"
                        id="form-whatsapp-flutuante"
                        method="POST"
                        action="/"
                        autocomplete="off"
                      >
                      <h2 class="modal-subtitle-1 mb-4">Qual o endereço do imóvel que você se interessou?</h2>          
                        <input type="hidden" name="agency_id" class="agency_input">          
                        <div class="row g-3">
                          <div class="col-lg-4">
                            <label for="name" class="form-label">Rua</label>
                            <input
                              type="text"
                              name="name"
                              class="form-control"
                              id="name"
                              placeholder="Digite o nome da rua"
                            >
                          </div>        
                          <div class="col-lg-4">
                            <label for="telephone" class="form-label">Bairro</label>
                            <input
                              type="tel"
                              name="phone"
                              class="form-control phone"
                              id="telephone"
                              placeholder="Digite o nome do bairro"
                            >
                          </div>
                          <div class="col-lg-4">
                            <label for="email" class="form-label">Nº do imóvel</label>
                            <input
                              type="email"
                              name="email"
                              class="form-control"
                              id="email"
                              placeholder="Digite 0 número do imóvel"
                            >
                          </div>
                          <div class="col-lg-12">
                            <label for="message" class="form-label">Mensagem</label>
                            <textarea
                                class="form-control "
                                name="message"
                                id="contact-form-message"
                                placeholder="Insira alguma dúvida ou mensagem"
                                ></textarea>
                                <div class="invalid-feedback"></div>
                          </div>
                        </div>          
                        <div class="d-flex flex-lg-row flex-column justify-content-between align-items-lg-center gap-4 mt-lg-5 mt-3">
                          <div class="form-check">
                          </div>
                          <div class="d-flex flex-lg-row flex-column gap-2">
                            <a class="btn btn-white px-5 rounded-pill prevStepBtn order-lg-first order-last" href="#">Voltar</a>
                            <button
                              type="submit"
                              class="btn btn-main px-4 rounded-pill order-lg-last order-first submit-button"
                            >
                              Enviar
                            </button>
                        </form>
                          </div>
                        </div>
                              
                    </div>
                  </div>
              </div>            
          </div> 
        </section>
    
      </div>
    </div>
  </div>
</main>

@endsection

@section('js')
  <script src="{{ mix('/js/site/agencies.min.js') }}"></script>
  <script src="{{ mix('/js/site/contact/slider.min.js') }}"></script>

  <script>
    $('.nextStepBtn_').click(function(event) {
      event.preventDefault();

      let target = $(event.target);
      let navId = target.closest('.tab-pane.active').attr("aria-labelledby");

      let activeTab = $(`#${navId}`);      

      var aTab;
        var tabs = document.getElementsByClassName('tab-pane');
        for(var i=tabs.length; i--;){             
            if(tabs[i].classList.contains("show")){ 
                aTab = tabs[i];                
            }            
        }
        
        if(aTab !== undefined){

          let emptyInput=0;

            // we found the active tab, now we get the inputs
            var inputs = aTab.getElementsByTagName("input");

            // check to make sure each is not empty
            for(var i=inputs.length; i--;){
                if(inputs[i].value === ""){      
                  if(inputs[i].hasAttribute('required'))              
                    emptyInput++;
                }
            }

            if(emptyInput === 0){
              nextTabHandler(activeTab);
              console.log(emptyInput)
            }            
        }
    });

    $('form').change(function(event) {
      const {name, value} = event.target;
      const {id, val} = event.currentTarget;      
      let form = document.getElementById(id);
      console.log(event);

      let error = "Campo obrigatório";
      for (const input of inputs) {
          if(input.hasAttribute('required')){
            let at = input.getAttribute(name);
            let empty = 0;
            let el = document.getElementsByClassName(at);            
            if(input.value === ""){            
                el.innerHTML = error;
                console.log(1)
            }else{
              el.innerHTML = "";
              input.classList.remove("is-invalid");
            }
        }
      }
    });
  </script>
@endsection
