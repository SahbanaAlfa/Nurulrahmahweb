<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('admin/dasboard', 'CHome::index');
// tabel berita
$routes->get('admin/tables', 'CTables::index');
$routes->post('admin/tables', 'CTables::index');
$routes->post('admin/news/store', 'CTables::store');
$routes->get('admin/news/create', 'CTables::create');
$routes->get('admin/news/edit/(:num)', 'CTables::edit/$1');
$routes->post('admin/news/update/(:num)', 'CTables::update/$1');
$routes->get('admin/news/delete/(:num)', 'CTables::delete/$1');
//galery 
$routes->get('admin/galery', 'CGalery::index');
$routes->post('admin/galery', 'CGalery::index');
$routes->post('admin/galery/store', 'CGalery::store');
$routes->get('admin/galery/create', 'CGalery::create');
$routes->get('admin/galery/edit/(:num)', 'CGalery::edit/$1');
$routes->post('admin/galery/update/(:num)', 'CGalery::update/$1');
$routes->get('admin/galery/delete/(:num)', 'CGalery::delete/$1');
//testi
$routes->get('admin/testi', 'Ctestimoni::index');
$routes->post('admin/testi', 'Ctestimoni::index');
$routes->post('admin/testi/store', 'Ctestimoni::store');
$routes->get('admin/testi/create', 'Ctestimoni::create');
$routes->get('admin/testi/edit/(:num)', 'Ctestimoni::edit/$1');
$routes->post('admin/testi/update/(:num)', 'Ctestimoni::update/$1');
$routes->get('admin/testi/delete/(:num)', 'Ctestimoni::delete/$1');
// tabel guru
$routes->get('admin/guru', 'Cguru::index');
$routes->post('admin/guru', 'Cguru::index');
$routes->post('admin/guru/store', 'Cguru::store');
$routes->get('admin/guru/create', 'Cguru::create');
$routes->get('admin/guru/edit/(:num)', 'Cguru::edit/$1');
$routes->post('admin/guru/update/(:num)', 'Cguru::update/$1');
$routes->get('admin/guru/delete/(:num)', 'Cguru::delete/$1');
// front
$routes->get('/', 'Home::index');
$routes->get('about', 'About::about');
$routes->get('news', 'News::news');
$routes->get('galery', 'Galery::galery');
$routes->get('guru', 'Guru::guru');
$routes->get('visimisi', 'Visimisi::visimisi');
$routes->get('detailnews/(:num)', 'Detailnews::edit/$1');
// login admin
$routes->get('auth/login', 'Auth::login');
$routes->post('auth/process', 'Auth::process');
$routes->get('auth/logout', 'Auth::logout');
$routes->get('admin/dashboard', 'Dashboard::index', ['filter' => 'auth']);
// sign up
$routes->get('auth/register', 'Auth::register');
$routes->post('auth/register/process', 'Auth::processRegister');
$routes->group('', static function ($routes) {
    $routes->get('register', 'RegisterController::index');
    $routes->post('register', 'RegisterController::store');
});
