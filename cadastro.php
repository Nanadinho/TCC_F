<?php
$conn = mysqli_connect("localhost", "root", "", "geomaps");
if (!$conn) die("Erro na conexão: " . mysqli_connect_error());

$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = trim($_POST["nome"]);
    $email = trim($_POST["email"]);
    $cpf = trim($_POST["cpf"]);
    $senha = $_POST["senha"];
    $senha2 = $_POST["senha2"];

    // Validação básica
    if (!$nome || !$email || !$cpf || !$senha || !$senha2) {
        $mensagem = "<div class='alert alert-danger mt-4 text-center'>Preencha todos os campos.</div>";
    } elseif ($senha !== $senha2) {
        $mensagem = "<div class='alert alert-danger mt-4 text-center'>As senhas não coincidem.</div>";
    } else {
        // Verifica se já existe professor aprovado
        $sql_check = "SELECT id_professor FROM professor WHERE (cpf='$cpf' OR email='$email') AND aprovado=1";
        $result = mysqli_query($conn, $sql_check);

        if (mysqli_num_rows($result) > 0) {
            $mensagem = "<div class='alert alert-danger mt-4 text-center shadow-sm'>
                            ❌ CPF ou Email já cadastrado e aprovado!
                         </div>";
        } else {
            // Cadastro pendente
            $senha_hash = password_hash($senha, PASSWORD_DEFAULT);
            $id_admin = 1; // admin fictício
            $data = date("Y-m-d H:i:s");

            $sql_insert = "INSERT INTO professor (nome,email,senha,cpf,aprovado,id_admin_aprovador,data_aprovacao)
                           VALUES ('$nome','$email','$senha_hash','$cpf',0,$id_admin,'$data')";

            if (mysqli_query($conn, $sql_insert)) {
                $mensagem = "<div class='alert alert-success mt-4 text-center shadow-sm'>
                                ✅ Cadastro enviado! Aguarde aprovação do administrador.
                             </div>";
            } else {
                $mensagem = "<div class='alert alert-danger mt-4 text-center shadow-sm'>
                                Erro ao cadastrar: " . mysqli_error($conn) . "
                             </div>";
            }
        }
    }
}

mysqli_close($conn);
?>


<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Cadastro · GeoMaps</title>
  <link href="css_5.0/bootstrap.min.css" rel="stylesheet" />
  <style>
    html, body {
      height: 100%;
      background-color: #f5f5f5;
    }
    body {
      padding-top: 80px;
    }
    .navbar-brand { font-weight: bold; font-size: 1.4rem; }
    .form-signin {
      width: 100%;
      max-width: 100%;
      padding: 2rem;
      font-size: 1rem;
      background-color: #fff;
      border-radius: 1rem;
      box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.15);
    }
    .form-signin input { height: calc(2.5rem + 2px); font-size: 1rem; }
    .main-container {
      min-height: calc(100vh - 100px);
      display: flex;
      align-items: center;
      justify-content: center;
      padding-bottom: 40px;
    }
    .right-column {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: start;
      gap: 1.5rem;
    }
    .right-column img {
      width: 100%;
      max-width: 400px;
      object-fit: contain;
      border-radius: 1rem;
      box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.2);
      margin-top: 1rem;
    }
    .alert-warning { max-width: 350px; font-size: 0.9rem; text-align: justify; padding: 0.75rem 1rem; }
    @media (max-width: 768px) {
      .right-column { flex-direction: row; flex-wrap: wrap; justify-content: center; }
      .right-column img { margin-top: 0; }
      .alert-warning { max-width: 100%; }
    }
  </style>
</head>

<body>
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
    <div class="container-fluid">
      <img src="GeoMaps.png" alt="Logo" width="50" height="50" class="me-2">
      <a class="navbar-brand" href="#">GeoMaps</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
        aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0 gap-4">
          <li class="nav-item"><a class="nav-link" href="indx.html">HOME</a></li>
          <li class="nav-item"><a class="nav-link" href="#">MAPA</a></li>
          <li class="nav-item"><a class="nav-link" href="quiz.php">QUIZ</a></li>
          <li class="nav-item"><a class="nav-link" href="sobre.html">SOBRE</a></li>
        </ul>
        <ul class="navbar-nav ms-auto">
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="dropdown01" data-bs-toggle="dropdown" aria-expanded="false">ENTRAR</a>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdown01">
              <li><a class="dropdown-item" href="login.php">Fazer Login</a></li>
            </ul>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Container centralizado -->
  <div class="container main-container">
    <div class="row w-100 gx-5 justify-content-center align-items-center">

      <!-- Coluna do formulário -->
      <div class="col-12 col-md-6">
        <main class="form-signin mx-auto">
          <form method="post">
            <h1 class="h3 mb-4 fw-normal text-center">Faça seu Cadastro</h1>

            <?php if($mensagem) echo $mensagem; ?>

            <div class="form-floating mb-3">
              <input type="text" class="form-control" name="nome" id="inputNome" placeholder="Nome" required />
              <label for="inputNome">Nome</label>
            </div>
            <div class="form-floating mb-3">
              <input type="email" class="form-control" name="email" id="inputEmail" placeholder="Email" required />
              <label for="inputEmail">Email</label>
            </div>
            <div class="form-floating mb-3">
              <input type="text" class="form-control" name="cpf" id="inputCpf" placeholder="CPF" required />
              <label for="inputCpf">CPF</label>
            </div>
            <div class="form-floating mb-3">
              <input type="password" class="form-control" name="senha" id="inputSenha1" placeholder="Senha" required />
              <label for="inputSenha1">Senha</label>
            </div>
            <div class="form-floating mb-3">
              <input type="password" class="form-control" name="senha2" id="inputSenha2" placeholder="Confirmar Senha" required />
              <label for="inputSenha2">Confirmar Senha</label>
            </div>

            <button class="w-100 btn btn-lg btn-primary" type="submit">Cadastrar</button>
            <p class="mt-4 mb-3 text-muted text-center">&copy; 2025 GeoMaps</p>
          </form>
        </main>
      </div>

      <!-- Coluna da imagem + alerta -->
      <div class="col-12 col-md-6 right-column">
        <img src="GeoMaps.png" alt="GeoMaps Imagem" class="img-fluid" />
        <div class="alert alert-warning shadow-sm" role="alert">
          ⚠️ Apenas professores e administradores podem realizar o cadastro nesta plataforma. O cadastro ficará pendente até verificação do administrador.
        </div>
      </div>

    </div>
  </div>

  <script src="js_5.0/bootstrap.bundle.min.js"></script>
</body>
</html>
