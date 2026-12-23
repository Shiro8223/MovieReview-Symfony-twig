<?php

/**
 * This file has been auto-generated
 * by the Symfony Routing Component.
 */

return [
    false, // $matchHost
    [ // $staticRoutes
        '/_wdt/styles' => [[['_route' => '_wdt_stylesheet', '_controller' => 'web_profiler.controller.profiler::toolbarStylesheetAction'], null, null, null, false, false, null]],
        '/_profiler' => [[['_route' => '_profiler_home', '_controller' => 'web_profiler.controller.profiler::homeAction'], null, null, null, true, false, null]],
        '/_profiler/search' => [[['_route' => '_profiler_search', '_controller' => 'web_profiler.controller.profiler::searchAction'], null, null, null, false, false, null]],
        '/_profiler/search_bar' => [[['_route' => '_profiler_search_bar', '_controller' => 'web_profiler.controller.profiler::searchBarAction'], null, null, null, false, false, null]],
        '/_profiler/phpinfo' => [[['_route' => '_profiler_phpinfo', '_controller' => 'web_profiler.controller.profiler::phpinfoAction'], null, null, null, false, false, null]],
        '/_profiler/xdebug' => [[['_route' => '_profiler_xdebug', '_controller' => 'web_profiler.controller.profiler::xdebugAction'], null, null, null, false, false, null]],
        '/_profiler/open' => [[['_route' => '_profiler_open_file', '_controller' => 'web_profiler.controller.profiler::openAction'], null, null, null, false, false, null]],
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
                .'|/_(?'
                    .'|error/(\\d+)(?:\\.([^/]++))?(*:38)'
                    .'|wdt/([^/]++)(*:57)'
                    .'|profiler/(?'
                        .'|font/([^/\\.]++)\\.woff2(*:98)'
                        .'|([^/]++)(?'
                            .'|/(?'
                                .'|search/results(*:134)'
                                .'|router(*:148)'
                                .'|exception(?'
                                    .'|(*:168)'
                                    .'|\\.css(*:181)'
                                .')'
                            .')'
                            .'|(*:191)'
                        .')'
                    .')'
                .')'
                .'|/admin/users/(\\d+)/edit(*:225)'
                .'|/director(?'
                    .'|s/([^/]++)(?'
                        .'|(*:258)'
                        .'|/review(*:273)'
                    .')'
                    .'|\\-reviews/(?'
                        .'|(\\d+)/edit(*:305)'
                        .'|(\\d+)/delete(*:325)'
                        .'|(\\d+)/report(*:345)'
                    .')'
                .')'
                .'|/m(?'
                    .'|o(?'
                        .'|deration/(?'
                            .'|reviews/(?'
                                .'|(\\d+)/approve(*:400)'
                                .'|(\\d+)/visibility(*:424)'
                            .')'
                            .'|director\\-reviews/(?'
                                .'|(\\d+)/approve(*:467)'
                                .'|(\\d+)/visibility(*:491)'
                            .')'
                        .')'
                        .'|vies/([^/]++)(?'
                            .'|(*:517)'
                            .'|/(?'
                                .'|edit(*:533)'
                                .'|delete(*:547)'
                                .'|review(*:561)'
                                .'|watched(*:576)'
                            .')'
                        .')'
                    .')'
                    .'|embers/(\\d+)(*:599)'
                .')'
                .'|/reviews/(?'
                    .'|(\\d+)/report(*:632)'
                    .'|(\\d+)/edit(*:650)'
                    .'|(\\d+)/delete(*:670)'
                    .'|(\\d+)/react(*:689)'
                .')'
            .')/?$}sDu',
    ],
    [ // $dynamicRoutes
        38 => [[['_route' => '_preview_error', '_controller' => 'error_controller::preview', '_format' => 'html'], ['code', '_format'], null, null, false, true, null]],
        57 => [[['_route' => '_wdt', '_controller' => 'web_profiler.controller.profiler::toolbarAction'], ['token'], null, null, false, true, null]],
        98 => [[['_route' => '_profiler_font', '_controller' => 'web_profiler.controller.profiler::fontAction'], ['fontName'], null, null, false, false, null]],
        134 => [[['_route' => '_profiler_search_results', '_controller' => 'web_profiler.controller.profiler::searchResultsAction'], ['token'], null, null, false, false, null]],
        148 => [[['_route' => '_profiler_router', '_controller' => 'web_profiler.controller.router::panelAction'], ['token'], null, null, false, false, null]],
        168 => [[['_route' => '_profiler_exception', '_controller' => 'web_profiler.controller.exception_panel::body'], ['token'], null, null, false, false, null]],
        181 => [[['_route' => '_profiler_exception_css', '_controller' => 'web_profiler.controller.exception_panel::stylesheet'], ['token'], null, null, false, false, null]],
        191 => [[['_route' => '_profiler', '_controller' => 'web_profiler.controller.profiler::panelAction'], ['token'], null, null, false, true, null]],
        225 => [[['_route' => 'app_admin_user_edit', '_route_mapping' => ['id' => 'member'], '_controller' => 'App\\Controller\\Admin\\UserAdminController::edit'], ['id'], ['GET' => 0, 'POST' => 1], null, false, false, null]],
        258 => [[['_route' => 'app_director_show', '_route_mapping' => ['slug' => 'director'], '_controller' => 'App\\Controller\\DirectorController::show'], ['slug'], ['GET' => 0], null, false, true, null]],
        273 => [[['_route' => 'app_director_review_new', '_route_mapping' => ['slug' => 'director'], '_controller' => 'App\\Controller\\DirectorController::new'], ['slug'], ['GET' => 0, 'POST' => 1], null, false, false, null]],
        305 => [[['_route' => 'app_director_review_edit', '_route_mapping' => ['id' => 'review'], '_controller' => 'App\\Controller\\DirectorController::edit'], ['id'], ['GET' => 0, 'POST' => 1], null, false, false, null]],
        325 => [[['_route' => 'app_director_review_delete', '_route_mapping' => ['id' => 'review'], '_controller' => 'App\\Controller\\DirectorController::delete'], ['id'], ['POST' => 0], null, false, false, null]],
        345 => [[['_route' => 'app_director_review_report', '_route_mapping' => ['id' => 'review'], '_controller' => 'App\\Controller\\ReportController::reportDirectorReview'], ['id'], ['POST' => 0], null, false, false, null]],
        400 => [[['_route' => 'app_moderation_approve', '_route_mapping' => ['id' => 'review'], '_controller' => 'App\\Controller\\Moderation\\ModerationController::approve'], ['id'], ['POST' => 0], null, false, false, null]],
        424 => [[['_route' => 'app_moderation_visibility', '_route_mapping' => ['id' => 'review'], '_controller' => 'App\\Controller\\Moderation\\ModerationController::toggleVisibility'], ['id'], ['POST' => 0], null, false, false, null]],
        467 => [[['_route' => 'app_moderation_director_approve', '_route_mapping' => ['id' => 'review'], '_controller' => 'App\\Controller\\Moderation\\ModerationController::approveDirectorReview'], ['id'], ['POST' => 0], null, false, false, null]],
        491 => [[['_route' => 'app_moderation_director_visibility', '_route_mapping' => ['id' => 'review'], '_controller' => 'App\\Controller\\Moderation\\ModerationController::toggleDirectorVisibility'], ['id'], ['POST' => 0], null, false, false, null]],
        517 => [[['_route' => 'app_movie_show', '_route_mapping' => ['slug' => 'movie'], '_controller' => 'App\\Controller\\MovieController::show'], ['slug'], ['GET' => 0], null, false, true, null]],
        533 => [[['_route' => 'app_movie_edit', '_route_mapping' => ['slug' => 'movie'], '_controller' => 'App\\Controller\\MovieController::edit'], ['slug'], ['GET' => 0, 'POST' => 1], null, false, false, null]],
        547 => [[['_route' => 'app_movie_delete', '_route_mapping' => ['slug' => 'movie'], '_controller' => 'App\\Controller\\MovieController::delete'], ['slug'], ['POST' => 0], null, false, false, null]],
        561 => [[['_route' => 'app_review_new', '_route_mapping' => ['slug' => 'movie'], '_controller' => 'App\\Controller\\ReviewController::new'], ['slug'], ['GET' => 0, 'POST' => 1], null, false, false, null]],
        576 => [[['_route' => 'app_movie_watched', '_route_mapping' => ['slug' => 'movie'], '_controller' => 'App\\Controller\\WatchedController::toggle'], ['slug'], ['POST' => 0], null, false, false, null]],
        599 => [[['_route' => 'app_member_show', '_route_mapping' => ['id' => 'member'], '_controller' => 'App\\Controller\\ProfileController::member'], ['id'], ['GET' => 0], null, false, true, null]],
        632 => [[['_route' => 'app_review_report', '_route_mapping' => ['id' => 'review'], '_controller' => 'App\\Controller\\ReportController::reportReview'], ['id'], ['POST' => 0], null, false, false, null]],
        650 => [[['_route' => 'app_review_edit', '_route_mapping' => ['id' => 'review'], '_controller' => 'App\\Controller\\ReviewController::edit'], ['id'], ['GET' => 0, 'POST' => 1], null, false, false, null]],
        670 => [[['_route' => 'app_review_delete', '_route_mapping' => ['id' => 'review'], '_controller' => 'App\\Controller\\ReviewController::delete'], ['id'], ['POST' => 0], null, false, false, null]],
        689 => [
            [['_route' => 'app_review_react', '_route_mapping' => ['id' => 'review'], '_controller' => 'App\\Controller\\ReviewController::react'], ['id'], ['POST' => 0], null, false, false, null],
            [null, null, null, null, false, false, 0],
        ],
    ],
    null, // $checkCondition
];
