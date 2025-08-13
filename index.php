<?php
session_start();
// Gera token CSRF apenas se não existir
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8">
  <title>Login - Sistema Hospitalar</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #e0f7fa, #ffffff);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .card {
      border-radius: 1rem;
      box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }
    .hospital-icon {
      font-size: 50px;
      color: #0d6efd;
    }
  </style>
</head>
<body>
<div class="container">
  <div class="row justify-content-center">
    <div class="col-md-5">
      <div class="card p-4">
        <div class="text-center mb-3">
          <i class="fa-solid fa-hospital hospital-icon"></i>
          <h4 class="mt-2">Sistema de Monitoramento Hospitalar</h4>
          <p class="text-muted small">Acesse para acompanhar pacientes internados</p>
        </div>
        <?php 
        if (isset($_SESSION['erro'])) {
            echo "<div class='alert alert-danger'>" . htmlspecialchars($_SESSION['erro'], ENT_QUOTES, 'UTF-8') . "</div>";
            unset($_SESSION['erro']);
        }
        ?>
        <form action="verificar_login.php" method="post">
          <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
          <div class="mb-3">
            <label class="form-label">Número</label>
            <input type="text" name="numero" class="form-control" placeholder="Digite seu número" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Senha</label>
            <input type="password" name="senha" class="form-control" placeholder="Digite sua senha" autocomplete="off" required>
          </div>
          <button class="btn btn-primary w-100" type="submit">
            <i class="fa-solid fa-right-to-bracket me-1"></i> Entrar
          </button>
        </form>
        <div class="text-center mt-3">
          <a href="esqueci_senha.php" class="small">Esqueci minha senha</a><br>
          <small class="text-muted">&copy; <?php echo date('Y'); ?> Hospital Geral</small>
        </div>
      </div>
    </div>
  </div>  
</div>
</body>
</html>