<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\{
    ImProxyApi\LocationController,
    ImProxyApi\ImProxyApiPropertyController,
    ImProxyApi\PortugalSendInterestController,
    Location\LocationSearchDistrictController,
    Location\LocationSearchCityController,
    WhatsappSendContactController,
    Property\PropertyFavoriteController,
    Property\PropertyTrashedController,
    Loft\ReceiveVisitController,
    Loft\ReceiveVisitHomologController,
    QrCode\QrCodePageController,
};

use App\Http\Controllers\Site\{
    Home\HomeController,
    Property\PropertyController,
    Property\PropertyDataController,
    Property\PropertySimilarDataController,
    Property\PropertyHighlightedDataController,
    Property\PropertyRequestVisitController,
    Property\PropertySendContactController,
    Property\PropertyWhatsappSendContactController,
    AboutUs\AboutUsController,
    Blog\BlogController,
    Blog\PostDataController,
    Blog\RelatedPostDataController,
    Contact\ContactController,
    Contact\ContactSendMailController,
    Contact\ContactAgencyController,
    Announce\AnnounceController,
    Announce\AnnounceSendMailController,
    Administration\AdministrationController,
    Administration\AdministrationSendMailController,
    WorkWithUs\WorkWithUsController,
    WorkWithUs\WorkWithUsSendMailController,
    Privacy\PrivacyController,
    Privacy\PrivacySendMailController,
    Newsletter\NewsletterEmailController,
    Agency\AgencyController,
    Auth\RegisterController,
    Auth\AuthenticatedSessionController as SiteAuthenticatedController,
    Auth\PasswordResetLinkController as SitePasswordResetLinkController,
    Auth\NewPasswordController as SiteNewPasswordController,
    Launch\LaunchController,
    Launch\LaunchSendInterestController,
    Launch\LaunchAnothersDataController,
    Launch\LaunchHighlightedDataController,
    Launch\LaunchViewsDataController
};

use App\Http\Controllers\User\{
    Dashboard\DashboardController as UserDashboardController,
    Alert\AlertController as UserAlertController,
    Favorite\FavoriteController as UserFavoriteController,
    Favorite\FavoriteDataController as UserFavoriteDataController,
    Favorite\FavoriteFolder\FavoriteFolderController as UserFavoriteFolderController,
    Favorite\FavoriteFolder\FavoriteFolderDataController as UserFavoriteFolderDataController,
    Favorite\FavoriteFolder\FavoriteFolderPropertyDataController as UserFavoriteFolderPropertyDataController,
    Trashed\TrashedDataController as UserTrashedDataController,
    Profile\ProfileController as UserProfileController,
    Property\PropertyAddToFavoriteFolderController as UserPropertyAddToFavoriteFolderController,
    MyProperty\MyPropertyController as UserMyPropertyController,
    MyProperty\MyPropertySendConfirmationEmailController as UserMyPropertySendConfirmationEmailController,
    MyProperty\MyPropertyConfirmationController as UserMyPropertyConfirmationController,
    MyProperty\MyPropertyRequestChangeController as UserMyPropertyRequestChangeController
};

use App\Http\Controllers\CMS\{
    Auth\AuthenticatedSessionController as CmsAuthenticatedSessionController,
    Auth\PasswordResetLinkController as CmsPasswordResetLinkController,
    Auth\NewPasswordController as CmsNewPasswordController,
    Dashboard\DashboardController as CmsDashboardController,
    Property\PropertyController as CmsPropertyController,
    Property\PropertyDataController as CmsPropertyDataController,
    Property\PropertyHighlightController as CmsPropertyHighlightController,
    Property\PropertyPermutaController as CmsPropertyPermutaController,
    Testimonial\TestimonialController as CmsTestimonialController,
    Testimonial\TestimonialDataController as CmsTestimonialDataController,
    SiteUser\SiteUserController as CmsSiteUserController,
    SiteUser\SiteUserDataController as CmsSiteUserDataController,
    SiteUser\SiteUserExportController as CmsSiteUserExportController,
    NewsletterEmail\NewsletterEmailController as CmsNewsletterEmailController,
    NewsletterEmail\NewsletterEmailDataController as CmsNewsletterEmailDataController,
    NewsletterEmail\NewsletterEmailExportController as CmsNewsletterEmailExportController,
    Agency\AgencyController as CmsAgencyController,
    Agency\AgencyDataController as CmsAgencyDataController,
    Launch\LaunchController as CmsLaunchController,
    Launch\LaunchDataController as CmsLaunchDataController,
    Launch\LaunchPropertyDataController as CmsLaunchPropertyDataController,
};
use App\Http\Controllers\GrupoZap\ReceiveLeadController as ReceiveGzapLeadController;
use App\Http\Controllers\ChavesNaMao\ReceiveLeadController as ReceiveCnmLeadController;
use App\Http\Controllers\ChavesNaMao\HomologReceiveLeadController as HomologReceiveCnmLeadController;
use App\Http\Controllers\Lastro\CrmLeadCreationController;
use App\Http\Controllers\Site\Launch\LaunchTradeDataController;
use App\Http\Controllers\Site\Property\PropertyTradeController;
use App\Http\Controllers\Site\PropertyCalculator\PropertyCalculatorController;
use App\Http\Controllers\Site\SerraAgency\SerraAgencyController;
use App\Http\Controllers\TalkLead\SendMessageToBrokerController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// rota para testar o layout do e-mail de avisos
// Route::get('property-alert-mail', function() {
//     $properties = Imovel::disponivelNoSite()->limit(5)->get()->map(function($property) {
//         $property->first_image = null;

