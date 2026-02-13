<?php

use app\controllers\ApiExampleController;
use app\controllers\AuthController;
use app\controllers\HomeController;
use app\controllers\UserController;
use app\controllers\ObjectController;
use app\middlewares\SecurityHeadersMiddleware;
use flight\Engine;
use flight\net\Router;

/** 
 * @var Router $router 
 * @var Engine $app
 */

// This wraps all routes in the group with the SecurityHeadersMiddleware
$router->group('', function(Router $router) use ($app) {

	$router->get('/', function() use ($app) {
		$app->render('welcome', [ 'message' => 'You are gonna do great things!' ]);
	});

	$router->get('/hello-world/@name', function($name) {
		echo '<h1>Hello world! Oh hey '.$name.'!</h1>';
	});

	$router->group('/api', function() use ($router) {
		$router->get('/users', [ ApiExampleController::class, 'getUsers' ]);
		$router->get('/users/@id:[0-9]', [ ApiExampleController::class, 'getUser' ]);
		$router->post('/users/@id:[0-9]', [ ApiExampleController::class, 'updateUser' ]);
	});
	
}, [ SecurityHeadersMiddleware::class ]);

$router->get("/register", [AuthController::class, 'showRegister']);
$router->post("/register", [AuthController::class, 'postRegister']);
$router->post("/api/validate/register", [AuthController::class, 'validateRegisterAjax']);
$router->get("/showLogin", [AuthController::class, 'showLogin']);
$router->post("/login", [AuthController::class, 'validateLogin']);
$router->get("/startUserSession/@id:[0-9]+", [AuthController::class, 'startSession']);
$router->get("/showHome/@id:[0-9]+", [HomeController::class, 'showHome']);
$router->get("/showUserDashboard/@id:[0-9]+", [UserController::class, 'showDashboard']);
$router->get("/proposeExchange/@id:[0-9]+", [ObjectController::class, 'proposeExchange']);
$router->get("/exchange/@id_object_to:[0-9]+/@id_object_from:[0-9]+", [ObjectController::class, 'exchange']);