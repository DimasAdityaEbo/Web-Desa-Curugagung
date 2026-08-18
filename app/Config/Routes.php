<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// ======================================================================
// 1. ROUTE PUBLIC / FRONTEND (Tanpa Login)
// Mengarah ke folder app/Controllers/Web/
// ======================================================================
$routes->group('', ['namespace' => 'App\Controllers\Web'], function($routes) {
    $routes->get('/', 'Home::index');
    $routes->get('home', 'Home::index');
    $routes->get('pengumuman', 'Pengumuman::index');
    $routes->get('pengumuman/(:num)', 'Pengumuman::detail/$1');
    $routes->get('agenda', 'Agenda::index');
    $routes->get('umkm', 'Umkm::index');
    $routes->get('potensi', 'Potensi::index');
    $routes->get('potensi/(:num)', 'Potensi::detail/$1');
    $routes->get('berita/(:any)', 'Berita::detail/$1');
    $routes->get('wisata', 'Wisata::index');
    $routes->get('wisata/(:num)', 'Wisata::detail/$1');
});


// ======================================================================
// 2. ROUTE AUTENTIKASI (Login & Logout)
// Mengarah ke file app/Controllers/Auth.php
// ======================================================================
$routes->get('login', 'Auth::index');
$routes->post('login/process', 'Auth::process');
$routes->get('logout', 'Auth::logout');


// ======================================================================
// 3. ROUTE ADMIN / CMS BACKEND (Wajib Login)
// Mengarah ke folder app/Controllers/Admin/ dan dijaga oleh Filter 'auth'
// ======================================================================
$routes->group('admin', ['namespace' => 'App\Controllers\Admin', 'filter' => 'auth'], function($routes) {
    
    // Dashboard Utama
    $routes->get('dashboard', 'Dashboard::index');

    // Pengaturan Web & Homepage
    $routes->get('settings', 'Settings::index');
    $routes->post('settings/update', 'Settings::update');

    // CRUD Kontak Desa
    $routes->get('contact', 'Contact::index');
    $routes->get('contact/create', 'Contact::create');
    $routes->post('contact/save', 'Contact::save');
    $routes->get('contact/edit/(:num)', 'Contact::edit/$1');
    $routes->post('contact/update/(:num)', 'Contact::update/$1');
    $routes->post('contact/delete/(:num)', 'Contact::delete/$1');

    // Master Profil & Perangkat Desa
    $routes->get('profil', 'Profil::index');
    $routes->post('profil/update', 'Profil::update');
    
    // Statistik Penduduk
    $routes->get('statistik', 'Statistik::index');
    $routes->post('statistik/update', 'Statistik::update');
    
    // Profil Admin (akun sendiri)
    $routes->get('account', 'Account::index');
    $routes->post('account/update', 'Account::update');
    
    // Modul CRUD Generik menggunakan fitur Presenter / Resource 
    // (Ini akan otomatis membuat route untuk index, new, create, edit, update, delete)
    $routes->presenter('aparatur');
    $routes->presenter('berita');
    $routes->presenter('kategori');
    $routes->presenter('pengumuman');
    $routes->presenter('agenda');
    $routes->presenter('umkm');
    $routes->presenter('wisata');
    $routes->presenter('potensi');
    $routes->presenter('galeri');
    $routes->presenter('dokumen');
    $routes->presenter('users');

    $routes->get('wisata/(:num)', 'Wisata::detail/$1');
});