<?php
session_start();

// Redireciona se não for admin
if (empty($_SESSION['tipo_usuario']) || $_SESSION['tipo_usuario'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Conexão
$conn = new mysqli("localhost", "root", "", "geomaps");
if ($conn->connect_error) die("Erro na conexão: ".$conn->connect_error);
$conn->set_charset("utf8mb4");

// Nome do admin logado
$nome_admin = 'Administrador';
if ($res = $conn->query("SELECT nome FROM admin WHERE id_admin = ".(int)$_SESSION['id_admin']." LIMIT 1")) {
    if ($row = $res->fetch_assoc()) $nome_admin = htmlspecialchars($row['nome']);
}

// Aprovar / Rejeitar
if (isset($_GET['aprovar'])) {
    $id = (int)$_GET['aprovar'];
    $conn->query("UPDATE professor SET aprovado=1 WHERE id_professor=$id");
    header("Location: admin_cadastros.php");
    exit;
}
if (isset($_GET['rejeitar'])) {
    $id = (int)$_GET['rejeitar'];
    $conn->query("DELETE FROM professor WHERE id_professor=$id");
    header("Location: admin_cadastros.php");
    exit;
}

// Buscar pedidos pendentes
$result = $conn->query("SELECT id_professor, nome, email, data_cadastro FROM professor WHERE aprovado=0 ORDER BY data_cadastro ASC");
?>

<!doctype html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Pedidos de Cadastro - Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<style>
body { background-color: #f5f7fb; padding-top: 80px; display:flex; flex-direction:column; min-height:100vh; }
.container { flex:1; }
.navbar-brand img { width: 45px; height: 45px; border-radius: 8px; transition:0.3s; }
.navbar-brand img:hover { transform: scale(1.05); }
.card { margin-top: 20px; }
footer { background:#212529; color:white; text-align:center; padding:1rem; border-radius:0.5rem 0.5rem 0 0; }
</style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
  <div class="container-fluid">
    <a class="navbar-brand d-flex align-items-center" href="painel_admin.php">
      <img src="GeoMaps.png" alt="GeoMaps Logo">
    </a>

    <div class="dropdown me-auto">
      <a class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" href="#" data-bs-toggle="dropdown">
        <img src="imagens_quiz/perfil.png" class="rounded-circle" style="width:40px;height:40px;object-fit:cover;margin-right:0.5rem;">
        <span><?= $nome_admin ?></span>
      </a>
      <ul class="dropdown-menu dropdown-menu-start">
        <li><a class="dropdown-item" href="perfil.php">Ver Conta</a></li>
        <li><hr class="dropdown-divider"></li>
        <li><a class="dropdown-item" href="logout.php">Sair</a></li>
      </ul>
    </div>

    <div class="d-flex">
      <a href="painel_admin.php" class="btn btn-outline-light d-flex align-items-center">
        <i class="bi bi-arrow-left me-1"></i> Voltar
      </a>
    </div>
  </div>
</nav>

<div class="container mt-3">
  <div class="card shadow">
    <div class="card-header bg-primary text-white">
      Pedidos de Cadastro Pendentes
    </div>
    <div class="card-body">
      <?php if ($result && $result->num_rows > 0): ?>
      <div class="table-responsive">
        <table class="table table-hover align-middle">
          <thead>
            <tr>
              <th>ID</th>
              <th>Nome</th>
              <th>Email</th>
              <th>Data de Cadastro</th>
              <th>Ações</th>
            </tr>
          </thead>
          <tbody>
            <?php while($row = $result->fetch_assoc()): ?>
            <tr>
              <td><?= $row['id_professor'] ?></td>
              <td><?= htmlspecialchars($row['nome']) ?></td>
              <td><?= htmlspecialchars($row['email']) ?></td>
              <td><?= $row['data_cadastro'] ?></td>
              <td>
                <button class="btn btn-success btn-sm" onclick="abrirModal(<?= $row['id_professor'] ?>, 'aprovar')">Aprovar</button>
                <button class="btn btn-danger btn-sm" onclick="abrirModal(<?= $row['id_professor'] ?>, 'rejeitar')">Rejeitar</button>
              </td>
            </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
      <?php else: ?>
        <p class="text-center text-muted">Não há pedidos pendentes.</p>
      <?php endif; ?>
    </div>
  </div>
</div>

<footer>© 2025 GeoMaps — Plataforma administrativa.</footer>

<!-- Modal -->
<div class="modal fade" id="confirmModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow">
      <div class="modal-header bg-warning text-dark">
        <h5 class="modal-title" id="modalTitle">Confirmação</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body" id="modalBody">Tem certeza?</div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        <a href="#" class="btn btn-primary" id="modalConfirmBtn">Confirmar</a>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
function abrirModal(id, acao){
  const modal = new bootstrap.Modal(document.getElementById('confirmModal'));
  const body = document.getElementById('modalBody');
  const title = document.getElementById('modalTitle');
  const btn = document.getElementById('modalConfirmBtn');

  if(acao==='aprovar'){
    title.textContent='Aprovar Cadastro';
    body.textContent='Deseja realmente aprovar este cadastro?';
    btn.className='btn btn-success';
    btn.href='?aprovar='+id;
  } else {
    title.textContent='Rejeitar Cadastro';
    body.textContent='Deseja realmente rejeitar este cadastro?';
    btn.className='btn btn-danger';
    btn.href='?rejeitar='+id;
  }

  modal.show();
}
</script>
</body>
</html>
