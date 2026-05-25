<?php include "config.php"; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Admin Excluir Seguro</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<h1>Painel Admin - Exclusão Segura</h1>
<p><a href="index.php">Voltar</a></p>

<div class="alerta">
    Para evitar apagar de verdade em aula, esta tela simula o processo de exclusão de forma segura, mas não executa o DELETE no banco.
</div>

<form method="POST">
    <input type="text" name="id" placeholder="ID do produto para excluir">
    <button type="submit">Simular exclusão</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST["id"];

    // SEGURO: Validação se o ID é realmente um número inteiro e uso de Prepared Statement teórico
    if (filter_var($id, FILTER_VALIDATE_INT) !== false) {
        $id_param = (int)$id;
        $sql = "DELETE FROM produtos WHERE id = ?";

        echo "<h3>SQL que seria preparado:</h3><pre class='codigo'>" . htmlspecialchars($sql) . "</pre>";
        echo "<h3>Parâmetro ID vinculado com segurança:</h3><pre class='codigo'>id = " . htmlspecialchars($id_param) . " (tipo: inteiro)</pre>";
        echo "<div class='resultado sucesso'>Sucesso: Apenas o ID <strong>" . htmlspecialchars($id_param) . "</strong> seria afetado pela exclusão.</div>";
    } else {
        echo "<div class='resultado erro'>Erro de Validação: O ID fornecido não é um número inteiro válido. Operação abortada com segurança.</div>";
    }
}
?>

<h2>Testes didáticos</h2>
<p>Tente as mesmas payloads abaixo nesta tela segura. A exclusão será abortada ou tratará a entrada de forma segura:</p>
<pre class="codigo">1
1 OR 1=1</pre>
</div>
</body>
</html>
