<?php
$numero = $_POST["numero"];
if($numero < 5 || $numero > 50){
    header("Location: tivi.html");
    exit();
} 
echo "<h2>O número é: " . $numero . "</h2>";
for($i = 1; $i <= $numero; $i++){
   $resultado = $numero * $i;
   echo "$numero * $i = $resultado <br>";
}
?>