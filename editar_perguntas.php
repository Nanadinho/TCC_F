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

// Buscar nome do professor logado para navbar
$nome_professor = 'Professor';
$id_prof = (int)$_SESSION['id_professor'];
if ($res = $conn->query("SELECT nome FROM professor WHERE id_professor = $id_prof LIMIT 1")) {
    if ($row = $res->fetch_assoc()) $nome_professor = htmlspecialchars($row['nome']);
}

// Pegar o ID da pergunta
$id = $_GET['id'] ?? 0;

// Buscar a pergunta
$sql = "SELECT * FROM quiz WHERE id = $id";
$result = $conn->query($sql);
if (!$result || $result->num_rows == 0) die("Pergunta não encontrada.");
$pergunta = $result->fetch_assoc();

// Mensagem de sucesso inicial
$mensagem_sucesso = "";

// Se o formulário foi enviado
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $texto = $_POST['pergunta'];
    $op1 = $_POST['opcao1'];
    $op2 = $_POST['opcao2'];
    $op3 = $_POST['opcao3'];
    $correta = $_POST['correta'];

    $sql = "UPDATE quiz SET pergunta='$texto', opcao1='$op1', opcao2='$op2', opcao3='$op3', correta='$correta' WHERE id=$id";
    if ($conn->query($sql)) {
        $mensagem_sucesso = "Pergunta atualizada com sucesso!";
        $pergunta['pergunta'] = $texto;
        $pergunta['opcao1'] = $op1;
        $pergunta['opcao2'] = $op2;
        $pergunta['opcao3'] = $op3;
        $pergunta['correta'] = $correta;
    } else {
        echo "Erro ao atualizar: ".$conn->error;
    }
}
?>

<!doctype html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Editar Pergunta</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background-color: #f5f7fb; padding-top: 70px; }
.navbar-brand img { width: 40px; height: 40px; border-radius: 8px; transition: 0.3s; }
.navbar-brand img:hover { transform: scale(1.05); }
#msg-sucesso { position: fixed; top: 70px; left: 50%; transform: translateX(-50%); z-index: 1050; width: auto; max-width: 400px; }
</style>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>
<body>

<!-- NAVBAR AJUSTADA -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
  <div class="container-fluid">
    <!-- Logo GeoMaps + perfil à esquerda -->
    <a class="navbar-brand d-flex align-items-center" href="painel_docente.php">
      <img src="GeoMaps.png" alt="GeoMaps Logo" style="width:50px;height:50px;margin-right:0.5rem;">
    </a>

    <!-- Perfil ao lado da logo -->
    <div class="d-flex align-items-center me-auto">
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
    </div>

    <!-- Botão Voltar à direita -->
<div class="d-flex">
  <a href="editar_quiz.php" class="btn btn-outline-light d-flex align-items-center">
    <i class="bi bi-arrow-left me-1"></i> Voltar
  </a>
</div>
</nav>

<!-- MENSAGEM DE SUCESSO -->
<?php if($mensagem_sucesso): ?>
    <div id="msg-sucesso" class="alert alert-success text-center"><?= htmlspecialchars($mensagem_sucesso) ?></div>
<?php endif; ?>

<div class="container mt-3 pt-4">
    <div class="card shadow mt-3">
        <div class="card-header bg-primary text-white">
            Editar Pergunta
        </div>
        <div class="card-body">
            <form method="POST">
                <div class="mb-3">
                    <label>Pergunta</label>
                    <input type="text" name="pergunta" class="form-control" value="<?= htmlspecialchars($pergunta['pergunta']) ?>" required>
                </div>
                <div class="mb-3">
                    <label>Opção 1</label>
                    <input type="text" name="opcao1" class="form-control" value="<?= htmlspecialchars($pergunta['opcao1']) ?>" required>
                </div>
                <div class="mb-3">
                    <label>Opção 2</label>
                    <input type="text" name="opcao2" class="form-control" value="<?= htmlspecialchars($pergunta['opcao2']) ?>" required>
                </div>
                <div class="mb-3">
                    <label>Opção 3</label>
                    <input type="text" name="opcao3" class="form-control" value="<?= htmlspecialchars($pergunta['opcao3']) ?>" required>
                </div>
                <div class="mb-3">
                    <label>Resposta Correta</label>
                    <select name="correta" class="form-select" required>
                        <option value="<?= htmlspecialchars($pergunta['opcao1']) ?>" <?= $pergunta['correta']==$pergunta['opcao1']?'selected':'' ?>><?= htmlspecialchars($pergunta['opcao1']) ?></option>
                        <option value="<?= htmlspecialchars($pergunta['opcao2']) ?>" <?= $pergunta['correta']==$pergunta['opcao2']?'selected':'' ?>><?= htmlspecialchars($pergunta['opcao2']) ?></option>
                        <option value="<?= htmlspecialchars($pergunta['opcao3']) ?>" <?= $pergunta['correta']==$pergunta['opcao3']?'selected':'' ?>><?= htmlspecialchars($pergunta['opcao3']) ?></option>
                    </select>
                </div>
                <button type="submit" class="btn btn-success">Salvar Alterações</button>
                <a href="editar_quiz.php" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
const msg = document.getElementById('msg-sucesso');
if(msg){
    setTimeout(()=>msg.style.display='none',3000);
}
</script>
</body>
</html>
