<?php

$baseUrl = rtrim(env('APP_URL', 'https://quantumitco.com'), '/');

return [

    'site_type_meta' => 'business',

    'organization' => [
        'name' => 'Quantum Forge',
        'alternate_name' => 'Quantum IT Co',
        'url' => $baseUrl,
        'logo' => $baseUrl.'/images/logo.png',
        'email' => 'support@quantumitco.com',
        'telephone' => '+62-851-6361-9381',
        'description' => 'Software house di Makassar untuk pengembangan web, mobile app, UI/UX, konsultasi IT, dan digital marketing.',
    ],

    'address' => [
        'street' => 'Jl. Ir. Sutami No.85, Bulurokeng',
        'locality' => 'Makassar',
        'region' => 'Sulawesi Selatan',
        'postal_code' => '90242',
        'country' => 'ID',
    ],

    'geo' => [
        'latitude' => -5.0758079,
        'longitude' => 119.5107791,
    ],

    'same_as' => [
        'https://www.instagram.com/quantumitco/',
        'https://www.linkedin.com/company/quantumforge-mks/',
        'https://discord.gg/hRazTHsBe8',
        'https://api.whatsapp.com/send/?phone=6285163619381',
    ],

    'content_signal' => 'search=yes, ai-train=no, ai-input=yes',

    'mcp' => [
        'name' => 'com.quantumitco.website',
        'title' => 'Quantum Forge Website',
        'description' => 'Read-only site information for Quantum Forge (quantumitco.com): pages, contact, and services.',
        'version' => '1.0.0',
        'endpoint' => $baseUrl.'/mcp',
    ],

];