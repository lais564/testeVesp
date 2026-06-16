<?php

echo "WHILE"."<br>";   
$a = 1;
while($a <= 10){
    echo "O número é: " . $a ++. "<br>";
    
}
echo "<br>"."DO WHILE"."<br>";
$b = 0;
do{
    echo "O número é: " . $b ++. "<br>";
}while($b <= 10);

echo "<br>"."FOR"."<br>";
for($c = -31; $c <= 10; $c++){
    echo "O número é: " . $c . "<br>";
}
echo "<br>"."FOREACH"."<br>";
$numeros = array(1, 2, 3, 4, 5);
foreach($numeros as $numero){
    echo "O número é: " . $numero . "<br>";
}
?>