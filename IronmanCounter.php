<?php
class IronmanCounter {
    private static $totale = 0;

    public static function aggiungi() {
        self::$totale++;
    }

    public static function totale() {  
        return self::$totale;
    }
}
