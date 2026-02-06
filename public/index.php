<?php

declare(strict_types=1);

require_once __DIR__ . '/../bootstrap.php';

use Application\UseCase\CreateShop;
use Application\UseCase\DeleteShop;
use Application\UseCase\GetShop;
use Application\UseCase\ListShops;
use Application\UseCase\UpdateShop;
use Infrastructure\Http\Controller\ShopController;
use Infrastructure\Http\Request;
use Infrastructure\Http\Router;
use Infrastructure\Persistence\SqliteShopRepository;

// --- Database ---
$dbPath = __DIR__ . '/../database/shops.db';
$pdo = new PDO("sqlite:{$dbPath}");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$schema = file_get_contents(__DIR__ . '/../database/schema.sql');
$pdo->exec($schema);

// --- Dependency wiring ---
$repository = new SqliteShopRepository($pdo);

$controller = new ShopController(
    new CreateShop($repository),
    new GetShop($repository),
    new ListShops($repository),
    new UpdateShop($repository),
    new DeleteShop($repository),
);

// --- Routes ---
$router = new Router();

$router->get('/api/shops', fn(Request $req) => $controller->index($req));
$router->get('/api/shops/{id}', fn(Request $req, array $p) => $controller->show($req, $p));
$router->post('/api/shops', fn(Request $req) => $controller->store($req));
$router->patch('/api/shops/{id}', fn(Request $req, array $p) => $controller->update($req, $p));
$router->delete('/api/shops/{id}', fn(Request $req, array $p) => $controller->destroy($req, $p));

// --- Dispatch ---
$request = new Request();
$router->dispatch($request);
