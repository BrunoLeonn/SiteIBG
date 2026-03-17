<?php
include 'include.php'; // Conexão com o banco de dados

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cprod = $_POST['cprod'] ?? '';

    if (!empty($cprod)) {
        // Consulta para buscar o produto
    $sql = "SELECT descricao,undref,qtde,categoria  FROM tabproduto WHERE idproduto = '$cprod' LIMIT 1";
    $result = mysqli_query($conn, $sql);
       

        if ($result->num_rows > 0) {
            $produto = $result->fetch_assoc();
            echo json_encode($produto); // Retorna o resultado em JSON
        } else {
            echo json_encode(null); // Retorna null se o produto não for encontrado
        }
    } else {
        echo json_encode(["error" => "Código de produto vazio"]); // Mensagem de erro
    }
}
?>
