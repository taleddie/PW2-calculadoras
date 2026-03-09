<?php

$peso = 67;
$altura = 1.67;

$imc = $peso / ($altura * $altura);

echo "<h1>IMC</h1>";
echo "<p>Peso: $peso kg</p>";
echo "<p>Altura: $altura m</p>";
echo "<p>IMC: " . number_format ($imc, 2, ",") . "</p>";

if ($imc < 18.5){
    echo "<p>Abaixo do peso ideal</p>";
} else if ($imc > 25){
    echo "<p>Acima do peso ideal</p>";
} else {
    echo "<p>Peso ideal</p>";
}