<?php
// Mostra todos os erros para depurar
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

// Conexão
require_once '../include.php';

// Verifica método POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// Obtém e sanitiza dados
$usuario_input = $_POST['usuario'] ?? '';
$senha_input   = $_POST['senha'] ?? '';

// Valida entrada
if (!$usuario_input || !$senha_input) {
    header('Location: index.php?erro=Dados incompletos');
    exit;
}

// Prepara consulta (busca por usuario)
$stmt = mysqli_prepare($conn, "
    SELECT usuario, senha, funcao, whatsapp, status  
    FROM tabusuario 
    WHERE usuario = ? 
      AND status = 'Ativo'
");
if (!$stmt) {
    die("Erro no prepare: " . mysqli_error($conn));
}

mysqli_stmt_bind_param($stmt, 's', $usuario_input);
mysqli_stmt_execute($stmt);
$resultado = mysqli_stmt_get_result($stmt);

// Recupera dados
if ($row = mysqli_fetch_assoc($resultado)) {
    // Verifica senha (se for hash use password_verify)
    if ($senha_input === $row['senha']) {
        $_SESSION['usuario']  = $row['usuario'];
        $_SESSION['whatsapp'] = $row['whatsapp'];
        $_SESSION['funcao']   = $row['funcao'];

        header('Location: paineletiqueta.php');
        exit;
    }
}

// Caso falhe
header('Location: index.php?erro=Usuário ou senha inválidos');
exit;
?>
