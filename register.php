<?php

session_start();
require_once 'conn.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? null;
    $password = $_POST['password'] ?? null;
    $confirmPassword = $_POST['confirmPassword'] ?? null;

    if ($email && $password && $confirmPassword) {
        if ($password !== $confirmPassword) {
            $_SESSION['message'] = "As senhas não coincidem!";
            $_SESSION['message_type'] = "danger";
            header("Location: register.php");
            exit();
        }

        $hashedPassword = password_hash($password, PASSWORD_ARGON2I);

        $stmt = $conn->prepare("INSERT INTO users (email, password) VALUES (?, ?)");
        $stmt->bind_param("ss", $email, $hashedPassword);

        if ($stmt->execute()) {
            $_SESSION['user_id'] = $novo_id;
            header("Location: login.php");
            exit;
        } else {
            $_SESSION['message'] = "Erro ao cadastrar: " . $stmt->error;
            $_SESSION['message_type'] = "danger";
        }
        $stmt->close();
    } else {
        $_SESSION['message'] = "Todos os campos são obrigatórios!";
        $_SESSION['message_type'] = "warning";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Cadastro</title>
    <link rel="stylesheet" href="https://bootswatch.com/4/yeti/bootstrap.min.css">
</head>

<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-4 mt-5">
                <?php if (isset($_SESSION['message'])): ?>
                    <div class="alert alert-<?= $_SESSION['message_type']; ?> alert-dismissible fade show">
                        <?= $_SESSION['message']; ?>
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                    </div>
                <?php unset($_SESSION['message'], $_SESSION['message_type']);
                endif; ?>
                <div class="card card-body">
                    <h3 class="text-center">Cadastro</h3>
                    <form method="POST">
                        <input type="email" name="email" class="form-control mb-2" placeholder="Email" required>
                        <input type="password" name="password" class="form-control mb-2" placeholder="Senha" required>
                        <input type="password" name="confirmPassword" class="form-control mb-2" placeholder="Confirme a senha" required>
                        <button class="btn btn-success btn-block">Cadastrar</button>
                    </form>
                    <div class="text-center mt-2">
                        <a href="login.php">Já possui conta? Faça login</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>