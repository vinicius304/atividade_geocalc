<?php

$resultado = "";

if(isset($_POST["calcular"])){

    $comprimento = $_POST["comprimento"];
    $largura = $_POST["largura"];
    $altura = $_POST["altura"];

    if($comprimento > 0 && $largura > 0 && $altura > 0){

        $volume = $comprimento * $largura * $altura;

        $resultado = "O volume do paralelepípedo é <strong>" .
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
    <title>Volume do Paralelepípedo</title>

    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container-calculo">

    <a href="inicio.php" class="voltar">
        ⬅ Voltar ao Menu
    </a>

    <h1>📦 Volume do Paralelepípedo</h1>

    <div class="info">

        <h3>Descrição</h3>

        <p>
            O volume do paralelepípedo é calculado multiplicando
            o comprimento, a largura e a altura.
        </p>

        <h3>Fórmula</h3>

        <p>
            V = c × l × h
        </p>

    </div>

    <form method="POST">

        <label>Comprimento:</label>

        <input
            type="number"
            name="comprimento"
            step="0.01"
            min="0.01"
            required
        >

        <label>Largura:</label>

        <input
            type="number"
            name="largura"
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
