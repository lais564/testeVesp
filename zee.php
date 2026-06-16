<?php
// tipe booooooolean
$mostrarMensagem = false;
if ($mostrarMensagem) {
    echo "verdadeira!";
} else {
    echo "falsa!";
}

//tipe int
$aa = 1234;
// int negativo
$bb = -16;
// int octal
$cc = 0123; // equivalente a 83 em decimal
// int hexadecimal
$dd = 0x1A; // equivalente a 26 em decimal
echo "<br>";
echo "a= " . $aa. "<br>";
echo "b= " . $bb.   "<br>";
echo "c= " . $cc. "<br>";
echo "d= " . $dd. "<br>";
// tipe float

$ee = 1.234;
$ff = 2.5e3; // equivalente a 2500
$pi = 3.14;
echo "e= " . $ee. "<br>";
echo "f= " . $ff. "<br>";
echo "pi= " . $pi. "<br>";

// tipe string
$ex = "Programação web <br>";
$exx = "3° Ti vesp -Z*firo";
echo $ex, $exx;

// tipe array
echo "<br>";
echo'nomes com j';
$nomesJ = array("João", "Jaria", "José");
echo "<br>";
echo $nomesJ[0]. "<br>";

$nomesA = array("Ana" => "Pimeia", "Alice" => "Segunda", "Amanda" => "Teceia");
echo $nomesA["Alice"]. "<br>";

// tipe null    
$variavelNula = null;
echo "A variável é nula: " . var_dump($variavelNula);   

//tipe misto
$variavelMista = "Texto";       
echo "A variável mista é: " . $variavelMista;

?>