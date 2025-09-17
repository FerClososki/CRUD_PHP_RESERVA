<?php
session_start();
if (!isset($_SESSION['user_id'])) header("Location: login.php");

require_once 'conn.php';

// Verifica se o ID da reserva foi passado
$id = $_GET['id'] ?? null;
if (!$id) {
    $_SESSION['message'] = "Reserva não encontrada!";
    $_SESSION['message_type'] = "warning";
    header("Location: index.php");
    exit();
}

// Busca a reserva no banco
$stmt = $conn->prepare("SELECT * FROM reservas WHERE id = ? AND usuario_id = ?");
$stmt->bind_param("ii", $id, $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    $_SESSION['message'] = "Reserva não encontrada!";
    $_SESSION['message_type'] = "warning";
    header("Location: index.php");
    exit();
}

$reserva = $result->fetch_assoc();
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Editar Reserva</title>
    <link rel="stylesheet" href="https://bootswatch.com/4/yeti/bootstrap.min.css">
    <style>
        .main-container {
            max-width: 600px;
            margin: 50px auto;
        }
    </style>
</head>

<body>
    <div class="container main-container">
        <div class="card card-body">
            <h4 class="text-center mb-4">Editar Reserva</h4>
            <form action="atualizar_reserva.php" method="POST">
                <input type="hidden" name="id" value="<?= $reserva['id']; ?>">

                <div class="form-group">
                    <label>Local da reserva</label>
                    <input type="text" name="local" class="form-control" value="<?= $reserva['local_da_reserva']; ?>" required>
                </div>

                <div class="form-group">
                    <label>Descrição do local</label>
                    <textarea name="descricao" class="form-control"><?= $reserva['descricao_do_local']; ?></textarea>
                </div>

                <div class="form-group">
                    <label>Data da reserva</label>
                    <input type="date" name="data_reserva" class="form-control" value="<?= $reserva['data_reserva']; ?>" required>
                </div>

                <div class="form-group">
                    <label>Hora da reserva</label>
                    <input type="time" name="hora_reserva" class="form-control" value="<?= $reserva['hora_reserva']; ?>" required>
                </div>

                <button class="btn btn-primary btn-block">Atualizar</button>
                <a href="index.php" class="btn btn-secondary btn-block">Cancelar</a>
            </form>
        </div>
    </div>

    <!-- Scripts Bootstrap -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.6/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.2.1/js/bootstrap.min.js"></script>
</body>

</html>