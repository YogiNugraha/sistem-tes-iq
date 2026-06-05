<?php

namespace Core;

/**
 * Laramu Framework - Database (Singleton)
 * 
 * Koneksi database menggunakan PDO dengan pola Singleton.
 * Menyediakan helper method: query(), fetch(), fetchAll().
 */
class Database
{
    private static $instance = null;
    private $pdo;

    private function __construct()
    {
        $config = require __DIR__ . '/../config/database.php';

        $dsn = "mysql:host={$config['host']};dbname={$config['dbname']};charset={$config['charset']}";
        $options = [
            \PDO::ATTR_ERRMODE            => \PDO::ERRMODE_EXCEPTION,
            \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
            \PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        try {
            $this->pdo = new \PDO($dsn, $config['user'], $config['pass'], $options);
        } catch (\PDOException $e) {
            throw new \PDOException($e->getMessage(), (int)$e->getCode());
        }
    }

    /**
     * Dapatkan instance tunggal dari Database.
     */
    public static function getInstance()
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Dapatkan objek PDO mentah.
     */
    public function getConnection()
    {
        return $this->pdo;
    }

    /**
     * Jalankan query dengan parameterized binding.
     * Contoh: $db->query("INSERT INTO users (name) VALUES (:name)", ['name' => 'Yogi']);
     */
    public function query($sql, $params = [])
    {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    /**
     * Ambil satu baris data.
     * Contoh: $db->fetch("SELECT * FROM users WHERE id = :id", ['id' => 1]);
     */
    public function fetch($sql, $params = [])
    {
        return $this->query($sql, $params)->fetch();
    }

    /**
     * Ambil semua baris data.
     * Contoh: $db->fetchAll("SELECT * FROM users ORDER BY id DESC");
     */
    public function fetchAll($sql, $params = [])
    {
        return $this->query($sql, $params)->fetchAll();
    }
}
