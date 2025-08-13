<?php
include("../conexao.php");


$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = trim($_POST['nome']);
    $especialidade = trim($_POST['especialidade']);
    $telefone = trim($_POST['telefone']);

    if (!empty($nome) && !empty($especialidade) && !empty($telefone)) {
        $stmt = mysqli_prepare($conn, "INSERT INTO medicos (nome, especialidade, telefone) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sss", $nome, $especialidade, $telefone);
        if (mysqli_stmt_execute($stmt)) {
            $mensagem = "<div class='alert alert-success'>Médico cadastrado com sucesso!</div>";
        } else {
            $mensagem = "<div class='alert alert-danger'>Erro ao cadastrar médico.</div>";
        }
    } else {
        $mensagem = "<div class='alert alert-warning'>Preencha todos os campos.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <title>Cadastrar Médico</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4 bg-light">
  <div class="container">
    <h3 class="mb-4">Cadastrar Novo Médico</h3>
    
    <?php if (!empty($mensagem)) echo $mensagem; ?>

    <form method="post">
      <div class="mb-3">
        <label for="nome" class="form-label">Nome Completo</label>
        <input type="text" name="nome" class="form-control" required>
      </div>
      <div class="mb-3">
        <label for="especialidade" class="form-label">Especialidade</label>
        <input type="text" name="especialidade" class="form-control" required>
      </div>
      <div class="mb-3">
        <label for="telefone" class="form-label">Telefone</label>
        <input type="text" name="telefone" class="form-control" required>
      </div>
      <button type="submit" class="btn btn-primary">Cadastrar</button>
      <a href="medicos.php" class="btn btn-secondary">Voltar</a>
    </form>
  </div>
</body>
</html>
