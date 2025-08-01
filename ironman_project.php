<?php
require_once("Armatura.php");
require_once("Ironman.php");
require_once("IronmanCounter.php");

$modelli = ["Mark I", "Mark II", "Mark III"];
$esercito = [];

$quanti = rand(3, 6); // numero casuale

for ($i = 0; $i < $quanti; $i++) {
    $nome = $modelli[array_rand($modelli)];
    $esercito[] = new Ironman($nome);
}


foreach ($esercito as $i) {
    echo $i->getInfo() . "\n";
}

echo "Totale Ironman creati:" . IronmanCounter::totale();
