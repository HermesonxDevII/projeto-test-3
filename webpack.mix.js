const mix = require('laravel-mix');

/*
 |--------------------------------------------------------------------------
 | Mix Asset Management
 |--------------------------------------------------------------------------
 |
 | Mix provides a clean, fluent API for defining some Webpack build steps
 | for your Laravel applications. By default, we are compiling the CSS
 | file for the application as well as bundling up all the JS files.
 |
 */

mix.js('resources/js/app.js', 'public/js')
    .postCss('resources/css/app.css', 'public/css', [
        //
    ])

    // Site
    .postCss('public/assets/css/cms-auth-style.css', 'public/css/cms-auth-style.min.css')
    .postCss('public/assets/css/cms-style.css', 'public/css/cms-style.min.css')
    .postCss('public/assets/css/pagination-style.css', 'public/css/pagination-style.min.css')
    .postCss('public/assets/css/property-gallery.css', 'public/css/property-gallery.min.css')
    .postCss('public/assets/css/style.css', 'public/css/style.min.css')
    .scripts('public/assets/js/site/about-us/slider.js', 'public/js/site/about-us/slider.min.js')
    .scripts('public/assets/js/site/administration/slider.js', 'public/js/site/administration/slider.min.js')
    .scripts('public/assets/js/site/announce/index.js', 'public/js/site/announce/index.min.js')
    .scripts('public/assets/js/site/announce/slider.js', 'public/js/site/announce/slider.min.js')
    .scripts('public/assets/js/site/blog/index.js', 'public/js/site/blog/index.min.js')
    .scripts('public/assets/js/site/blog/show.js', 'public/js/site/blog/show.min.js')
    .scripts('public/assets/js/site/blog/slider-show.js', 'public/js/site/blog/slider-show.min.js')
    .scripts('public/assets/js/site/contact/slider.js', 'public/js/site/contact/slider.min.js')
    .scripts('public/assets/js/site/home/index.js', 'public/js/site/home/index.min.js')
    .scripts('public/assets/js/site/home/slider.js', 'public/js/site/home/slider.min.js')
    .scripts('public/assets/js/site/properties/index.js', 'public/js/site/properties/index.min.js')
    .scripts('public/assets/js/site/properties/show.js', 'public/js/site/properties/show.min.js')
    .scripts('public/assets/js/site/properties/slider-index.js', 'public/js/site/properties/slider-index.min.js')
    .scripts('public/assets/js/site/properties/slider-show.js', 'public/js/site/properties/slider-show.min.js')
    .scripts('public/assets/js/site/launch/slider.js', 'public/js/site/launch/slider.min.js')
    .scripts('public/assets/js/site/launch/show.js', 'public/js/site/launch/show.min.js')
    .scripts('public/assets/js/site/launch/index.js', 'public/js/site/launch/index.min.js')
    .scripts('public/assets/js/site/serra-agency/index.js', 'public/js/site/serra-agency/index.min.js')
    .scripts('public/assets/js/site/agencies.js', 'public/js/site/agencies.min.js')
    .scripts('public/assets/js/site/auth.js', 'public/js/site/auth.min.js')
    .scripts('public/assets/js/site/site.js', 'public/js/site/site.min.js')
    .scripts('public/assets/js/user/alerts/index.js', 'public/js/user/alerts/index.min.js')
    .scripts('public/assets/js/user/dashboard/index.js', 'public/js/user/dashboard/index.min.js')
    .scripts('public/assets/js/user/dashboard/slider.js', 'public/js/user/dashboard/slider.min.js')
    .scripts('public/assets/js/user/favorites/folder/index.js', 'public/js/user/favorites/folder/index.min.js')
    .scripts('public/assets/js/user/favorites/favorites.js', 'public/js/user/favorites/favorites.min.js')
    .scripts('public/assets/js/user/favorites/index.js', 'public/js/user/favorites/index.min.js')
    .scripts('public/assets/js/user/my-properties/index.js', 'public/js/user/my-properties/index.min.js')
    .scripts('public/assets/js/user/my-properties/show.js', 'public/js/user/my-properties/show.min.js')
    .scripts('public/assets/js/global.js', 'public/js/global.min.js')
    .scripts('public/assets/js/main.js', 'public/js/main.min.js')
    .scripts('public/assets/js/map.js', 'public/js/map.min.js')
    .scripts('public/assets/js/properties-list.js', 'public/js/properties-list.min.js')
    .scripts('public/assets/js/properties.js', 'public/js/properties.min.js')
    .scripts('public/assets/js/property-gallery.js', 'public/js/property-gallery.min.js')
    .scripts('public/assets/js/slick-slider.js', 'public/js/slick-slider.min.js')
    .scripts('public/assets/js/tables.js', 'public/js/tables.min.js')
    .scripts('public/assets/js/typeahead-input.js', 'public/js/typeahead-input.min.js')
    .scripts('public/assets/js/whatsapp.js', 'public/js/whatsapp.min.js')
    .scripts('public/assets/js/newsletter.js', 'public/js/newsletter.min.js')
    .version()
    .disableNotifications();
