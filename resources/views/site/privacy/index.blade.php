@extends('layouts.site')
@section('css')
    <style>
        header {
            position: relative;
        }

        header .navbar {
            background-color: #FFF;
        }

        header .navbar .navbar-nav .nav-link {
            color: #000;
        }

        nav:not(#navbar) {
            border-bottom: 2px solid #e1e0e7;
            margin-bottom: 30px;
        }

        @media (max-width: 991px) {
            #privacy-tab {
                margin-bottom: 10px;
            }

            nav:not(#navbar) {
                border-bottom: none;
                margin-bottom: 30px;
            }

            .nav-link {
                display: flex;
                width: 320px !important;
                height: 39px !important;
                border-bottom: 4px solid #E1E0E7 !important;
            }
        }

        .nav-link.active::after {
            background-color: #4e4b59;
            border-radius: 50px;
            bottom: 0;
            content: "";
            height: 4px;
            left: 0;
            margin-top: .5rem;
            position: absolute;
            transform: translateY(50%);
            width: 100%;
        }

        .mb-15 {
            margin-bottom: 15px;
        }

        .mb-25 {
            margin-bottom: 25px;
        }

        .mb-30 {
            margin-bottom: 30px;
        }

        .mb-75 {
            margin-bottom: 75px;
        }

        .fw-700 {
            font-weight: 700;
            color: #000;
        }

        .fw-200 {
            font-weight: 200;
            color: #000;
        }

        .privacy-terms-content {
            padding-top: 48px !important;
        }

        #dataExclusionPositiveFeedback {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .check-svg {
            margin-top: 50px;
            margin-bottom: 25px;
        }
    </style>
@endsection

