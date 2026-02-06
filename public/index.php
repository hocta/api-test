<?php

declare(strict_types=1);

require_once __DIR__ . '/../bootstrap.php';

use Application\UseCase\CreateShop;
use Application\UseCase\DeleteShop;
use Application\UseCase\GetShop;
use Application\UseCase\ListShops;
use Application\UseCase\UpdateShop;
use Infrastructure\Config\EnvLoader;
use Infrastructure\Http\Controller\ShopController;
use Infrastructure\Http\Request;
use Infrastructure\Http\Router;
use Infrastructure\Persistence\MysqlShopRepository;

// --- Load .env ---
EnvLoader::load(__DIR__ . '/../.env');

// --- Database ---
$host = getenv('DB_HOST') ?: 'localhost';
$port = getenv('DB_PORT') ?: '3306';
$database = getenv('DB_DATABASE') ?: 'shops_db';
$username = getenv('DB_USERNAME') ?: 'root';
$password = getenv('DB_PASSWORD') ?: 'root';

$dsn = "mysql:host={$host};port={$port};dbname={$database};charset=utf8mb4";
$pdo = new PDO($dsn, $username, $password, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
]);

// --- Dependency wiring ---
$repository = new MysqlShopRepository($pdo);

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
