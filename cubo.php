<?php

$resultado = "";

if(isset($_POST["calcular"])){

    $baseMaior = $_POST["baseMaior"];
    $baseMenor = $_POST["baseMenor"];
    $altura = $_POST["altura"];

    if($baseMaior > 0 && $baseMenor > 0 && $altura > 0){

        $area = (($baseMaior + $baseMenor) * $altura) / 2;

        $resultado = "A área do trapézio é <strong>" .
        number_format($area, 2, ",", ".") .
        " cm²</strong>";

    }else{

        $resultado = "Digite valores maiores que zero.";

    }
}

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Área do Trapézio</title>

    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container-calculo">

    <a href="inicio.php" class="voltar">
        ⬅ Voltar ao Menu
    </a>

    <h1>🔷 Área do Trapézio</h1>

    <div class="info">

        <h3>Descrição</h3>

        <p>
            A área do trapézio é calculada somando a base maior
            com a base menor, multiplicando pela altura e dividindo por 2.
        </p>

        <h3>Fórmula</h3>

        <p>
            A = ((B + b) × h) / 2
        </p>

    </div>

    <form method="POST">

        <label>Base Maior:</label>
        <input
            type="number"
            name="baseMaior"
            step="0.01"
            min="0.01"
            required
        >

        <label>Base Menor:</label>
        <input
            type="number"
            name="baseMenor"
            step="0.01"
            min="0.01"
            required
        >

        <label>Altura:</label>
        <input
            type="number"
            name="altura"
            step="0.01"
            min="0.01"
            required
        >

        <button type="submit" name="calcular">
            Calcular Área
        </button>

    </form>

    <?php if($resultado != ""){ ?>

        <div class="resultado">

            <h3>Resultado</h3>

            <p><?php echo $resultado; ?></p>

        </div>

    <?php } ?>

</div>

</body>
</html>