@section('content')
    <main>
        <section class="privacy-terms-content">
            <div class="container">
                <div class="row px-sm-0 px-3 justify-content-lg-center">
                    <div class="col-lg-10 px-lg-5">
                        <h1 class="post-inside-title">A Mirantte mantém um relacionamento de confiança e transparência com
                            seus clientes, fornecedores e parceiros</h1>

                        <nav class="d-flex align-items-center justify-content-between">
                            <div class="nav nav-tabs main-tabs-style" id="nav-tab" role="tablist">
                                <button class="nav-link active" id="privacy-tab" data-bs-toggle="tab" type="button"
                                    role="tab" aria-selected="true">
                                    Política de privacidade
                                </button>
                                <button class="nav-link" id="cookies-tab" data-bs-toggle="tab" type="button" role="tab"
                                    aria-selected="false">
                                    Política de cookies
                                </button>
                            </div>
                        </nav>

                        <div id="privacy-content">
                            <p class="post-text mb-30">
                                A MIRANTTE preza pela transparência nas relações e no respeito de nossos clientes
                                fornecedores, parceiros e usuários do site domínio Mirantte.com.br e qualquer outro site,
                                loja ou aplicativo operado através de nosso domínio. Desta forma estamos amplamente
                                comprometidos com a proteção da sua privacidade de acordo com as leis vigentes no Brasil,
                                bem como as melhores práticas de Governança de Dados, e por meio deste documento você poderá
                                se informar sobre a utilização dos seus dados pessoais, ter conhecimento das regras
                                relacionadas à forma como coletamos, registramos, armazenamos, utilizamos, compartilhamos e
                                excluímos os dados pessoais que você nos fornece quando entra em nosso website e utiliza
                                nossas ferramentas, ou quando você nos contata de outra forma e coletamos seus dados
                                pessoais.
                                <br><br>
                                AO ACESSAR NOSSO SITE – MIRANTTE.COM.BR, ENVIAR COMUNICAÇÕES OU FORNECER QUALQUER TIPO DE
                                DADO PESSOAL, VOCÊ DECLARA ESTAR CIENTE COM RELAÇÃO AOS TERMOS AQUI PREVISTOS E DE ACORDO
                                COM A POLÍTICA DE PRIVACIDADE, A QUAL DESCREVE AS FINALIDADES E FORMAS DE TRATAMENTO DE SEUS
                                DADOS PESSOAIS QUE VOCE DISPONIBILIZAR.
                                <br><br>
                                Essa Política de Privacidade fornece uma visão geral de nossas práticas de privacidade e das
                                escolhas que você pode fazer, bom como direitos que você pode exercer em relação aos seus
                                Dados Pessoais tratados por nós.
                                Além disso, a Política de Privacidade não se aplica a quaisquer aplicativos, produtos,
                                serviços, site ou recursos de mídia social de terceiros que possam ser oferecidos ou
                                acessados por meio do site. O acesso a esses links fará com que você deixe o nosso site e
                                poderá resultar na coleta ou compartilhamento de informações sobre você por terceiros.
                                Nós não controlamos, endossamos ou fazemos quaisquer representações sobre sites de terceiros
                                ou suas práticas de privacidade que podem ser diferentes das nossas.
                                Recomendamos que você revise a Política de Privacidade de qualquer site com o qual você
                                interaja antes de permitir a coleta e o uso de seus Dados Pessoais.
                                Caso você nos envie Dados Pessoais referentes outras pessoas físicas, voce declara ter a
                                competência para fazê-lo e declara ter obtido o consentimento necessário para autorizar o
                                uso de tais informações nos termos desta Política de Privacidade.
                            </p>

                            <h4 class="mb-30">Definições preliminares</h4>

                            <p class="post-text">
                                <span class="fw-700">DADOS PESSOAIS</span> - Qualquer informação relacionada a pessoa
                                natural, direta ou indiretamente, identificada ou identificável, seja sensível ou não.
                                <br><br>
                                <span class="fw-700">DADO PESSOAL SENSÍVEL</span> - Categoria especial de dados pessoais
                                referentes a origem racial ou étnica, convicção religiosa, opinião política, filiação a
                                sindicato ou a organização de carácter religioso, filosófico ou político, referentes à saúde
                                ou à vida sexual, dados genéticos ou biométricos relativos à pessoa natural.
                                <br><br>
                                <span class="fw-700">TRATAMENTO DE DADOS PESSOAIS</span> - Toda operação realizada com dados
                                pessoais, como as que se referem: a coleta, produção, recepção, classificação, utilização,
                                acesso, reprodução, transmissão, distribuição, processamento, arquivamento, armazenamento,
                                eliminação, avaliação ou controle da informação, modificação, comunicação, transferência,
                                difusão ou extração.
                                <br><br>
                                <span class="fw-700">TITULAR DOS DADOS</span> – É a pessoa proprietária das informações
                                pessoais, sensíveis ou não.
                                <br><br>
                                <span class="fw-700">ANONIMIZAÇÃO</span> - Processo por meio do qual o dado perde a
                                possibilidade de associação, direta ou indireta, a um indivíduo, considerados os meios
                                técnicos razoáveis e disponíveis no momento do tratamento.
                                <br><br>
                                <span class="fw-700">LEIS DE PROTEÇÃO DE DADOS</span> – significa todas as disposições
                                legais que regulam o Tratamento de Dados Pessoais, incluindo, porém sem se limitar, a Lei
                                13.709/18 – LEI GERAL DE PROTEÇÃO DE DADOS PESSOAIS (“LGPD”)
                                <br><br>
                                <span class="fw-700">USO COMPARTILHADO DE DADOS</span> comunicação, difusão, transferência
                                internacional, interconexão de dados pessoais ou tratamento compartilhado de bancos de dados
                                pessoais por órgãos e entidades públicos no cumprimento de suas competências legais, ou
                                entre esses e entes privados, reciprocamente, com autorização específica, para uma ou mais
                                modalidades de tratamento permitidas por esses entes públicos, ou entre entes privados.
                                <br><br>
                                <span class="fw-700">TRANSFERENCIA INTERNACIONAL DE DADOS</span> – transferência de dados
                                pessoais para País Estrangeiro ou organismo internacional do qual o País seja membro.
                                <br><br>
                                <span class="fw-700">PARA QUE COLETAMOS SEUS DADOS?</span>
                                <br>
                                Podemos coletar e processar os seguintes dados pessoais sobre você:
                                <br><br>
                                Informações que você nos fornece – Você nos fornece seus dados pessoais de várias maneiras,
                                dentre elas:
                                <br><br>
                                Quando solicita atendimento no site para:
                            </p>
                            <ul class="post-text">
                                <li>Procura de imóvel para alugar;</li>
                                <li>Procura de imóvel para comprar;</li>
                                <li>Cadastra imóvel para locação;</li>
                                <li>Cadastra imóvel para venda;</li>
                                <li>outros assuntos.</li>
                            </ul>
                            <p class="post-text">
                                No contato ao site, podemos coletar:
                            </p>
                            <ul class="post-text">
                                <li>Dados de contato: nome, sobrenome, número de telefone, endereço, cidade, estado e
                                    endereço de e-mail</li>
                                <li>Informações enviadas: informações que você nos envia via formulário (dúvidas,
                                    reclamações, sugestões, críticas, elogios, etc.)</li>
                                <li>Ao responder a perguntas de nossos funcionários/colaboradores em relação ao atendimento
                                    solicitado você também pode nos fornecer outros dados pessoais necessários para o
                                    cumprimento da finalidade proposta.</li>
                            </ul>
                            <p class="post-text">
                                Você também pode nos fornecer seus dados pessoais ao entrar em contato conosco por WhatsApp,
                                correio, telefone, e-mail ou outro meio.
                                <br>
                                Informações que coletamos sobre você – Nós podemos coletar informações sobre seu computador
                                ou
                                dispositivo, incluindo seu endereço IP, localização, sistema operacional, informações do
                                navegador, informações sobre sua visita, seu histórico de navegação e como você usa nosso
                                site.
                                <br>
                                Esses tipos de dados são coletados por cookies e tecnologias relacionadas, incluindo Google
                                Ads,
                                Google Analytics e Facebook Ads.
                                <br>
                                Ao acessar nosso site pela primeira vez de certas jurisdições, dentre as quais a jurisdição
                                brasileira, você receberá uma mensagem avisando que cookies e tecnologias semelhantes estão
                                em
                                uso.
                                <br>
                                Ao clicar em “Aceitar” você indica que entende e concorda com o uso dessas tecnologias,
                                conforme
                                descrito em nossa Política de Cookies.
                            </p>

                            <h4 class="post-text fw-700 mb-30">Como usamos seus dados?</h4>

                            <p class="post-text">
                                O uso de seus dados será feito para atender às seguintes finalidades, sempre baseadas nas
                                bases legais de tratamento previstas na LGPD, que podem ou não depender de consentimento,
                                mas a este não se resumem:
                            </p>

                            <ul class="post-text mb-30">
                                <li>Diligências pré-contratuais e execução de contrato do qual o titular seja parte,
                                    incluindo todas as atividades necessárias para contatá-lo atendê-lo e orientar acerca de
                                    questões imobiliárias;</li>
                                <li>Ações de marketing;</li>
                                <li>Para desenvolver e melhorar nosso Site e Dataset, por exemplo, revisando as visitas ao
                                    site e as suas várias subpáginas;</li>
                                <li>Cumprimento de obrigações legais e/ou regulatórias;</li>
                                <li>Exercício regular de direitos em processo;</li>
                                <li>Compartilhamento com empresas subcontratantes e parceiras que auxiliam na prestação do
                                    nosso serviço.</li>
                                <li>Elaboração de boletos de cobrança de aluguéis, quer na qualidade de Locador ou
                                    Locatário;</li>
                            </ul>

                            <h4 class="post-text fw-700 mb-30">COMPARTILHAMENTO DE DADOS PESSOAIS COM TERCEIROS</h4>

                            <p class="post-text mb-30">
                                Em termos gerais, seus dados incluem seu consentimento por meio do envio de informações
                                fornecidos por você em nossos formulários.
                                O acesso aos seus dados é restrito à nossa equipe, podendo, entretanto, haver o
                                compartilhamento de seus dados pessoais a subcontratantes e parceiros, como imobiliárias,
                                administradoras de condomínios, bancos e financeiras, empresas de análises de crédito, entre
                                outras, para realização de atividades de tratamento congruente às finalidades desta
                                política, sendo garantido que caso haja mudança de finalidade, o titular deverá ser
                                devidamente informado.
                                Ao dar o seu consentimento, você concorda explicitamente com isso. Seus dados pessoais podem
                                ser divulgados se exigido pela lei e pelas autoridades competentes, podendo também ser
                                compartilhados com terceiros das seguintes maneiras:
                                Com empresas parceiras que voce selecionar ou optar enviar seus dados, dúvidas, perguntas,
                                etc., e provedores de serviços ou parceiros para gerenciar ou suportar alguns aspectos de
                                nossas operações comerciais, podendo estes servidores de serviços estar localizados em
                                Portugal, Estados Unidos, no Brasil, incluindo: Prestadores de serviços de hospedagem e
                                armazenamento de dados, gerenciamento de fraudes, suporte ao cliente, atividades de
                                publicidades e marketing; com empresas de gerenciamento de site;
                            </p>

                            <h4 class="post-text fw-700 mb-30">TRANSFERÊNCIAS INTERNACIONAIS DE DADOS</h4>

                            <p class="post-text mb-30">
                                Dados pessoais e informações de outras naturezas coletadas por nós, podem ser transferidos
                                ou acessados por nossa filial localizada em Portugal, ou por entidades pertencentes ao grupo
                                corporativo das empresas parceiras em todo o mundo de acordo com esta Política.
                            </p>

                            <h4 class="post-text fw-700 mb-30">COLETA AUTOMÁTICA DE DADOS PESSOAIS</h4>

                            <p class="post-text mb-30">
                                Ao acessar nosso site, ele poderá armazenar ou recuperar informações em seu navegador,
                                principalmente na forma de cookies, que são arquivos de texto contendo pequenas quantidades
                                de informações, sobre você, suas preferências e seu dispositivo, sendo estas informações são
                                utilizadas para que nosso site funcione de acordo com o que voce espera. Muito embora estas
                                informações não o identifiquem diretamente, poderão oferecer uma experiencia na internet
                                mais personalizada.
                            </p>

                            <h4 class="post-text fw-700 mb-30">DIREITOS DO USUÁRIO</h4>

                            <p class="post-text" style="margin-bottom: 0px;">
                                Em algumas circunstâncias, você poderá nos contatar para exercer os direitos previstos na
                                LGPD, sobretudo os seguintes:
                            </p>

                            <ul class="post-text mb-30">
                                <li>Confirmação da existência de tratamento</li>
                                <li>Acesso aos dados</li>
                                <li>Correção de dados incompletos, inexatos ou desatualizados</li>
                                <li>Anonimização, bloqueio ou eliminação de dados desnecessários, excessivos ou tratados em
                                    desacordo com a lei</li>
                                <li>Revogação do consentimento, se aplicável</li>
                                <li>Eliminação dos dados tratados com o consentimento, se aplicável</li>
                                <li>Informação da possibilidade de recusar o consentimento e consequências</li>
                                <li>Informação das entidades pública e privadas a quem os dados foram compartilhados</li>
                                <li>Direito de oposição em havendo descumprimento da lei nas hipóteses de dispensa do
                                    consentimento</li>
                            </ul>

                            <p class="post-text mb-30">
                                Nosso objetivo é responder às solicitações feitas por você no prazo de quinze dias, mas
                                podemos estender esse período por mais dois meses, disponibilizando uma declaração clara e
                                completa quanto à origem dos dados, (in)existência de registro, critérios utilizados e
                                finalidade de tratamento. No entanto, para solicitações limitadas à confirmação do
                                tratamento ou ao acesso de dados, a resposta será providenciada de imediato, em formato
                                simplificado.
                                * Para sua segurança, talvez tenhamos de solicitar informações adicionais sobre você para
                                nos ajudar a confirmar a identidade do solicitante.
                            </p>

                            <h4 class="post-text fw-700 mb-30">TEMPO ARMAZENAMENTO DE SEUS DADOS PESSOAIS:</h4>

                            <p class="post-text mb-30">
                                Suas informações pessoais serão usadas e armazenadas por nós durante o tempo necessário para
                                responder aos propósitos legais, contratuais e comerciais da incluindo a duração do seu
                                relacionamento conosco e pelo período necessário, após esse período levaremos em conta as
                                obrigações legais, contratuais ou comerciais em curso, tais como atendimento às exigências
                                regulamentares relacionadas à retenção de informações ou para responder a solicitações de
                                autoridades governamentais e o tempo necessário para suporte a quaisquer ações judiciais.
                                Buscamos adotar medidas técnicas e organizacionais previstas pelas Leis de Proteção de Dados
                                adequadas para proteção dos Dados Pessoais da nossa organização.
                                Infelizmente nenhuma transmissão ou sistema de armazenamento de dados tem a garantia de
                                serem 100% seguros.
                                Caso tenha motivos para acreditar que sua interação conosco tenha deixado de ser segura (por
                                exemplo caso acredite que a segurança de qualquer uma de suas contas foi comprometida) favor
                                nos notificar imediatamente.
                                Mantemos um programa de melhoria contínua, adotando medidas administrativas, técnicas e de
                                segurança física para proteger as informações contra acesso não autorizado, perda,
                                destruição ou alteração das mesmas.
                            </p>

                            <h4 class="post-text fw-700 mb-30">DA SEGURANÇA DOS DADOS PESSOAIS ARMAZENADOS</h4>

                            <p class="post-text mb-30">
                                A MIRANTTE aplicará as medidas técnicas e organizativas aptas a proteger os dados pessoais
                                de acessos não autorizados e de situações de destruição, perda, alteração, comunicação ou
                                difusão de tais dados.
                                A plataforma não se exime de responsabilidade por culpa exclusiva de terceiro, como em caso
                                de ataque de hackers ou crackers, ou culpa exclusiva do usuário, como no caso em que ele
                                mesmo transfere seus dados a terceiros.
                                A MIRANTTE se compromete a comunicar o USUÁRIO/VISITANTE em caso de alguma violação de
                                segurança dos seus dados pessoais.
                                Os dados pessoais armazenados são tratados com confidencialidade, dentro dos limites legais.
                                No entanto, as informações podem ser divulgadas nos casos legalmente previstos ou em caso de
                                violação aos termos do presente documento.
                            </p>

                            <h4 class="post-text fw-700 mb-30">ATUALIZAÇÃO DA POLÍTICA DE PRIVACIDADE</h4>

                            <p class="post-text mb-30">
                                No futuro, poderemos optar por modificar ou alterar a política de privacidade aqui descrita,
                                quer devido a alterações na legislação, quer por forma a abranger novos desenvolvimentos da
                                Internet. Por este motivo, reservamo-nos o direito de efetuar quaisquer alterações e
                                recomendamos que visite o nosso Website regularmente para destas alterações tomar
                                conhecimento.
                            </p>
                        </div>

                        <div id="cookies-content" style="display: none;">
                            <p class="post-text mb-30">
                                O site utiliza "cookies" para aumentar o desempenho e melhorar a experiência do usuário.
                            </p>

                            <h4 class="post-text fw-700 mb-30">O que são Cookies?</h4>

                            <p class="post-text mb-30">
                                O site pode colocar cookies ou arquivos semelhantes, para nos dizer se você já visitou o
                                site anteriormente, para lembrar suas preferências um exemplo os imóveis favoritados, se
                                você é novo visitante ou para facilitar a navegação pelo site, e para personalizar a sua
                                experiência ao visitar nosso site Os cookies nos permitem coletar informações técnicas e de
                                navegação, como o tipo de navegador, o tempo gasto nos nossos sites e as páginas visitadas.
                                Os cookies podem melhorar a sua experiência on-line, ao salvar suas preferências enquanto
                                você visita um site específico. O cookie não nos dá acesso ao seu dispositivo ou a
                                informações sobre você, exceto aos dados que você escolher compartilhar conosco.
                            </p>

                            <h4 class="post-text fw-700 mb-30">Quais os tipos de cookies que utilizamos?</h4>

                            <p class="post-text mb-30">
                                Em geral, os cookies utilizados no Site podem ser divididos de acordo com as seguintes
                                categorias:
                                Cookies de sessão: Esses cookies são usados “na sessão”, a cada vez que você visita e
                                expiram em seguida, quando você deixa um site ou logo depois: não são armazenados no seu
                                dispositivo permanentemente, não contêm dados pessoais e ajudam a minimizar a necessidade de
                                transferir dados pela internet. Esses cookies podem ser excluídos ou você pode se recusar a
                                permitir o uso, mas isso prejudicará o desempenho e a sua experiência no uso do Site. Os
                                cookies também utilizam registros de hora que registram quando você acessa e quando você sai
                                de um Site.
                                Cookies persistentes: Este tipo de cookie é salvo no seu dispositivo por um período fixo (às
                                vezes, por algumas horas, outras, por um ano ou mais) e não é excluído ao encerrar o
                                navegador. Os cookies persistentes são utilizados quando precisamos lembrar quem você é por
                                mais de uma sessão de navegação. Por exemplo, esse tipo de cookie pode ser usado para
                                armazenar preferências, para que sejam lembradas em uma próxima visita ao site.
                            </p>

                            <h4 class="post-text fw-700 mb-30">Cookies analíticos ou de desempenho</h4>

                            <p class="post-text mb-30">
                                Cookies de desempenho: são usados para analisar a forma como o Site é usado e para monitorar
                                seu desempenho, o que nos permite melhorar a sua experiência no uso do Site. Também podemos
                                usar esses dados para compilar relatórios que nos ajudam a analisar como o Site está sendo
                                utilizado, quais são os problemas mais comuns e como podemos melhorar o Site.
                            </p>

                            <p class="post-text mb-30">
                                Cookies de terceiros: Alguns de nossos parceiros podem configurar cookies nos dispositivos
                                dos usuários que acessam nosso site.
                                Estes cookies, em geral, visam possibilitar que nossos parceiros possam oferecer seu
                                conteúdo e seus serviços ao usuário que acessa nosso site de forma personalizada, por meio
                                da obtenção de dados de navegação extraídos a partir de sua interação com o site.
                                O usuário poderá obter mais informações sobre os cookies de terceiro e sobre a forma como os
                                dados obtidos a partir dele são tratados, além de ter acesso à descrição dos cookies
                                utilizados e de suas características, acessando o seguinte link:
                            </p>

                            <p class="post-text mb-30" style="display:inline;">
                                <span class="fw-200">Google Ads e
                                    Analytics:</span>https://static.googleusercontent.com/media/www.google.com/pt-BR//intl/pt-BR/policies/privacy/google_privacy_policy_pt-BR.pdf
                            </p>
                        </div>

                    </div>

                    <div class="col-12 post-divisor-line mx-auto"></div>

                    <div class="d-flex flex-sm-row flex-column justify-content-center">
                        <a id="dataExclusionModalOpen"
                            class="btn btn-white rounded-pill du-white-btn order-sm-first order-last"
                            style="width: auto">Solicitar exclusão de dados</a>
                    </div>
                </div>
        </section>
    </main>
    <div class="modal fade px-lg-2" id="dataExclusionModal" tabindex="-1" aria-labelledby="dataExclusionModal"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content" style="min-height: 428px;">
                <div class="modal-header border-bottom-0 d-lg-flex d-none">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="d-flex flex-lg-row flex-column justify-content-between mb-30">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h1 id="modalTitle"
                                    class="modal-title-1 d-flex justify-content-lg-start justify-content-between align-items-lg-start align-items-center">
                                    Solicitar exclusão de dados
                                </h1>
                            </div>
                            <div class="modal-header border-bottom-0 d-lg-none d-flex p-2">
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                        </div>
                    </div>

                    <div id="dataExclusionForm">
                        <div class="col-lg-12 mb-15">
                            <label for="name" class="form-label">Nome Completo</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name') }}"
                                id="name" placeholder="Insira seu nome">
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="col-lg-12 mb-15">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" name="email"
                                class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}"
                                value="{{ old('email') }}" id="email" placeholder="Insira seu email cadastrado">
                            <div class="invalid-feedback">{{ $errors->first('email') }}</div>
                        </div>
                        <div class="col-lg-12 mb-25">
                            <label for="telephone" class="form-label">Número de Telefone</label>
                            <input type="tel" name="phone"
                                class="form-control phone {{ $errors->has('phone') ? 'is-invalid' : '' }}"
                                value="{{ old('phone') }}" id="phone" placeholder="(99) 99999-99999">
                            <div class="invalid-feedback">{{ $errors->first('phone') }}</div>
                        </div>

                        <input type="button" id="dataExclusionSubmit"
                            class="btn btn-main rounded-pill text-white col-lg-12" style="height: 45px;"
                            value="Solicitar">
                    </div>
                    <div id="dataExclusionPositiveFeedback" style="display:none;">
                        <div class="check-svg">
                            <svg width="60" height="60" viewBox="0 0 60 60" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M55 27.7V30C54.9969 35.3911 53.2513 40.6367 50.0233 44.9546C46.7954 49.2724 42.2582 52.4312 37.0884 53.9597C31.9186 55.4883 26.3931 55.3047 21.3362 53.4365C16.2792 51.5682 11.9616 48.1152 9.0274 43.5927C6.09317 39.0701 4.69948 33.7202 5.05419 28.3408C5.40891 22.9614 7.49302 17.8408 10.9957 13.7427C14.4984 9.64455 19.232 6.78845 24.4905 5.60036C29.749 4.41227 35.2507 4.95584 40.175 7.15"
                                    stroke="#40C351" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M55 10L30 35.025L22.5 27.525" stroke="#40C351" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" />
                            </svg>

                        </div>
                        <h4 class="mb-30">Solicitado com sucesso!</h4>
                        <p class="post-text mb-75">Seus dados serão excluídos dos nossos sistemas.</p>
                        <input type="button" class="btn btn-main rounded-pill text-white col-lg-12"
                            style="height: 45px;" data-bs-dismiss="modal" value="Fechar">
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script>
        $(document).ready(function() {
            $('#privacy-tab').click(function() {
                $('#privacy-content').show();
                $('#cookies-content').hide();
            });

            $('#cookies-tab').click(function() {
                $('#privacy-content').hide();
                $('#cookies-content').show();
            });

            const openModal = $('#dataExclusionModalOpen');
            const modalTitle = $('#modalTitle');
            const dataExclusionForm = $('#dataExclusionForm');
            const dataExclusionSubmit = $('#dataExclusionSubmit');
            const dataExclusionPositiveFeedback = $('#dataExclusionPositiveFeedback');

            const name = $('#name');
            const nameInvalidFeedback = name.next('.invalid-feedback');

            const email = $('#email');
            const emailInvalidFeedback = email.next('.invalid-feedback');

            const phone = $('#phone');
            const phoneInvalidFeedback = phone.next('.invalid-feedback');

            openModal.on('click', function(e) {
                e.preventDefault();

                dataExclusionPositiveFeedback.attr('style', 'display: none;');

                modalTitle.attr('style', 'display: block;')

                dataExclusionForm.attr('style', 'display: block;');

                name.val('');
                name.removeClass('is-invalid');
                name.next('.invalid-feedback').text('');

                email.val('');
                email.removeClass('is-invalid');
                email.next('.invalid-feedback').text('');

                phone.val('');
                phone.removeClass('is-invalid');
                phone.next('.invalid-feedback').text('');

                $('#dataExclusionModal').modal('show');
            });

            dataExclusionSubmit.on('click', function() {
                if (name.val() === '') {
                    name.addClass('is-invalid')
                    nameInvalidFeedback.text('O campo nome é obrigatório.');
                    return;
                }

                if (email.val() === '') {
                    email.addClass('is-invalid')
                    emailInvalidFeedback.text('O campo email é obrigatório.');
                    return;
                }

                if (phone.val() === '') {
                    phone.addClass('is-invalid')
                    phoneInvalidFeedback.text('O campo telefone é obrigatório.');
                    return;
                }

                $.ajax({
                    url: '{{ route('site.privacy.mail') }}',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        name: name.val(),
                        email: email.val(),
                        phone: phone.val()
                    },
                    success: function(response) {
                        if (response.success) {
                            modalTitle.attr('style', 'display: none !important;')

                            dataExclusionForm.attr('style', 'display: none;');

                            dataExclusionPositiveFeedback.attr('style', 'display: flex;');
                        }
                    },
                    error: function(response) {
                        console.log(response)
                        if (response.responseJSON) {
                            email.addClass('is-invalid')
                            emailInvalidFeedback.text(response.responseJSON.errors.email[0]);
                        }
                    }
                });
            });
        });
    </script>
@endsection
