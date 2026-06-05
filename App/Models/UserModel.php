<?php
namespace App\Models;

use Core\Model;

class UserModel extends Model
{
    protected $table = 'users';

    public function findByEmail($email)
    {
        return $this->db->fetch("SELECT * FROM {$this->table} WHERE email = :email LIMIT 1", ['email' => $email]);
    }

    public function create($data)
    {
        $columns = implode(', ', array_keys($data));
        $placeholders = ':' . implode(', :', array_keys($data));
        $sql = "INSERT INTO {$this->table} ($columns) VALUES ($placeholders)";
        $this->db->query($sql, $data);
        return $this->db->query("SELECT LAST_INSERT_ID() as id")->fetch()['id'] ?? null; // Adjust according to Core/Database.php capability if possible, else just return true
    }
}
