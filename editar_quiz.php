<?php
session_start();

// redireciona se não estiver logado
if (empty($_SESSION['id_professor'])) {
    header("Location: login.php");
    exit;
}

// Conexão com banco
$conn = new mysqli("localhost", "root", "", "geomaps");
if ($conn->connect_error) die("Erro na conexão: " . $conn->connect_error);
$conn->set_charset("utf8mb4");

// Buscar perguntas com nome do professor
$sql = "SELECT q.id, q.pergunta, q.opcao1, q.opcao2, q.opcao3, q.correta, p.nome AS professor_nome
        FROM quiz q
        LEFT JOIN professor p ON q.id_professor = p.id_professor
        ORDER BY q.id DESC";
$result = $conn->query($sql);

// Nome do professor logado (pra mostrar na navbar)
$nome_professor = 'Professor';
$id_prof = (int)$_SESSION['id_professor'];
if ($res = $conn->query("SELECT nome FROM professor WHERE id_professor = $id_prof LIMIT 1")) {
    if ($row = $res->fetch_assoc()) $nome_professor = htmlspecialchars($row['nome']);
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>GeoMaps · Alterar Quiz</title>
<link href="css_5.0/bootstrap.min.css" rel="stylesheet" />
<style>
html, body {
  height: 100%;
  margin: 0;
}
body {
  background-color: #f5f7fb;
  font-family: 'Segoe UI', sans-serif;
  color: #333;
  padding-top: 80px; /* navbar fixa */
  display: flex;
  flex-direction: column;
}
.container {
  flex: 1; /* faz o conteúdo ocupar o espaço restante */
}
.navbar-brand img {
  width: 45px; height: 45px; transition: 0.3s;
}
.navbar-brand img:hover { transform: scale(1.05); }
.dashboard {
  background: white;
  border-radius: 1rem;
  box-shadow: 0 4px 20px rgba(0,0,0,0.1);
  padding: 2rem;
}
.table th { background: #e9f2ff; border-bottom: 2px solid #d0e2ff; }
.table td { vertical-align: middle; }
.btn-action {
  border-radius: 0.4rem; padding: 0.35rem 0.8rem; font-size: 0.9rem; transition: 0.2s;
}
.btn-action:hover { opacity: 0.85; transform: scale(1.03); }
.professor-name { font-size: 0.75rem; color: #555; }
.warning-box {
  background: #fff8e1;
  border: 1px solid #ffe082;
  border-radius: 0.6rem;
  color: #7c6f03;
  padding: 1rem;
  margin-top: 2rem;
  text-align: center;
}
footer {
  background: #212529;
  color: white;
  text-align: center;
  padding: 1rem;
  border-radius: 0.5rem 0.5rem 0 0;
}
</style>

</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
  <div class="container-fluid">
    <!-- Logo + Perfil à esquerda -->
    <a class="navbar-brand d-flex align-items-center me-3" href="tela_professor.php">
      <img src="GeoMaps.png" alt="GeoMaps Logo" style="width:50px;height:50px;margin-right:0.5rem;">
    </a>

    <div class="dropdown">
      <a class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" href="#" id="userDropdown" data-bs-toggle="dropdown">
        <img src="imagens_quiz/perfil.png" class="rounded-circle" style="width:40px;height:40px;object-fit:cover;margin-right:0.5rem;">
        <span><?= $nome_professor ?></span>
      </a>
      <ul class="dropdown-menu dropdown-menu-start" aria-labelledby="userDropdown">
        <li><a class="dropdown-item" href="perfil.php">Ver Conta</a></li>
        <li><hr class="dropdown-divider"></li>
        <li><a class="dropdown-item" href="logout.php">Sair</a></li>
      </ul>
    </div>

    <!-- Botão Voltar à direita -->
    <div class="ms-auto">
      <a href="tela_professor.php" class="btn btn-outline-light">⬅ Voltar</a>
    </div>
  </div>
</nav>

<div class="container mt-5">
  <div class="dashboard">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h4 class="fw-semibold text-primary m-0">Gerenciamento do Quiz</h4>
      <button class="btn btn-primary" onclick="window.location.href='adicionar_pergunta.php'">+ Nova Pergunta</button>
    </div>

    <div class="table-responsive">
      <table class="table table-hover align-middle">
        <thead>
          <tr>
            <th style="width:5%">ID</th>
            <th style="width:45%">Pergunta</th>
            <th style="width:15%">Correta</th>
            <th style="width:15%">Professor</th>
            <th style="width:20%">Ações</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($result && $result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
              <tr>
                <td><?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['pergunta']) ?></td>
                <td><span class="badge bg-success"><?= htmlspecialchars($row['correta']) ?></span></td>
                <td class="professor-name"><?= htmlspecialchars($row['professor_nome'] ?? 'Desconhecido') ?></td>
                <td>
                  <button class="btn btn-outline-primary btn-action" onclick="editarPergunta(<?= $row['id'] ?>)">Editar</button>
                  <button class="btn btn-outline-danger btn-action" onclick="excluirPergunta(<?= $row['id'] ?>)">Excluir</button>
                </td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr><td colspan="5" class="text-center text-muted">Nenhuma pergunta cadastrada.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <div class="warning-box mt-4">
      Toda modificação feita nesta área será notificada automaticamente a outros docentes da plataforma GeoMaps.
    </div>
  </div>
</div>

<footer>© 2025 GeoMaps — Plataforma docente.</footer>

<script src="js_5.0/bootstrap.bundle.min.js"></script>
<script>
function editarPergunta(id){ window.location.href="editar_perguntas.php?id="+id; }
function excluirPergunta(id){
  const confirmBox=document.createElement("div"); confirmBox.className="modal fade";
  confirmBox.innerHTML=`<div class="modal-dialog modal-dialog-centered">
  <div class="modal-content border-0 shadow">
  <div class="modal-header bg-danger text-white">
  <h5 class="modal-title">Excluir pergunta</h5>
  <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
  </div>
  <div class="modal-body">Tem certeza que deseja excluir esta pergunta? Esta ação é irreversível.</div>
  <div class="modal-footer">
  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
  <button type="button" class="btn btn-danger" onclick="confirmarExclusao(${id})">Excluir</button>
  </div></div></div>`;
  document.body.appendChild(confirmBox);
  new bootstrap.Modal(confirmBox).show();
}
function confirmarExclusao(id){ window.location.href="excluir_pergunta.php?id="+id; }
</script>
</body>
</html>
