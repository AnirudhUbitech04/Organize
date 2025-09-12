<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
// $routes->post('api/login', 'Auth::login');
// $routes->group('api', ['namespace' => 'App\Controllers\Api'], function($routes) {
//     $routes->post('login', 'OrganizationController::login');
//     $routes->get('organizations', 'OrganizationController::index'); 



//     // Modules
//     $routes->get('modules', 'ModuleController::index');
//     $routes->post('modules', 'ModuleController::store');
// });
$routes->group('api', ['namespace' => 'App\Controllers\Api'], function($routes) {
    $routes->post('login', 'OrganizationController::login');

    
    
});


$routes->group('api', ['namespace' => 'App\Controllers'], function($routes) {
    $routes->post('saveCandidateStep1', 'ApiController::saveCandidateStep1');
    $routes->post('updateCandidateStep2/(:num)', 'ApiController::updateCandidateStep2/$1');
});
$routes->get('api/getModules/(:num)', 'Api\ModuleController::getModules/$1');
$routes->post('api/activateModule/(:num)/(:num)', 'Api\ModuleController::activateModule/$1/$2');


$routes->group('calendar', ['namespace' => 'App\Controllers'], function($routes) {
    // Logs
    $routes->get('logs/(:segment)', 'CalendarController::getLogs/$1');
    $routes->post('logs/insert', 'CalendarController::insertLog');

    // Todos
    $routes->get('todos', 'CalendarController::todos');
    $routes->post('todos/insert', 'CalendarController::insertTodo');
    $routes->put('todos/update/(:num)', 'CalendarController::updateTodo/$1');
});








$routes->get('api/getCountries', 'ApiController::getCountries');
$routes->get('api/getStates/(:num)', 'ApiController::getStates/$1');
$routes->get('api/getCities/(:num)', 'ApiController::getCities/$1');
$routes->post('api/saveCandidate', 'ApiController::saveCandidate');




