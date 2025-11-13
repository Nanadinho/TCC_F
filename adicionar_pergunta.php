<?php
session_start();

// Redireciona se não estiver logado
if (empty($_SESSION['id_professor'])) {
    header("Location: login.php");
    exit;
}

// Conexão com banco
$conn = new mysqli("localhost", "root", "", "geomaps");
if ($conn->connect_error) die("Erro na conexão: ".$conn->connect_error);
$conn->set_charset("utf8mb4");

// Professor logado
$professor_id = (int)$_SESSION['id_professor'];

if ($res = $conn->query("SELECT nome FROM professor WHERE id_professor = $professor_id LIMIT 1")) {
    if ($row = $res->fetch_assoc()) $nome_professor = htmlspecialchars($row['nome']);
}

$mensagem_sucesso = "";

// Adicionar pergunta
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $texto = $conn->real_escape_string($_POST['pergunta']);
    $opcao1 = $conn->real_escape_string($_POST['opcao1']);
    $opcao2 = $conn->real_escape_string($_POST['opcao2']);
    $opcao3 = $conn->real_escape_string($_POST['opcao3']);
    $correta = $conn->real_escape_string($_POST['correta']);

    $sql = "INSERT INTO quiz (pergunta, opcao1, opcao2, opcao3, correta, id_professor)
            VALUES ('$texto', '$opcao1', '$opcao2', '$opcao3', '$correta', $professor_id)";
    if ($conn->query($sql)) {
        $mensagem_sucesso = "Pergunta adicionada com sucesso!";
    } else {
        echo "Erro ao adicionar: ".$conn->error;
    }
}
?>

<!doctype html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Adicionar Pergunta</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<style>
body { background-color: #f5f7fb; padding-top: 80px; }
.navbar-brand img { width: 45px; height: 45px; border-radius: 8px; transition: 0.3s; }
.navbar-brand img:hover { transform: scale(1.05); }
#msg-sucesso { position: fixed; top: 80px; left: 50%; transform: translateX(-50%); z-index: 1050; width: auto; max-width: 400px; }
</style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
  <div class="container-fluid">
    <a class="navbar-brand d-flex align-items-center" href="painel_docente.php">
      <img src="GeoMaps.png" alt="GeoMaps Logo">
    </a>

    <div class="d-flex align-items-center me-auto">
      <div class="dropdown">
        <a class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" href="#" data-bs-toggle="dropdown">
          <img src="imagens_quiz/perfil.png" class="rounded-circle" style="width:40px;height:40px;object-fit:cover;margin-right:0.5rem;">
          <span><?= $nome_professor ?></span>
        </a>
        <ul class="dropdown-menu dropdown-menu-start">
          <li><a class="dropdown-item" href="perfil.php">Ver Conta</a></li>
          <li><hr class="dropdown-divider"></li>
          <li><a class="dropdown-item" href="logout.php">Sair</a></li>
        </ul>
      </div>
    </div>

    <div class="d-flex">
      <a href="editar_quiz.php" class="btn btn-outline-light d-flex align-items-center">
        <i class="bi bi-arrow-left me-1"></i> Voltar
      </a>
    </div>
  </div>
</nav>

<!-- MENSAGEM DE SUCESSO -->
<?php if($mensagem_sucesso): ?>
  <div id="msg-sucesso" class="alert alert-success text-center"><?= htmlspecialchars($mensagem_sucesso) ?></div>
<?php endif; ?>

<div class="container mt-3 pt-4">
  <div class="card shadow mt-3">
    <div class="card-header bg-primary text-white">Adicionar Pergunta</div>
    <div class="card-body">
      <form method="POST">
        <div class="mb-3">
          <label>Pergunta</label>
          <input type="text" name="pergunta" class="form-control" required>
        </div>
        <div class="mb-3">
          <label>Opção 1</label>
          <input type="text" name="opcao1" class="form-control" required>
        </div>
        <div class="mb-3">
          <label>Opção 2</label>
          <input type="text" name="opcao2" class="form-control" required>
        </div>
        <div class="mb-3">
          <label>Opção 3</label>
          <input type="text" name="opcao3" class="form-control" required>
        </div>
        <div class="mb-3">
          <label>Resposta Correta</label>
          <select name="correta" class="form-select" required>
            <option value="">Selecione a correta</option>
          </select>
        </div>
        <button type="submit" class="btn btn-success">Adicionar Pergunta</button>
        <a href="editar_quiz.php" class="btn btn-secondary">Cancelar</a>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Atualiza opções corretas dinamicamente
const opcao1 = document.querySelector('input[name="opcao1"]');
const opcao2 = document.querySelector('input[name="opcao2"]');
const opcao3 = document.querySelector('input[name="opcao3"]');
const correta = document.querySelector('select[name="correta"]');

function atualizarCorreta() {
  const values = [opcao1.value, opcao2.value, opcao3.value];
  correta.innerHTML = '<option value="">Selecione a correta</option>';
  values.forEach(v=>{
    if(v.trim()!==''){
      const opt = document.createElement('option');
      opt.value = v;
      opt.textContent = v;
      correta.appendChild(opt);
    }
  });
}

[opcao1, opcao2, opcao3].forEach(inp=>inp.addEventListener('input', atualizarCorreta));
</script>
</body>
</html>
