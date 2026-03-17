<?php
include 'include.php';

if (isset($_GET['idpedido'])) {
    $idpedido = mysqli_real_escape_string($conn, $_GET['idpedido']);
    
    $sql = "DELETE FROM pedidos WHERE idpedido = '$idpedido'";
    
    if (mysqli_query($conn, $sql)) {
        // Redireciona de volta para a lista de pedidos após excluir
        header('Location: listapedidos.php');
    } else {
        echo "Erro ao excluir o pedido: " . mysqli_error($conn);
    }

    mysqli_close($conn);
} else {
    echo "ID do pedido não informado.";
}
?>
