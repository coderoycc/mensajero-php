<?php
class UserRepository extends BaseRepository {

    public function create(User $u): bool {
        $sql = "INSERT INTO [user] (fullName, username, password, role, cellphone) 
                VALUES (?, ?, ?, ?, ?)";
        return $this->query($sql, [
            $u->fullName, $u->username, 
            password_hash($u->password, PASSWORD_BCRYPT), // Seguridad
            $u->role ?? 'user', $u->cellphone
        ])->rowCount() > 0;
    }

    public function update(User $u): bool {
        $sql = "UPDATE [user] SET fullName = ?, username = ?, role = ?, cellphone = ? 
                WHERE id = ?";
        return $this->query($sql, [
            $u->fullName, $u->username, $u->role, $u->cellphone, $u->id
        ])->rowCount() > 0;
    }

    public function delete(int $id): bool {
        // Borrado lógico para no perder integridad de mensajes enviados
        return $this->query("UPDATE [user] SET isDeleted = 1 WHERE id = ?", [$id])->rowCount() > 0;
    }

    public function findById(int $id): ?User {
        $stmt = $this->query("SELECT * FROM [user] WHERE id = ? AND isDeleted = 0", [$id]);
        $user = $stmt->fetchObject('User');
        return $user ?: null;
    }

    public function login(string $username, string $password): ?User {
        $stmt = $this->query("SELECT * FROM [user] WHERE username = ? AND isDeleted = 0", [$username]);
        $user = $stmt->fetchObject('User');
        
        if ($user && password_verify($password, $user->password)) {
            return $user;
        }
        return null;
    }
}
