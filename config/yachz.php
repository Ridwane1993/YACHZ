<?php

return [
    'whatsapp_number' => env('YACHZ_WHATSAPP_NUMBER'),
    'admin_email' => env('YACHZ_ADMIN_EMAIL'),
    'admin_password' => env('YACHZ_ADMIN_PASSWORD'),
    'delivery_zones' => [
        // Sample XOF prices only. Replace with verified YACHZ rates before launch.
        'Cotonou' => ['fee' => 2000, 'delay' => 'Délai à confirmer'],
        'Abomey-Calavi' => ['fee' => 3000, 'delay' => 'Délai à confirmer'],
        'Porto-Novo' => ['fee' => 4000, 'delay' => 'Délai à confirmer'],
    ],
    'service_types' => [
        'Setup clé en main',
        'Aménagement de bureau',
        'Coworking et salles de travail',
        'Fabrication sur mesure',
    ],
];
