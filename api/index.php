<?php
require_once './database.php';
require_once './router.php';
// ... importar los demás archivos o usar autoloader
require_once './autoloader.php';

$router = new Router();
$req = $router->resolve();
$db = (new Database())->getConnection();

try {
    // Inyección de dependencias
    $msgRepo = new MessageRepository($db);
    $msgService = new MessageService($msgRepo);
    $controller = new MessageController($msgService);

    // Ruteo dinámico
    if ($req['resource'] === 'messages') {
        $result = $controller->handle($req);
        Router::response($result);
    } else {
        Router::response("Recurso no encontrado", 404);
    }

} catch (Exception $e) {
    Router::response($e->getMessage(), $e->getCode() ?: 500);
}
