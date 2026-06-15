<?php
$mes = "";
$resultado = "";
$erros = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $mes = filter_var($_POST['mes'] ?? '', FILTER_VALIDATE_INT);

    if ($mes === false || $mes < 1 || $mes > 12) {
        $erros[] = "Escolha um mês válido.";
    } else {

        switch ($mes) {

            case 1:
                $resultado = "1 - Janeiro";
                break;

            case 2:
                $resultado = "2 - Fevereiro";
                break;

            case 3:
                $resultado = "3 - Março";
                break;

            case 4:
                $resultado = "4 - Abril";
                break;

            case 5:
                $resultado = "5 - Maio";
                break;

            case 6:
                $resultado = "6 - Junho";
                break;

            case 7:
                $resultado = "7 - Julho";
                break;

            case 8:
                $resultado = "8 - Agosto";
                break;

            case 9:
                $resultado = "9 - Setembro";
                break;

            case 10:
                $resultado = "10 - Outubro";
                break;

            case 11:
                $resultado = "11 - Novembro";
                break;

            case 12:
                $resultado = "12 - Dezembro";
                break;

            default:
                $resultado = "Mês inválido.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Mês por Extenso</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="container">

    <h2>Mês por Extenso</h2>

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

        <select name="mes">

            <option value="">Selecione o mês</option>

            <option value="1">1 - Janeiro</option>
            <option value="2">2 - Fevereiro</option>
            <option value="3">3 - Março</option>
            <option value="4">4 - Abril</option>
            <option value="5">5 - Maio</option>
            <option value="6">6 - Junho</option>
            <option value="7">7 - Julho</option>
            <option value="8">8 - Agosto</option>
            <option value="9">9 - Setembro</option>
            <option value="10">10 - Outubro</option>
            <option value="11">11 - Novembro</option>
            <option value="12">12 - Dezembro</option>

        </select>

        <input type="submit" value="Mostrar Mês">

    </form>

    <a href="../index.php" class="voltar">Voltar ao Menu</a>

</div>

</body>
</html>