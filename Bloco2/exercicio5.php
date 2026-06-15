<?php
$ano = "";
$idade = null;
$mensagem = "";
$erros = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $ano = filter_var($_POST['ano'] ?? '', FILTER_VALIDATE_INT);

    $anoAtual = date("Y");

    if ($ano === false || $ano < 1900 || $ano > $anoAtual) {
        $erros[] = "Informe um ano de nascimento válido.";
    }

    if (count($erros) == 0) {

        $idade = $anoAtual - $ano;

        if ($idade >= 18 && $idade < 70) {
            $mensagem = "Voto Obrigatório";
        } elseif (($idade >= 16 && $idade < 18) || $idade >= 70) {
            $mensagem = "Voto Facultativo";
        } else {
            $mensagem = "Não pode votar";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Verificador de Idade</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="container">

    <h2>Verificador de Idade para Votação</h2>

    <?php
    if(count($erros)>0){
        echo "<div class='erro'><ul>";
        foreach($erros as $erro){
            echo "<li>$erro</li>";
        }
        echo "</ul></div>";
    }

    if($idade !== null){
        echo "<div class='resultado'>";
        echo "Idade: <strong>$idade anos</strong><br>";
        echo "$mensagem";
        echo "</div>";
    }
    ?>

    <form method="post">

        <input type="number"
               name="ano"
               placeholder="Ano de nascimento">

        <input type="submit"
               value="Verificar">

    </form>

    <a href="../index.php" class="voltar">Voltar ao Menu</a>

</div>

</body>
</html>