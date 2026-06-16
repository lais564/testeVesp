<?php
define("QUANTIDADEDEALUNOS", 30, FALSE);
echo " A quantidade de alunos é: " . QUANTIDADEDEALUNOS;
echo "<br>";

echo "QTD DOS ALUNOS DA DISCIPLINA " . constant("QUANTIDADEDEALUNOS");
echo "<br>";

if (defined("QUANTIDADEDEALUNOS")) 
    echo "O valor da constante é: " . QUANTIDADEDEALUNOS;
echo "<br>";

//print_r(get_defined_constants());

?>