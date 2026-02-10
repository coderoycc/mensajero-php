<?php
class ContactRepository extends BaseRepository {

    public function create(Contact $c): int {
        $sql = "INSERT INTO contact (fullName, cellphone, email, createdBy) 
                VALUES (?, ?, ?, ?); SELECT SCOPE_IDENTITY() AS id;";
        $stmt = $this->query($sql, [$c->fullName, $c->cellphone, $c->email, $c->createdBy]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return (int)$result['id'];
    }

    public function update(Contact $c): bool {
        $sql = "UPDATE contact SET fullName = ?, cellphone = ?, email = ? 
                WHERE id = ?";
        return $this->query($sql, [$c->fullName, $c->cellphone, $c->email, $c->id])->rowCount() > 0;
    }

    public function delete(int $id): bool {
        return $this->query("UPDATE contact SET isDeleted = 1 WHERE id = ?", [$id])->rowCount() > 0;
    }

    // --- Relación User <-> Contact ---

    public function assignToUser(int $userId, int $contactId): bool {
        $sql = "IF NOT EXISTS (SELECT 1 FROM userContact WHERE userId = ? AND contactId = ?)
                INSERT INTO userContact (userId, contactId) VALUES (?, ?)";
        return $this->query($sql, [$userId, $contactId, $userId, $contactId])->rowCount() > 0;
    }

    public function removeFromUser(int $userId, int $contactId): bool {
        return $this->query("DELETE FROM userContact WHERE userId = ? AND contactId = ?", 
               [$userId, $contactId])->rowCount() > 0;
    }

    public function listByUser(int $userId): array {
        $sql = "SELECT c.* FROM contact c
                INNER JOIN userContact uc ON c.id = uc.contactId
                WHERE uc.userId = ? AND c.isDeleted = 0";
        return $this->query($sql, [$userId])->fetchAll(PDO::FETCH_CLASS, 'Contact');
    }
}
