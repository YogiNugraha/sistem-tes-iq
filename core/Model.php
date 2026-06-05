<?php

namespace Core;

/**
 * Laramu Framework - Base Model
 * 
 * Kelas induk untuk semua Model di folder App/Models.
 * Secara otomatis menyediakan akses ke instance Database via $this->db.
 */
class Model
{
    protected $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }
}
