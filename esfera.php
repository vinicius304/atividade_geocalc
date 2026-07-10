<?php

$resultado = "";

if(isset($_POST["calcular"])){

    $raio = $_POST["raio"];

    if($raio > 0){

        $volume = (4/3) * pi() * pow($raio, 3);

        $resultado = "O volume da esfera é <strong>" .
        number_format($volume, 2, ",", ".") .
        " cm³</strong>";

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
    <title>Volume da Esfera</title>

    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container-calculo">

    <a href="inicio.php" class="voltar">
        ⬅ Voltar ao Menu
    </a>

    <h1>🌐 Volume da Esfera</h1>

    <div class="info">

        <h3>Descrição</h3>

        <p>
            O volume da esfera é calculado multiplicando
            quatro terços de π pelo cubo do raio.
        </p>

        <h3>Fórmula</h3>

        <p>
            V = (4/3) × π × r³
        </p>

    </div>

    <form method="POST">

        <label>Raio da Esfera:</label>

        <input
            type="number"
            name="raio"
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
