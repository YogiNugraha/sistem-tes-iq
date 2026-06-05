<?php
namespace App\Models;

use Core\Model;

class TestModel extends Model
{
    protected $table = 'tests';

    public function getAll()
    {
        return $this->db->fetchAll("
            SELECT t.*, tt.nama as type_name 
            FROM {$this->table} t 
            LEFT JOIN test_types tt ON t.test_type_id = tt.id 
            ORDER BY t.id DESC
        ");
    }

    public function getByTestType($test_type_id)
    {
        return $this->db->fetchAll("SELECT * FROM {$this->table} WHERE test_type_id = :type_id ORDER BY id DESC", ['type_id' => $test_type_id]);
    }

    public function findById($id)
    {
        return $this->db->fetch("SELECT * FROM {$this->table} WHERE id = :id LIMIT 1", ['id' => $id]);
    }

    public function create($data)
    {
        $columns = implode(', ', array_keys($data));
        $placeholders = ':' . implode(', :', array_keys($data));
        $sql = "INSERT INTO {$this->table} ($columns) VALUES ($placeholders)";
        return $this->db->query($sql, $data);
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

    public function delete($id)
    {
        return $this->db->query("DELETE FROM {$this->table} WHERE id = :id", ['id' => $id]);
    }
}
