<?php
session_start();
include("conexao.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $numero = trim($_POST['numero'] ?? '');
    $senha  = trim($_POST['senha'] ?? '');

    if (empty($numero) || empty($senha)) {
        $_SESSION['erro'] = "Preencha todos os campos.";
        header("Location: index.php");
        exit();
    }

    $sql = "SELECT * FROM usuarios WHERE numero = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $numero);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($result && mysqli_num_rows($result) === 1) {
        $usuario = mysqli_fetch_assoc($result);

        if (password_verify($senha, $usuario['senha'])) {
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['usuario_nome'] = $usuario['nome'];
            $_SESSION['usuario_tipo'] = $usuario['tipo'];

            switch ($usuario['tipo']) {
                case 'admin':
                    header("Location: admin/dashboard.php");
                    break;
                case 'medico':
                    header("Location: medico/dashboard_medico.php");
                    break;
                default:
                    header("Location: enfermeiro/dashboard_enfermeiro.php");
            }
            exit();
        }
    }

    $_SESSION['erro'] = "Número ou senha incorretos.";
    header("Location: index.php");
    exit();
} else {
    header("Location: index.php");
    exit();
}
