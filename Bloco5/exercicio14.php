<?php
$itensSelecionados = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (isset($_POST['itens'])) {
        $itensSelecionados = $_POST['itens'];
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Lista de Compras</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="container">

    <h2>Lista de Compras</h2>

    <?php
    if(count($itensSelecionados) > 0){

        echo "<div class='resultado'>";
        echo "<strong>Itens selecionados:</strong><br><br><ul>";

        foreach($itensSelecionados as $item){
            echo "<li>$item</li>";
        }

        echo "</ul></div>";
    }
    ?>

    <form method="post">

        <label>
            <input type="checkbox"
                   name="itens[]"
                   value="Arroz">
            Arroz
        </label>

        <label>
            <input type="checkbox"
                   name="itens[]"
                   value="Feijão">
            Feijão
        </label>

        <label>
            <input type="checkbox"
                   name="itens[]"
                   value="Leite">
            Leite
        </label>

        <label>
            <input type="checkbox"
                   name="itens[]"
                   value="Ovos">
            Ovos
        </label>

        <input type="submit"
               value="Mostrar Itens">

    </form>

    <a href="../index.php" class="voltar">Voltar ao Menu</a>

</div>

</body>
</html>