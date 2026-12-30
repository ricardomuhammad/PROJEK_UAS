<?php
final class Database
{
    private ?PDO $pdo;

    public function __construct()
    {
        $k = require __DIR__ . '/koneksi.php';
        $this->pdo = new PDO($k['dsn'], $k['user'], $k['password'], [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    }

    public function getKoneksi(): PDO { return $this->pdo; }

    public function __destruct() { $this->pdo = null; }
}
