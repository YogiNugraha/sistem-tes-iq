<?php

namespace App\Controllers\Admin;

use Core\Controller;
use App\Models\TestTypeModel;

class TestTypeController extends Controller
{
    private $model;

    public function __construct()
    {
        parent::__construct();
        $this->model = new TestTypeModel();
    }

    public function index()
    {
        $types = $this->model->getAll();
        $this->view('admin/test_types/index', [
            'title' => 'Jenis Tes',
            'types' => $types
        ]);
    }

    public function create()
    {
        $this->view('admin/test_types/form', [
            'title' => 'Tambah Jenis Tes',
            'action' => '/admin/test-types/store',
            'data' => null
        ]);
    }

    public function store()
    {
        if (is_post()) {
            $this->model->create([
                'nama' => $_POST['nama'] ?? '',
                'deskripsi' => $_POST['deskripsi'] ?? ''
            ]);
            flash_set('success', 'Jenis tes berhasil ditambahkan!');
            $this->redirect('/admin/test-types');
        }
    }

    public function edit($id)
    {
        $data = $this->model->findById($id);
        $this->view('admin/test_types/form', [
            'title' => 'Edit Jenis Tes',
            'action' => '/admin/test-types/update/' . $id,
            'data' => $data
        ]);
    }

    public function update($id)
    {
        if (is_post()) {
            $this->model->update($id, [
                'nama' => $_POST['nama'] ?? '',
                'deskripsi' => $_POST['deskripsi'] ?? ''
            ]);
            flash_set('success', 'Jenis tes berhasil diupdate!');
            $this->redirect('/admin/test-types');
        }
    }

    public function delete($id)
    {
        $this->model->delete($id);
        flash_set('success', 'Jenis tes berhasil dihapus!');
        $this->redirect('/admin/test-types');
    }
}
