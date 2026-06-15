<?php
$dia = "";
$resultado = "";
$erros = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $dia = filter_var($_POST['dia'] ?? '', FILTER_VALIDATE_INT);

    if ($dia === false || $dia < 1 || $dia > 7) {
        $erros[] = "Escolha um número entre 1 e 7.";
    } else {

        switch ($dia) {
            case 1:
                $resultado = "1 - Domingo";
                break;
            case 2:
                $resultado = "2 - Segunda-feira";
                break;
            case 3:
                $resultado = "3 - Terça-feira";
                break;
            case 4:
                $resultado = "4 - Quarta-feira";
                break;
            case 5:
                $resultado = "5 - Quinta-feira";
                break;
            case 6:
                $resultado = "6 - Sexta-feira";
                break;
            case 7:
                $resultado = "7 - Sábado";
                break;
            default:
                $resultado = "Número inválido.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Dia da Semana</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="container">

    <h2>Dia da Semana</h2>

    <?php
    if(count($erros) > 0){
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

        <select name="dia">
            <option value="">Selecione</option>
            <option value="1">1</option>
            <option value="2">2</option>
            <option value="3">3</option>
            <option value="4">4</option>
            <option value="5">5</option>
            <option value="6">6</option>
            <option value="7">7</option>
        </select>

        <input type="submit" value="Mostrar Dia">

    </form>

    <a href="../index.php" class="voltar">Voltar ao Menu</a>

</div>

</body>
</html>