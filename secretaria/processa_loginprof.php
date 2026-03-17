<?php 

include '../include.php'; // Certifique-se de que a conexão `$conn` está definida corretamente

// Verifica se os campos foram enviados pelo formulário
if (isset($_POST['idprof'], $_POST['usuario'], $_POST['senha'])) {
    // Filtra e escapa os dados
    $idprof = mysqli_real_escape_string($conn, trim($_POST['idprof']));
    $login = mysqli_real_escape_string($conn, trim($_POST['usuario']));
    $senha = mysqli_real_escape_string($conn, trim($_POST['senha']));

    // Verifica se os campos não estão vazios
    if (!empty($idprof) && !empty($login) && !empty($senha)) {
        // Usa prepared statement para maior segurança
        $sqllog = "UPDATE professores SET login = ?, senha = ? WHERE idprof = ?";
        $stmt = mysqli_prepare($conn, $sqllog);
        
        if ($stmt) {
            // Associa os parâmetros e executa a query
            mysqli_stmt_bind_param($stmt, "ssi", $login, $senha, $idprof);
            $executa = mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);

            if ($executa) {
                // Redireciona somente após sucesso
                header("Location: prof.php");
                exit;
            } else {
                echo "Erro ao atualizar os dados.";
            }
        } else {
            echo "Erro na preparação da consulta.";
        }
    } else {
        echo "Todos os campos são obrigatórios.";
    }
} else {
    echo "Dados não recebidos.";
}
?>
