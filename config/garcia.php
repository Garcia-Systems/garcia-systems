<?php

return [
    'features' => [
        'ai_assessment' => env('FEATURE_AI_ASSESSMENT', false),
        'opportunity_atlas' => env('FEATURE_OPPORTUNITY_ATLAS', false),
        'opportunity_explorer' => env('FEATURE_OPPORTUNITY_EXPLORER', env('FEATURE_OPPORTUNITY_ATLAS', false)),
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
        ['title' => 'Python Machine Learning', 'author' => 'Sebastian Raschka', 'status' => 'Chapter 9', 'stage' => 'scikit-learn'],
        ['title' => 'PyTorch certification', 'author' => null, 'status' => 'Preparing', 'stage' => 'pytorch'],
        ['title' => 'AI Agents with MCP', 'author' => 'Kyle Stratis', 'status' => 'Reading, toward an MCP certification', 'stage' => 'agents'],
    ],
];
