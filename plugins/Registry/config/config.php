<?php

use Cake\Core\Configure;

$config = [
    'registry' => [
        'epp' => [
            'ssl'               => true,
            /*'host'              => Configure::read( 'debug' ) ? 'epp.ote.dnrs.godady' : 'epp.dnrs.godaddy',*/
            'host'              => 'epp.dnrs.godaddy',
            'port'              => '700',
            'verify_peer'       => false,
            'verify_peer_name'  => false,
            'allow_self_signed' => false,
            'local_cert'        => dirname(__DIR__)  . '/config/dominio_epp_prod.pem',
            'passphrase'        => '1019zaritaW',
            'pk_cert'           => dirname(__DIR__) . '/config/dominio_epp-key.pem',
            'username'          => 'dominio_epp',
            //'password'          => Configure::read('debug') ? 'T2\g[18L' : '6}x,3D1R',
            'password'          => '6}x,3D1R',
            'debug'             => false,
            'services'         => [
                'urn:ietf:params:xml:ns:domain-1.0',
                'urn:ietf:params:xml:ns:contact-1.0'
            ],
        ],
        'reseller' => [
            'url' => Configure::read('debug') ? 'test.httpapi.com/api' : 'httpapi.com/api',
            'auth_userid' => 503202,
            'api_key' => 'Gg10mMedGsyisGvto0rikVzHzVQZ5DEP'
        ]
    ]
];

return $config;
