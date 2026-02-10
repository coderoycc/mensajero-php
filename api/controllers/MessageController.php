<?php

class MessageController {
    private MessageService $service;

    public function __construct(MessageService $service) {
        $this->service = $service;
    }

    public function handle(array $request) {
        $id = $request['id'];
        $params = $request['params'];

        switch ($request['method']) {
            case 'GET':
                if ($id) return $this->service->getMessage($id);
                
                // Uso sofisticado de Query Params: /messages?userId=1&status=FALLIDO
                return $this->service->filterMessages($params);
                
            case 'POST':
                $data = json_decode(file_get_contents('php://input'), true);
                return $this->service->schedule($data);

            case 'PATCH': // Para acciones específicas como cancelar
                if ($request['action'] === 'cancel' && $id) {
                    return $this->service->cancelMessage($id);
                }
                break;
        }
        throw new Exception("Método no permitido", 405);
    }
}
