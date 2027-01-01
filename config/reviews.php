<?php

/*
| Short quotes from public Google reviews, word for word (read 1 Jan 2027), shown on the service pages.
| 'offer' = slug of the offer linked below them while it is running.
| The rating itself is in config/seo.php (business.google_rating and google_reviews).
*/
return [
    'ac' => [
        'title' => 'What AC Customers Say',
        'offer' => 'pre-monsoon-ac-jet-cleaning-kochi-offer',
        'quotes' => [
            ['text' => 'now the AC is working perfectly again it was a good service and I am very satisfied', 'name' => 'Ridip B.'],
            ['text' => 'Reliable ac service affordable price', 'name' => 'Saif K.'],
            ['text' => 'Samsung AC repaired and was done in three days. Satisfied with service', 'name' => 'Yackob J.'],
        ],
    ],
    'refrigerator' => [
        'title' => 'What Fridge Customers Say',
        'offer' => 'refrigerator-gas-refilling-leak-check-kochi-deal',
        'quotes' => [
            ['text' => 'Very good repair service by the technician for my Samsung fridge. Prompt response and good professional behaviour.', 'name' => 'Philip K.'],
            ['text' => 'fridge issue was solved in minutes', 'name' => 'Nithya C.'],
            ['text' => 'Fridge gas fill up done great', 'name' => 'Rekha C.'],
        ],
    ],
    'washing-machine' => [
        'title' => 'What Washing Machine Customers Say',
        'offer' => 'washing-machine-descaling-drain-pump-deal-kochi',
        'quotes' => [
            ['text' => 'Fast and efficient service provided for semi automatic washing machine.', 'name' => 'Feslin S.'],
            ['text' => 'Great work! Thank you for fixing the washing machine so neatly.', 'name' => 'Nidhin B.'],
            ['text' => 'Top load lg washing machine pcb card repair Good job', 'name' => 'Thomas P.'],
        ],
    ],
];
