<?php

$resultado = "";

if(isset($_POST["calcular"])){

    $raio = $_POST["raio"];
    $altura = $_POST["altura"];

    if($raio > 0 && $altura > 0){

        $volume = (pi() * pow($raio, 2) * $altura) / 3;

        $resultado = "O volume do cone é <strong>" .
        number_format($volume, 2, ",", ".") .
        " cm³</strong>";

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
    <title>Volume do Cone</title>

    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container-calculo">

    <a href="inicio.php" class="voltar">
        ⬅ Voltar ao Menu
    </a>

    <h1>🔺 Volume do Cone</h1>

    <div class="info">

        <h3>Descrição</h3>

        <p>
            O volume do cone é calculado multiplicando π pelo quadrado do raio,
            depois pela altura e dividindo o resultado por 3.
        </p>

        <h3>Fórmula</h3>

        <p>
            V = (π × r² × h) / 3
        </p>

    </div>

    <form method="POST">

        <label>Raio da Base:</label>

        <input
            type="number"
            name="raio"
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
            Calcular Volume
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
