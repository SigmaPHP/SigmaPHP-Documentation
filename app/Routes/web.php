<?php

use App\Controllers\MainController;
use App\Controllers\DocsController;
use App\Controllers\BlogController;

return [
    [
        'path' => '/',
        'controller' => MainController::class,
        'action' => 'home',
    ],
    [
        'path' => '/about',
        'controller' => MainController::class,
        'action' => 'about',
    ],
    [
        'path' => '/blog',
        'controller' => BlogController::class,
        'action' => 'index',
    ],
    [
        'path' => '/blog/{slug}',
        'controller' => BlogController::class,
        'action' => 'show',
    ],
    [
        'path' => '/docs/{version}/{category}',
        'controller' => DocsController::class,
    ],
];
