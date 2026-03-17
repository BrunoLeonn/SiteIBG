<?php
// Conexão com o banco
include("../include.php"); // substitua pelo seu arquivo de conexão

if (isset($_POST['idfinanceiro'])) {
    $id = intval($_POST['idfinanceiro']);

    $sql = "UPDATE tabfinanceiro 
            SET status = 'pendente', datapgto = NULL, valorpago = NULL, formapgto = NULL, tipobaixa = NULL
            WHERE idfinanceiro = ?";
    
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            // Recupera filtros para manter na volta
            $busca = isset($_POST['filtro_aluno']) ? urlencode($_POST['filtro_aluno']) : '';
            $status = isset($_POST['filtro_status']) ? urlencode($_POST['filtro_status']) : '';

            header("Location: financeiro.php?busca={$busca}&buscastatus={$status}");
            exit;
        } else {
            echo "Erro ao estornar: " . $stmt->error;
        }
        $stmt->close();
    } else {
        echo "Erro na preparação: " . $conn->error;
    }
}

$conn->close();
?>
