<?php
// Inclua o arquivo de conexão com o banco de dados
include 'include.php';
var_dump($idpedido);
// Verifique se o formulário foi enviado
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Verifique se os campos necessários estão definidos
    if (isset($_POST['cprod']) && isset($_POST['produtoQuantidade']) && isset($_POST['idpedido'])) {
        
        // Obtenha o idpedido de forma única fora do loop
        $idpedido = mysqli_real_escape_string($conn, $_POST['idpedido']);

        // Itere sobre os produtos enviados
        foreach ($_POST['cprod'] as $index => $idproduto) {
            // Obtenha a quantidade correspondente
            $qtde = $_POST['produtoQuantidade'][$index];

            // Escape os valores para evitar injeção de SQL
            $idproduto = mysqli_real_escape_string($conn, $idproduto);
            $qtde = mysqli_real_escape_string($conn, $qtde);

            // Atualize a quantidade do produto na tabela, limitando ao idpedido
            $sql = "UPDATE tabproduto 
                    SET qtde = qtde - '$qtde'  
                    WHERE idproduto = '$idproduto' AND idpedido = '$idpedido'";

            if (!mysqli_query($conn, $sql)) {
                echo "Erro ao atualizar o produto ID $idproduto: " . mysqli_error($conn);
            }
        }

        // Atualizar o status do pedido para 'Carregado'
        $sqlstatus = "UPDATE pedidos SET acomp = 'Carregado' WHERE idpedido = '$idpedido'";
        if (!mysqli_query($conn, $sqlstatus)) {
            echo "Erro ao atualizar o status do pedido: " . mysqli_error($conn);
        } else {
            // Redirecionar após a atualização bem-sucedida
            header('Location: listapedidos.php');
            exit();
        }
    } else {
        echo "Dados do formulário incompletos.";
    }
} else {
    echo "Método de requisição inválido.";
}

// Feche a conexão com o banco de dados
mysqli_close($conn);
?>
