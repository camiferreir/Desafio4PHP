<?php
$numero = "";
$fatorial = null;
$erros = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $numero = filter_var($_POST['numero'] ?? '', FILTER_VALIDATE_INT);

    if ($numero === false || $numero < 0) {
        $erros[] = "Digite um número inteiro maior ou igual a zero.";
    } else {

        $fatorial = 1;

        for ($i = $numero; $i >= 1; $i--) {
            $fatorial *= $i;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Fatorial</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="container">

    <h2>Fatorial de um Número</h2>

    <?php
    if(count($erros) > 0){
        echo "<div class='erro'><ul>";

        foreach($erros as $erro){
            echo "<li>$erro</li>";
        }

        echo "</ul></div>";
    }

    if($fatorial !== null){
        echo "<div class='resultado'>";
        echo "O fatorial de <strong>$numero</strong> é ";
        echo "<strong>$fatorial</strong>";
        echo "</div>";
    }
    ?>

    <form method="post">

        <input type="number"
               name="numero"
               placeholder="Digite um número inteiro">

        <input type="submit"
               value="Calcular">

    </form>

    <a href="../index.php" class="voltar">Voltar ao Menu</a>

</div>

</body>
</html>