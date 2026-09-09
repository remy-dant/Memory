<?php
require_once __DIR__ . '/../Models/Game.php';
require_once __DIR__ . '/../Models/Score.php';
require_once __DIR__ . '/../Models/User.php';

class GameController extends Controller {
    public function index() {
        $this->render('game/index');
    }

    // returns JSON with generated cards
    public function data() {
        $pairs = $_GET['pairs'] ?? 6;
        header('Content-Type: application/json');
        echo json_encode(Game::generateCards($pairs));
    }

    // submit score via POST
    public function submit() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405); echo 'Method not allowed'; return;
        }
        $pairs = (int)($_POST['pairs'] ?? 0);
        $moves = (int)($_POST['moves'] ?? 0);
        $score = $pairs > 0 ? ($moves / $pairs) : null;
        $userId = $_SESSION['user_id'] ?? null;
        if ($userId && $score !== null) {
            Score::add($userId, $pairs, $moves, $score);
            echo json_encode(['ok'=>true,'score'=>$score]);
        } else {
            echo json_encode(['ok'=>false,'error'=>'No user or invalid data']);
        }
    }

    public function result() {
        $this->render('game/result', ['score'=>$_GET['score'] ?? null]);
    }
}
