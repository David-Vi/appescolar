<?php
include("../conexao.php");

// Buscar lista de pacientes
$sql = "SELECT id, nome, idade, estado FROM pacientes ORDER BY nome";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <title>Pacientes - Sistema Hospitalar</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body class="p-4">
  <div class="container">
    <h3 class="mb-4"><i class="fas fa-procedures me-2"></i>Lista de Pacientes</h3>
    <a href="dashboard_enfermeiro.php" class="btn btn-danger mb-3">Voltar</a>
    <table class="table table-bordered table-hover">
      <thead class="table-light">
        <tr>
          <th>ID</th>
          <th>Nome</th>
          <th>Idade</th>
          <th>Estado</th>
          <th>Ações</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($paciente = mysqli_fetch_assoc($result)) : ?>
        <tr>
          <td><?= $paciente['id'] ?></td>
          <td><?= htmlspecialchars($paciente['nome']) ?></td>
          <td><?= $paciente['idade'] ?></td>
          <td><?= htmlspecialchars($paciente['estado']) ?></td>
          <td>
            <a href="enviar_alerta.php?id=<?= $paciente['id'] ?>" class="btn btn-sm btn-danger">
              <i class="fas fa-bell"></i> Enviar Alerta
            </a>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>

  </div>
</body>
</html>
