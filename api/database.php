<?php
class Database {
    private string $host = "your_server_address";
    private string $dbName = "your_database_name";
    private string $username = "your_user";
    private string $password = "your_password";
    private ?PDO $conn = null;

    public function getConnection(): PDO {
        if ($this->conn === null) {
            try {
                // DSN para SQL Server (usando driver sqlsrv)
                $dsn = "sqlsrv:Server={$this->host};Database={$this->dbName}";
                $this->conn = new PDO($dsn, $this->username, $this->password);
                
                // Configuración para reportar errores y fetch por defecto
                $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_OBJ);
            } catch (PDOException $e) {
                die("Error de conexión: " . $e->getMessage());
            }
        }
        return $this->conn;
    }
}
