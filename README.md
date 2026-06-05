# 🚀 Laramu Framework

**Laramu** adalah framework PHP MVC (_Model-View-Controller_) yang ringan, cepat, dan tanpa ketergantungan Composer. Dirancang untuk membangun aplikasi web dengan arsitektur yang rapi dan terstruktur.

---

## 📁 Struktur Direktori

```
laramu-framework/
├── .env                  # Variabel lingkungan (RAHASIA, tidak masuk Git)
├── .env.example          # Contoh variabel lingkungan
├── .gitignore            # Daftar file yang diabaikan Git
├── .htaccess             # Rewrite root → public/
├── index.php             # Entry point utama (proxy ke public/)
│
├── core/                 # 🔧 Inti Framework (JANGAN DIUBAH)
│   ├── Autoload.php      # PSR-4 style autoloader
│   ├── Controller.php    # Base Controller (render, view, redirect)
│   ├── Database.php      # PDO Singleton (query, fetch, fetchAll)
│   ├── DotEnv.php        # Loader file .env
│   ├── Model.php         # Base Model (akses $this->db)
│   └── Router.php        # Sistem routing (GET, POST, middleware, {param})
│
├── config/               # ⚙️ Konfigurasi
│   └── database.php      # Kredensial database (dari .env)
│
├── routes/               # 🗺️ Peta Rute
│   └── web.php           # Daftar semua URL aplikasi
│
├── App/                  # 📦 Kode Aplikasi Anda
│   ├── Controllers/      # Otak logika (menerima request, panggil model, kirim view)
│   │   └── HomeController.php
│   ├── Models/           # Otot data (semua perintah SQL)
│   ├── Views/            # Wajah tampilan (file HTML/PHP)
│   │   ├── layouts/
│   │   │   └── app.php   # Layout utama (navbar, footer)
│   │   └── home/
│   │       └── index.php # Halaman beranda
│   ├── Helpers/
│   │   └── func.php      # Fungsi global (base_url, asset, e, dll.)
│   └── Middleware/
│       └── AuthMiddleware.php  # Penjaga akses login
│
└── public/               # 🌐 Folder Publik (DocumentRoot)
    ├── .htaccess         # Rewrite ke index.php
    ├── index.php         # Front Controller
    ├── css/              # File CSS
    ├── js/               # File JavaScript
    └── img/              # File Gambar
```

---

## 🌊 Alur Kerja (_Request Lifecycle_)

Setiap kali user membuka URL di browser, inilah alur perjalanan kode Anda:

```
Browser Request
    │
    ▼
public/index.php (Front Controller)
    │── session_start()
    │── Load Autoloader
    │── Load .env
    │── Load Helpers
    │
    ▼
routes/web.php (Pencocokan URL)
    │── Cocokkan URL dengan pattern rute
    │── Jalankan Middleware (jika ada)
    │
    ▼
App/Controllers/XxxController.php (Proses Logika)
    │── Panggil Model untuk ambil/simpan data
    │── Kirim data ke View
    │
    ▼
App/Views/xxx/index.php (Render HTML)
    │── Tampilkan data dalam template
    │── Inject ke layouts/app.php
    │
    ▼
Browser ← Response HTML
```

---

## ⚡ Panduan Cepat Memulai

### 1. Salin (_Clone_) Framework

```bash
# Salin folder ini ke proyek baru
cp -r laramu-framework/ nama-proyek-baru/
```

### 2. Konfigurasi Database

Buka file `.env` dan ubah sesuai kredensial database Anda:

```env
DB_HOST=localhost
DB_USERNAME=root
DB_PASSWORD=
DB_DATABASE=nama_database_anda
```

### 3. Konfigurasi Laragon

Di Laragon, buat _virtual host_ baru yang mengarah ke folder proyek. Misalnya:
- **Document Root**: `C:\laragon\www\nama-proyek-baru`
- **Hostname**: `nama-proyek-baru.test`

### 4. Buka di Browser

```
http://nama-proyek-baru.test
```

Anda seharusnya sudah melihat halaman beranda Laramu! 🎉

---

## 🛠️ Tutorial: Membuat Fitur CRUD

Berikut adalah langkah-langkah lengkap untuk membuat modul CRUD (misal: **Manajemen Produk**).

### Langkah 1: Buat Tabel Database

```sql
CREATE TABLE produk (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(255) NOT NULL,
    harga DECIMAL(12,2) NOT NULL DEFAULT 0,
    deskripsi TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

### Langkah 2: Daftarkan Rute (`routes/web.php`)

```php
use App\Controllers\ProdukController;

$router->get('/produk',              [ProdukController::class, 'index'],  ['auth']);
$router->get('/produk/create',       [ProdukController::class, 'create'], ['auth']);
$router->post('/produk/store',       [ProdukController::class, 'store'],  ['auth']);
$router->get('/produk/edit/{id}',    [ProdukController::class, 'edit'],   ['auth']);
$router->post('/produk/update/{id}', [ProdukController::class, 'update'], ['auth']);
$router->get('/produk/delete/{id}',  [ProdukController::class, 'delete'], ['auth']);
```

### Langkah 3: Buat Model (`App/Models/ProdukModel.php`)

```php
<?php
namespace App\Models;

use Core\Model;

class ProdukModel extends Model
{
    protected $table = 'produk';

