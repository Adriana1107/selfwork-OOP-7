<?php

abstract class Armatura {
    protected $nome;

    public function __construct($nome) {
        $this->nome = $nome;
    }

    abstract public function getInfo();
}
