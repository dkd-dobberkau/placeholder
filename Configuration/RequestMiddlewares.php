<?php

return [
    'frontend' => [
        'wortfreunde/placeholder' => [
            'target' => \Wortfreunde\Placeholder\Middleware\PlaceholderMiddleware::class,
            'after' => [
                'typo3/cms-core/normalized-params-attribute',
            ],
            'before' => [
                'typo3/cms-frontend/site',
            ],
        ],
    ],
];
