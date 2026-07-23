<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Localização Padrão (Fallback)
    |--------------------------------------------------------------------------
    |
    | Usado APENAS quando:
    | 1. O navegador não suporta Geolocation API
    | 2. O usuário nega permissão de localização
    | 3. A localização não pode ser obtida por qualquer motivo
    |
    | Coordenadas padrão: Franca, SP
    |
    */

    'default_latitude' => env('DEFAULT_LATITUDE', -20.53667),
    'default_longitude' => env('DEFAULT_LONGITUDE', -47.4059039),

    /**
     * Opções da Geolocation API do Navegador
     */
    'geolocation_options' => [
        'enableHighAccuracy' => true,    // Melhor precisão (pode ser mais lento)
        'timeout' => 10000,               // 10 segundos
        'maximumAge' => 0                 // Sempre obter localização fresca
    ],
];
