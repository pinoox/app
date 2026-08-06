<?php

return [
    'package' => 'com_pinoox_app',
    'name' => 'Pinoox App',
    'description' => 'Pinoox App starter — built with Pinoox',
    'developer' => 'Pinoox App Developer',
    'icon' => 'resource/icon.png',
    'version-name' => '1.4.0',
    'version-code' => 9,
    'enable' => true,
    'theme' => 'default',
    'lang' => 'en',
    'filesystem' => [
        'disk' => 'local',
        'hash_length' => 8,
        'file_policy' => 'owner',
        'thumb_width' => 512,
        'thumb_height' => 512,
    ],
    'router' => [
        'routes' => [
            'routes/web.php',
            'routes/actions.php',
        ],
    ],
    'pinx' => [
        'type' => 'app',
        'minpin' => 3,
        'sign' => [
            'enabled' => false,
            'key' => null,
            'key_id' => null,
            'require' => false,
        ],
    ],
];
