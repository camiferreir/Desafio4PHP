<?php
$reais = "";
$cotacao = "";
$dolar = null;
$erros = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Validação do valor em reais
    if (isset($_POST['reais']) && !empty(trim($_POST['reais']))) {

        $reais = str_replace(',', '.', trim($_POST['reais']));
        $reais = filter_var($reais, FILTER_VALIDATE_FLOAT);

        if ($reais === false || $reais <= 0) {
            $erros[] = "Informe um valor em reais válido.";
        }

    } else {
        $erros[] = "O valor em reais é obrigatório.";
    }

    // Validação da cotação
    if (isset($_POST['cotacao']) && !empty(trim($_POST['cotacao']))) {

        $cotacao = str_replace(',', '.', trim($_POST['cotacao']));
        $cotacao = filter_var($cotacao, FILTER_VALIDATE_FLOAT);

        if ($cotacao === false || $cotacao <= 0) {
            $erros[] = "Informe uma cotação válida.";
        }

    } else {
        $erros[] = "A cotação do dólar é obrigatória.";
    }

    // Conversão
    if (count($erros) == 0) {
        $dolar = $reais / $cotacao;
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conversor de Moedas</title>

    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="container">

    <h2>Conversor de Moedas</h2>

    <p>
        Informe um valor em reais e a cotação do dólar para realizar a conversão.
    </p>

    <?php
    if (count($erros) > 0) {

        echo "<div class='erro'><ul>";

        foreach ($erros as $erro) {
            echo "<li>$erro</li>";
        }

        echo "</ul></div>";
    }

    if ($dolar !== null) {

        echo "<div class='resultado'>";

        echo "R$ <strong>" .
             number_format($reais, 2, ',', '.') .
             "</strong> equivalem a ";

        echo "US$ <strong>" .
             number_format($dolar, 2, ',', '.') .
             "</strong>.";

        echo "</div>";
    }
    ?>

    <form method="post">

        <div>
            <label for="reais">Valor em Reais (R$)</label>

            <input
                type="text"
                id="reais"
                name="reais"
                placeholder="Ex: 100,00"
                value="<?= htmlspecialchars($_POST['reais'] ?? '') ?>"
            >
        </div>

        <div>
            <label for="cotacao">Cotação do Dólar</label>

            <input
                type="text"
                id="cotacao"
                name="cotacao"
                placeholder="Ex: 5,20"
                value="<?= htmlspecialchars($_POST['cotacao'] ?? '') ?>"
            >
        </div>

        <input
            type="submit"
            value="Converter"
        >

    </form>

    <a href="../index.php" class="voltar">
        ← Voltar ao Menu
    </a>

</div>

</body>
</html>