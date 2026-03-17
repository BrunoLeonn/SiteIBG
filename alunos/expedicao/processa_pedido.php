<?php if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Conectar ao banco de dados
    include 'include.php';

    // Proteger os dados recebidos
    $dataentrega = mysqli_real_escape_string($conn, $_POST['dataentrega']);
    $cliente = mysqli_real_escape_string($conn, $_POST['cliente']);
    $cnpjcliente = mysqli_real_escape_string($conn, $_POST['cnpjcliente']);
    $rota = mysqli_real_escape_string($conn, $_POST['rota']);
    $ncaixa = mysqli_real_escape_string($conn, $_POST['ncaixa']);

    // Inserir o pedido
    $sql = "INSERT INTO pedidos (dataemissao, nomecliente, cnpjcliente, dataentrega, rota, acomp) 
            VALUES (CURDATE(), '$cliente', '$cnpjcliente', '$dataentrega', '$rota', 'Separação')";
    $resNota = mysqli_query($conn, $sql);

    if (!$resNota) {
        die("Erro ao inserir pedido: " . mysqli_error($conn));
    }

    // Recuperar o ID do pedido recém-inserido
    $idpedido = mysqli_insert_id($conn);

    if (isset($_POST['cprod']) && is_array($_POST['cprod'])) {
        for ($i = 0; $i < count($_POST['cprod']); $i++) {
            $cprod = mysqli_real_escape_string($conn, $_POST['cprod'][$i]);
            $descricao = mysqli_real_escape_string($conn, utf8_decode($_POST['produtoDescricao'][$i]));
            $quantidade = mysqli_real_escape_string($conn, $_POST['produtoQuantidade'][$i]);
            $unidade = mysqli_real_escape_string($conn, $_POST['produtoUnidade'][$i]);
			$categoria = mysqli_real_escape_string($conn, utf8_decode($_POST['produtoCategoria'][$i]));
            $sqlprod = "INSERT INTO tabitenspedido (codigoproduto, idpedido, descricaoproduto, qtdevendida, undref,datamov,categoria) 
                        VALUES ('$cprod', '$idpedido', '$descricao', '$quantidade', '$unidade',CURDATE(),'$categoria')";
            $resprod = mysqli_query($conn, $sqlprod);

            if (!$resprod) {
                die("Erro ao inserir item no pedido: " . mysqli_error($conn));
            }
        }
    }

    // Fechar a conexão com o banco de dados
    mysqli_close($conn);

    // Redirecionar para a página de lista de pedidos
    header('Location: listapedidos.php');
    exit();
}
?>