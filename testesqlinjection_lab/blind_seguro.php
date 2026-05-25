<?php include "config.php"; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Blind SQL Injection Seguro</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<h1>Blind SQL Injection - Seguro</h1>
<p><a href="index.php">Voltar</a></p>

<p>A tela não mostra dados nem erro detalhado. Ela só informa se encontrou ou não encontrou o usuário, mas agora a consulta é parametrizada com Prepared Statements.</p>

<form method="GET">
    <input type="text" name="id" placeholder="ID do usuário">
    <button type="submit">Verificar existência</button>
</form>

<?php
if (isset($_GET["id"])) {
    $id = $_GET["id"];

    // SEGURO: Usando Prepared Statement para desassociar os dados da lógica SQL
    $sql = "SELECT id FROM usuarios WHERE id = ?";

    echo "<h3>SQL preparado (Template):</h3><pre class='codigo'>" . htmlspecialchars($sql) . "</pre>";
    echo "<h3>Parâmetro vinculado:</h3><pre class='codigo'>id = " . htmlspecialchars($id) . " (vinculado com segurança como string/texto)</pre>";

    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("s", $id);
        $stmt->execute();
        $resultado = $stmt->get_result();

        if ($resultado && $resultado->num_rows > 0) {
            echo "<div class='resultado sucesso'>Usuário encontrado.</div>";
        } else {
            echo "<div class='resultado erro'>Usuário não encontrado.</div>";
        }
        $stmt->close();
    } else {
        echo "<div class='resultado erro'>Erro ao preparar a consulta SQL.</div>";
    }
}
?>

<h2>Testes didáticos</h2>
<p>Tente as mesmas payloads abaixo nesta tela segura. O banco não processará comandos injetados:</p>
<pre class="codigo">1' AND '1'='1' #
1' AND '1'='2' #
1' OR '1'='1' #</pre>
</div>
</body>
</html>
