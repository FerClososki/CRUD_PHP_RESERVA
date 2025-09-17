<?php
session_start();
if (!isset($_SESSION['user_id'])) header("Location: login.php");

require_once 'conn.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? null;
    $titulo = $_POST['titulo'] ?? null;
    $descricao = $_POST['descricao'] ?? null;
    $data = $_POST['data_reserva'] ?? null;
    $hora = $_POST['hora_reserva'] ?? null;

    if (!$id || !$titulo || !$data || !$hora) {
        $_SESSION['message'] = "Todos os campos são obrigatórios!";
        $_SESSION['message_type'] = "warning";
        header("Location: index.php");
        exit();
    }

    // Verificar conflito de horário
    $stmt = $conn->prepare("SELECT id FROM reservas WHERE usuario_id = ? AND data_reserva = ? AND hora_reserva = ? AND id != ?");
    $stmt->bind_param("issi", $_SESSION['user_id'], $data, $hora, $id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $_SESSION['message'] = "Já existe uma reserva neste horário!";
        $_SESSION['message_type'] = "danger";
        header("Location: edit.php?id=$id");
        exit();
    }
    $stmt->close();

    // Atualizar reserva
    $stmt = $conn->prepare("UPDATE reservas SET titulo = ?, descricao = ?, data_reserva = ?, hora_reserva = ? WHERE id = ? AND usuario_id = ?");
    $stmt->bind_param("ssssii", $titulo, $descricao, $data, $hora, $id, $_SESSION['user_id']);
    if ($stmt->execute()) {
        $_SESSION['message'] = "Reserva atualizada com sucesso!";
        $_SESSION['message_type'] = "success";
    } else {
        $_SESSION['message'] = "Erro ao atualizar: " . $stmt->error;
        $_SESSION['message_type'] = "primary";
    }
    $stmt->close();
    $conn->close();
    header("Location: index.php");
    exit();
}
