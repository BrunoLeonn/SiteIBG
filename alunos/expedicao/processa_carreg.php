<?php
// Inclua o arquivo de conexão com o banco de dados
include 'include.php';

// Verifique se o formulário foi enviado
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
	
    // Verifique se os campos necessários estão definidos
    if (isset($_POST['cprod']) && isset($_POST['produtoQuantidade'])) {
        // Itere sobre os produtos enviados
        foreach ($_POST['cprod'] as $index => $idproduto) {
            // Obtenha a quantidade correspondente
            $qtde = $_POST['produtoQuantidade'][$index];
           $idpedido = $_POST['idpedido'];
            // Escape os valores para evitar injeção de SQL
            $idproduto = mysqli_real_escape_string($conn, $idproduto);
            $qtde = mysqli_real_escape_string($conn, $qtde);

            // Atualize a quantidade do produto na tabela
            $sql = "UPDATE tabproduto SET qtde = qtde - '$qtde'  WHERE idproduto = '$idproduto'";
            if (!mysqli_query($conn, $sql)) {
                echo "Erro ao atualizar o produto ID $idproduto: " . mysqli_error($conn);
            }
        }
        echo '';
    } else {
        echo "Dados do formulário incompletos.";
    }
} else {
    echo "Método de requisição inválido.";
}

$sqlstatus = "Update pedidos Set acomp = 'Carregado' Where idpedido = '$idpedido' ";
$resstatus = mysqli_query($conn,$sqlstatus);
header('Location:listapedidos.php');
// Feche a conexão com o banco de dados
mysqli_close($conn);
?>
