<?php
$n1 = $n2 = "";
$media = null;
$situacao = "";
$erros = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $n1 = str_replace(',', '.', trim($_POST['n1'] ?? ''));
    $n2 = str_replace(',', '.', trim($_POST['n2'] ?? ''));

    $n1 = filter_var($n1, FILTER_VALIDATE_FLOAT);
    $n2 = filter_var($n2, FILTER_VALIDATE_FLOAT);

    if ($n1 === false || $n1 < 0 || $n1 > 10) {
        $erros[] = "A Nota 1 deve estar entre 0 e 10.";
    }

    if ($n2 === false || $n2 < 0 || $n2 > 10) {
        $erros[] = "A Nota 2 deve estar entre 0 e 10.";
    }

    if (count($erros) == 0) {
        $media = ($n1 + $n2) / 2;

        if ($media >= 7) {
            $situacao = "Aprovado";
        } elseif ($media >= 4) {
            $situacao = "Em Recuperação";
        } else {
            $situacao = "Reprovado";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Situação do Aluno</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="container">

    <h2>Situação do Aluno</h2>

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
        echo "Média: <strong>".number_format($media,2,',','.')."</strong><br>";
        echo "Situação: <strong>$situacao</strong>";
        echo "</div>";
    }
    ?>

    <form method="post">

        <input type="text" name="n1" placeholder="Nota 1 (0 a 10)">

        <input type="text" name="n2" placeholder="Nota 2 (0 a 10)">

        <input type="submit" value="Calcular">

    </form>

    <a href="../index.php" class="voltar">Voltar ao Menu</a>

</div>

</body>
</html>