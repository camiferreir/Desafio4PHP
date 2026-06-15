<?php
$numero = "";
$soma = null;
$erros = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $numero = filter_var($_POST['numero'] ?? '', FILTER_VALIDATE_INT);

    if ($numero === false || $numero <= 0) {
        $erros[] = "Digite um número inteiro positivo.";
    } else {

        $soma = 0;

        for ($i = 1; $i <= $numero; $i++) {
            $soma += $i;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Somatório</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="container">

    <h2>Somatório de 1 até N</h2>

    <?php
    if(count($erros) > 0){
        echo "<div class='erro'><ul>";

        foreach($erros as $erro){
            echo "<li>$erro</li>";
        }

        echo "</ul></div>";
    }

    if($soma !== null){
        echo "<div class='resultado'>";
        echo "A soma dos números de 1 até ";
        echo "<strong>$numero</strong> é ";
        echo "<strong>$soma</strong>";
        echo "</div>";
    }
    ?>

    <form method="post">

        <input type="number"
               name="numero"
               placeholder="Digite um número">

        <input type="submit"
               value="Calcular">

    </form>

    <a href="../index.php" class="voltar">Voltar ao Menu</a>

</div>

</body>
</html>