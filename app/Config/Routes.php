<?php

use CodeIgniter\Router\RouteCollection;
use App\Filters\SiswaFilter;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->group('dashboard', function ($routes) {
    $routes->get('admin', 'Dashboard::admin', ['filter' => 'auth']);
    $routes->get('siswa', 'Dashboard::siswa', ['filter' => 'auth']);
});

$routes->get('login', 'Auth::login');
$routes->post('login/process', 'Auth::process');
$routes->get('logout', 'Auth::logout');

$routes->group('members', ['filter' => 'admin'], function ($routes) {
    $routes->get('/', 'Members::index');
    $routes->get('create', 'Members::create');
    $routes->post('store', 'Members::store');
    $routes->get('edit/(:num)', 'Members::edit/$1');
    $routes->post('update/(:num)', 'Members::update/$1');
    $routes->delete('(:num)', 'Members::delete/$1');
});

$routes->group('borrowings', ['filter' => 'admin'], function ($routes) {
    $routes->get('/', 'Borrowings::index');
    $routes->get('returns', 'Borrowings::returns');
    $routes->get('bookings', 'Borrowings::bookings');
    $routes->post('take-booking/(:num)', 'Borrowings::takeBooking/$1');
    $routes->get('create', 'Borrowings::create');
    $routes->post('store', 'Borrowings::store');
    $routes->post('return/(:num)', 'Borrowings::returnBook/$1');
    $routes->get('searchMembers', 'Borrowings::searchMembers');
    $routes->get('searchBooks', 'Borrowings::searchBooks');
});

$routes->group('settings', ['filter' => 'admin'], function ($routes) {
    $routes->get('/', 'Settings::index');
    $routes->post('update', 'Settings::update');
    $routes->post('add-admin', 'Settings::addAdmin');
});

$routes->group('siswa', ['filter' => 'siswa'], function ($routes) {
    $routes->get('loans', 'Siswa::loans');
    $routes->get('history', 'Siswa::history');
    $routes->get('profile', 'Siswa::profile');
    $routes->post('update-profile', 'Siswa::updateProfile');
    $routes->post('book/(:num)', 'FindBooks::book/$1');
    $routes->post('cancel-booking/(:num)', 'FindBooks::cancel/$1');
});

$routes->group('books', ['filter' => 'admin'], function ($routes) {
    $routes->get('/', 'Books::index');
    $routes->get('create', 'Books::create');
    $routes->post('store', 'Books::store');
    $routes->get('edit/(:num)', 'Books::edit/$1');
    $routes->post('update/(:num)', 'Books::update/$1');
    $routes->get('print', 'Books::print');
    $routes->delete('(:num)', 'Books::delete/$1');
});

$routes->group('findbook', ['filter' => 'siswa'], function ($routes) {
    $routes->get('/', 'FindBooks::index');
});