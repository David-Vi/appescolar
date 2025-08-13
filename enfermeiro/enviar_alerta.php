<?php
include("../conexao.php");

if (isset($_GET['id'])) {
    $paciente_id = intval($_GET['id']);

    // Busca o nome do paciente
    $query = "SELECT nome FROM pacientes WHERE id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $paciente_id);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $paciente = mysqli_fetch_assoc($res);

    if ($paciente) {
        $mensagem = "Alerta enviado para o paciente: " . $paciente['nome'];

        // Inserir alerta
        $sql = "INSERT INTO alertas (paciente_id, mensagem) VALUES (?, ?)";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "is", $paciente_id, $mensagem);
        mysqli_stmt_execute($stmt);

        $_SESSION['msg'] = "Alerta enviado com sucesso.";
    } else {
        $_SESSION['msg'] = "Paciente não encontrado.";
    }
}

header("Location: pacientes.php");
exit();
