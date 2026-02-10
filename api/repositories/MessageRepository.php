<?php
class MessageRepository extends BaseRepository {

    public function create(Message $m): int {
        $sql = "INSERT INTO [message] (content, scheduledDate, status, reminderAt, userId, contactId, isReminderSent) 
                VALUES (?, ?, ?, ?, ?, ?, ?);
                SELECT SCOPE_IDENTITY() AS id;";
        
        $stmt = $this->query($sql, [
            $m->content, 
            $m->scheduledDate, 
            $m->status ?? 'PENDIENTE', 
            $m->reminderAt, 
            $m->userId, 
            $m->contactId,
            $m->isReminderSent ? 1 : 0
        ]);
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return (int)$result['id'];
    }

    public function findById(int $id): ?Message {
        $stmt = $this->query("SELECT * FROM [message] WHERE id = ?", [$id]);
        $data = $stmt->fetchObject('Message');
        return $data ?: null;
    }

    public function update(Message $m): bool {
        $sql = "UPDATE [message] SET 
                content = ?, scheduledDate = ?, status = ?, reminderAt = ?, contactId = ?
                WHERE id = ?";
        return $this->query($sql, [
            $m->content, $m->scheduledDate, $m->status, $m->reminderAt, $m->contactId, $m->id
        ])->rowCount() > 0;
    }

    public function delete(int $id): bool {
        return $this->query("DELETE FROM [message] WHERE id = ?", [$id])->rowCount() > 0;
    }

    public function updateStatus(int $id, string $status): bool {
        $sql = "UPDATE [message] SET status = ?, sentAt = ? WHERE id = ?";
        $sentAt = ($status === 'ENVIADO') ? date('Y-m-d H:i:s') : null;
        return $this->query($sql, [$status, $sentAt, $id])->rowCount() > 0;
    }

    public function getByUserId(int $userId): array {
        $sql = "SELECT * FROM [message] WHERE userId = ? ORDER BY scheduledDate DESC";
        return $this->query($sql, [$userId])->fetchAll(PDO::FETCH_CLASS, 'Message');
    }
}
