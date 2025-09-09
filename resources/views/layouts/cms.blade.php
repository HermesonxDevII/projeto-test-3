<?php
  $request_uri = $_SERVER['REQUEST_URI'];
  
  $darkMenuUris = [
    '/about-us.php',
    '/projetos/mirantte/about-us.php',
    '/announce.php',
    '/projetos/mirantte/announce.php',
    '/administration.php',
    '/projetos/mirantte/administration.php',
    '/contact.php',
    '/projetos/mirantte/contact.php',
    '/favorites.php',
    '/projetos/mirantte/favorites.php',
  ];

  $duUris = [
    '/du-dashboard.php',
    '/projetos/mirantte/du-dashboard.php',
    '/du-favorites.php',
    '/projetos/mirantte/du-favorites.php',
    '/du-folder.php',
    '/projetos/mirantte/du-folder.php',
    '/du-profile.php',
    '/projetos/mirantte/du-profile.php',
    '/du-notification.php',
    '/projetos/mirantte/du-notification.php',
  ];

  $dpUris = [
    '/dp-dashboard.php',
    '/projetos/mirantte/dp-dashboard.php',
    '/dp-property.php',
    '/projetos/mirantte/dp-property.php',
  ];

  $cmsUris = [
    '/cms-dashboard.php',
    '/projetos/mirantte/cms-dashboard.php',
    '/cms-properties.php',
    '/projetos/mirantte/cms-properties.php',
  ];
?>

@include('cms._partials.cms-header')
@yield('content')
@include('cms._partials.cms-footer')