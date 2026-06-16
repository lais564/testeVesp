<?php
echo "Testondo increment";
$a;
$b = 10;
echo "<br>";
echo "O valor de a é: " . $a . "<br>";
echo "O valor de b é: " . $b . "<br>";
echo "O valor de a = b++: " . "<br>"; // pós-incremento
$a = $b++;
echo "O valor de a é: " . $a . "<br>";
echo "O valor de b é: " . $b . "<br>";
echo "O valor de a = ++b: " . "<br>"; // pré-incremento
$a = ++$b;
echo "O valor de a é: " . $a . "<br>";
echo "O valor de b é: " . $b . "<br>";
?>