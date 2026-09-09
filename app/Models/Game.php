<?php
require_once __DIR__ . '/Card.php';

class Game extends Model {
    // faces: simple emoji list to use as card faces
    private static $faces = ['🐉','🗡️','🛡️','🧙','👑','🦴','⚔️','🔮','🧝','👺','🤖','👻'];

    public static function generateCards($pairsCount) {
        $pairsCount = max(3, min(12, (int)$pairsCount));
        $faces = array_slice(self::$faces, 0, $pairsCount);
        $cards = [];
        $id = 1;
        foreach ($faces as $i => $face) {
            // create 2 cards per face
            $cards[] = new Card($id++, $i, $face);
            $cards[] = new Card($id++, $i, $face);
        }
        // shuffle
        shuffle($cards);
        // return as simple arrays for JSON
        $out = [];
        foreach ($cards as $c) $out[] = ['id'=>$c->id, 'pairId'=>$c->pairId, 'face'=>$c->face];
        return $out;
    }
}
