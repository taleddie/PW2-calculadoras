<?php

$n1 = 9;
$n2 = 6;
$n3 = 3;
$n4 = 10;

$media = ($n1 + $n2 + $n3 + $n4)/4;

echo "<h1>Boletim</h1>";
echo "<p>1ª nota: $n1</p>";
echo "<p>2ª nota: $n2</p>";
echo "<p>3ª nota: $n3</p>";
echo "<p>4ª nota: $n4</p>";

echo "<p>Nota final: $media</p>";

if ($media >= 7){
    echo "<p>Aprovado!</p>";
} else if ($media < 5){
    echo "<p>Reprovado!</p>";
} else {
    echo "<p>Recuperação!</p>";
}

