<?php
$base = "";
$altura = "";

$area = null;
$perimetro = null;

$erros = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Validação da base
    if (isset($_POST['base']) && !empty(trim($_POST['base']))) {

        $base = str_replace(',', '.', trim($_POST['base']));
        $base = filter_var($base, FILTER_VALIDATE_FLOAT);

        if ($base === false || $base <= 0) {
            $erros[] = "Informe uma base válida.";
        }

    } else {
        $erros[] = "O campo Base é obrigatório.";
    }

    // Validação da altura
    if (isset($_POST['altura']) && !empty(trim($_POST['altura']))) {

        $altura = str_replace(',', '.', trim($_POST['altura']));
        $altura = filter_var($altura, FILTER_VALIDATE_FLOAT);

        if ($altura === false || $altura <= 0) {
            $erros[] = "Informe uma altura válida.";
        }

    } else {
        $erros[] = "O campo Altura é obrigatório.";
    }

    // Cálculos
    if (count($erros) == 0) {

        $area = $base * $altura;

        $perimetro = 2 * ($base + $altura);
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Área e Perímetro</title>

    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="container">

    <h2>Área e Perímetro do Retângulo</h2>

    <p>
        Informe a base e a altura do retângulo para calcular sua área e perímetro.
    </p>

    <?php
    if (count($erros) > 0) {

        echo "<div class='erro'><ul>";

        foreach ($erros as $erro) {
            echo "<li>$erro</li>";
        }

        echo "</ul></div>";
    }

    if ($area !== null) {

        echo "<div class='resultado'>";

        echo "Área: <strong>" .
             number_format($area, 2, ',', '.') .
             " m²</strong><br><br>";

        echo "Perímetro: <strong>" .
             number_format($perimetro, 2, ',', '.') .
             " m</strong>";

        echo "</div>";
    }
    ?>

    <form method="post">

        <div>
            <label for="base">Base (m)</label>

            <input
                type="text"
                id="base"
                name="base"
                placeholder="Ex: 5"
                value="<?= htmlspecialchars($_POST['base'] ?? '') ?>"
            >
        </div>

        <div>
            <label for="altura">Altura (m)</label>

            <input
                type="text"
                id="altura"
                name="altura"
                placeholder="Ex: 3"
                value="<?= htmlspecialchars($_POST['altura'] ?? '') ?>"
            >
        </div>

        <input
            type="submit"
            value="Calcular"
        >

    </form>

    <a href="../index.php" class="voltar">
        ← Voltar ao Menu
    </a>

</div>

</body>
</html>