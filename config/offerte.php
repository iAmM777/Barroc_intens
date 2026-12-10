<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Offerte pricing settings
    |--------------------------------------------------------------------------
    |
    | Default assumptions used by App\Services\OffertePricingService:
    | - machine "price" is the monthly lease rate per machine;
    | - machine "installation_cost" is a one-time cost per machine;
    | - coffee bean "price" is the price per kilogram, billed one time
    |   (set "beans_are_recurring" to true to bill it monthly instead).
    |
    | "discount_percentage" lowers the monthly lease for that payment term.
    | "months" is the number of months billed per payment term.
    |
    */

    'beans_are_recurring' => false,

    'payment_intervals' => [
        'maandelijks' => ['label' => 'Maandelijks', 'months' => 1, 'discount_percentage' => 0],
        'driemaandelijks' => ['label' => 'Driemaandelijks', 'months' => 3, 'discount_percentage' => 0],
    ],

    'grind_types' => [
        'bonen' => 'Hele bonen',
        'snelfilter' => 'Snelfilter',
        'espresso' => 'Espresso',
    ],

];
