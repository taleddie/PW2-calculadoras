<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="imc.css">
    <title>Calculadora de IMC</title>
</head>
<body>

    <h2>Calculadora de IMC</h2>
    <form method="POST" action="imc.php">
        <label for="peso">Peso (kg)</label>
        <input name="peso" id="peso" type="text">

        <label for="altura">Altura (m)</label>
        <input name="altura" id="altura" type="text">

        <button type="submit">Calcular</button>
    </form>
    
</body>

<?php

    if($_POST){
        $peso = $_POST['peso'];
        $altura = $_POST['altura'];

        $imc = $peso / ($altura*$altura);

        echo "<p>IMC: " . number_format ($imc, 2, ",") . "</p>";
        if ($imc < 18.5){
            echo "<p>Abaixo do peso ideal</p>";
        } else if ($imc > 25){
            echo "<p>Acima do peso ideal</p>";
        } else {
            echo "<p>Peso ideal</p>";
        }
    } else {
        echo "<p>Algo deu errado! :(</p>";
    }

    /*$peso = 67;
    $altura = 1.67;

    $imc = $peso / ($altura * $altura);

    echo "<h1>IMC</h1>";
    echo "<p>Peso: $peso kg</p>";
    echo "<p>Altura: $altura m</p>";
    echo "<p>IMC: " . number_format ($imc, 2, ",") . "</p>";*/
?>

</html>
