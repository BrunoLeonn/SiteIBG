<?php
include '../include.php';

// Verificar conexão
if (!$conn) {
    die("Erro ao conectar com o banco de dados: " . mysqli_connect_error());
}

// Verificar se o formulário foi enviado
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Obter o ID do curso a ser excluído
    $idfinanceiro = isset($_POST['idfinanceiro']) ? intval($_POST['idfinanceiro']) : null;

    // Validar o ID do curso
    if (!empty($idfinanceiro) && is_numeric($idfinanceiro)) {
        // Construir a consulta SQL para exclusão
        $sql = "DELETE FROM tabfinanceiro WHERE idfinanceiro = $idfinanceiro";

        // Executar a consulta
        if (mysqli_query($conn, $sql)) {
            // Redirecionar de volta após o sucesso
            header('Location: indivfinanceiro.php?status=deleted');
            exit();
        } else {
            echo "Erro ao excluir a mensalidade " . mysqli_error($conn);
        }
    } else {
        echo "ID inválido. Não foi possível excluir este financeiro.";
    }
}

// Fechar a conexão
mysqli_close($conn);
?>
