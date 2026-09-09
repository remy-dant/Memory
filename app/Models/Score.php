<?php
class Score extends Model {
    public static function add($userId, $pairs, $moves, $score) {
        $pdo = self::getPDO();
        $stmt = $pdo->prepare('INSERT INTO scores (user_id, pairs, moves, score, created_at) VALUES (?, ?, ?, ?, ?)');
        return $stmt->execute([$userId, $pairs, $moves, $score, date('Y-m-d H:i:s')]);
    }
    public static function top10() {
        $pdo = self::getPDO();
        $stmt = $pdo->query('SELECT s.*, u.name FROM scores s LEFT JOIN users u ON u.id = s.user_id ORDER BY score ASC, created_at ASC LIMIT 10');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public static function byUser($userId) {
        $pdo = self::getPDO();
        $stmt = $pdo->prepare('SELECT * FROM scores WHERE user_id = ? ORDER BY score ASC');
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
