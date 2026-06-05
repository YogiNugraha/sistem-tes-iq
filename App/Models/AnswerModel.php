<?php
namespace App\Models;

use Core\Model;

class AnswerModel extends Model
{
    protected $table = 'answers';

    public function getByQuestionId($question_id)
    {
        return $this->db->fetchAll("SELECT * FROM {$this->table} WHERE question_id = :question_id ORDER BY id ASC", ['question_id' => $question_id]);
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
    
    public function deleteByQuestionId($question_id)
    {
        return $this->db->query("DELETE FROM {$this->table} WHERE question_id = :q_id", ['q_id' => $question_id]);
    }
}
