<?php

session_start();
if (!isset($_SESSION['user_id'])) header("Location: login.php");

require_once 'conn.php';
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Reservas</title>
    <link rel="stylesheet" href="https://bootswatch.com/4/yeti/bootstrap.min.css">
    <style>
        .main-container { max-width: 900px; margin: 40px auto; }
        table { margin-top: 20px; }
        .action-buttons { display: flex; gap: 8px; flex-direction: column; align-items: center; }
        /* botões embaixo: colocamos coluna fixa e os botões em coluna dentro dela */
        @media (min-width: 576px) {
            .action-buttons { flex-direction: column; }
        }
    </style>
</head>
<body>
    <div class="container main-container">
        <nav class="p-3 mb-2 bg-info text-white mb-3">
            <a class="navbar-brand" href="index.php">Sistema de Reservas</a>
            <a class="btn btn-secondary" href="logout.php">Logout</a>
        </nav>

        <!-- Mensagem de sessão -->
        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert alert-<?= $_SESSION['message_type']; ?> alert-dismissible fade show">
                <?= $_SESSION['message']; ?>
                <button type="button" class="close" data-dismiss="alert">&times;</button>
            </div>
        <?php unset($_SESSION['message'], $_SESSION['message_type']); endif; ?>

        <!-- Formulário de nova reserva -->
        <div class="card card-body mb-4">
            <h5 class="text-center">Nova Reserva</h5>
            <form method="POST" action="salvar_reservas.php">
                <input type="text" name="local" class="form-control mb-2" placeholder="local da reserva" required>
                <textarea name="descricao" class="form-control mb-2" placeholder="descrição do local"></textarea>
                <input type="date" name="data_reserva" class="form-control mb-2" required>
                <input type="time" name="hora_reserva" class="form-control mb-2" required>
                <button class="btn btn-primary btn-block">Salvar</button>
            </form>
        </div>

        <!-- Tabela de reservas -->
        <table class="table table-bordered text-center">
            <thead class="p-3 mb-2 bg-info text-white mb-3">
                <tr>
                    <th>ID</th>
                    <th>Local</th>
                    <th>Descrição</th>
                    <th>Data</th>
                    <th>Hora</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $stmt = $conn->prepare("SELECT * FROM reservas WHERE usuario_id = ?");
                $stmt->bind_param("i", $_SESSION['user_id']);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result && $result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        // escape simples para segurança
                        $id = (int)$row['id'];
                        $local = htmlspecialchars($row['local_da_reserva']);
                        $descricao = htmlspecialchars($row['descricao_do_local']);
                        $data = htmlspecialchars($row['data_reserva']);
                        $hora = htmlspecialchars($row['hora_reserva']);

                        echo "
                        <tr>
                            <td>{$id}</td>
                            <td>{$local}</td>
                            <td>{$descricao}</td>
                            <td>{$data}</td>
                            <td>{$hora}</td>
                            <td>
                                <div class='action-buttons'>
                                    <a href='edit.php?id={$id}' class='btn btn-secondary btn-sm'>Editar</a>
                                    <a href='delete.php?id={$id}' class='btn btn-dark btn-sm' >Excluir</a>
                                </div>
                            </td>
                        </tr>";
                    }
                } else {
                    echo "<tr><td colspan='6'> Nenhuma reserva encontrada. </td></tr>";
                }
                $stmt->close();
                $conn->close();
                ?>
            </tbody>
        </table>
    </div>

    <!-- Scripts Bootstrap -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.6/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.2.1/js/bootstrap.min.js"></script>
</body>
</html>
