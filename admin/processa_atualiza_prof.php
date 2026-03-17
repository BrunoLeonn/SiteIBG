<?php
session_start();
include '../include.php';
mysqli_set_charset($conn, "utf8");
// Verifica se os dados foram enviados via POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    
    // Sanitização de entrada
    function sanitize_input($data) {
        return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
    }

    // Obtendo os dados do formulário de forma segura
    $idprof   = sanitize_input($_POST['idprof']);
    $nomeprof = sanitize_input($_POST['nomeprof']);
    $emailprof = sanitize_input($_POST['emailprof']);
    $est      = sanitize_input($_POST['estado']);
    $rg       = sanitize_input($_POST['rg']);
    $nasc     = sanitize_input($_POST['nasc']);
    $end      = sanitize_input($_POST['endereco']);
    $cidade   = sanitize_input($_POST['cidade']);
    $bairro   = sanitize_input($_POST['bairro']);
    $fone     = sanitize_input($_POST['foneprof']);
	$cpf     = sanitize_input($_POST['cpf']);
	var_dump($cpf);

    // Verifica se a conexão está ativa
    if (!$conn) {
        die("Erro na conexão com o banco de dados: " . mysqli_connect_error());
    }

    $senha_padrao = password_hash("1234", PASSWORD_DEFAULT);

$sql = "UPDATE professores 
        SET nomeprof = ?, emailprof = ?, foneprof = ?, estado = ?, rg = ?, nasc = ?, end = ?, cidade = ?, bairro = ?, cpf = ?, login = ?, senha = ?
        WHERE idprof = ?";

if ($stmt = mysqli_prepare($conn, $sql)) {
    mysqli_stmt_bind_param($stmt, "ssssssssssssi", 
        $nomeprof, 
        $emailprof, 
        $fone, 
        $est, 
        $rg, 
        $nasc, 
        $end, 
        $cidade, 
        $bairro, 
        $cpf,
        $emailprof,   // login
        $senha_padrao, // senha criptografada
        $idprof
    );

        // Executa a query
        if (mysqli_stmt_execute($stmt)) {
            // Redireciona para a página de professores após sucesso
            header('Location: prof.php');
            exit;
        } else {
            echo "Erro ao atualizar o cadastro: " . mysqli_stmt_error($stmt);
        }

        // Fecha o statement
        mysqli_stmt_close($stmt);
    } else {
        echo "Erro na preparação da query: " . mysqli_error($conn);
    }

    // Fecha a conexão com o banco de dados
    mysqli_close($conn);
} else {
    // Caso alguém tente acessar diretamente sem enviar POST
    die("Acesso negado.");
}
?>
