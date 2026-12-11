<?php

return [

    'superadmin' => [
        'username' => env('CMS_SUPERADMIN_USERNAME', 'superadmin'),
        'email' => env('CMS_SUPERADMIN_EMAIL'),
        'password' => env('CMS_SUPERADMIN_PASSWORD'),
    ],

    'article_faq_category' => 'Article',

    'faq_categories' => [
        'General',
        'Service',
        'Pricing',
        'Admission',
        'About',
        'Article',
    ],

    'permissions' => [
        'dashboard' => [
            'label' => 'Dashboard',
            'abilities' => ['view' => 'View dashboard'],
        ],
        'articles' => [
            'label' => 'Articles',
            'abilities' => [
                'view' => 'View articles',
                'create' => 'Create articles',
                'edit' => 'Edit articles',
                'delete' => 'Delete articles',
            ],
        ],
        'categories' => [
            'label' => 'Categories and Tags',
            'abilities' => [
                'view' => 'View categories and tags',
                'create' => 'Create categories and tags',
                'edit' => 'Edit categories and tags',
                'delete' => 'Delete categories and tags',
            ],
        ],
        'faqs' => [
            'label' => 'FAQs',
            'abilities' => [
                'view' => 'View FAQs',
                'create' => 'Create FAQs',
                'edit' => 'Edit FAQs',
                'delete' => 'Delete FAQs',
            ],
        ],
        'submissions' => [
            'label' => 'Submissions',
            'abilities' => ['view' => 'View form submissions'],
        ],
    ],

];
