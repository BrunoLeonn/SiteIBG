<?php
// Configuração do banco de dados
include 'include.php';

if ($conn->connect_error) {
    die('Erro de conexão: ' . $conn->connect_error);
}

if (isset($_POST['idproduto'])) {
    $idproduto = $_POST['idproduto'];
    $stmt = $conn->prepare("SELECT nomeproduto FROM tabproduto WHERE idproduto = ?");
    $stmt->bind_param('i', $idproduto);
    $stmt->execute();
    $stmt->bind_result($nomeproduto, $preco);

    if ($stmt->fetch()) {
        echo json_encode(['descricao' => $descricao);
    } else {
        echo json_encode(['erro' => 'Produto não encontrado']);
    }

    $stmt->close();
}

$conn->close();
?>
