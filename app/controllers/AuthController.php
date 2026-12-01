<?php
/**
 * Fresh Laundry POS - Auth Controller
 */

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../core/Auth.php';

class AuthController extends Controller
{
    public function index(): void
    {
        $this->login();
    }

    public function login(): void
    {
        // Jika sudah login, langsung ke dashboard
        if (Auth::check()) {
            redirect('dashboard');
        }

        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';

            if ($username === '' || $password === '') {
                $error = 'Username dan password wajib diisi.';
            } else {
                /** @var Kasir $kasirModel */
                $kasirModel = $this->model('Kasir');
                $kasir = $kasirModel->login($username, $password);

                if ($kasir) {
                    Auth::login($kasir);
                    Auth::setFlash('success', 'Selamat datang kembali, ' . e($kasir['username']) . '!');
                    redirect('dashboard');
                } else {
                    $error = 'Username atau password salah.';
                }
            }
        }

        $this->view('auth/login', [
            'pageTitle' => 'Login Kasir',
            'error'     => $error
        ]);
    }

    public function logout(): void
    {
        Auth::logout();
        redirect('auth/login');
    }
}
