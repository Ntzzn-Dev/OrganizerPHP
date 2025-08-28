<?php
$host = "localhost";
$user = "SEU_USUARIO";
$pass = "SUA_SENHA";
$db   = "NOME_DO_BANCO";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}
session_start();
?>