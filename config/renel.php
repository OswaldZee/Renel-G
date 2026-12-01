<?php

return [
    'facebook_latest_post_url' => 'https://www.facebook.com/renelghanafoundation/posts/pfbid09djL4jFoio3Fm5i2pgbvMP69ioUAje8UPqBhj5Fyse8FW6PnV9rGgwc4962TVNrnl',
    'contact' => [
        'emails' => ['info@renelglobal.org', 'info.renelgh@gmail.com'],
        'phones' => ['+233 245 520 682', '+233 303 980 446'],
        'main_phone' => '+233 30 398 0446',
        'head_office' => '6E MD Est, St, Trassaco, Accra, Ghana',
        'north_east_office' => 'Walawale, Tamale main road opposite Wamatu Warehouse, Television pole',
    ],
    'menus' => [
        'primary' => [
            ['label' => 'About', 'url' => '/about', 'children' => [
                ['label' => 'About us', 'url' => '/about'],
                ['label' => 'Our team', 'url' => '/our-team'],
                ['label' => 'Priority areas', 'url' => '/focus-areas'],
                ['label' => 'Gallery', 'url' => '/gallery'],
            ]],
            ['label' => 'Our work', 'url' => '/our-work', 'children' => [
                ['label' => 'Health', 'url' => '/our-work/health'],
                ['label' => 'Education', 'url' => '/our-work/education'],
                ['label' => 'Gender mainstreaming and social inclusion', 'url' => '/our-work/gender-mainstreaming-and-social-inclusion'],
                ['label' => 'Climate, environment and disaster management', 'url' => '/our-work/environment'],
                ['label' => 'Annual reports', 'url' => '/annual-reports'],
            ]],
            ['label' => 'Events', 'url' => '/events'],
            ['label' => 'News & blogs', 'url' => '/news', 'children' => [
                ['label' => 'News & blogs', 'url' => '/news'],
                ['label' => 'Newsletters', 'url' => '/newsletters'],
            ]],
            ['label' => 'Donations', 'url' => '/donations'],
        ],
        'footer' => [
            ['label' => 'About us', 'url' => '/about'],
            ['label' => 'Our team', 'url' => '/our-team'],
            ['label' => 'Priority areas', 'url' => '/focus-areas'],
            ['label' => 'Our work', 'url' => '/our-work'],
            ['label' => 'News & blogs', 'url' => '/news'],
            ['label' => 'Events', 'url' => '/events'],
            ['label' => 'Annual reports', 'url' => '/annual-reports'],
            ['label' => 'Newsletters', 'url' => '/newsletters'],
        ],
    ],
    'documents' => [
        [
            'title' => 'Renel Ghana Annual Report 2024',
            'type' => 'Annual report',
            'period' => '2024',
            'description' => 'The foundation’s annual report for 2024.',
            'path' => 'documents/renel-ghana-annual-report-2024.pdf',
            'size' => '13.1 MB',
        ],
        [
            'title' => 'Maiden Newsletter (January – March 2025)',
            'type' => 'Newsletter',
            'period' => 'January – March 2025',
            'description' => 'Renel Ghana Foundation’s first newsletter of 2025.',
            'path' => 'documents/renel-newsletter-january-march-2025.pdf',
            'size' => '6.5 MB',
        ],
    ],
    'events' => [
        [
            'title' => 'International Day Against Drug Abuse and Trafficking',
            'date' => '2024-06-26',
            'time' => '8:00 am',
        ],
    ],
    'causes' => [
        [
            'title' => 'Women: Our Peace Tree',
            'category' => 'Gender Mainstreaming and Social Inclusion',
            'excerpt' => 'A Renel Ghana Foundation cause focused on women and peace.',
        ],
        [
            'title' => 'AgriEmpower Women',
            'category' => 'Gender Mainstreaming and Social Inclusion',
            'image' => '/images/renel/agriempower-women.jpg',
            'excerpt' => 'Employ innovative and sustainable activities to support food security.',
        ],
        [
            'title' => 'Generation Equality Program',
            'category' => 'Education',
            'excerpt' => 'Supporting Ghanaian girls’ education.',
        ],
        [
            'title' => 'SRHR Sensitization',
            'category' => 'Health',
            'excerpt' => 'Sensitizing Ada Foah DA Junior High on teenage pregnancy.',
        ],
        [
            'title' => 'Menstrual Hygiene',
            'category' => 'Health',
            'excerpt' => 'Empowering girls through menstrual hygiene.',
        ],
    ],
];
