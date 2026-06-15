<?php
$numeros = [];
$maior = null;
$erros = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (isset($_POST['numeros'])) {

        foreach ($_POST['numeros'] as $numero) {

            $numero = str_replace(',', '.', trim($numero));
            $numero = filter_var($numero, FILTER_VALIDATE_FLOAT);

            if ($numero === false) {
                $erros[] = "Todos os campos devem conter números válidos.";
                break;
            }

            $numeros[] = $numero;
        }

        if (count($erros) == 0) {

            $maior = $numeros[0];

            foreach ($numeros as $numero) {

                if ($numero > $maior) {
                    $maior = $numero;
                }
            }
        }

    } else {
        $erros[] = "Informe os 5 números.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Maior Valor</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="container">

    <h2>Encontrar o Maior Valor</h2>

    <?php
    if(count($erros) > 0){

        echo "<div class='erro'><ul>";

        foreach($erros as $erro){
            echo "<li>$erro</li>";
        }

        echo "</ul></div>";
    }

    if($maior !== null){

        echo "<div class='resultado'>";
        echo "O maior número digitado foi: ";
        echo "<strong>$maior</strong>";
        echo "</div>";
    }
    ?>

    <form method="post">

        <?php for($i=0; $i<5; $i++): ?>
            <input type="text"
                   name="numeros[]"
                   placeholder="Número <?= $i + 1 ?>">
        <?php endfor; ?>

        <input type="submit"
               value="Encontrar Maior">

    </form>

    <a href="../index.php" class="voltar">Voltar ao Menu</a>

</div>

</body>
</html>