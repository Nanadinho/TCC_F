<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "geomaps");
if (!$conn) die("Erro na conexão: " . mysqli_connect_error());

$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"]);
    $senha = $_POST["senha"];

    if (!$email || !$senha) {
        $mensagem = "<div class='alert alert-danger mt-4 text-center'>Preencha todos os campos.</div>";
    } else {
        // Busca professor
        $sql = "SELECT id_professor, senha, aprovado, nome FROM professor WHERE email='$email' LIMIT 1";
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);

            if ($row['aprovado'] == 0) {
                $mensagem = "<div class='alert alert-warning mt-4 text-center'>Seu cadastro ainda não foi aprovado pelo administrador.</div>";
            } elseif (password_verify($senha, $row['senha'])) {
                // Login ok → criar sessão
                $_SESSION['id_professor'] = $row['id_professor'];
                $_SESSION['nome_professor'] = $row['nome'];

                // Redireciona ao painel
                header("Location: tela_professor.php");
                exit;
            } else {
                $mensagem = "<div class='alert alert-danger mt-4 text-center'>Senha incorreta.</div>";
            }
        } else {
            $mensagem = "<div class='alert alert-danger mt-4 text-center'>Email não cadastrado.</div>";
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
  <title>Login · GeoMaps</title>
  <link href="css_5.0/bootstrap.min.css" rel="stylesheet" />
  <style>
    html, body { height: 100%; background-color: #f5f5f5; padding-top: 80px; }
    .form-signin { width: 100%; max-width: 100%; padding: 2.5rem; font-size: 1.1rem; background-color: #fff; border-radius: 1rem; box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.15);}
    .main-container { min-height: calc(100vh - 100px); display: flex; align-items: center; justify-content: center; padding-bottom: 40px;}
    .right-column { display: flex; flex-direction: column; align-items: center; justify-content: start; gap: 1.5rem;}
    .right-column img { width: 100%; max-width: 400px; object-fit: contain; border-radius: 1rem; box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.2); margin-top: 1rem;}
    .alert-warning { max-width: 350px; font-size: 0.95rem; text-align: justify; padding: 0.75rem 1rem;}
    @media (max-width: 768px) { .right-column { flex-direction: row; flex-wrap: wrap; justify-content: center; } .right-column img { margin-top: 0; } .alert-warning { max-width: 100%; } }
    .navbar-brand { font-weight: bold; font-size: 1.4rem; }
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
              <li><a class="dropdown-item" href="cadastro.php">Cadastrar-se como Professor</a></li>
            </ul>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Corpo -->
  <div class="container main-container">
    <div class="row w-100 gx-5 justify-content-center align-items-center">
      <div class="col-12 col-md-6">
        <main class="form-signin mx-auto">
          <form method="post">
            <h1 class="h3 mb-4 fw-normal text-center">Faça seu Login</h1>

            <?php if($mensagem) echo $mensagem; ?>

            <div class="form-floating mb-3">
              <input type="email" class="form-control" name="email" id="floatingInput" placeholder="name@example.com" required>
              <label for="floatingInput">Email</label>
            </div>

            <div class="form-floating mb-3">
              <input type="password" class="form-control" name="senha" id="floatingPassword" placeholder="Password" required>
              <label for="floatingPassword">Senha</label>
            </div>

            <div class="form-check mb-3 text-start">
              <input class="form-check-input" type="checkbox" id="rememberMe">
              <label class="form-check-label" for="rememberMe">Me Lembre</label>
            </div>

            <button class="w-100 btn btn-lg btn-primary" type="submit">Entrar</button>
            <p class="mt-4 mb-3 text-muted text-center">&copy; 2025 GeoMaps</p>
          </form>
        </main>
      </div>

      <div class="col-12 col-md-6 right-column">
        <img src="GeoMaps.png" alt="GeoMaps Imagem" class="img-fluid" />
        <div class="alert alert-warning shadow-sm" role="alert">
          ⚠️ Apenas professores e administradores podem realizar o login nesta plataforma.
        </div>
      </div>
    </div>
  </div>

  <script src="js_5.0/bootstrap.bundle.min.js"></script>
</body>
</html>
