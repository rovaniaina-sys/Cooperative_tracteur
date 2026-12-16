<?php
use App\Controllers\AuthController;
use App\Controllers\TracteurController;
use App\Middlewares\AuthMiddleware;
use flight\Engine;
use flight\net\Router;
/** 
 * @var Router $router 
 * @var Engine $app
 */
// Publiques
Flight::route('GET /login',   [AuthController::class, 'showLogin']);
Flight::route('POST /login',  [AuthController::class, 'login']);
Flight::route('GET /logout',  [AuthController::class, 'logout']);



// Protégées (connexion requise)
Flight::group('', function () {
    Flight::route('GET /',[TracteurController::class, 'liste']);
    Flight::route('GET /intervention',[TracteurController::class, 'intervention']);

    /*Flight::route('GET /ajouter', [TracteurController::class, 'showInput']);
    Flight::route('POST /ajouter', [TracteurController::class, 'saveInput']);
    */

    



}, [new AuthMiddleware()]);