//         if ($property->imovelFotos()->count() > 0) {
//             $property->first_image = $property->imovelFotos->first()->arquivo;
//         }

//         $property->valor_venda_ou_locacao = PropertyService::getPropertyPriceBasedOnFinalityFilter(
//             $property,
//             1
//         );

//         return $property;
//     });

//     return new PropertyAlertMail($properties,1);
// });

Route::group(['middleware' => 'xss-sanitizer'], function () {
    Route::post('whatsapp-send-contact', WhatsappSendContactController::class)->name('whatsapp-send-contact');

    //locations
    Route::get('locations/search-districts', LocationSearchDistrictController::class)->name('locations.search-districts');
    Route::get('locations/search-cities', LocationSearchCityController::class)->name('locations.search-cities');

    //properties
    Route::group([
        'prefix' => 'properties',
        'as' => 'properties.',
        'middleware' => ['auth', 'role:site']
    ], function () {
        //favorites
        Route::post('{imovel}/favorites', [PropertyFavoriteController::class, 'store'])->name('favorites.store');
        Route::delete('{imovel}/favorites', [PropertyFavoriteController::class, 'destroy'])->name('favorites.destroy');

        //trashed
        Route::post('{imovel}/trashed', [PropertyTrashedController::class, 'store'])->name('trashed.store');
        Route::delete('{imovel}/trashed', [PropertyTrashedController::class, 'destroy'])->name('trashed.destroy');
    });

    //ImProxyApi
    Route::get('/integrations/improxyapi/get-districts/{countryId}', [LocationController::class, 'getApiDistricts'])->name('api.districts.get');

    //loft
    Route::post('/integrations/loft/receive-visitors-homolog', ReceiveVisitHomologController::class)->name('loft.receive-visit-homolog');
    Route::post('/integrations/loft/receive-visitors', ReceiveVisitController::class)->name('loft.receive-visit');

    //Lastro
    Route::post('/integrations/lastro/crm-lead-creation', CrmLeadCreationController::class)->name('lastro.crm-lead-creation');

    //TalkLead WhatsApp Fac Messages to Broker/Manager
    Route::post('/integrations/talklead/send-fac-created-message-to-broker', SendMessageToBrokerController::class);

    //Grupo Zap
    Route::post('/grupozap/lead/{agencyId}', ReceiveGzapLeadController::class)->name('gzap.crm-lead');

    //Chaves na Mão
    //homolog
    Route::post('/integrations/cnm/lead-homolog/{agency_id}', HomologReceiveCnmLeadController::class)->name('homolog.cnm.crm-lead');
    //production
    Route::post('/integrations/cnm/lead/{agency_id}', ReceiveCnmLeadController::class)->name('cnm.crm-lead');

    //QRCodes
    Route::get('qrcode/{tag}', QrCodePageController::class)->name('qrcode');


    //qrcode agencies
    /*Route::get('qrcode/{agency}', [ContactAgencyController::class, 'index'])->name('contact-agency.index');*/


    //Site
    Route::group(['as' => 'site.'], function () {
        //home
        Route::get('/', [HomeController::class, 'index'])->name('home.index');

        //properties
        Route::get('imoveis/aluguel/{propertyType?}/{city?}/{district?}', [PropertyController::class, 'index'])
            ->name('properties.index.rent');

        Route::middleware('throttle:8,1')->group(function () {
            Route::get('imoveis/venda/{propertyType?}/{city?}/{district?}', [PropertyController::class, 'index'])
                ->name('properties.index.buy');
        });

        Route::get('/imoveis/portugal', [ImProxyApiPropertyController::class, 'index'])
            ->name('properties.index.pt');

        Route::get('/imoveis/portugal/data', [ImProxyApiPropertyController::class, 'getProperties'])
            ->name('properties.data.pt');

        Route::get('/imoveis/portugal/{purpose}/{id}', [ImProxyApiPropertyController::class, 'show'])->name('portugal.properties.show');

        Route::post('portugal/send-interest', PortugalSendInterestController::class)->name('portugal.send-interest');

        Route::get('imoveis/permuta', [PropertyTradeController::class, 'index'])->name('properties.trade.index');
        Route::middleware('throttle:8,1')->group(function () {
            Route::get('imoveis/{property_slug}', [PropertyController::class, 'show'])->name('properties.show')->middleware(\App\Http\Middleware\CheckVistaProperty::class);

            Route::get('properties-data', [PropertyDataController::class, 'index'])->name('properties-data.index');

            Route::get('properties-similar-data/{propertyId}', PropertySimilarDataController::class)->name('properties-similar-data.index');
            Route::get('properties-highlighted-data', PropertyHighlightedDataController::class)->name('properties-highlighted-data.index');
            Route::post('properties/request-visit', PropertyRequestVisitController::class)->name('properties.request-visit');
        });

        Route::middleware('throttle:3,1')->group(function () {
            Route::post('properties/send-contact', PropertySendContactController::class)->name('properties.send-contact');
            Route::post('properties/whatsapp-send-contact', PropertyWhatsappSendContactController::class)->name('properties.whatsapp-send-contact');
            Route::post('contact/send-mail', ContactSendMailController::class)->name('contact.send-mail');
            Route::post('announce/send-mail', AnnounceSendMailController::class)->name('announce.send-mail');
            Route::post('administration/send-mail', AdministrationSendMailController::class)->name('administration.send-mail');
            Route::post('work-with-us/send-mail', WorkWithUsSendMailController::class)->name('work-with-us.send-mail');
            Route::post('privacy/send-mail', PrivacySendMailController::class)->name('privacy.mail');
        });

        //contact
        Route::get('contato/{agency?}', [ContactController::class, 'index'])->name('contact.index');

        //announce
        Route::get('anuncie', [AnnounceController::class, 'index'])->name('announce.index');


        //administration
        Route::get('administracao', [AdministrationController::class, 'index'])->name('administration.index');

        //work with us
        Route::get('trabalhe-conosco', [WorkWithUsController::class, 'index'])->name('work-with-us.index');

        //privacy
        Route::get('politica-de-privacidade', [PrivacyController::class, 'index'])->name('privacy.index');

        //about us
        Route::get('quem-somos', [AboutUsController::class, 'index'])->name('about-us.index');

        //blog
        Route::get('blog', [BlogController::class, 'index'])->name('blog.index');
        Route::get('blog/{slug}', [BlogController::class, 'show'])->name('blog.show');
        Route::get('posts', PostDataController::class)->name('post-data.index');
        Route::get('related-posts/{id}', RelatedPostDataController::class)->name('related-post-data.index');

        //newsletter
        Route::post('newsletter/email', [NewsletterEmailController::class, 'store'])->name('newsletter.email.store');

        //agencies
        Route::get('agencies/{agency}', [AgencyController::class, 'show'])->name('agencies.show');

        Route::group(['middleware' => 'guest'], function () {
            Route::post('register', [RegisterController::class, 'store'])->name('register.store');
            Route::post('login', [SiteAuthenticatedController::class, 'store'])->name('login.store');
            Route::post('forgot-password/email', [SitePasswordResetLinkController::class, 'store'])->name('password.email');
            Route::get('resetar-senha/{token}', [SiteNewPasswordController::class, 'create'])->name('password.reset');
            Route::post('reset-password', [SiteNewPasswordController::class, 'store'])->name('password.update');
        });

        //logout
        Route::post('logout', [SiteAuthenticatedController::class, 'destroy'])->name('logout')->middleware('auth');

        //lancamentos
        Route::get('lancamentos', [LaunchController::class, 'index'])->name('launch.index');
        Route::get('imoveis/lancamentos/{property_slug}', [LaunchController::class, 'show'])->name('launch.show');
        Route::post('lancamentos/send-interest', LaunchSendInterestController::class)->name('launch.send-interest');
        Route::get('another-launchs-data/{propertyId}', LaunchAnothersDataController::class)->name('launch-anothers-data.index');
        Route::get('launchs-highlighted-data', LaunchHighlightedDataController::class)->name('launchs-highlighted-data.index');
        Route::get('launch-views-data', LaunchViewsDataController::class)->name('launch-views-data.index');

        Route::get('launchs-trade-data', LaunchTradeDataController::class)->name('launchs-trade-data.index');

        Route::get('imoveis-venda-serra-da-cantareira', [SerraAgencyController::class, 'index'])->name('serra-index');
        Route::post('serra-agency-data', [SerraAgencyController::class, 'data'])->name('serra-agency-data');

        Route::get('/serra', function () {
            return redirect('/imoveis-venda-serra-da-cantareira');
        });

        Route::get('calculadora-de-imoveis', PropertyCalculatorController::class)->name('property-calculator.index');
    });

    //User
    Route::group(['middleware' => ['auth', 'role:site']], function () {
        Route::group(['as' => 'user.'], function () {
            Route::get('usuario/dashboard', [UserDashboardController::class, 'index'])->name('dashboard.index');
            // Route::get('usuario/dashboard', function() {
            //     return redirect()->route('user.favorites.index');
            // })->name('dashboard.index');

            Route::get('usuario/avisos/criar', [UserAlertController::class, 'create'])->name('alerts.create');
            Route::get('usuario/avisos/{site_imovel_alerta}/editar', [UserAlertController::class, 'edit'])->name('alerts.edit');
            Route::post('user/alerts', [UserAlertController::class, 'store'])->name('alerts.store');
            Route::put('user/alerts/{site_imovel_alerta}', [UserAlertController::class, 'update'])->name('alerts.update');
            Route::delete('user/alerts/{site_imovel_alerta}', [UserAlertController::class, 'destroy'])->name('alerts.destroy');

            Route::get('usuario/favoritos', [UserFavoriteController::class, 'index'])->name('favorites.index');
            Route::get('user/favorites-data', UserFavoriteDataController::class)->name('favorites.data');
            Route::get('user/trashed-data', UserTrashedDataController::class)->name('trashed.data');

            Route::get('usuario/favoritos/pastas/{site_imovel_favorito_pasta}', [UserFavoriteFolderController::class, 'show'])->name('favorite-folders.show');
            Route::post('user/favorite-folders', [UserFavoriteFolderController::class, 'store'])->name('favorite-folders.store');
            Route::get('user/favorite-folders-data', UserFavoriteFolderDataController::class)->name('favorite-folders.data');
            Route::put('user/favorite-folders/{site_imovel_favorito_pasta}', [UserFavoriteFolderController::class, 'update'])->name('favorite-folders.update');
            Route::get('user/favorite-folder-properties-data/{site_imovel_favorito_pasta}', UserFavoriteFolderPropertyDataController::class)->name('favorite-folder-properties.data');
            Route::delete('user/favorite-folders/{site_imovel_favorito_pasta}', [UserFavoriteFolderController::class, 'destroy'])->name('favorite-folders.destroy');

            Route::post('properties/{imovel}/add-to-favorite-folder', UserPropertyAddToFavoriteFolderController::class)->name('properties.add-to-favorite-folder');

            Route::get('meus-imoveis', [UserMyPropertyController::class, 'index'])->name('my-properties.index');
            Route::get('meus-imoveis/{imovel}', [UserMyPropertyController::class, 'show'])->name('my-properties.show');
            Route::post('my-properties/{imovel}/request-changes', UserMyPropertyRequestChangeController::class)->name('my-properties.request-changes');
            Route::post('my-properties/send-confirmation-mail', UserMyPropertySendConfirmationEmailController::class)->name('my-properties.send-confirmation-mail')->middleware('throttle:my-property-send-confirmation-email');
            Route::get('my-properties/confirmation/{user}', UserMyPropertyConfirmationController::class)->name('my-properties.confirmation')->middleware('signed');

            Route::get('usuario/perfil', [UserProfileController::class, 'index'])->name('profile.index');
            Route::put('user/profile', [UserProfileController::class, 'update'])->name('profile.update');
        });
    });

    //CMS
    Route::group(['as' => 'cms.', 'prefix' => 'cms'], function () {
        Route::group(['middleware' => 'guest'], function () {
            Route::get('login', [CmsAuthenticatedSessionController::class, 'create'])->name('login.create');
            Route::post('login', [CmsAuthenticatedSessionController::class, 'store'])->name('login.store');
            Route::get('esqueci-a-senha', [CmsPasswordResetLinkController::class, 'create'])->name('password.request');
            Route::post('forgot-password/email', [CmsPasswordResetLinkController::class, 'store'])->name('password.email');
            Route::get('resetar-senha/{token}', [CmsNewPasswordController::class, 'create'])->name('password.reset');
            Route::post('reset-password', [CmsNewPasswordController::class, 'store'])->name('password.update');
        });

        Route::group(['middleware' => ['auth', 'role:cms']], function () {
            //logout
            Route::post('logout', [CmsAuthenticatedSessionController::class, 'destroy'])->name('logout');

            //dashboard
            Route::get('dashboard', [CmsDashboardController::class, 'index'])->name('dashboard.index');

            Route::middleware('throttle:10,1')->group(function () {
                //properties
                Route::resource('properties', CmsPropertyController::class)->only(['index', 'show']);
                Route::get('properties-data', CmsPropertyDataController::class)->name('properties-data.index');
                Route::post('property-highlight-update/{imovel}', CmsPropertyHighlightController::class)->name('properties-highlight.index');
                Route::post('property-permuta-update/{imovel}', CmsPropertyPermutaController::class)->name('properties-permuta.index');
                Route::post('properties-import-codes', [CmsPropertyController::class, 'store'])->name('properties-import-codes.store');
            });

            // testimonials
            Route::resource('testimonials', CmsTestimonialController::class)->except(['show']);
            Route::get('testimonials-data', CmsTestimonialDataController::class)->name('testimonials-data.index');

            // site users
            Route::resource('site-users', CmsSiteUserController::class)->except(['create', 'store']);
            Route::get('site-users-data', CmsSiteUserDataController::class)->name('site-users-data.index');
            Route::get('site-users-export', CmsSiteUserExportController::class)->name('site-users-export.index');

            // newsletters
            Route::resource('newsletters', CmsNewsletterEmailController::class)->except(['show']);
            Route::get('newsletters-data', CmsNewsletterEmailDataController::class)->name('newsletters-data.index');
            Route::get('newsletters-export', CmsNewsletterEmailExportController::class)->name('newsletters-export.index');

            // agencies
            Route::resource('agencies', CmsAgencyController::class)->except(['show']);
            Route::get('agencies-data', CmsAgencyDataController::class)->name('agencies-data.index');

            //launchs
            Route::resource('launchs', CmsLaunchController::class);
            Route::get('launchs/create/{id}', CmsLaunchPropertyDataController::class)->name('launch-property-data.index');
            Route::get('launchs-data', CmsLaunchDataController::class)->name('launchs-data.index');
        });
    });
});

    //post
    // Route::get('post', function() {
    //     $darkMenu = false;
    //     return view('site.post-inside', compact('darkMenu'));
    // });

    // //favorites
    // Route::get('favoritos', function() {
    //     $darkMenu = true;
    //     return view('site.favorites', compact('darkMenu'));
    // });

    // // DU - Folder
    // Route::get('du/pasta', function() {
    //     $darkMenu = true;
    //     return view('site.du.folder', compact('darkMenu'));
    // });

    // // DP - Dashboard
    // Route::get('dp/dashboard', function() {
    //     $darkMenu = true;
    //     return view('site.dp.dashboard', compact('darkMenu'));
    // });

    // // DP - Property
    // Route::get('dp/imovel', function() {
    //     $darkMenu = true;
    //     return view('site.dp.property', compact('darkMenu'));
    // });

    // // CMS - Properties
    // Route::get('cms/imoveis', function() {
    //     $darkMenu = true;
    //     return view('cms.properties', compact('darkMenu'));
    // });

    // // CMS - Property
    // Route::get('cms/imovel', function() {
    //     $darkMenu = true;
    //     return view('cms.property', compact('darkMenu'));
    // });

    // // CMS - Pages
    // Route::get('cms/paginas', function() {
    //     $darkMenu = true;
    //     return view('cms.pages', compact('darkMenu'));
    // });

    // // CMS - Home Page
    // Route::get('cms/paginas/home', function() {
    //     $darkMenu = true;
    //     return view('cms.home-page', compact('darkMenu'));
    // });

    // // CMS - About Us Page
    // Route::get('cms/paginas/sobre-nos', function() {
    //     $darkMenu = true;
    //     return view('cms.about-us-page', compact('darkMenu'));
    // });

    // // CMS - Administration Page
    // Route::get('cms/paginas/administracao', function() {
    //     $darkMenu = true;
    //     return view('cms.administration-page', compact('darkMenu'));
    // });

    // // CMS - Administration Page
    // Route::get('cms/paginas/anuncie', function() {
    //     $darkMenu = true;
    //     return view('cms.announce-page', compact('darkMenu'));
    // });

    // // CMS - Success Page
    // Route::get('cms/paginas/sucesso', function() {
    //     $darkMenu = true;
    //     return view('cms.success-page', compact('darkMenu'));
    // });

    // // CMS - Testimonials - Index
    // Route::get('cms/depoimentos', function() {
    //     $darkMenu = true;
    //     return view('cms.testimonials.index', compact('darkMenu'));
    // });

    // // CMS - Testimonials - Create
    // Route::get('cms/depoimentos/create', function() {
    //     $darkMenu = true;
    //     return view('cms.testimonials.create', compact('darkMenu'));
    // });

    // // CMS - Testimonials - Edit
    // Route::get('cms/depoimentos/edit', function() {
    //     $darkMenu = true;
    //     return view('cms.testimonials.edit', compact('darkMenu'));
    // });

    // // CMS - Site Users
    // Route::get('cms/usuarios-site', function() {
    //     $darkMenu = true;
    //     return view('cms.users', compact('darkMenu'));
    // });

    // // CMS - Site User
    // Route::get('cms/usuario-site', function() {
    //     $darkMenu = true;
    //     return view('cms.user', compact('darkMenu'));
    // });

    // // CMS - Site User's Profile
    // Route::get('cms/usuario-site/perfil', function() {
    //     $darkMenu = true;
    //     return view('cms.user-profile', compact('darkMenu'));
    // });

    // // CMS - Newsletter - Index
    // Route::get('cms/newsletter', function() {
    //     $darkMenu = true;
    //     return view('cms.newsletter.index', compact('darkMenu'));
    // });

    // // CMS - Newsletter - Create
    // Route::get('cms/newsletter/create', function() {
    //     $darkMenu = true;
    //     return view('cms.newsletter.create', compact('darkMenu'));
    // });

    // // CMS - Newsletter - Edit
    // Route::get('cms/newsletter/edit', function() {
    //     $darkMenu = true;
    //     return view('cms.newsletter.edit', compact('darkMenu'));
    // });

    // // CMS - Settings
    // Route::get('cms/configuracoes', function() {
    //     $darkMenu = true;
    //     return view('cms.settings', compact('darkMenu'));
    // });

    // // CMS - Users - Index
    // Route::get('cms/usuarios', function() {
    //     $darkMenu = true;
    //     return view('cms.users.index', compact('darkMenu'));
    // });

    // // CMS - Users - Create
    // Route::get('cms/usuarios/create', function() {
    //     $darkMenu = true;
    //     return view('cms.users.create', compact('darkMenu'));
    // });

    // // CMS - Users - Edit
    // Route::get('cms/usuarios/edit', function() {
    //     $darkMenu = true;
    //     return view('cms.users.edit', compact('darkMenu'));
    // });

    // // CMS - Agencies - Index
    // Route::get('cms/agencias', function() {
    //     $darkMenu = true;
    //     return view('cms.agencies.index', compact('darkMenu'));
    // });

    // // CMS - Agencies - Create
    // Route::get('cms/agencias/create', function() {
    //     $darkMenu = true;
    //     return view('cms.agencies.create', compact('darkMenu'));
    // });

    // // CMS - Agencies - Edit
    // Route::get('cms/agencias/edit', function() {
    //     $darkMenu = true;
    //     return view('cms.agencies.edit', compact('darkMenu'));
    // });

    // // CMS - Agencies - Edit
    // Route::get('cms/unidades', function() {
    //     $darkMenu = true;
    //     return view('cms.units-contact', compact('darkMenu'));
    // });
