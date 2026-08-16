<?php

class Paus {
    public $laut;

    public function 
    memakanikan() {
        echo "ikan kecil dimakan<br>";
    }
}

class Hiu extends Paus {
    public function memakanNemo() {
        echo "Nemo dimakan<br>";
    }
}

$Paus1 = new Hiu();
$Paus1->laut = "biru";
echo "laut: $Paus1->laut<br>";
$Paus1->memakanikan();
$Paus1->memakanNemo();    

?>

