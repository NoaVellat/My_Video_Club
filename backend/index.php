<?php
session_start();
header('Content-Type: application/json');
header("Access-Control-Allow-Origin: http://localhost:8000");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, PATCH, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Credentials: true");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

require_once __DIR__ . '/core/Database.php';
require_once __DIR__ . '/core/Router.php';
require_once __DIR__ . '/core/AuthMiddleware.php';

$router = new Router();

// Authentification
$router->add('POST', '/api/auth/login', 'AuthController', 'login');
$router->add('POST', '/api/auth/logout', 'AuthController', 'logout');
$router->add('GET', '/api/auth/me', 'AuthController', 'me');

// Films
$router->add('GET', '/api/movies', 'MovieController', 'index');
$router->add('GET', '/api/movies/search', 'MovieController', 'search');   // recherche
$router->add('GET', '/api/movies/:id', 'MovieController', 'show');
$router->add('POST', '/api/movies', 'MovieController', 'create');
$router->add('PUT', '/api/movies/:id', 'MovieController', 'update');
$router->add('DELETE', '/api/movies/:id', 'MovieController', 'delete');

// Clients
$router->add('GET', '/api/customers', 'CustomerController', 'index');
$router->add('POST', '/api/customers', 'CustomerController', 'create');
$router->add('PUT', '/api/customers/:id', 'CustomerController', 'update');
$router->add('DELETE', '/api/customers/:id', 'CustomerController', 'delete');

// Copies
$router->add('GET', '/api/copies', 'CopyController', 'index');
$router->add('POST', '/api/copies', 'CopyController', 'create');
$router->add('PATCH', '/api/copies/:id/status', 'CopyController', 'updateStatus');

// Locations
$router->add('GET', '/api/rentals', 'RentalController', 'index');
$router->add('POST', '/api/rentals', 'RentalController', 'create');
$router->add('PATCH', '/api/rentals/:id/return', 'RentalController', 'returnRental');

// Dashboard
$router->add('GET', '/api/dashboard/stats', 'DashboardController', 'stats');

$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);