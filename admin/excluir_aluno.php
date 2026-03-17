<?php
include '../include.php'; // Inclua a conexão com o banco

// Obtém o ID do aluno via POST
$idaluno = mysqli_real_escape_string($conn, $_POST['idaluno']);

// Prepara a query de exclusão
$sql = "DELETE FROM tabaluno WHERE idaluno = '$idaluno'";

// Executa a query e verifica o resultado
if (mysqli_query($conn, $sql)) {
    // Redireciona para a página após sucesso
    header('Location: alunos.php');
    exit(); // Encerra o script após o redirecionamento
} else {
    // Exibe uma mensagem de erro
    echo "Erro ao excluir o aluno: " . mysqli_error($conn);
}

// Fecha a conexão com o banco
mysqli_close($conn);
?>
