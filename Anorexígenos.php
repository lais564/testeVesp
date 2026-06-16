<?php
class viciades{
    public $nome;
    public $iidd;
    // metodo
    public function apresentar(){
        echo "O nome do viciado é: " . $this->nome . "<br>";
        echo "A idade do viciado é: " . $this->iidd . "<br>";
    }
    
}

$viciado1 = new viciades();
$viciado1->nome = "João";
$viciado1->iidd = 25;
$viciado1->apresentar();
?>