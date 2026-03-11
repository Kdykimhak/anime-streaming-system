<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// ================= AUTH =================
$routes->get('/', 'Admin\Auth::login');
$routes->get('/admin/login', 'Admin\Auth::login');
$routes->post('/admin/login', 'Admin\Auth::attempt');
$routes->get('/admin/logout', 'Admin\Auth::logout');

// ================= DASHBOARD =================
$routes->get('/admin/dashboard', 'Admin\Dashboard::index');

// ================= ANIME =================
$routes->get('/admin/anime', 'Admin\Anime::index');
$routes->get('/admin/anime/create', 'Admin\Anime::create');
$routes->post('/admin/anime/store', 'Admin\Anime::store');
$routes->get('/admin/anime/edit/(:num)', 'Admin\Anime::edit/$1');
$routes->post('/admin/anime/update/(:num)', 'Admin\Anime::update/$1');
$routes->get('/admin/anime/delete/(:num)', 'Admin\Anime::delete/$1');

// ================= EPISODES =================
$routes->get('/admin/episodes', 'Admin\Episode::index');

$routes->get('/admin/episodes/upload/(:num)', 'Admin\Episode::upload/$1');
$routes->post('/admin/episodes/store/(:num)', 'Admin\Episode::store/$1');

$routes->get('/admin/episodes/edit/(:num)', 'Admin\Episode::edit/$1');
$routes->post('/admin/episodes/update/(:num)', 'Admin\Episode::update/$1');
