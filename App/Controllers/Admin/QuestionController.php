<?php

namespace App\Controllers\Admin;

use Core\Controller;
use App\Models\TestModel;
use App\Models\QuestionModel;
use App\Models\AnswerModel;

class QuestionController extends Controller
{
    private $testModel;
    private $questionModel;
    private $answerModel;

    public function __construct()
    {
        parent::__construct();
        $this->testModel = new TestModel();
        $this->questionModel = new QuestionModel();
        $this->answerModel = new AnswerModel();
    }

    public function index($test_id)
    {
        $test = $this->testModel->findById($test_id);
        $questions = $this->questionModel->getByTestId($test_id);
        
        // Load answers for each question
        foreach ($questions as &$q) {
            $q['answers'] = $this->answerModel->getByQuestionId($q['id']);
        }

        $this->view('admin/questions/index', [
            'title' => 'Kelola Pertanyaan: ' . $test['judul'],
            'test' => $test,
            'questions' => $questions
        ]);
    }

    public function create($test_id)
    {
        $test = $this->testModel->findById($test_id);
        $this->view('admin/questions/form', [
            'title' => 'Tambah Pertanyaan',
            'action' => '/admin/questions/' . $test_id . '/store',
            'data' => null,
            'test' => $test
        ]);
    }

    public function store($test_id)
    {
        if (is_post()) {
            $data = [
                'test_id' => $test_id,
                'teks_pertanyaan' => $_POST['teks_pertanyaan'] ?? '',
                'tipe_pertanyaan' => $_POST['tipe_pertanyaan'] ?? 'radio',
                'poin' => $_POST['poin'] ?? 1
            ];
            $question_id = $this->questionModel->create($data); // Note: Assuming create returns insert ID or we need to fetch it.
            // Wait, Core\Model create might return bool. We need to fetch the last insert ID.
            // Let's manually fetch last insert id if create returns bool.
            $q_id = $this->questionModel->db->query("SELECT LAST_INSERT_ID() as id")->fetch()['id'];

            $this->saveAnswers($q_id, $_POST['answers'] ?? []);
            
            flash_set('success', 'Pertanyaan berhasil ditambahkan!');
            $this->redirect('/admin/questions/' . $test_id);
        }
    }

    public function edit($test_id, $id)
    {
        $test = $this->testModel->findById($test_id);
        $data = $this->questionModel->findById($id);
        $data['answers'] = $this->answerModel->getByQuestionId($id);

        $this->view('admin/questions/form', [
            'title' => 'Edit Pertanyaan',
            'action' => '/admin/questions/' . $test_id . '/update/' . $id,
            'data' => $data,
            'test' => $test
        ]);
    }

    public function update($test_id, $id)
    {
        if (is_post()) {
            $this->questionModel->update($id, [
                'teks_pertanyaan' => $_POST['teks_pertanyaan'] ?? '',
                'tipe_pertanyaan' => $_POST['tipe_pertanyaan'] ?? 'radio',
                'poin' => $_POST['poin'] ?? 1
            ]);
            
            $this->answerModel->deleteByQuestionId($id);
            $this->saveAnswers($id, $_POST['answers'] ?? []);

            flash_set('success', 'Pertanyaan berhasil diupdate!');
            $this->redirect('/admin/questions/' . $test_id);
        }
    }

    public function delete($test_id, $id)
    {
        $this->questionModel->delete($id);
        flash_set('success', 'Pertanyaan berhasil dihapus!');
        $this->redirect('/admin/questions/' . $test_id);
    }
    
    private function saveAnswers($question_id, $answers)
    {
        if (empty($answers)) return;
        
        foreach ($answers as $ans) {
            if (!empty($ans['teks'])) {
                $this->answerModel->create([
                    'question_id' => $question_id,
                    'teks_jawaban' => $ans['teks'],
                    'is_correct' => isset($ans['correct']) ? 1 : 0
                ]);
            }
        }
    }
}
