<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Conectar ao banco de dados
    include 'include.php';

    // Proteger os dados recebidos
    $dataentrega = mysqli_real_escape_string($conn, $_POST['dataentrega']);
    $cliente = mysqli_real_escape_string($conn, $_POST['cliente']);
    $cnpjcliente = mysqli_real_escape_string($conn, $_POST['cnpjcliente']);
    $rota = mysqli_real_escape_string($conn, $_POST['rota']);
    $idpedido = mysqli_real_escape_string($conn, $_POST['idpedido']); // Receber o ID do pedido via POST

    // Atualizar pedido
    $sql = "UPDATE pedidos 
            SET dataentrega = '$dataentrega', 
                nomecliente = '$cliente', 
                cnpjcliente = '$cnpjcliente', 
                rota = '$rota', 
                acomp = 'Alterado' 
            WHERE idpedido = '$idpedido'";

    $resNota = mysqli_query($conn, $sql);
    if (!$resNota) {
        die("Erro ao editar o pedido: " . mysqli_error($conn));
    }

    // Atualizar itens do pedido
    for ($i = 0; $i < count($_POST['cprod']); $i++) {
        $cprod = mysqli_real_escape_string($conn, $_POST['cprod'][$i]);
        $descricao = mysqli_real_escape_string($conn, $_POST['produtoDescricao'][$i]);
        $quantidade = mysqli_real_escape_string($conn, $_POST['produtoQuantidade'][$i]);
        $unidade = mysqli_real_escape_string($conn, $_POST['produtoUnidade'][$i]);

        $sqlprod = "UPDATE tabitenspedido 
                    SET codigoproduto = '$cprod', 
                        descricaoproduto = '$descricao', 
                        qtdevendida = '$quantidade', 
                        undref = '$unidade' 
                    WHERE idpedido = '$idpedido'";

        $resprod = mysqli_query($conn, $sqlprod);
        if (!$resprod) {
            die("Erro ao atualizar item no pedido: " . mysqli_error($conn));
        }
    }

    // Fechar a conexão com o banco de dados
    mysqli_close($conn);

    // Redirecionar para a página de entrada
    header('Location: listapedidos.php');
    exit();
}
?>
