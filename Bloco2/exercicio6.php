<?php
$numero = "";
$resultado = "";
$erros = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $numero = filter_var($_POST['numero'] ?? '', FILTER_VALIDATE_INT);

    if ($numero === false) {
        $erros[] = "Digite um número inteiro válido.";
    }

    if (count($erros) == 0) {

        if ($numero % 2 == 0) {
            $resultado = "O número $numero é PAR.";
        } else {
            $resultado = "O número $numero é ÍMPAR.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Par ou Ímpar</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="container">

    <h2>Par ou Ímpar</h2>

    <?php
    if(count($erros)>0){
        echo "<div class='erro'><ul>";
        foreach($erros as $erro){
            echo "<li>$erro</li>";
        }
        echo "</ul></div>";
    }

    if(!empty($resultado)){
        echo "<div class='resultado'>$resultado</div>";
    }
    ?>

    <form method="post">

        <input type="number"
               name="numero"
               placeholder="Digite um número inteiro">

        <input type="submit"
               value="Verificar">

    </form>

    <a href="../index.php" class="voltar">Voltar ao Menu</a>

</div>

</body>
</html>