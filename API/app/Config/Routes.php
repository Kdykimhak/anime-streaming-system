<?php

namespace Config;

$routes = Services::routes();

// Default route
$routes->get('/', 'Home::index');

// API Routes
$routes->get('api/animes', 'AnimeController::index');
$routes->get('api/anime/(:num)', 'AnimeController::show/$1');
$routes->post('api/anime', 'AnimeController::create');