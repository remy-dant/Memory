<?php
require_once __DIR__ . '/../Models/Score.php';

class LeaderboardController extends Controller {
    public function index() {
        $top = Score::top10();
        $this->render('leaderboard/index', ['top'=>$top]);
    }
}
