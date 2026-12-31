<?php
/* ===============================================================
   SINGLE SOURCE OF TRUTH — ALL SECTION CONTENT & DYNAMIC LISTS
   Add/edit/remove any item here and it automatically updates on index.php.
   Images in images/amenities/ and images/gallery/ load automatically via glob().
=============================================================== */

$content = [

    // Navigation Links (Header & Mobile Drawer)
    'nav' => [
        ['label' => 'Home',               'href' => '#top',           'class' => 'lg:hidden xl:inline'],
        ['label' => 'Price',              'href' => '#pricing',       'class' => ''],
        ['label' => 'Site & floor plan',  'href' => '#floor-plans',   'class' => ''],
        ['label' => 'Amenities',          'href' => '#amenities',     'class' => ''],
        ['label' => 'Gallery',            'href' => '#gallery',       'class' => 'lg:hidden xl:inline'],
        ['label' => 'Location',           'href' => '#location',      'class' => ''],
        // ['label' => 'Virtual site visit', 'href' => '#virtual-visit', 'class' => ''],
    ],

    // Hero Section (#top)
    'hero' => [
        'badge'    => PROJECT_STATUS,
        'tagline'  => 'At ' . PROJECT_LOCATION . ', by ' . DEVELOPER_NAME,
        'title'    => PROJECT_NAME,
        'subtitle' => PROJECT_CONFIG,
        'caption'  => '',
        'stats'    => [
            ['label' => 'Land parcel', 'value' => '5 Acres'],
            ['label' => 'Launch date', 'value' => 'January 2027'],
            ['label' => 'Price',       'value' => '₹3.25 Cr*'],
        ],
        // Check-circle bullets: add/remove any line here, it reflects automatically!
        'check_points' => [
            'Pre-Launch villament community on <strong>Bannerghatta Road, South Bangalore</strong>',
            '4 & 5 BHK villaments on a <strong>5-acre landscaped parcel</strong>',
            'Natural light, cross-ventilation & <strong>privacy of a villa</strong>',
        ],
        'primary_cta'   => 'Request brochure',
        'secondary_cta' => 'Get price details',
        'form_title'    => 'Enquire now',
        'form_subtitle' => 'Talk to our property expert',
    ],

    // Overview Section (#overview)
    'overview' => [
        'eyebrow'    => 'Overview',
        'title'      => 'The Grand Vision',
        'paragraphs' => [
            "Shriram Bannerghatta Villament Project is an upcoming villament community from Shriram Properties, developed on a five-acre parcel on Bannerghatta Road in South Bengaluru. Villament, as a format, sits between the privacy of a villa and the convenience of an apartment, and this project has been structured on that premise for one of Bengaluru's more established residential corridors.",
            "The intent behind the development is a living experience built around space, greenery, and a sense of individual address within a larger gated community. Bannerghatta Road's own character, part residential, part institutional, part close to the edge of the Bannerghatta forest, lends itself to a slower, more settled pace than some of the newer peripheral markets in the city.",
            "Each villament is being planned to draw in natural light and cross-ventilation, with layouts oriented around the surrounding landscape rather than against it. This follows Shriram Properties' broader design approach across its residential portfolio, where functional planning and material quality are prioritised over ornamentation.",
        ],
        'cta'       => 'Get launch details',
        'caption'   => '',
        'stat_num'  => '5',
        'stat_text' => 'Acres parcel',
    ],

    // Pricing Section (#pricing)
    'pricing' => [
        'eyebrow'  => 'Price list',
        'title'    => 'Prices and sizes',
        'subtitle' => 'Expected starting prices for 4 & 5 BHK villaments',
        'cards'    => [
            [
                'badge'    => 'Pre-Launch price',
                'category' => 'Villaments',
                'title'    => '4 BHK Villament',
                'size'     => 'On Request',
                'unit'     => '',
                'price'    => '₹3.25 Cr',
                'suffix'   => '*',
                'cta'      => 'Get price details',
            ],
            [
                'badge'    => 'Pre-Launch price',
                'category' => 'Villaments',
                'title'    => '5 BHK Villament',
                'size'     => 'On Request',
                'unit'     => '',
                'price'    => 'On Request',
                'suffix'   => '',
                'cta'      => 'Get price details',
            ],
        ],
    ],

    // Highlights & USPs Section (#offices)
    'offices' => [
        'eyebrow'  => 'Highlights',
        'title'    => 'Highlights & USPs',
        'subtitle' => 'Key advantages of ' . PROJECT_NAME . ' on Bannerghatta Road',
        'badge'    => 'Bannerghatta Road, South Bengaluru',
        'heading'  => 'Designed for space, privacy & connectivity',
        'caption'  => '',
        'specs'    => [
            ['num' => '01', 'text' => '32 Units Per Acre with low-density living for greater space & privacy'],
            ['num' => '02', 'text' => 'Grand Clubhouse for relaxation, recreation & community connection'],
            ['num' => '03', 'text' => 'World-Class Amenities curated for every generation, inside & out'],
            ['num' => '04', 'text' => '5 Highways Connectivity with seamless NICE Road, ORR & E-City access'],
            ['num' => '05', 'text' => 'Prime Location on Bannerghatta Road corridor near Pink Line Metro'],
        ],
        'cta' => 'Get full details',
    ],

    // Floor Plans Section (#floor-plans)
    'floor_plans' => [
        'eyebrow'  => 'Site & floor plan',
        'title'    => 'Master plan and unit plans',
        'subtitle' => 'Layouts and sizes, shared by our advisors',
        'cards'    => [
            ['eyebrow' => 'Site layout', 'title' => 'Master plan', 'cta' => 'Get master plan'],
            ['eyebrow' => 'On request',  'title' => 'Unit plans',  'cta' => 'Get unit plans'],
        ],
    ],

    // Amenities Section (#amenities) — Images auto-loaded from images/amenities/
    'amenities' => [
        'eyebrow'  => 'Lifestyle',
        'title'    => 'Amenities',
        'subtitle' => 'Clubhouse, gym, pool and landscaped greens',
        'cta'      => 'Explore amenities',
        // Captions are picked directly from each image's filename in images/amenities/
        'captions' => [],
    ],

    // Gallery Section (#gallery) — Images auto-loaded from images/gallery/
    'gallery' => [
        'eyebrow'  => 'Gallery',
        'title'    => 'Gallery',
        'subtitle' => 'Renders of the towers, clubhouse and homes',
        // Captions are picked directly from each image's filename in images/gallery/
        'captions' => [],
    ],

    // Location & Connectivity Section (#location)
    'location' => [
        'eyebrow'  => 'Location',
        'title'    => 'Location and connectivity',
        'subtitle' => PROJECT_LOCATION,
        'map_note'      => 'Location map',
        'map_url'       => 'https://www.google.com/maps?cid=17492162249310680484&g_mp=CiVnb29nbGUubWFwcy5wbGFjZXMudjEuUGxhY2VzLkdldFBsYWNlEAMYASAF',
        'map_embed_url' => 'https://www.google.com/maps?cid=17492162249310680484&output=embed',
        'disclaimer' => 'Indicative driving times from Bannerghatta Road; actual travel times may vary depending on traffic conditions.',
        'cta'      => 'Book site visit',
        'groups'   => [
            [
                'title' => 'Connectivity',
                'items' => [
                    ['name' => 'NICE Road',                 'time' => '8–10'],
                    ['name' => 'Kanakapura Road Junction',  'time' => '12–15'],
                    ['name' => 'Outer Ring Road',           'time' => '20–25'],
                ],
            ],
            [
                'title' => 'Corporate',
                'items' => [
                    ['name' => 'Bannerghatta Road IT Parks', 'time' => '10–12'],
                    ['name' => 'Koramangala IT Corridor',    'time' => '20–22'],
                    ['name' => 'Electronic City',            'time' => '25–30'],
                ],
            ],
            [
                'title' => 'Education & healthcare',
                'items' => [
                    ['name' => 'IIM Bangalore',                        'time' => '10–12'],
                    ['name' => 'Apollo Hospital, Bannerghatta Road',   'time' => '8–10'],
                    ['name' => 'Fortis Hospital, Bannerghatta Road',   'time' => '10–12'],
                ],
            ],
        ],
    ],

    // Virtual Site Visit Section (#virtual-visit)
    'virtual_visit' => [
        'eyebrow'  => 'Experience',
        'title'    => 'Virtual site visit',
        'subtitle' => 'See the project from home, on a video call',
        'badge'    => 'Video call walkthrough',
        'caption'  => 'Explore from anywhere',
        'heading'  => 'Virtual site visit',
        'sub'      => PROJECT_NAME . ', ' . PROJECT_TAGLINE,
        'points'   => [
            ['num' => '01', 'text' => 'Guided video call with a property advisor'],
            ['num' => '02', 'text' => 'Renders, location and expected prices walked through'],
            ['num' => '03', 'text' => 'Pick a slot that suits you'],
        ],
        'cta' => 'Book virtual tour',
    ],

    // Footer Content
    'footer' => [
        'copyright'   => '© ' . date('Y') . ' ' . PROJECT_NAME,
        'disclaimer'  => 'This website is managed by an authorised real estate channel partner. It is not the official website of ' . DEVELOPER_NAME . '. "' . PROJECT_NAME . '" is a descriptive name. Project details are indicative and subject to the developer\'s official launch documents.',
        'notice'      => '',
        'price_note'  => '',
        'links'       => [
            ['label' => 'Privacy Policy', 'href' => 'privacy-policy.php'],
        ],
    ],
];
