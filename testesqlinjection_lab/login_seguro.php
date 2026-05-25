<?php include "config.php"; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login Seguro</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>Login Seguro</h1>
    <p><a href="index.php">Voltar</a></p>

    <form method="POST">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="senha" placeholder="Senha" required>
        <button type="submit">Entrar</button>
    </form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $senha = $_POST["senha"];

    // SEGURO: Usando Prepared Statement para evitar SQL Injection
    $sql = "SELECT id, nome, email, perfil FROM usuarios WHERE email = ? AND senha = ?";

    echo "<h3>SQL preparado (Template):</h3><pre class='codigo'>" . htmlspecialchars($sql) . "</pre>";
    echo "<h3>Parâmetros vinculados:</h3><pre class='codigo'>email = " . htmlspecialchars($email) . "\nsenha = [protegida]</pre>";

    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("ss", $email, $senha);
        $stmt->execute();
        $resultado = $stmt->get_result();

        if ($resultado && $resultado->num_rows > 0) {
            $usuario = $resultado->fetch_assoc();
            echo "<div class='resultado sucesso'>Login realizado como: <strong>" . htmlspecialchars($usuario["nome"]) . "</strong> (" . htmlspecialchars($usuario["perfil"]) . ")</div>";
        } else {
            echo "<div class='resultado erro'>Login ou senha inválidos.</div>";
        }
        $stmt->close();
    } else {
        echo "<div class='resultado erro'>Erro ao preparar a consulta SQL.</div>";
    }
}
?>

    <h2>Teste didático</h2>
    <p>Tente a payload de SQL Injection abaixo no campo email. Ela não funcionará nesta tela:</p>
    <pre class="codigo">admin@teste.com' OR '1'='1' #</pre>
</div>
</body>
</html>
