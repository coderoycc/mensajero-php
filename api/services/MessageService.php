<?php

class MessageService {
    private MessageRepository $repository;

    public function __construct(MessageRepository $repository) {
        $this->repository = $repository;
    }

    // --- CRUD Básico ---

    public function schedule(Message $msg): int {
        $msg->status = 'PENDIENTE';
        return $this->repository->create($msg);
    }

    public function getMessage(int $id): ?Message {
        return $this->repository->findById($id);
    }

    public function editMessage(Message $msg): bool {
        // Solo permitir editar si aún está pendiente
        $original = $this->repository->findById($msg->id);
        if ($original && $original->status === 'PENDIENTE') {
            return $this->repository->update($msg);
        }
        return false;
    }

    public function deleteMessage(int $id): bool {
        return $this->repository->delete($id);
    }

    // --- Acciones Específicas ---

    /**
     * Cambia el estado a CANCELADO si el mensaje no ha sido enviado aún.
     */
    public function cancelMessage(int $id): bool {
        $msg = $this->repository->findById($id);
        if ($msg && $msg->status === 'PENDIENTE') {
            return $this->repository->updateStatus($id, 'CANCELADO');
        }
        return false;
    }

    /**
     * Toma un mensaje existente, limpia sus datos de envío y lo guarda como nuevo.
     */
    public function duplicateMessage(int $id, ?string $newDate = null): int {
        $original = $this->repository->findById($id);
        if (!$original) return 0;

        $clone = clone $original;
        $clone->id = 0; // Para que el repo genere un nuevo IDENTITY
        $clone->status = 'PENDIENTE';
        $clone->sentAt = null;
        $clone->isReminderSent = false;
        
        if ($newDate) {
            $clone->scheduledDate = $newDate;
            // Si el original tenía recordatorio, podrías recalcularlo aquí también
        }

        return $this->repository->create($clone);
    }

    public function getUserMessages(int $userId): array {
        return $this->repository->getByUserId($userId);
    }
}
