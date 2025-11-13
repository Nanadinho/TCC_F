<?php
$conn = new mysqli("localhost", "root", "", "geomaps");
if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");

if ($id <= 0) {
    die("ID inválido.");
}

$sql = "DELETE FROM quiz WHERE id = $id";
if ($conn->query($sql)) {
    header("Location: editar_quiz.php");
    exit;
} else {
    echo "Erro ao excluir: " . $conn->error;
}
?>