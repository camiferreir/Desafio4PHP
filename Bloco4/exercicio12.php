<?php
$inicio = "";
$fim = "";
$pares = [];
$erros = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $inicio = filter_var($_POST['inicio'] ?? '', FILTER_VALIDATE_INT);
    $fim = filter_var($_POST['fim'] ?? '', FILTER_VALIDATE_INT);

    if ($inicio === false) {
        $erros[] = "Número inicial inválido.";
    }

    if ($fim === false) {
        $erros[] = "Número final inválido.";
    }

    if (count($erros) == 0) {

        if ($inicio > $fim) {
            $temp = $inicio;
            $inicio = $fim;
            $fim = $temp;
        }

        for ($i = $inicio; $i <= $fim; $i++) {

            if ($i % 2 == 0) {
                $pares[] = $i;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Sequência de Pares</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="container">

    <h2>Sequência de Números Pares</h2>

    <?php
    if(count($erros) > 0){
        echo "<div class='erro'><ul>";

        foreach($erros as $erro){
            echo "<li>$erro</li>";
        }

        echo "</ul></div>";
    }

    if(count($pares) > 0){
        echo "<div class='resultado'>";

        echo "Pares entre <strong>$inicio</strong> e ";
        echo "<strong>$fim</strong>: ";

        echo implode(", ", $pares);

        echo "</div>";

    } elseif ($_SERVER["REQUEST_METHOD"] == "POST" && count($erros) == 0) {

        echo "<div class='resultado'>";
        echo "Não há números pares nesse intervalo.";
        echo "</div>";
    }
    ?>

    <form method="post">

        <input type="number"
               name="inicio"
               placeholder="Número inicial">

        <input type="number"
               name="fim"
               placeholder="Número final">

        <input type="submit"
               value="Mostrar Pares">

    </form>

    <a href="../index.php" class="voltar">Voltar ao Menu</a>

</div>

</body>
</html>