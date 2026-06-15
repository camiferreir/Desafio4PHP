<?php
$notas = [];
$media = null;
$erros = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (isset($_POST['notas'])) {

        foreach ($_POST['notas'] as $nota) {

            $nota = str_replace(',', '.', trim($nota));
            $nota = filter_var($nota, FILTER_VALIDATE_FLOAT);

            if ($nota === false || $nota < 0 || $nota > 10) {
                $erros[] = "Todas as notas devem estar entre 0 e 10.";
                break;
            }

            $notas[] = $nota;
        }

        if (count($erros) == 0) {
            $media = array_sum($notas) / count($notas);
        }

    } else {
        $erros[] = "Informe as 5 notas.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Média de Vários Valores</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="container">

    <h2>Média de 5 Notas</h2>

    <?php
    if(count($erros) > 0){
        echo "<div class='erro'><ul>";

        foreach($erros as $erro){
            echo "<li>$erro</li>";
        }

        echo "</ul></div>";
    }

    if($media !== null){
        echo "<div class='resultado'>";
        echo "A média das notas é: <strong>";
        echo number_format($media, 2, ',', '.');
        echo "</strong>";
        echo "</div>";
    }
    ?>

    <form method="post">

        <?php for($i=0; $i<5; $i++): ?>
            <input type="text"
                   name="notas[]"
                   placeholder="Nota <?= $i + 1 ?>">
        <?php endfor; ?>

        <input type="submit"
               value="Calcular Média">

    </form>

    <a href="../index.php" class="voltar">Voltar ao Menu</a>

</div>

</body>
</html>