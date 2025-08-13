<?php
include '../conexao.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    $sql = "UPDATE alertas SET atendido = 1 WHERE id = $id";
    if (mysqli_query($conn, $sql)) {
        session_start();
        $_SESSION['msg'] = "Alerta marcado como atendido.";
    }
}

header("Location: alertas.php");
exit;
