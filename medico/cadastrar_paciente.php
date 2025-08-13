<?php
include("../conexao.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = mysqli_real_escape_string($conn, $_POST['nome'] ?? '');
    $idade = intval($_POST['idade'] ?? 0);
    $estado = mysqli_real_escape_string($conn, $_POST['estado'] ?? '');

    if (!empty($nome) && $idade > 0 && !empty($estado)) {
        $sql = "INSERT INTO pacientes (nome, idade, estado) VALUES ('$nome', $idade, '$estado')";
        if (mysqli_query($conn, $sql)) {
            header("Location: pacientes.php");
            exit();
        } else {
            $erro = "Erro ao cadastrar: " . mysqli_error($conn);
        }
    } else {
        $erro = "Preencha todos os campos corretamente!";
    }
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <title>Cadastrar Paciente</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
  <div class="container">
    <h3 class="mb-4">Cadastrar Novo Paciente</h3>

    <?php if (isset($erro)): ?>
      <div class="alert alert-danger"><?= $erro ?></div>
    <?php endif; ?>

    <form method="post">
      <div class="mb-3">
        <label class="form-label">Nome</label>
        <input type="text" name="nome" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Idade</label>
        <input type="number" name="idade" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Estado de Saúde</label>
        <select name="estado" class="form-select" required>
          <option value="">Selecione...</option>
          <option value="Estável">Estável</option>
          <option value="Grave">Grave</option>
          <option value="Crítico">Crítico</option>
          <option value="Recuperado">Recuperado</option>
        </select>
      </div>
      <button class="btn btn-success" type="submit">Salvar</button>
      <a href="pacientes.php" class="btn btn-secondary">Cancelar</a>
    </form>
  </div>
</body>
</html>
