<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#111111">
        <meta name="description" content="Mobilier YACHZ pour le travail, le gaming, la création et la productivité au Bénin.">
        <link rel="icon" type="image/png" sizes="256x256" href="{{ asset('favicon-outline.png') }}">
        <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon-outline.png') }}">
        <title inertia>YACHZ — Ton setup de rêve commence ici</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @inertiaHead
    </head>
    <body>
        @inertia
    </body>
</html>
