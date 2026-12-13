<?php
return [
    'dp_amount' => (int) env('RESERVATION_DP_AMOUNT', 150000),
    'areas' => [
        'indoor' => 'Indoor',
        'outdoor' => 'Outdoor',
        'lesehan' => 'Lesehan',
    ],
    'area_details' => [
        'indoor' => 'Indoor (Pendopo Utama)',
        'outdoor' => 'Outdoor (Saung Taman)',
        'lesehan' => 'Lesehan (Pendopo Lesehan)',
    ],
    'capacities' => [2,4,6,8,10,14],
    'open_time' => '10:00',
    'last_reservation_time' => '21:00',
];
