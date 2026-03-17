<?php
include '../include.php';

// Verificar conexão
if (!$conn) {
    die("Erro ao conectar com o banco de dados: " . mysqli_connect_error());
}

// Verificar se o formulário foi enviado
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Obter o ID do curso a ser excluído
    $idturma = isset($_POST['idturma']) ? intval($_POST['idturma']) : null;

    // Validar o ID do curso
    if (!empty($idturma) && is_numeric($idturma)) {
        // Construir a consulta SQL para exclusão
        $sql = "DELETE FROM turmas WHERE idturma = $idturma";

        // Executar a consulta
        if (mysqli_query($conn, $sql)) {
            // Redirecionar de volta após o sucesso
            header('Location: turmas.php?status=deleted');
            exit();
        } else {
            echo "Erro ao excluir a turma " . mysqli_error($conn);
        }
    } else {
        echo "ID inválido. Não foi possível excluir a turma.";
    }
}

// Fechar a conexão
mysqli_close($conn);
?>
