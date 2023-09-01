<?php

$config = [
    'payment' => [
        'url'          => "https://www.zonapagos.com/api_inicio_pago/api/inicio_pagoV2",
        'unique_id'    => 19829,
        'route_code'   => 't_tytinteractivapas',
        'password'     => 'TYT19829',
        'service_code' => 1020,
        'payment_link' => 'https://www.zonapagos.com/t_tytinteractivapas/pago.asp?estado_pago=iniciar_pago&identificador='
    ]
];

return $config;
