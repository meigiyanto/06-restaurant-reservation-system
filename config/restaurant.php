<?php

return [
    'name' => env('RESTAURANT_NAME', 'Dapur Senja'),
    'tagline' => 'Masakan Nusantara rumahan, disajikan hangat sejak senja pertama.',
    'duration_minutes' => 120,
    // Last seating 20:00, kitchen closes 22:00. Every booking lasts 2 hours.
    'slots' => ['10:00', '11:00', '12:00', '13:00', '14:00', '15:00', '16:00', '17:00', '18:00', '19:00', '20:00'],
    'areas' => ['Indoor', 'Teras', 'Taman', 'Privat'],
];
