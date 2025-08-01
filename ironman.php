<?php
require_once("IronmanCounter.php");

class Ironman extends Armatura {
    public function __construct($nome) {
        parent::__construct($nome);
        IronmanCounter::aggiungi();
    }

    public function getInfo() {
        return "Sono Ironman modello: " . $this->nome;
    }
}
