<?php

namespace Core;

/**
 * Laramu Framework - Base Controller
 * 
 * Kelas induk untuk semua Controller di folder App/Controllers.
 * Menyediakan:
 * - render() : Tampilkan view DENGAN layout utama
 * - view()   : Tampilkan view TANPA layout (raw)
 * - redirect(): Helper redirect URL
 */
class Controller
{
    protected $db;

    public function __construct()
    {
        $this->db = \Core\Database::getInstance();
    }

    /**
     * Render view dengan layout utama (App/Views/layouts/app.php).
     * Data yang dikirim akan diekstrak menjadi variabel lokal di view.
     *
     * @param string $view  Path view relatif dari App/Views/ (tanpa .php)
     * @param array  $data  Data yang akan dikirim ke view
     */
    protected function render($view, $data = [])
    {
        extract($data);
        $viewFile = __DIR__ . '/../App/Views/' . $view . '.php';

        if (file_exists($viewFile)) {
            ob_start();
            require $viewFile;
            $content = ob_get_clean();

            // Require the layout which will output $content
            require __DIR__ . '/../App/Views/layouts/app.php';
        } else {
            die("View does not exist: " . $viewFile);
        }
    }

    /**
     * Render view mentah tanpa layout.
     * Cocok untuk halaman login, register, atau halaman tanpa navbar/footer.
     *
     * @param string $view  Path view relatif dari App/Views/ (tanpa .php)
     * @param array  $data  Data yang akan dikirim ke view
     */
    protected function view($view, $data = [])
    {
        extract($data);
        $viewFile = __DIR__ . '/../App/Views/' . $view . '.php';

        if (file_exists($viewFile)) {
            require $viewFile;
        } else {
            die("View does not exist: " . $viewFile);
        }
    }

    /**
     * Redirect ke URL tertentu.
     *
     * @param string $url URL tujuan redirect
     */
    protected function redirect($url)
    {
        header("Location: " . $url);
        exit;
    }
}
