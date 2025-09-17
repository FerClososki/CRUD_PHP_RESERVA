<?php
session_start();
if (!isset($_SESSION['user_id'])) header("Location: login.php");

require_once 'conn.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? null;
    $local = $_POST['local'] ?? null;
    $descricao = $_POST['descricao'] ?? null;
    $data_reserva = $_POST['data_reserva'] ?? null;
    $hora_reserva = $_POST['hora_reserva'] ?? null;

    if ($id && $local && $data_reserva && $hora_reserva) {
        // Faz o UPDATE no banco
        $stmt = $conn->prepare("
            UPDATE reservas 
            SET local_da_reserva = ?, descricao_do_local = ?, data_reserva = ?, hora_reserva = ? 
            WHERE id = ? AND usuario_id = ?
        ");
        $stmt->bind_param("ssssii", $local, $descricao, $data_reserva, $hora_reserva, $id, $_SESSION['user_id']);

        if ($stmt->execute()) {
            $_SESSION['message'] = "Reserva atualizada com sucesso!";
            $_SESSION['message_type'] = "p-3 mb-2 bg-light text-success";
        } else {
            $_SESSION['message'] = "Erro ao atualizar: " . $stmt->error;
            $_SESSION['message_type'] = "danger";
        }
        $stmt->close();
    } else {
        $_SESSION['message'] = "Preencha todos os campos obrigatórios!";
        $_SESSION['message_type'] = "warning";
    }
}

$conn->close();
header("Location: index.php");
exit();
