
<?php

return [
    'methods' => [
        'bkash' => [
            'name' => 'bKash',
            'number' => env('BKASH_PAYMENT_NUMBER'),
        ],

        'nagad' => [
            'name' => 'Nagad',
            'number' => env('NAGAD_PAYMENT_NUMBER'),
        ],

        'rocket' => [
            'name' => 'Rocket',
            'number' => env('ROCKET_PAYMENT_NUMBER'),
        ],
    ],
];
