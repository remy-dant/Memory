<?php
class Card {
    public $id;
    public $pairId;
    public $face; // string (emoji or image path)

    public function __construct($id, $pairId, $face) {
        $this->id = $id;
        $this->pairId = $pairId;
        $this->face = $face;
    }
}
