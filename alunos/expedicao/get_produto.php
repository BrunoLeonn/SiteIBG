<?php
include 'include.php'; // Conexão com o banco de dados

if (isset($_GET['idproduto'])) {
    $idproduto = intval($_GET['idproduto']); // Obtém o ID enviado por GET

    // Consulta o banco de dados
    $sql = "SELECT idproduto AS id,categoria, descricao, undref, emb FROM tabproduto WHERE idproduto = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $idproduto);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $produto = $result->fetch_assoc();
        echo json_encode($produto); // Retorna os dados do produto como JSON
    } else {
        echo json_encode(["error" => "Produto não encontrado."]);
    }

    $stmt->close();
} else {
    echo json_encode(["error" => "ID do produto não fornecido."]);
}

$conn->close();
?>
