<?php

return [

    'text' => [
        'value' => '',
        'options' => [
            'fontSize' => [
                'default' => 16,
                'type'    => 'int',
                'min'     => 4,
                'max'     => 72,
            ],
            'align' => [
                'default' => 'left',
                'enum'    => ['left', 'center', 'right'],
            ],
            'color' => [
                'default' => '#000000',
                'type'    => 'color',
            ],
        ],
    ],

    'textarea' => [
        'value' => '',
        'options' => [
            'fontSize' => [
                'default' => 14,
                'type'    => 'int',
                'min'     => 4,
                'max'     => 48,
            ],
            'lineHeight' => [
                'default' => 1.4,
                'type'    => 'float',
                'min'     => 1.0,
                'max'     => 3.0,
            ],
        ],
    ],

    'image' => [
        'src' => '',
        'alt' => '',
        'options' => [
            'fit' => [
                'enum' => ['contain', 'cover', 'fill'],
                'default' => 'contain',
            ],
            'opacity' => [
                'type' => 'number',
                'default' => 100,
                'min' => 0,
                'max' => 100,
            ],
            'borderRadius' => [
                'type' => 'number',
                'default' => 0,
                'min' => 0,
                'max' => 50,
            ],
        ],
    ],


];
