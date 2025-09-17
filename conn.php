<?php
$servername = "localhost";
$username = "root";
$password = "root";  // ajuste conforme sua senha
$dbname = "sistema.reservas";  // nome do banco que você criou

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Conexão falhou: " . $conn->connect_error);
}
