<?php
session_start();
include 'include.php';

// Filtra e obtém os dados do formulário
$usuario = filter_input(INPUT_POST, 'usuario', FILTER_SANITIZE_STRING);
$senha = filter_input(INPUT_POST, 'senha', FILTER_SANITIZE_STRING);

// Verifica se os campos foram preenchidos
if (empty($usuario) || empty($senha)) {
    header('Location: login.php?error=campos_vazios');
    exit;
}

// Utiliza prepared statements para evitar SQL Injection
$stmt = $conn->prepare("SELECT idturma, idprof, nomeprof FROM professores WHERE login = ? AND senha = ?");
$stmt->bind_param("ss", $usuario, $senha);
$stmt->execute();
$resprof = $stmt->get_result();
$contprof = $resprof->num_rows;

if ($contprof > 0) {
    $rowprof = $resprof->fetch_assoc();
    
    // Armazena dados na sessão
    $_SESSION['idturma'] = $rowprof['idturma'];
    $_SESSION['idprof'] = $rowprof['idprof'];
    $_SESSION['nomeprof'] = $rowprof['nomeprof'];
	$_SESSION['usuario'] = $_POST['usuario'];
	$_SESSION['idturmacomp'] = $rowprof['idturma'];

    // Redireciona para a página do professor
    header('Location: indexprof.php');
    exit;
} else {
    // Redireciona com mensagem de erro
    header('Location: login.php?error=usuario_ou_senha_incorretos');
    exit;
}

// Fecha a conexão
$stmt->close();
$conn->close();
?>
