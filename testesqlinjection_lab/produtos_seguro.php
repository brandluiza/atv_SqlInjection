<?php include "config.php"; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Produtos Seguro</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<h1>Pesquisa de Produtos - Seguro</h1>
<p><a href="index.php">Voltar</a></p>

<form method="GET">
    <input type="text" name="busca" placeholder="Digite o nome do produto">
    <button type="submit">Pesquisar</button>
</form>

<?php
if (isset($_GET["busca"])) {
    $busca = trim($_GET["busca"]);

    // SEGURO: Usando Prepared Statement com placeholder no LIKE
    $sql = "SELECT id, nome, categoria, preco FROM produtos WHERE nome LIKE ?";

    echo "<h3>SQL preparado (Template):</h3><pre class='codigo'>" . htmlspecialchars($sql) . "</pre>";
    echo "<h3>Parâmetro vinculado:</h3><pre class='codigo'>busca = " . htmlspecialchars($busca) . " (tipo: string, com curingas % vinculados no valor)</pre>";

    if ($stmt = $conn->prepare($sql)) {
        // Os curingas (%) devem ser concatenados no valor do parâmetro, não no template SQL
        $busca_param = "%" . $busca . "%";
        $stmt->bind_param("s", $busca_param);
        $stmt->execute();
        $resultado = $stmt->get_result();

        if ($resultado && $resultado->num_rows > 0) {
            echo "<table><tr><th>ID</th><th>Produto</th><th>Categoria</th><th>Preço</th></tr>";
            while ($linha = $resultado->fetch_assoc()) {
                echo "<tr><td>{$linha['id']}</td><td>" . htmlspecialchars($linha['nome']) . "</td><td>" . htmlspecialchars($linha['categoria']) . "</td><td>R$ {$linha['preco']}</td></tr>";
            }
            echo "</table>";
        } else {
            echo "<div class='resultado erro'>Nenhum produto encontrado.</div>";
        }
        $stmt->close();
    } else {
        echo "<div class='resultado erro'>Erro ao preparar a consulta SQL.</div>";
    }
}
?>

<h2>Testes didáticos</h2>
<p>Tente as mesmas payloads abaixo nesta tela segura. Nenhuma delas resultará em SQL Injection:</p>
<pre class="codigo">' OR '1'='1' #
%' OR '1'='1' #
%' UNION SELECT id, nome, email, perfil FROM usuarios #</pre>
</div>
</body>
</html>
