<?php
require 'config/db.php';
$msg = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_SPECIAL_CHARS);
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);

    try {
        $stmt = $pdo->prepare("INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)");
        $stmt->execute([$nome, $email, $senha]);
        header("Location: login.php");
        exit;
    } catch (PDOException $e) {
        $msg = "Erro: Email já cadastrado.";
    }
}
?>
<!-- HTML simplificado para cadastro -->
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <h3>Cadastro</h3>
            <?php if($msg): ?><div class="alert alert-danger"><?= $msg ?></div><?php endif; ?>
            <form method="POST">
                <div class="mb-3"><label>Nome</label><input type="text" name="nome" class="form-control" required></div>
                <div class="mb-3"><label>Email</label><input type="email" name="email" class="form-control" required></div>
                <div class="mb-3"><label>Senha</label><input type="password" name="senha" class="form-control" required></div>
                <button type="submit" class="btn btn-success">Cadastrar</button>
                <a href="login.php" class="btn btn-link">Voltar ao Login</a>
            </form>
        </div>
    </div>
</body>
</html>