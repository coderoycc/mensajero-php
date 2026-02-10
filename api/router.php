<?php

class Router {
    public function resolve() {
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $method = $_SERVER['REQUEST_METHOD'];
        
        // Limpiar la ruta (asumiendo que el proyecto está en la raíz o vía .htaccess)
        $parts = explode('/', trim($uri, '/'));
        
        // Estructura: /resource/id/action
        return [
            'method'   => $method,
            'resource' => $parts[0] ?? null,
            'id'       => (isset($parts[1]) && is_numeric($parts[1])) ? (int)$parts[1] : null,
            'action'   => $parts[2] ?? ($parts[1] ?? null), // Para rutas como /messages/cancel
            'params'   => $_GET // Query Params (?status=PENDIENTE&limit=10)
        ];
    }

    public static function response($data, $code = 200) {
        http_response_code($code);
        echo json_encode([
            "status" => $code < 400 ? "success" : "error",
            "data" => $data,
            "timestamp" => date('Y-m-d H:i:s')
        ]);
        exit;
    }
}
