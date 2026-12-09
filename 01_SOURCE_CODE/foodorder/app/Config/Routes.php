<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('HomeController');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
$routes->setAutoRoute(false);

// Public Catalog & Storefront
$routes->get('/', 'HomeController::index', ['as' => 'home']);
$routes->get('menu', 'MenuController::index', ['as' => 'menu.index']);
$routes->get('menu/(:segment)', 'MenuController::show/$1', ['as' => 'menu.show']);
$routes->get('media/menus/(:segment)', 'MenuController::mediaMenu/$1');
$routes->get('media/avatars/(:segment)', 'MenuController::mediaAvatar/$1');

// Authentication
$routes->group('', ['filter' => 'guest'], static function (RouteCollection $routes): void {
    $routes->get('login', 'AuthController::login', ['as' => 'login']);
    $routes->post('auth/login', 'AuthController::processLogin');
    $routes->get('register', 'AuthController::register', ['as' => 'register']);
    $routes->post('auth/register', 'AuthController::processRegister');
});
$routes->post('logout', 'AuthController::logout', ['filter' => 'auth']);

// Customer Ordering, Cart, Payment & Reviews
$routes->group('', ['filter' => 'auth'], static function (RouteCollection $routes): void {
    $routes->get('cart', 'CartController::index');
    $routes->post('cart/add', 'CartController::add');
    $routes->post('cart/update/(:num)', 'CartController::update/$1');
    $routes->post('cart/remove/(:num)', 'CartController::remove/$1');

    $routes->get('checkout', 'CheckoutController::index');
    $routes->post('checkout', 'CheckoutController::store');

    $routes->get('orders', 'CheckoutController::orders');
    $routes->get('orders/(:segment)', 'CheckoutController::showOrder/$1');
    $routes->post('orders/(:segment)/pay', 'CheckoutController::pay/$1');
    $routes->get('orders/(:segment)/qris', 'CheckoutController::qrisQr/$1');
    $routes->get('orders/(:segment)/receipt-pdf', 'CheckoutController::receiptPdf/$1');
    $routes->post('orders/(:segment)/cancel', 'CheckoutController::cancel/$1');
    $routes->post('orders/(:segment)/review', 'CheckoutController::submitReview/$1');

    $routes->get('profile', 'ProfileController::index');
    $routes->post('profile', 'ProfileController::update');
    $routes->post('profile/password', 'ProfileController::updatePassword');
});

// Kitchen Queue & Menu Stock Toggle
$routes->group('kitchen', ['filter' => 'role:kitchen,admin'], static function (RouteCollection $routes): void {
    $routes->get('orders', 'KitchenController::orders');
    $routes->post('orders/(:num)/status', 'KitchenController::updateStatus/$1');
    $routes->post('menus/(:num)/toggle', 'KitchenController::toggleMenu/$1');
});

// Courier Delivery Console
$routes->group('courier', ['filter' => 'role:courier,admin'], static function (RouteCollection $routes): void {
    $routes->get('deliveries', 'CourierController::deliveries');
    $routes->post('deliveries/(:num)/status', 'CourierController::updateStatus/$1');
});

// Administrator Portal
$routes->group('admin', ['filter' => 'role:admin'], static function (RouteCollection $routes): void {
    $routes->get('dashboard', 'AdminDashboardController::index');

    $routes->get('categories', 'AdminCategoryController::index');
    $routes->post('categories', 'AdminCategoryController::store');
    $routes->post('categories/(:num)', 'AdminCategoryController::update/$1');
    $routes->post('categories/(:num)/delete', 'AdminCategoryController::delete/$1');

    $routes->get('menus', 'AdminMenuController::index');
    $routes->get('menus/new', 'AdminMenuController::createForm');
    $routes->post('menus', 'AdminMenuController::store');
    $routes->get('menus/(:num)/edit', 'AdminMenuController::editForm/$1');
    $routes->post('menus/(:num)', 'AdminMenuController::update/$1');
    $routes->post('menus/(:num)/delete', 'AdminMenuController::delete/$1');

    $routes->get('orders', 'AdminOrderAndReportController::orders');
    $routes->post('orders/(:num)/status', 'AdminOrderAndReportController::updateOrderStatus/$1');

    $routes->get('users', 'AdminOrderAndReportController::users');
    $routes->post('users', 'AdminOrderAndReportController::storeUser');
    $routes->post('users/(:num)/toggle', 'AdminOrderAndReportController::toggleUserStatus/$1');

    $routes->get('reports', 'AdminOrderAndReportController::reports');
    $routes->get('reports/pdf', 'AdminOrderAndReportController::reportPdf');
    $routes->get('reports/excel', 'AdminOrderAndReportController::reportExcel');
});
