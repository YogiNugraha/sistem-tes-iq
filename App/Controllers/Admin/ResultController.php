<?php

namespace App\Controllers\Admin;

use Core\Controller;
use App\Models\UserTestModel;
use App\Models\UserAnswerModel;
use App\Models\QuestionModel;
use App\Models\AnswerModel;

class ResultController extends Controller
{
    private $userTestModel;
    private $userAnswerModel;
    private $questionModel;
    private $answerModel;

    public function __construct()
    {
        parent::__construct();
        $this->userTestModel = new UserTestModel();
        $this->userAnswerModel = new UserAnswerModel();
        $this->questionModel = new QuestionModel();
        $this->answerModel = new AnswerModel();
    }

    public function index()
    {
        // View all results
        $results = $this->userTestModel->db->fetchAll("
            SELECT ut.*, u.nama, u.email, t.judul, t.durasi_menit 
            FROM user_tests ut
            JOIN users u ON ut.user_id = u.id
            JOIN tests t ON ut.test_id = t.id
            ORDER BY ut.id DESC
        ");

        $this->view('admin/results/index', [
            'title' => 'Laporan Hasil Tes',
            'results' => $results
        ]);
    }
    
    public function view($user_test_id)
    {
        $userTest = $this->userTestModel->db->fetch("
            SELECT ut.*, u.nama, u.email, t.judul 
            FROM user_tests ut
            JOIN users u ON ut.user_id = u.id
            JOIN tests t ON ut.test_id = t.id
            WHERE ut.id = :id
        ", ['id' => $user_test_id]);
        
        $userAnswers = $this->userAnswerModel->getByUserTestId($user_test_id);
        
        // Build map
        $map = [];
        foreach($userAnswers as $ua) {
            // For checkbox, a user might select multiple answers, so we'll just group them
            // Wait, our DB schema: `user_answers` has `answer_id`. If checkbox, there might be multiple rows per question.
            if (!isset($map[$ua['question_id']])) {
                $map[$ua['question_id']] = [];
            }
            $map[$ua['question_id']][] = $ua;
        }
        
        $questions = $this->questionModel->getByTestId($userTest['test_id']);
        foreach($questions as &$q) {
            $q['answers'] = $this->answerModel->getByQuestionId($q['id']);
            $q['user_answers'] = $map[$q['id']] ?? [];
        }

        $this->view('admin/results/view', [
            'title' => 'Detail Hasil: ' . $userTest['nama'],
            'userTest' => $userTest,
            'questions' => $questions
        ]);
    }
}
