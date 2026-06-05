<?php
namespace App\Models;

use Core\Model;

class UserTestModel extends Model
{
    protected $table = 'user_tests';

    public function getByUserId($user_id)
    {
        return $this->db->fetchAll("
            SELECT ut.*, t.judul, tt.nama as type_name, t.durasi_menit 
            FROM {$this->table} ut
            JOIN tests t ON ut.test_id = t.id
            JOIN test_types tt ON t.test_type_id = tt.id
            WHERE ut.user_id = :user_id 
            ORDER BY ut.id DESC
        ", ['user_id' => $user_id]);
    }

    public function findById($id)
    {
        return $this->db->fetch("SELECT * FROM {$this->table} WHERE id = :id LIMIT 1", ['id' => $id]);
    }
    
    public function getActiveTest($user_id, $test_id)
    {
        return $this->db->fetch("SELECT * FROM {$this->table} WHERE user_id = :u_id AND test_id = :t_id AND status = 'ongoing' LIMIT 1", ['u_id' => $user_id, 't_id' => $test_id]);
    }

    public function create($data)
    {
        $columns = implode(', ', array_keys($data));
        $placeholders = ':' . implode(', :', array_keys($data));
        $sql = "INSERT INTO {$this->table} ($columns) VALUES ($placeholders)";
        $this->db->query($sql, $data);
        return $this->db->query("SELECT LAST_INSERT_ID() as id")->fetch()['id'] ?? null;
    }

    public function update($id, $data)
    {
        $fields = '';
        foreach ($data as $key => $value) {
            $fields .= "$key = :$key, ";
        }
        $fields = rtrim($fields, ', ');
        $data['id'] = $id;

        $sql = "UPDATE {$this->table} SET $fields WHERE id = :id";
        return $this->db->query($sql, $data);
    }
}
