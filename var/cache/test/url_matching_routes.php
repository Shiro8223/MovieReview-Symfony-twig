<?php

/**
 * This file has been auto-generated
 * by the Symfony Routing Component.
 */

return [
    false, // $matchHost
    [ // $staticRoutes
        '/admin/users' => [[['_route' => 'app_admin_users', '_controller' => 'App\\Controller\\Admin\\UserAdminController::index'], null, ['GET' => 0], null, false, false, null]],
        '/cookies/consent' => [[['_route' => 'app_cookie_consent', '_controller' => 'App\\Controller\\CookieConsentController::consent'], null, ['POST' => 0], null, false, false, null]],
        '/directors' => [[['_route' => 'app_director_index', '_controller' => 'App\\Controller\\DirectorController::index'], null, ['GET' => 0], null, false, false, null]],
        '/' => [[['_route' => 'app_home', '_controller' => 'App\\Controller\\HomeController::index'], null, ['GET' => 0], null, false, false, null]],
        '/terms' => [[['_route' => 'app_terms', '_controller' => 'App\\Controller\\LegalController::terms'], null, ['GET' => 0], null, false, false, null]],
        '/moderation' => [[['_route' => 'app_moderation_index', '_controller' => 'App\\Controller\\Moderation\\ModerationController::index'], null, ['GET' => 0], null, false, false, null]],
        '/movies' => [[['_route' => 'app_movie_index', '_controller' => 'App\\Controller\\MovieController::index'], null, ['GET' => 0], null, false, false, null]],
        '/movies/new' => [[['_route' => 'app_movie_new', '_controller' => 'App\\Controller\\MovieController::new'], null, ['GET' => 0, 'POST' => 1], null, false, false, null]],
        '/profile' => [[['_route' => 'app_profile', '_controller' => 'App\\Controller\\ProfileController::profile'], null, ['GET' => 0], null, false, false, null]],
        '/profile/delete' => [[['_route' => 'app_profile_delete', '_controller' => 'App\\Controller\\ProfileController::delete'], null, ['POST' => 0], null, false, false, null]],
        '/profile/edit' => [[['_route' => 'app_profile_edit', '_controller' => 'App\\Controller\\ProfileController::edit'], null, ['GET' => 0, 'POST' => 1], null, false, false, null]],
        '/register' => [[['_route' => 'app_register', '_controller' => 'App\\Controller\\RegistrationController::register'], null, ['GET' => 0, 'POST' => 1], null, false, false, null]],
        '/reviews' => [[['_route' => 'app_review_index', '_controller' => 'App\\Controller\\ReviewController::index'], null, ['GET' => 0], null, false, false, null]],
        '/reviews/write' => [[['_route' => 'app_review_write', '_controller' => 'App\\Controller\\ReviewController::write'], null, ['GET' => 0], null, false, false, null]],
        '/search/suggest' => [[['_route' => 'app_search_suggest', '_controller' => 'App\\Controller\\SearchController::suggest'], null, ['GET' => 0], null, false, false, null]],
        '/login' => [[['_route' => 'app_login', '_controller' => 'App\\Controller\\SecurityController::login'], null, ['GET' => 0, 'POST' => 1], null, false, false, null]],
        '/logout' => [[['_route' => 'app_logout', '_controller' => 'App\\Controller\\SecurityController::logout'], null, ['GET' => 0], null, false, false, null]],
        '/robots.txt' => [[['_route' => 'app_robots', '_format' => 'txt', '_controller' => 'App\\Controller\\SeoController::robots'], null, ['GET' => 0], null, false, false, null]],
        '/sitemap.xml' => [[['_route' => 'app_sitemap', '_format' => 'xml', '_controller' => 'App\\Controller\\SeoController::sitemap'], null, ['GET' => 0], null, false, false, null]],
        '/profile/watched-visibility' => [[['_route' => 'app_profile_watched_visibility', '_controller' => 'App\\Controller\\WatchedController::visibility'], null, ['POST' => 0], null, false, false, null]],
    ],
    [ // $regexpList
        0 => '{^(?'
                .'|/admin/users/(\\d+)/edit(*:30)'
                .'|/director(?'
                    .'|s/([^/]++)(?'
                        .'|(*:62)'
                        .'|/review(*:76)'
                    .')'
                    .'|\\-reviews/(?'
                        .'|(\\d+)/edit(*:107)'
                        .'|(\\d+)/delete(*:127)'
                        .'|(\\d+)/report(*:147)'
                    .')'
                .')'
                .'|/m(?'
                    .'|o(?'
                        .'|deration/(?'
                            .'|reviews/(?'
                                .'|(\\d+)/approve(*:202)'
                                .'|(\\d+)/visibility(*:226)'
                            .')'
                            .'|director\\-reviews/(?'
                                .'|(\\d+)/approve(*:269)'
                                .'|(\\d+)/visibility(*:293)'
                            .')'
                        .')'
                        .'|vies/([^/]++)(?'
                            .'|(*:319)'
                            .'|/(?'
                                .'|edit(*:335)'
                                .'|delete(*:349)'
                                .'|review(*:363)'
                                .'|watched(*:378)'
                            .')'
                        .')'
                    .')'
                    .'|embers/(\\d+)(*:401)'
                .')'
                .'|/reviews/(?'
                    .'|(\\d+)/report(*:434)'
                    .'|(\\d+)/edit(*:452)'
                    .'|(\\d+)/delete(*:472)'
                    .'|(\\d+)/react(*:491)'
                .')'
            .')/?$}sDu',
    ],
    [ // $dynamicRoutes
        30 => [[['_route' => 'app_admin_user_edit', '_route_mapping' => ['id' => 'member'], '_controller' => 'App\\Controller\\Admin\\UserAdminController::edit'], ['id'], ['GET' => 0, 'POST' => 1], null, false, false, null]],
        62 => [[['_route' => 'app_director_show', '_route_mapping' => ['slug' => 'director'], '_controller' => 'App\\Controller\\DirectorController::show'], ['slug'], ['GET' => 0], null, false, true, null]],
        76 => [[['_route' => 'app_director_review_new', '_route_mapping' => ['slug' => 'director'], '_controller' => 'App\\Controller\\DirectorController::new'], ['slug'], ['GET' => 0, 'POST' => 1], null, false, false, null]],
        107 => [[['_route' => 'app_director_review_edit', '_route_mapping' => ['id' => 'review'], '_controller' => 'App\\Controller\\DirectorController::edit'], ['id'], ['GET' => 0, 'POST' => 1], null, false, false, null]],
        127 => [[['_route' => 'app_director_review_delete', '_route_mapping' => ['id' => 'review'], '_controller' => 'App\\Controller\\DirectorController::delete'], ['id'], ['POST' => 0], null, false, false, null]],
        147 => [[['_route' => 'app_director_review_report', '_route_mapping' => ['id' => 'review'], '_controller' => 'App\\Controller\\ReportController::reportDirectorReview'], ['id'], ['POST' => 0], null, false, false, null]],
        202 => [[['_route' => 'app_moderation_approve', '_route_mapping' => ['id' => 'review'], '_controller' => 'App\\Controller\\Moderation\\ModerationController::approve'], ['id'], ['POST' => 0], null, false, false, null]],
        226 => [[['_route' => 'app_moderation_visibility', '_route_mapping' => ['id' => 'review'], '_controller' => 'App\\Controller\\Moderation\\ModerationController::toggleVisibility'], ['id'], ['POST' => 0], null, false, false, null]],
        269 => [[['_route' => 'app_moderation_director_approve', '_route_mapping' => ['id' => 'review'], '_controller' => 'App\\Controller\\Moderation\\ModerationController::approveDirectorReview'], ['id'], ['POST' => 0], null, false, false, null]],
        293 => [[['_route' => 'app_moderation_director_visibility', '_route_mapping' => ['id' => 'review'], '_controller' => 'App\\Controller\\Moderation\\ModerationController::toggleDirectorVisibility'], ['id'], ['POST' => 0], null, false, false, null]],
        319 => [[['_route' => 'app_movie_show', '_route_mapping' => ['slug' => 'movie'], '_controller' => 'App\\Controller\\MovieController::show'], ['slug'], ['GET' => 0], null, false, true, null]],
        335 => [[['_route' => 'app_movie_edit', '_route_mapping' => ['slug' => 'movie'], '_controller' => 'App\\Controller\\MovieController::edit'], ['slug'], ['GET' => 0, 'POST' => 1], null, false, false, null]],
        349 => [[['_route' => 'app_movie_delete', '_route_mapping' => ['slug' => 'movie'], '_controller' => 'App\\Controller\\MovieController::delete'], ['slug'], ['POST' => 0], null, false, false, null]],
        363 => [[['_route' => 'app_review_new', '_route_mapping' => ['slug' => 'movie'], '_controller' => 'App\\Controller\\ReviewController::new'], ['slug'], ['GET' => 0, 'POST' => 1], null, false, false, null]],
        378 => [[['_route' => 'app_movie_watched', '_route_mapping' => ['slug' => 'movie'], '_controller' => 'App\\Controller\\WatchedController::toggle'], ['slug'], ['POST' => 0], null, false, false, null]],
        401 => [[['_route' => 'app_member_show', '_route_mapping' => ['id' => 'member'], '_controller' => 'App\\Controller\\ProfileController::member'], ['id'], ['GET' => 0], null, false, true, null]],
        434 => [[['_route' => 'app_review_report', '_route_mapping' => ['id' => 'review'], '_controller' => 'App\\Controller\\ReportController::reportReview'], ['id'], ['POST' => 0], null, false, false, null]],
        452 => [[['_route' => 'app_review_edit', '_route_mapping' => ['id' => 'review'], '_controller' => 'App\\Controller\\ReviewController::edit'], ['id'], ['GET' => 0, 'POST' => 1], null, false, false, null]],
        472 => [[['_route' => 'app_review_delete', '_route_mapping' => ['id' => 'review'], '_controller' => 'App\\Controller\\ReviewController::delete'], ['id'], ['POST' => 0], null, false, false, null]],
        491 => [
            [['_route' => 'app_review_react', '_route_mapping' => ['id' => 'review'], '_controller' => 'App\\Controller\\ReviewController::react'], ['id'], ['POST' => 0], null, false, false, null],
            [null, null, null, null, false, false, 0],
        ],
    ],
    null, // $checkCondition
];
