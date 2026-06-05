<?php
namespace App\Models;

use Core\Model;

class UserAnswerModel extends Model
{
    protected $table = 'user_answers';

    public function getByUserTestId($user_test_id)
    {
        return $this->db->fetchAll("SELECT * FROM {$this->table} WHERE user_test_id = :ut_id", ['ut_id' => $user_test_id]);
    }
    
    public function findByQuestion($user_test_id, $question_id)
    {
        return $this->db->fetch("SELECT * FROM {$this->table} WHERE user_test_id = :ut_id AND question_id = :q_id LIMIT 1", [
            'ut_id' => $user_test_id,
            'q_id' => $question_id
        ]);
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
    
    public function saveAnswer($user_test_id, $question_id, $answer_id = null, $jawaban_teks = null, $is_correct = 0, $poin_didapat = 0)
    {
        $existing = $this->findByQuestion($user_test_id, $question_id);
        
        $data = [
            'answer_id' => $answer_id,
            'jawaban_teks' => $jawaban_teks,
            'is_correct' => $is_correct,
            'poin_didapat' => $poin_didapat
        ];
        
        if ($existing) {
            return $this->update($existing['id'], $data);
        } else {
            $data['user_test_id'] = $user_test_id;
            $data['question_id'] = $question_id;
            return $this->create($data);
        }
    }
}
