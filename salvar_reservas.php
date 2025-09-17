<?php
session_start();
if (!isset($_SESSION['user_id'])) header("Location: login.php");

require_once 'conn.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $local = $_POST['local'] ?? null;
    $descricao = $_POST['descricao'] ?? null;
    $data_reserva = $_POST['data_reserva'] ?? null;
    $hora_reserva = $_POST['hora_reserva'] ?? null;

    if ($local && $data_reserva && $hora_reserva) {
        $stmt = $conn->prepare("INSERT INTO reservas (usuario_id, local_da_reserva, descricao_do_local, data_reserva, hora_reserva) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("issss", $_SESSION['user_id'], $local, $descricao, $data_reserva, $hora_reserva);

        if ($stmt->execute()) {
            $_SESSION['message'] = "Reserva criada com sucesso!";
            $_SESSION['message_type'] = "p-3 mb-2 bg-light text-warning";
        } else {
            $_SESSION['message'] = "Erro: " . $stmt->error;
            $_SESSION['message_type'] = "danger";
        }
        $stmt->close();
    } else {
        $_SESSION['message'] = "Preencha todos os campos!";
        $_SESSION['message_type'] = "warning";
    }
}

$conn->close();
header("Location: index.php");
exit();
