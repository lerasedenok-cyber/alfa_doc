<?php
class Database {
    private string $host = '127.0.0.1';
    private string $db_name = 'alfa_docs_db';
    private string $username = 'root';
    private string $password = '';

    public function connect(): PDO {
        $dsn = "mysql:host={$this->host};dbname={$this->db_name};charset=utf8mb4";
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];
        return new PDO($dsn, $this->username, $this->password, $options);
    }
}