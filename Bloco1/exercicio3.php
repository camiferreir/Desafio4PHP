<?php
$distancia = "";
$litros = "";

$consumo = null;

$erros = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Validar distância
    if (isset($_POST['distancia']) && !empty(trim($_POST['distancia']))) {

        $distancia = str_replace(',', '.', trim($_POST['distancia']));
        $distancia = filter_var($distancia, FILTER_VALIDATE_FLOAT);

        if ($distancia === false || $distancia <= 0) {
            $erros[] = "Informe uma distância válida.";
        }

    } else {
        $erros[] = "O campo Distância é obrigatório.";
    }

    // Validar litros
    if (isset($_POST['litros']) && !empty(trim($_POST['litros']))) {

        $litros = str_replace(',', '.', trim($_POST['litros']));
        $litros = filter_var($litros, FILTER_VALIDATE_FLOAT);

        if ($litros === false || $litros <= 0) {
            $erros[] = "Informe uma quantidade de combustível válida.";
        }

    } else {
        $erros[] = "O campo Combustível é obrigatório.";
    }

    // Calcular consumo
    if (count($erros) == 0) {

        $consumo = $distancia / $litros;
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consumo de Combustível</title>

    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="container">

    <h2>Consumo Médio de Combustível</h2>

    <p>
        Informe a distância percorrida e a quantidade de combustível utilizada.
    </p>

    <?php
    if (count($erros) > 0) {

        echo "<div class='erro'><ul>";

        foreach ($erros as $erro) {
            echo "<li>$erro</li>";
        }

        echo "</ul></div>";
    }

    if ($consumo !== null) {

        echo "<div class='resultado'>";

        echo "Distância percorrida: <strong>" .
             number_format($distancia, 2, ',', '.') .
             " km</strong><br><br>";

        echo "Combustível utilizado: <strong>" .
             number_format($litros, 2, ',', '.') .
             " litros</strong><br><br>";

        echo "Consumo médio: <strong>" .
             number_format($consumo, 2, ',', '.') .
             " km/L</strong>";

        echo "</div>";
    }
    ?>

    <form method="post">

        <div>
            <label for="distancia">Distância Percorrida (km)</label>

            <input
                type="text"
                id="distancia"
                name="distancia"
                placeholder="Ex: 350"
                value="<?= htmlspecialchars($_POST['distancia'] ?? '') ?>"
            >
        </div>

        <div>
            <label for="litros">Combustível Utilizado (L)</label>

            <input
                type="text"
                id="litros"
                name="litros"
                placeholder="Ex: 28"
                value="<?= htmlspecialchars($_POST['litros'] ?? '') ?>"
            >
        </div>

        <input
            type="submit"
            value="Calcular Consumo"
        >

    </form>

    <a href="../index.php" class="voltar">
        ← Voltar ao Menu
    </a>

</div>

</body>
</html>