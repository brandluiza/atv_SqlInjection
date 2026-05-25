<?php include "config.php"; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Buscar Usuário Seguro</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<h1>Busca de Usuário por ID - Seguro</h1>
<p><a href="index.php">Voltar</a></p>

<form method="GET">
    <input type="text" name="id" placeholder="Digite o ID do usuário">
    <button type="submit">Buscar</button>
</form>

<?php
if (isset($_GET["id"])) {
    $id = $_GET["id"];

    // SEGURO: Usando Prepared Statement para evitar SQL Injection
    $sql = "SELECT id, nome, email, perfil FROM usuarios WHERE id = ?";

    echo "<h3>SQL preparado (Template):</h3><pre class='codigo'>" . htmlspecialchars($sql) . "</pre>";
    echo "<h3>Parâmetro vinculado:</h3><pre class='codigo'>id = " . htmlspecialchars($id) . " (vinculado com segurança como inteiro)</pre>";

    if ($stmt = $conn->prepare($sql)) {
        // Conversão explícita para int
        $id_param = (int)$id;
        $stmt->bind_param("i", $id_param);
        $stmt->execute();
        $resultado = $stmt->get_result();

        if ($resultado && $resultado->num_rows > 0) {
            echo "<table><tr><th>ID</th><th>Nome</th><th>Email</th><th>Perfil</th></tr>";
            while ($linha = $resultado->fetch_assoc()) {
                echo "<tr><td>{$linha['id']}</td><td>" . htmlspecialchars($linha['nome']) . "</td><td>" . htmlspecialchars($linha['email']) . "</td><td>" . htmlspecialchars($linha['perfil']) . "</td></tr>";
            }
            echo "</table>";
        } else {
            echo "<div class='resultado erro'>Nenhum usuário encontrado.</div>";
        }
        $stmt->close();
    } else {
        echo "<div class='resultado erro'>Erro ao preparar a consulta SQL.</div>";
    }
}
?>

<h2>Testes didáticos</h2>
<p>Tente as mesmas payloads abaixo nesta tela segura. Nenhuma delas resultará em SQL Injection:</p>
<pre class="codigo">1
1 OR 1=1
1 ORDER BY 1
1 ORDER BY 2
1 ORDER BY 3
1 UNION SELECT 1, database(), user(), 'teste'</pre>
</div>
</body>
</html>
