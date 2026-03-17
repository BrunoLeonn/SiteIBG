<?php
include 'include.php';

if (isset($_POST['id'])) {
    $id = mysqli_real_escape_string($conn, $_POST['id']);
	$produto = mysqli_real_escape_string($conn, $_POST['produto']);
	$qtdetransf = mysqli_real_escape_string($conn, $_POST['qtdetransf']);
	
	$sqlprod = "Update tabproduto Set qtde = qtde - $qtdetransf Where idproduto = '$idproduto' ";
	$resprod = mysqli_query($conn,$sqlprod);
	
    
    $sql = "DELETE FROM transfestprod WHERE id = '$id'";
    
    if (mysqli_query($conn, $sql)) {
        // Redireciona de volta para a lista de pedidos após excluir
        header('Location: listaproducao.php');
    } else {
        echo "Erro ao excluir o pedido: " . mysqli_error($conn);
    }

    mysqli_close($conn);
} else {
    echo "ID do pedido não informado.";
}
?>