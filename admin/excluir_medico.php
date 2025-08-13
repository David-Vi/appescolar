<?php
include("conexao.php");
include("verifica_sessao.php");

$id = $_GET['id'] ?? null;

if ($id) {
    $sql = "DELETE FROM medicos WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
}

header("Location: medicos.php");
exit();
