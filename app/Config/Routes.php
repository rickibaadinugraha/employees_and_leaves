<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'EmployeeController::index');

$routes->get('/employees', 'EmployeeController::index');
$routes->match(['get', 'post'], '/employees/add', 'EmployeeController::add');

$routes->get('leaves', 'LeaveController::index');
$routes->match(['get', 'post'], '/leaves/add', 'LeaveController::add');
$routes->match(['get', 'post'], 'leaves/edit/(:num)', 'LeaveController::edit/$1');
$routes->get('leaves/delete/(:num)', 'LeaveController::delete/$1');
$routes->get('leaves/popup-employee', 'LeaveController::popupEmployee');
