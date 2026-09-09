<?php
require_once __DIR__ . '/../Models/User.php';
require_once __DIR__ . '/../Models/Score.php';

class AuthController extends Controller {
    public function register() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $pass = $_POST['password'] ?? '';
            if ($name && $email && $pass) {
                if (User::findByEmail($email)) {
                    $error = 'Email déjà utilisé.';
                    $this->render('auth/register', ['error'=>$error]);
                    return;
                }
                User::create($name, $email, $pass);
                $this->redirect('auth/login');
            }
        }
        $this->render('auth/register');
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $pass = $_POST['password'] ?? '';
            $user = User::findByEmail($email);
            if ($user && password_verify($pass, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $this->redirect('game/index');
            } else {
                $error = 'Identifiants invalides.';
                $this->render('auth/login', ['error'=>$error]);
                return;
            }
        }
        $this->render('auth/login');
    }

    public function logout() {
        session_destroy();
        $this->redirect('game/index');
    }
}
