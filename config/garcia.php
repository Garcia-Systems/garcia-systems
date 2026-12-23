<?php

return [
    'features' => [
        'ai_assessment' => env('FEATURE_AI_ASSESSMENT', false),
        'opportunity_atlas' => env('FEATURE_OPPORTUNITY_ATLAS', false),
        'opportunity_explorer' => env('FEATURE_OPPORTUNITY_EXPLORER', env('FEATURE_OPPORTUNITY_ATLAS', false)),
    ],

    /*
    |--------------------------------------------------------------------------
    | Services (the side business)
    |--------------------------------------------------------------------------
    |
    | Off while the side business is paused. When off, /work-with-me returns
    | 404 and is dropped from the navigation, footer, sitemap and homepage;
    | the footer hides the phone and "Se habla español"; Contact drops the "Business owner?" line,
    | the Call/Text buttons and the ?service= prefill. Set SERVICES_ENABLED=true
    | to bring it all back. The About page is not affected: its text is edited
    | at /admin/about.
    |
    */
    'services_enabled' => (bool) env('SERVICES_ENABLED', false),

    /*
    |--------------------------------------------------------------------------
    | Business phone
    |--------------------------------------------------------------------------
    |
    | Shown as plain text in the footer and used for the Call (tel:) and
    | Text (sms:) buttons on the Contact and Work with me pages.
    |
    */
    'phone' => [
        'display' => '(757) 508-0442',
        'e164' => '+17575080442',
    ],

    /*
    |--------------------------------------------------------------------------
    | Site author
    |--------------------------------------------------------------------------
    |
    | Used for the article byline and the schema.org Person in the JSON-LD
    | (site-wide, and as each article's author and publisher).
    |
    */
    'author' => [
        'name' => 'David Garcia',
        'job_title' => 'Software engineer moving into AI engineering',
        'same_as' => [
            'https://www.youtube.com/@GarciaSystems',
            'https://substack.com/@garciasystems',
            'https://github.com/Garcia-Systems',
            'https://www.linkedin.com/in/netdavid/',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Service catalog
    |--------------------------------------------------------------------------
    |
    | Shown as cards on the Work with me page, grouped by heading. Each key is
    | the slug used by the card's "Request this" link (/contact?service=slug),
    | which pre-fills the contact form, so keep slugs stable once published.
    |
    */
    'services' => [
        'Websites' => [
            'musician-website' => ['name' => 'Musician website', 'price' => '$750', 'description' => 'Bio, music and video embeds, gig list, contact form, up to 4 pages. For local musicians, bands and music teachers.'],
            'small-business-website' => ['name' => 'Small business website', 'price' => '$1,500', 'description' => 'Up to 5 pages, mobile-friendly, contact form, basic SEO.'],
            'booking-or-quote-form' => ['name' => 'Booking or quote form', 'price' => '$75', 'description' => 'Online requests sent to your email.'],
        ],
        'Automation' => [
            'form-to-spreadsheet-automation' => ['name' => 'Form-to-spreadsheet automation', 'price' => '$500', 'description' => 'Web form to Google Sheet, plus email alerts.'],
            'custom-report-or-dashboard' => ['name' => 'Custom report or dashboard', 'price' => '$900', 'description' => 'Your data on one page, updated automatically.'],
            'data-cleanup-or-migration' => ['name' => 'Data cleanup or migration', 'price' => 'from $400', 'description' => 'Moving or fixing spreadsheet or database records.'],
        ],
        'Support' => [
            'free-consultation' => ['name' => 'Free consultation', 'price' => '$0', 'description' => '30 minutes to scope your project.'],
            'quick-fix' => ['name' => 'Quick fix', 'price' => '$75', 'description' => 'Up to 1 hour of fixes or changes.'],
            'domain-and-email-setup' => ['name' => 'Domain and email setup', 'price' => '$75', 'description' => 'Domain, business email and DNS.'],
            'monthly-care-plan' => ['name' => 'Monthly care plan', 'price' => '$100/month', 'description' => 'Updates, backups and small changes.'],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Video series
    |--------------------------------------------------------------------------
    |
    | The three video sections. Each key is the page's URL and route name, and
    | the value stored in a video's "series" field (set in the admin video
    | form). The order here is the order in the navigation.
    |
    */
    'video_series' => [
        'laravel-updates' => [
            'title' => 'Laravel Updates',
            'intro' => 'Each week I recap the Laravel news I follow.',
            'seo_title' => 'Laravel Updates: weekly Laravel news recaps',
            'seo_description' => 'Weekly video recaps of the Laravel news I follow: new framework releases, packages and tools, by David Garcia.',
        ],
        'the-batch' => [
            'title' => 'The Batch',
            'intro' => "Each week I recap The Batch, DeepLearning.AI's newsletter on AI news.",
            'seo_title' => 'The Batch: weekly AI news recaps',
            'seo_description' => "Weekly video recaps of The Batch, DeepLearning.AI's newsletter on AI news, by David Garcia.",
        ],
        'weekly-updates' => [
            'title' => 'Weekly Updates',
            'intro' => "What I studied this week on my way to AI certifications, and the software I'd build with it.",
            'seo_title' => 'Weekly Updates: what I studied this week',
            'seo_description' => "Weekly video updates on what I studied on my way to AI certifications (machine learning, PyTorch and MCP) and the software I'd build with it.",
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | "Where I am now"
    |--------------------------------------------------------------------------
    |
    | Shown on the homepage and the About page. Edit this list to update both.
    | Each item has a title, an optional author, and a short status.
    |
    | The optional "stage" ties an item to a step on the homepage hero's 3D
    | learning path. The first item with a stage gets the "You are here"
    | marker, so reorder the list (or change a stage) to move the marker.
    | Stages, in path order: php, sql, laravel, numpy, scikit-learn, pytorch,
    | agents.
    |
    */
    'where_i_am_now' => [
        ['title' => 'Machine Learning with PyTorch and Scikit-Learn', 'author' => 'Sebastian Raschka', 'status' => 'Chapter 11', 'stage' => 'scikit-learn'],
        ['title' => 'PyTorch Certified Associate (PTCA)', 'author' => 'Linux Foundation', 'status' => 'Preparing for certification', 'stage' => 'pytorch'],
        ['title' => 'Model Context Protocol Associate (MCPA)', 'author' => 'Linux Foundation', 'status' => 'Preparing for certification; reading AI Agents with MCP by Kyle Stratis', 'stage' => 'agents'],
    ],
];
