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
$routes->get('kpr', 'Frontend::kpr');
$routes->get('contact', 'Frontend::contact');

$routes->get('booking-tour', 'Frontend::bookingTour');
$routes->get('booking-success/(:num)', 'Frontend::bookingSuccess/$1');
$routes->get('get-available-slots', 'Frontend::getAvailableSlots');
$routes->post('submit-booking', 'Frontend::submitBooking');

$routes->group('auth', static function ($routes){        
    //login
    $routes->get('login', 'Auth\Login::index');
    $routes->post('login/cek', 'Auth\Login::cekLoginAdmin');
    $routes->get('logout', 'Auth\Login::logoutAdmin');
});

$routes->group('admin',  function($routes) {
    // dashboard
    $routes->get('dashboard', 'Admin\Admin::index');
    
     // Booking Tour Management
    $routes->get('booking-tour', 'Admin\BookingTour::index');
    $routes->post('booking-tour/update-status', 'Admin\BookingTour::updateStatus');

    // home
        //slider
        $routes->get('home/slider', 'Admin\Home::index');
        $routes->post('home/slider/update', 'Admin\Home::updateDataSlider');        
        //galeri home
        $routes->get('home/galeri', 'Admin\Home::galeriHome');  
        $routes->post('home/galeri/update', 'Admin\Home::updateDataGaleriHome');       
        //tentang kami home
        $routes->get('home/tentang', 'Admin\Home::tentangKami');
        $routes->post('home/tentang/update', 'Admin\Home::updateDataTentangKami'); 

    // price
         //price image
         $routes->get('price/image', 'Admin\Price::index');  
         $routes->post('price/image/update', 'Admin\Price::updateDataImagePrice');        
         //perice card 1
         $routes->get('price/cardOne', 'Admin\Price::PriceCardOne');    
         $routes->post('price/cardOne/update', 'Admin\Price::updatePriceCardOne');     
         //price card 2
         $routes->get('price/cardTwo', 'Admin\Price::PriceCardTwo');
         $routes->post('price/cardTwo/update', 'Admin\Price::updatePriceCardTwo');     

    // contact us
    $routes->get('contact', 'Admin\Contact::index');
    $routes->post('contact/update', 'Admin\Contact::updateContact');

    // call to action
    $routes->get('cta', 'Admin\Cta::index');
    $routes->post('cta/save', 'Admin\Cta::save');
    $routes->post('cta/update-by/(:num)', 'Admin\Cta::updateBy/$1');
    $routes->get('cta/delete/(:segment)', 'Admin\Cta::delete/$1');

    // footer
    $routes->get('footer', 'Admin\Footer::index');
    $routes->post('footer/update', 'Admin\Footer::updateFooter');

    //profile
    $routes->get('profile', 'Admin\Profile::index');
    $routes->post('profile/update-profile/(:num)', 'Admin\Profile::updateProfile/$1');
    $routes->post('profile/update-password', 'Admin\Profile::updatePassword');
});
