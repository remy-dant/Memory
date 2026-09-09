<?php
require_once __DIR__ . '/../Models/User.php';
require_once __DIR__ . '/../Models/Score.php';

class ProfileController extends Controller {
    public function index() {
        $userId = $_SESSION['user_id'] ?? null;
        if (!$userId) $this->redirect('auth/login');
        $user = User::findById($userId);
        $scores = Score::byUser($userId);
        $this->render('profile/index', ['user'=>$user, 'scores'=>$scores]);
    }
}
