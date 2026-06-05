<?php

namespace App\Controllers\Applicant;

use Core\Controller;
use App\Models\TestModel;
use App\Models\QuestionModel;
use App\Models\AnswerModel;
use App\Models\UserTestModel;
use App\Models\UserAnswerModel;

class TakeTestController extends Controller
{
    private $testModel;
    private $questionModel;
    private $answerModel;
    private $userTestModel;
    private $userAnswerModel;

    public function __construct()
    {
        parent::__construct();
        $this->testModel = new TestModel();
        $this->questionModel = new QuestionModel();
        $this->answerModel = new AnswerModel();
        $this->userTestModel = new UserTestModel();
        $this->userAnswerModel = new UserAnswerModel();
    }

    public function start($test_id)
    {
        $test = $this->testModel->findById($test_id);
        $user_id = $_SESSION['ses_user']['id'];
        
        // Cek apakah sudah ada sesi ongoing
        $activeTest = $this->userTestModel->getActiveTest($user_id, $test_id);
        
        if (!$activeTest) {
            $user_test_id = $this->userTestModel->create([
                'user_id' => $user_id,
                'test_id' => $test_id,
                'status' => 'ongoing',
                'waktu_mulai' => date('Y-m-d H:i:s')
            ]);
        }
        
        $this->redirect('/applicant/test/' . $test_id . '/take');
    }

    public function take($test_id)
    {
        $test = $this->testModel->findById($test_id);
        $user_id = $_SESSION['ses_user']['id'];
        $activeTest = $this->userTestModel->getActiveTest($user_id, $test_id);
        
        if (!$activeTest) {
            $this->redirect('/applicant/results');
        }
        
        // Hitung sisa waktu
        $waktu_mulai = strtotime($activeTest['waktu_mulai']);
        $durasi_detik = $test['durasi_menit'] * 60;
        $waktu_berjalan = time() - $waktu_mulai;
        $sisa_detik = $durasi_detik - $waktu_berjalan;
        
        if ($sisa_detik <= 0) {
            // Auto submit
            $this->submitTest($activeTest['id']);
            $this->redirect('/applicant/result/' . $activeTest['id']);
        }
        
        $questions = $this->questionModel->getByTestId($test_id);
        foreach($questions as &$q) {
            $q['answers'] = $this->answerModel->getByQuestionId($q['id']);
        }
        
        // Tampilkan halaman ujian
        $this->view('applicant/test/take', [
            'title' => 'Mengerjakan: ' . $test['judul'],
            'test' => $test,
            'activeTest' => $activeTest,
            'questions' => $questions,
            'sisa_detik' => $sisa_detik
        ]);
    }

    public function submit($test_id)
    {
        if (is_post()) {
            $user_id = $_SESSION['ses_user']['id'];
            $activeTest = $this->userTestModel->getActiveTest($user_id, $test_id);
            
            if ($activeTest) {
                $this->saveAnswersFromPost($activeTest['id'], $test_id);
                $this->submitTest($activeTest['id']);
                flash_set('success', 'Tes berhasil disubmit!');
                $this->redirect('/applicant/result/' . $activeTest['id']);
            }
        }
    }
    
    public function autosubmit($test_id)
    {
        if (is_post()) {
            $user_id = $_SESSION['ses_user']['id'];
            $activeTest = $this->userTestModel->getActiveTest($user_id, $test_id);
            
            if ($activeTest) {
                $this->saveAnswersFromPost($activeTest['id'], $test_id);
                $this->submitTest($activeTest['id']);
            }
            echo json_encode(['status' => 'success']);
            exit;
        }
    }

    private function saveAnswersFromPost($user_test_id, $test_id)
    {
        $questions = $this->questionModel->getByTestId($test_id);
        
        // Hapus jawaban sebelumnya jika ada (untuk replace)
        $this->userAnswerModel->db->query("DELETE FROM user_answers WHERE user_test_id = :utid", ['utid' => $user_test_id]);
        
        $total_score = 0;
        
        foreach ($questions as $q) {
            $ans = $_POST['q_' . $q['id']] ?? null;
            if (!$ans) continue;
            
            if ($q['tipe_pertanyaan'] == 'radio') {
                $answerData = $this->answerModel->findById($ans);
                $is_correct = $answerData ? $answerData['is_correct'] : 0;
                $poin_didapat = $is_correct ? $q['poin'] : 0;
                
                $this->userAnswerModel->create([
                    'user_test_id' => $user_test_id,
                    'question_id' => $q['id'],
                    'answer_id' => $ans,
                    'is_correct' => $is_correct,
                    'poin_didapat' => $poin_didapat
                ]);
                $total_score += $poin_didapat;
                
            } else if ($q['tipe_pertanyaan'] == 'checkbox' && is_array($ans)) {
                $correct_count = 0;
                $all_answers = $this->answerModel->getByQuestionId($q['id']);
                $total_correct_options = array_sum(array_column($all_answers, 'is_correct'));
                
                $user_correct_count = 0;
                $user_wrong_count = 0;
                
                foreach ($ans as $a_id) {
                    $answerData = $this->answerModel->findById($a_id);
                    $is_correct = $answerData ? $answerData['is_correct'] : 0;
                    if ($is_correct) $user_correct_count++;
                    else $user_wrong_count++;
                    
                    $this->userAnswerModel->create([
                        'user_test_id' => $user_test_id,
                        'question_id' => $q['id'],
                        'answer_id' => $a_id,
                        'is_correct' => $is_correct,
                        'poin_didapat' => 0 // poin dihitung per pertanyaan nanti
                    ]);
                }
                
                // Kalkulasi skor (jika benar semua dan tidak ada yg salah)
                if ($user_correct_count == $total_correct_options && $user_wrong_count == 0 && $total_correct_options > 0) {
                    $total_score += $q['poin'];
                    // Update the poin for the first answer just for record, or we don't need to as we store total in user_tests
                }
            } else if ($q['tipe_pertanyaan'] == 'text' || $q['tipe_pertanyaan'] == 'textarea') {
                // Untuk esai/text, poin mungkin manual admin, atau string match. 
                // Asumsi sementara poin manual/0
                $this->userAnswerModel->create([
                    'user_test_id' => $user_test_id,
                    'question_id' => $q['id'],
                    'jawaban_teks' => $ans,
                    'is_correct' => 0,
                    'poin_didapat' => 0
                ]);
            }
        }
        
        // Update temporary score
        $this->userTestModel->update($user_test_id, ['score' => $total_score]);
    }
    
    private function submitTest($user_test_id)
    {
        $this->userTestModel->update($user_test_id, [
            'status' => 'completed',
            'waktu_selesai' => date('Y-m-d H:i:s')
        ]);
    }

    public function results()
    {
        $user_id = $_SESSION['ses_user']['id'];
        $results = $this->userTestModel->getByUserId($user_id);
        
        $this->view('applicant/results/index', [
            'title' => 'Riwayat Tes',
            'results' => $results
        ]);
    }

    public function viewResult($id)
    {
        $userTest = $this->userTestModel->findById($id);
        if ($userTest['user_id'] != $_SESSION['ses_user']['id']) {
            $this->redirect('/applicant/results');
        }
        
        $test = $this->testModel->findById($userTest['test_id']);
        
        $this->view('applicant/results/view', [
            'title' => 'Hasil Tes',
            'userTest' => $userTest,
            'test' => $test
        ]);
    }
}
