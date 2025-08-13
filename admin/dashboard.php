<?php
include_once ('../conexao.php');
session_start();
// Verifica se o usuário está logado e é admin
$nome = $_SESSION['usuario_nome'];

// Total de pacientes
$pacientes_query = mysqli_query($conn, "SELECT COUNT(*) AS total FROM pacientes");
$pacientes_total = mysqli_fetch_assoc($pacientes_query)['total'];

// Total de médicos
$medicos_query = mysqli_query($conn, "SELECT COUNT(*) AS total FROM medicos");
$medicos_total = mysqli_fetch_assoc($medicos_query)['total'];

// Total de alertas
$alertas_query = mysqli_query($conn, "SELECT COUNT(*) AS total FROM alertas WHERE atendido = 0");
$alertas_total = mysqli_fetch_assoc($alertas_query)['total'];
?>

<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Admin | Sistema Hospitalar</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <style>
    .sidebar {
      min-height: 100vh;
      background: #2c3e50;
    }
    .sidebar .nav-link {
      color: #ecf0f1;
      margin-bottom: 5px;
    }
    .sidebar .nav-link:hover, .sidebar .nav-link.active {
      background: #34495e;
      color: #3498db;
    }
    .card {
      border-left: 5px solid #0d6efd;
      box-shadow: 0 0 10px rgba(0,0,0,0.05);
      transition: transform 0.3s;
    }
    .card:hover {
      transform: translateY(-5px);
    }
    .stat-card {
      border-left: 5px solid;
    }
    .stat-card.pacientes {
      border-left-color: #e74c3c;
    }
    .stat-card.medicos {
      border-left-color: #3498db;
    }
    .stat-card.alertas {
      border-left-color: #f39c12;
    }
  </style>
</head>
<body>
<div class="container-fluid">
  <div class="row">
    <!-- Sidebar -->
    <div class="col-md-2 sidebar p-0">
      <div class="p-3 text-center text-white">
        <h4>Sistema Hospitalar</h4>
        <hr class="bg-light">
        <p class="mb-0">Administrador</p>
        <p class="small"><?= htmlspecialchars($nome) ?></p>
      </div>
      <nav class="nav flex-column p-3">
        <a class="nav-link active" href="dashboard_admin.php"><i class="fas fa-tachometer-alt me-2"></i>Dashboard</a>
        <a class="nav-link" href="pacientes.php"><i class="fas fa-procedures me-2"></i>Pacientes</a>
        <a class="nav-link" href="medicos.php"><i class="fas fa-user-md me-2"></i>Médicos</a>
        <a class="nav-link" href="alertas.php"><i class="fas fa-bell me-2"></i>Alertas</a>
        <hr class="bg-light">
        <a class="nav-link text-danger" href="../logout.php"><i class="fas fa-sign-out-alt me-2"></i>Sair</a>
      </nav>
    </div>

    <!-- Main Content -->
    <div class="col-md-10 p-4">
      <h3 class="mb-4"><i class="fas fa-tachometer-alt me-2"></i>Dashboard Administrativo</h3>
      
      <!-- Stats Cards -->
      <div class="row mb-4">
        <div class="col-md-4">
          <div class="card stat-card pacientes p-3">
            <div class="d-flex justify-content-between">
              <div>
                <h5>Pacientes</h5>
                <h2 class="mb-0"><?= $pacientes_total ?></h2>
              </div>
              <i class="fas fa-procedures fa-3x text-muted"></i>
            </div>
            <a href="pacientes.php" class="btn btn-sm btn-outline-danger mt-3">Ver Todos</a>
          </div>
        </div>
        
        <div class="col-md-4">
          <div class="card stat-card medicos p-3">
            <div class="d-flex justify-content-between">
              <div>
                <h5>Médicos</h5>
               <h2 class="mb-0"><?= $medicos_total ?></h2>
              </div>
              <i class="fas fa-user-md fa-3x text-muted"></i>
            </div>
            <a href="medicos.php" class="btn btn-sm btn-outline-primary mt-3">Ver Equipe</a>
          </div>
        </div>
        
        <div class="col-md-4">
          <div class="card stat-card alertas p-3">
            <div class="d-flex justify-content-between">
              <div>
                <h5>Alertas</h5>
               <h2 class="mb-0"><?= $alertas_total ?></h2>
              </div>
              <i class="fas fa-bell fa-3x text-muted"></i>
            </div>
            <a href="alertas.php" class="btn btn-sm btn-outline-warning mt-3">Ver Alertas</a>
          </div>
        </div>
      </div>


      <!-- Quick Actions -->
      <div class="card">
        <div class="card-header bg-primary text-white">
          <h5 class="mb-0"><i class="fas fa-bolt me-2"></i>Ações Rápidas</h5>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-md-3 mb-3">
              <a href="pacientes.php" class="btn btn-outline-primary w-100">
                <i class="fas fa-plus me-2"></i>Novo Paciente
              </a>
            </div>
            <div class="col-md-3 mb-3">
              <a href="medicos.php" class="btn btn-outline-primary w-100">
                <i class="fas fa-user-md me-2"></i>Novo Médico
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>