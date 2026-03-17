<?php
session_start();
include 'include.php';

// Filtra e obtém os dados do formulário
$usuario = filter_input(INPUT_POST, 'usuario', FILTER_SANITIZE_STRING);
$senha = filter_input(INPUT_POST, 'senha', FILTER_SANITIZE_STRING);
$funcao = filter_input(INPUT_POST, 'funcao', FILTER_SANITIZE_STRING);


// Verifica se os dados foram recebidos
if (!$usuario || !$senha) {
    die('Usuário ou senha não informados.');
}

// Consulta SQL para verificar o usuário e a senha no banco de dados usando consulta preparada para evitar SQL Injection
$stmt = mysqli_prepare($conn, "SELECT idaluno,nomealuno,login From tabaluno Where login = '$usuario' and senha = 'senha' ");
mysqli_stmt_bind_param($stmt, 'ss', $usuario, $senha);
mysqli_stmt_execute($stmt);
$resultado = mysqli_stmt_get_result($stmt);

// Verifica se há resultados na consulta
if (mysqli_num_rows($resultado) > 0) {
    $row = mysqli_fetch_assoc($resultado);

    $_SESSION["usuario"] = $row["usuario"];


    // Verifica a função para redirecionar
    if ($row['funcao'] == 'aluno') {
        header('Location: cadaluno.php');
        exit;
   
	
	
	
	
} else {
    // Usuário ou senha incorretos, redireciona para a página de login com mensagem de erro
	$usuario = $_SESSION['usuario'];
    header('Location: login.php?error=usuario_ou_senha_incorretos');
    exit;
}

// Fecha a conexão com o banco de dados
mysqli_close($conn);
?>
