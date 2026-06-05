<?php

namespace App\Controllers\Admin;

use Core\Controller;
use App\Models\TestModel;
use App\Models\TestTypeModel;

class TestController extends Controller
{
    private $model;
    private $typeModel;

    public function __construct()
    {
        parent::__construct();
        $this->model = new TestModel();
        $this->typeModel = new TestTypeModel();
    }

    public function index()
    {
        $tests = $this->model->getAll();
        $this->view('admin/tests/index', [
            'title' => 'Kelola Tes',
            'tests' => $tests
        ]);
    }

    public function create()
    {
        $types = $this->typeModel->getAll();
        $this->view('admin/tests/form', [
            'title' => 'Tambah Tes',
            'action' => '/admin/tests/store',
            'data' => null,
            'types' => $types
        ]);
    }

    public function store()
    {
        if (is_post()) {
            $this->model->create([
                'test_type_id' => $_POST['test_type_id'] ?? 0,
                'judul' => $_POST['judul'] ?? '',
                'durasi_menit' => $_POST['durasi_menit'] ?? 60
            ]);
            flash_set('success', 'Tes berhasil ditambahkan!');
            $this->redirect('/admin/tests');
        }
    }

    public function edit($id)
    {
        $data = $this->model->findById($id);
        $types = $this->typeModel->getAll();
        $this->view('admin/tests/form', [
            'title' => 'Edit Tes',
            'action' => '/admin/tests/update/' . $id,
            'data' => $data,
            'types' => $types
        ]);
    }

    public function update($id)
    {
        if (is_post()) {
            $this->model->update($id, [
                'test_type_id' => $_POST['test_type_id'] ?? 0,
                'judul' => $_POST['judul'] ?? '',
                'durasi_menit' => $_POST['durasi_menit'] ?? 60
            ]);
            flash_set('success', 'Tes berhasil diupdate!');
            $this->redirect('/admin/tests');
        }
    }

    public function delete($id)
    {
        $this->model->delete($id);
        flash_set('success', 'Tes berhasil dihapus!');
        $this->redirect('/admin/tests');
    }
}