    public function getAll()
    {
        return $this->db->fetchAll("SELECT * FROM {$this->table} ORDER BY id DESC");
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
```

### Langkah 4: Buat Controller (`App/Controllers/ProdukController.php`)

```php
<?php
namespace App\Controllers;

use Core\Controller;
use App\Models\ProdukModel;

class ProdukController extends Controller
{
    private $model;

    public function __construct()
    {
        parent::__construct();
        $this->model = new ProdukModel();
    }

    // [READ] Tampilkan daftar produk
    public function index()
    {
        $produkList = $this->model->getAll();
        $this->view('produk/index', [
            'title' => 'Daftar Produk',
            'produkList' => $produkList
        ]);
    }

    // [CREATE] Tampilkan form tambah
    public function create()
    {
        $this->view('produk/form', [
            'title' => 'Tambah Produk',
            'action' => '/produk/store',
            'data' => null
        ]);
    }

    // [CREATE] Proses simpan data baru
    public function store()
    {
        if (is_post()) {
            $data = [
                'nama' => $_POST['nama'] ?? '',
                'harga' => $_POST['harga'] ?? 0,
                'deskripsi' => $_POST['deskripsi'] ?? ''
            ];
            $this->model->create($data);
            $this->redirect('/produk?m=created');
        }
    }

    // [UPDATE] Tampilkan form edit
    public function edit($id)
    {
        $produk = $this->model->findById($id);
        $this->view('produk/form', [
            'title' => 'Edit Produk',
            'action' => '/produk/update/' . $id,
            'data' => $produk
        ]);
    }

    // [UPDATE] Proses simpan perubahan
    public function update($id)
    {
        if (is_post()) {
            $data = [
                'nama' => $_POST['nama'] ?? '',
                'harga' => $_POST['harga'] ?? 0,
                'deskripsi' => $_POST['deskripsi'] ?? ''
            ];
            $this->model->update($id, $data);
            $this->redirect('/produk?m=updated');
        }
    }

    // [DELETE] Hapus data
    public function delete($id)
    {
        $this->model->delete($id);
        $this->redirect('/produk?m=deleted');
    }
}
```

### Langkah 5: Buat Views (`App/Views/produk/`)

**Tabel Data (`index.php`):**

```php
<?php ob_start(); ?>

<a href="/produk/create" class="btn btn-primary" style="margin-bottom: 1rem;">
    <i class="fas fa-plus"></i> Tambah Produk
</a>

<div class="card">
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Harga</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($produkList as $item): ?>
            <tr>
                <td><?= e($item['id']) ?></td>
                <td><?= e($item['nama']) ?></td>
                <td>Rp <?= number_format($item['harga'], 0, ',', '.') ?></td>
                <td>
                    <a href="/produk/edit/<?= $item['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                    <a href="/produk/delete/<?= $item['id'] ?>" class="btn btn-danger btn-sm"
                       onclick="return confirm('Yakin hapus?')">Hapus</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/app.php';
?>
```

**Formulir Tambah/Edit (`form.php`):**

```php
<?php ob_start(); ?>

<div class="card">
    <div class="card-header"><?= e($title) ?></div>
    <div class="card-body">
        <form action="<?= base_url($action) ?>" method="POST">
            <div class="form-group">
                <label>Nama Produk</label>
                <input type="text" name="nama" class="form-control"
                       value="<?= e($data['nama'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label>Harga</label>
                <input type="number" name="harga" class="form-control"
                       value="<?= e($data['harga'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="deskripsi" class="form-control" rows="3"><?= e($data['deskripsi'] ?? '') ?></textarea>
            </div>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Simpan
            </button>
            <a href="/produk" class="btn" style="background:#eee;">Batal</a>
        </form>
    </div>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/app.php';
?>
```

---

## 💡 Referensi Cepat

### Fungsi Helper Global

| Fungsi | Kegunaan | Contoh |
|--------|----------|--------|
| `base_url($path)` | URL absolut | `base_url('/dashboard')` |
| `asset($path)` | URL file aset | `asset('css/app.css')` |
| `e($value)` | Escape HTML (anti XSS) | `e($user['nama'])` |
| `session($key)` | Ambil nilai session | `session('ses_user')` |
| `flash_set($key, $msg)` | Set pesan flash | `flash_set('success', 'Berhasil!')` |
| `flash_get($key)` | Ambil & hapus pesan flash | `flash_get('success')` |
| `is_post()` | Cek apakah method POST | `if (is_post()) { ... }` |

### Format Rute

```php
// GET tanpa middleware
$router->get('/about', [AboutController::class, 'index']);

// POST dengan middleware auth
$router->post('/store', [ItemController::class, 'store'], ['auth']);

// Parameter dinamis
$router->get('/user/{id}', [UserController::class, 'show']);

// Closure / anonymous function
$router->get('/ping', function() {
    echo 'pong';
});
```

### Pola Model

```php
// Ambil semua data
$this->db->fetchAll("SELECT * FROM users");

// Ambil satu baris
$this->db->fetch("SELECT * FROM users WHERE id = :id", ['id' => 1]);

// Insert / Update / Delete
$this->db->query("INSERT INTO users (name) VALUES (:name)", ['name' => 'Yogi']);
```

### Pola Controller

```php
// Render view DENGAN layout (navbar + footer)
$this->render('halaman/index', ['title' => 'Judul']);

// Render view TANPA layout (raw)
$this->view('halaman/index', ['title' => 'Judul']);

// Redirect
$this->redirect('/dashboard');
```

---

## 📝 Catatan Penting

1. **Jangan pernah _hardcode_ kredensial database** — selalu gunakan `.env`.
2. **Selalu gunakan parameterized queries** (`:param`) untuk mencegah SQL Injection.
3. **Gunakan `e()` atau `htmlspecialchars()`** setiap menampilkan data user di HTML.
4. **Parameter rute menggunakan format `{nama}`**, bukan regex mentah.
5. **Folder `core/`** adalah inti framework — hindari mengubahnya kecuali Anda tahu apa yang dilakukan.

---

## 📄 Lisensi

Laramu Framework dibuat oleh **Yogi Nugraha** dan bebas digunakan untuk proyek apapun.
