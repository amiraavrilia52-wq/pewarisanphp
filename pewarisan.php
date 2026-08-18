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

$Hiu1 = new Hiu();
$Hiu1->laut = "biru";
echo "laut: $Paus1->laut<br>";
$Hiu1->memakanikan();
$Hiu1->memakanNemo();    

?>

