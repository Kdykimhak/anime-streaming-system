<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Anime::index');
$routes->get('/anime', 'Anime::index');
$routes->get('/anime/(:num)', 'Anime::show/$1');
$routes->get('/episode/(:num)', 'Episode::watch/$1');


$routes->get('/login','Auth::login');
$routes->post('/login','Auth::attempt');
$routes->get('/register','Auth::register');
$routes->post('/register','Auth::store');
$routes->get('/logout','Auth::logout');
$routes->get('/anime/search', 'Anime::search');