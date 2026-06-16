<?php
$nummm = 5;
echo "Entre com um número: $nummm <br>";
for($i = 1; $i <= $nummm; $i++){
   for($eso = $nummm - $i; $eso >= 1; $eso--){
    echo "-";
   }
   for($j = 1; $j <= $i; $j++){
    echo $i;
   }echo "<br>";
}

?>