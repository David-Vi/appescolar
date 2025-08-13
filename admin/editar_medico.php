<?php
include("conexao.php");

$id = $_GET['id'] ?? null;

if (!$id) {
    header("Location: medicos.php");
    exit();
}

// Atualizar médico
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = trim($_POST['nome']);
    $especialidade = trim($_POST['especialidade']);
    $telefone = trim($_POST['telefone']);

    $sql = "UPDATE medicos SET nome=?, especialidade=?, telefone=? WHERE id=?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sssi", $nome, $especialidade, $telefone, $id);
    mysqli_stmt_execute($stmt);

    header("Location: medicos.php");
    exit();
}

// Buscar dados do médico
$sql = "SELECT * FROM medicos WHERE id=?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$medico = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <title>Editar Médico</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
  <div class="container">
    <h3>Editar Médico</h3>
    <form method="post">
      <div class="mb-3">
        <label class="form-label">Nome</label>
        <input type="text" name="nome" class="form-control" value="<?= htmlspecialchars($medico['nome']) ?>" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Especialidade</label>
        <input type="text" name="especialidade" class="form-control" value="<?= htmlspecialchars($medico['especialidade']) ?>" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Telefone</label>
        <input type="text" name="telefone" class="form-control" value="<?= htmlspecialchars($medico['telefone']) ?>" required>
      </div>
      <button type="submit" class="btn btn-primary">Salvar Alterações</button>
      <a href="medicos.php" class="btn btn-secondary">Cancelar</a>
    </form>
  </div>
</body>
</html>
