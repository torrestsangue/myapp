<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');

$routes->group('api', ['filter' => 'cors'], static function (RouteCollection $routes) {
    // Explicit preflight handler to avoid browser CORS NetworkError.
    $routes->options('(:any)', static fn () => service('response')->setStatusCode(204));

    $routes->get('health', static fn () => service('response')->setJSON(['status' => 'ok']));

    $routes->post('auth/register', 'Api\AuthController::register');
    $routes->post('auth/login', 'Api\AuthController::login');

    $routes->group('', ['filter' => 'authToken'], static function (RouteCollection $routes) {
        $routes->get('auth/me', 'Api\AuthController::me');
        $routes->post('auth/logout', 'Api\AuthController::logout');

        $routes->get('utilisateurs', 'Api\UtilisateursController::index');
        $routes->post('utilisateurs', 'Api\UtilisateursController::create');
        $routes->put('utilisateurs/(:num)', 'Api\UtilisateursController::update/$1');
        $routes->delete('utilisateurs/(:num)', 'Api\UtilisateursController::delete/$1');

        $routes->get('vehicules', 'Api\VehiculesController::index');
        $routes->post('vehicules', 'Api\VehiculesController::create', ['filter' => 'role:conducteur']);
        $routes->put('vehicules/(:num)', 'Api\VehiculesController::update/$1');
        $routes->delete('vehicules/(:num)', 'Api\VehiculesController::delete/$1');

        $routes->get('trajets', 'Api\TrajetsController::index');
        $routes->post('trajets', 'Api\TrajetsController::create', ['filter' => 'role:conducteur']);
        $routes->put('trajets/(:num)', 'Api\TrajetsController::update/$1');
        $routes->delete('trajets/(:num)', 'Api\TrajetsController::delete/$1');

        $routes->get('reservations', 'Api\ReservationsController::index');
        $routes->post('reservations', 'Api\ReservationsController::create');
        $routes->put('reservations/(:num)', 'Api\ReservationsController::update/$1');
        $routes->delete('reservations/(:num)', 'Api\ReservationsController::delete/$1');

        $routes->post('uploads/document', 'Api\UploadsController::uploadDocument');
        $routes->get('admin/kpis', 'Api\AdminController::kpis', ['filter' => 'role:admin']);
        $routes->post('payments/pay', 'Api\PaymentsController::pay');
        $routes->post('notifications/send', 'Api\NotificationsController::send');
    });
});