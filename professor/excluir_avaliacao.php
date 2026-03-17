<?php
include 'include.php';

// Verifica se o ID foi enviado via POST
if (isset($_POST['idavaliacao'])) {
    // Sanitiza o valor recebido para evitar injeções de SQL
    $idaval = intval($_POST['idavaliacao']);

    // Prepara a instrução SQL para excluir o registro
    $sql = "DELETE FROM tabavaliacao WHERE idavaliacao = $idaval";

    // Executa a query
    if (mysqli_query($conn, $sql)) {
        // Redireciona para a página de avaliações após a exclusão
        header('Location: indexprof.php');
        exit;
    } else {
        // Exibe uma mensagem de erro caso a exclusão falhe
        echo "Erro ao excluir o registro: " . mysqli_error($conn);
    }
} else {
    // Exibe uma mensagem caso o ID não tenha sido fornecido
    echo "ID da avaliação não fornecido.";
}
?>
