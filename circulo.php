<?php

$resultado = "";

if(isset($_POST["calcular"])){

    $raio = $_POST["raio"];

    if($raio > 0){

        $area = pi() * pow($raio, 2);

        $resultado = "A área do círculo é <strong>" .
        number_format($area, 2, ",", ".") .
        " cm²</strong>";

    }else{

        $resultado = "Digite um valor maior que zero.";

    }
}

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Área do Círculo</title>

    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container-calculo">

    <a href="index.php" class="voltar">
        ⬅ Voltar ao Menu
    </a>

    <h1>⚪ Área do Círculo</h1>

    <div class="info">

        <h3>Descrição</h3>

        <p>
            A área do círculo é calculada multiplicando
            o valor de π pelo quadrado do raio.
        </p>

        <h3>Fórmula</h3>

        <p>
            A = π × r²
        </p>

    </div>

    <form method="POST">

        <label>Digite o Raio:</label>

        <input
            type="number"
            name="raio"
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
