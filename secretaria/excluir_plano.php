<?php
include '../include.php';

// Verificar conexão
if (!$conn) {
    die("Erro ao conectar com o banco de dados: " . mysqli_connect_error());
}

// Verificar se o formulário foi enviado
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Obter o ID do curso a ser excluído
    $idplano = isset($_POST['idplano']) ? intval($_POST['idplano']) : null;

    // Validar o ID do curso
    if (!empty($idplano) && is_numeric($idplano)) {
        // Construir a consulta SQL para exclusão
        $sql = "DELETE FROM plano_aula WHERE idplano = $idplano";

        // Executar a consulta
        if (mysqli_query($conn, $sql)) {
            // Redirecionar de volta após o sucesso
            header('Location: cronograma.php');
            exit();
        } else {
            echo "Erro ao excluir o curso: " . mysqli_error($conn);
        }
    } else {
        echo "ID inválido. Não foi possível excluir o curso.";
    }
}

// Fechar a conexão
mysqli_close($conn);
?>
