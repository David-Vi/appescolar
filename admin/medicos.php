<?php
include("../conexao.php");

// Buscar médicos do banco
$sql = "SELECT id, nome, especialidade, telefone FROM medicos";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <title>Médicos</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="p-4 bg-light">
  <div class="container">
    <h3 class="mb-4"><i class="fas fa-user-md me-2"></i>Lista de Médicos</h3>

    <div class="mb-3 text-end">
      <a href="cadastrar_medico.php" class="btn btn-primary">
        <i class="fas fa-plus me-1"></i>Adicionar Médico
      </a>
       <a href="dashboard.php" class="btn btn-danger">
        <i class="fas fa-plus me-1"></i>Voltar
      </a>
    </div>

    <div class="table-responsive">
      <table class="table table-bordered table-hover bg-white">
        <thead class="table-primary">
          <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Especialidade</th>
            <th>Telefone</th>
            <th>Ações</th>
          </tr>
        </thead>
        <tbody>
          <?php if (mysqli_num_rows($result) > 0): ?>
            <?php while ($medico = mysqli_fetch_assoc($result)): ?>
              <tr>
                <td><?= htmlspecialchars($medico['id']) ?></td>
                <td><?= htmlspecialchars($medico['nome']) ?></td>
                <td><?= htmlspecialchars($medico['especialidade']) ?></td>
                <td><?= htmlspecialchars($medico['telefone']) ?></td>
                <td>
                  <a href="editar_medico.php?id=<?= $medico['id'] ?>" class="btn btn-sm btn-warning">
                    <i class="fas fa-edit"></i> Editar
                  </a>
                  <a href="excluir_medico.php?id=<?= $medico['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Tem certeza que deseja excluir este médico?');">
                    <i class="fas fa-trash"></i> Excluir
                  </a>
                </td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr>
              <td colspan="5" class="text-center text-muted">Nenhum médico cadastrado.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</body>
</html>
