<?php

include("../conexao.php");

$sql = "SELECT a.id, a.mensagem, a.data_envio, a.atendido, p.nome AS paciente
        FROM alertas a
        JOIN pacientes p ON a.paciente_id = p.id
        ORDER BY a.data_envio DESC";

$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <title>Alertas - Sistema Hospitalar</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
  <div class="container">
    <h3 class="mb-4"><i class="fas fa-bell me-2"></i>Alertas Enviados</h3>
    
    <?php if (isset($_SESSION['msg'])): ?>
      <div class="alert alert-success"><?= $_SESSION['msg']; unset($_SESSION['msg']); ?></div>
    <?php endif; ?>
<a href="dashboard_medico.php" class="btn btn-danger mt-3">Voltar</a>
    <table class="table table-bordered table-hover">
      <thead class="table-light">
        <tr>
          <th>ID</th>
          <th>Paciente</th>
          <th>Mensagem</th>
          <th>Data de Envio</th>
          <th>Ação</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($alerta = mysqli_fetch_assoc($result)) : ?>
        <tr>
          <td><?= $alerta['id'] ?></td>
          <td><?= htmlspecialchars($alerta['paciente']) ?></td>
          <td><?= htmlspecialchars($alerta['mensagem']) ?></td>
          <td><?= date('d/m/Y H:i', strtotime($alerta['data_envio'])) ?></td>
          <td>
            <?php if (!$alerta['atendido']) : ?>
              <a href="atender_alerta.php?id=<?= $alerta['id'] ?>" class="btn btn-sm btn-success">Marcar como Atendido</a>
            <?php else : ?>
              <span class="badge bg-secondary">Atendido</span>
            <?php endif; ?>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
    
  </div>
</body>
</html>
