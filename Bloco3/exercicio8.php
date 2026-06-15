<?php
$n1 = $n2 = "";
$operacao = "";
$resultado = null;
$expressao = "";
$erros = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $n1 = str_replace(',', '.', trim($_POST['n1'] ?? ''));
    $n2 = str_replace(',', '.', trim($_POST['n2'] ?? ''));
    $operacao = $_POST['operacao'] ?? '';

    $n1 = filter_var($n1, FILTER_VALIDATE_FLOAT);
    $n2 = filter_var($n2, FILTER_VALIDATE_FLOAT);

    if ($n1 === false) {
        $erros[] = "Primeiro número inválido.";
    }

    if ($n2 === false) {
        $erros[] = "Segundo número inválido.";
    }

    if (count($erros) == 0) {

        switch ($operacao) {

            case "somar":
                $resultado = $n1 + $n2;
                $expressao = "$n1 + $n2";
                break;

            case "subtrair":
                $resultado = $n1 - $n2;
                $expressao = "$n1 - $n2";
                break;

            case "multiplicar":
                $resultado = $n1 * $n2;
                $expressao = "$n1 × $n2";
                break;

            case "dividir":

                if ($n2 == 0) {
                    $erros[] = "Não é possível dividir por zero.";
                } else {
                    $resultado = $n1 / $n2;
                    $expressao = "$n1 ÷ $n2";
                }

                break;

            default:
                $erros[] = "Selecione uma operação.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Calculadora Simples</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="container">

    <h2>Calculadora Simples</h2>

    <?php
    if(count($erros)>0){
        echo "<div class='erro'><ul>";

        foreach($erros as $erro){
            echo "<li>$erro</li>";
        }

        echo "</ul></div>";
    }

    if($resultado !== null){
        echo "<div class='resultado'>";
        echo "$expressao = <strong>" .
             number_format($resultado,2,',','.') .
             "</strong>";
        echo "</div>";
    }
    ?>

    <form method="post">

        <input type="text"
               name="n1"
               placeholder="Primeiro número">

        <input type="text"
               name="n2"
               placeholder="Segundo número">

        <select name="operacao">

            <option value="">Selecione</option>

            <option value="somar">Somar</option>

            <option value="subtrair">Subtrair</option>

            <option value="multiplicar">Multiplicar</option>

            <option value="dividir">Dividir</option>

        </select>

        <input type="submit" value="Calcular">

    </form>

    <a href="../index.php" class="voltar">Voltar ao Menu</a>

</div>

</body>
</html>