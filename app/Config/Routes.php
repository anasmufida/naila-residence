<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Frontend::index');
$routes->get('about', 'Frontend::about');
$routes->get('feature', 'Frontend::feature');
$routes->get('360View', 'Frontend::threeSixtyView');
$routes->get('price', 'Frontend::price');
$routes->get('kpr', 'Frontend::KPR');
$routes->get('contact', 'Frontend::contact');

$routes->group('admin', static function ($routes) {
    // dashboard
    $routes->get('/', 'Admin\Admin::index');
});
