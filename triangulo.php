<?php

$resultado = "";

if(isset($_POST["calcular"])){

    $base = $_POST["base"];
    $altura = $_POST["altura"];

    if($base > 0 && $altura > 0){

        $area = ($base * $altura) / 2;

        $resultado = "A área do triângulo é <strong>" .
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
    <title>Área do Triângulo</title>

    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container-calculo">

    <a href="index.php" class="voltar">
        ⬅ Voltar ao Menu
    </a>

    <h1>🔺 Área do Triângulo</h1>

    <div class="info">

        <h3>Descrição</h3>

        <p>
            A área do triângulo é calculada multiplicando
            a base pela altura e dividindo o resultado por 2.
        </p>

        <h3>Fórmula</h3>

        <p>
            A = (b × h) / 2
        </p>

    </div>

    <form method="POST">

        <label>Digite a Base:</label>

        <input
            type="number"
            name="base"
            step="0.01"
            min="0.01"
            required
        >

        <label>Digite a Altura:</label>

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
