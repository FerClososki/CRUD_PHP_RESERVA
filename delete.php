<?php
session_start();
if (!isset($_SESSION['user_id'])) header("Location: login.php");

require_once 'conn.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $conn->prepare("DELETE FROM reservas WHERE id = ? AND usuario_id = ?");
    $stmt->bind_param("ii", $id, $_SESSION['user_id']);

    if ($stmt->execute()) {
        $_SESSION['message'] = "Reserva excluída com sucesso!";
        $_SESSION['message_type'] = "p-3 mb-2 bg-secondary text-danger";
    } else {
        $_SESSION['message'] = "Erro ao excluir a reserva: " . $stmt->error;
        $_SESSION['message_type'] = "primary";
    }
    $stmt->close();
}

$conn->close();
header("Location: index.php");
exit();
