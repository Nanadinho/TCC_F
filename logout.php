<?php
session_start();

// Apaga todas as variáveis de sessão
$_SESSION = [];

// Destrói a sessão
session_destroy();

// Redireciona para o login
header("Location: login.php");
exit;
?>