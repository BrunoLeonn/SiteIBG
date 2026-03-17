<?php
// Configuração do banco de dados
include 'include.php';

// Verificar se o formulário foi enviado
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Obter os dados do formulário
    $idproduto = $conn->real_escape_string($_POST['idproduto']);
    //$codinterno = $conn->real_escape_string($_POST['codinterno']);
    $categoria = $conn->real_escape_string($_POST['categoria']);
    $descricao = $conn->real_escape_string($_POST['descricao']);
    $undref = $conn->real_escape_string($_POST['undref']);
    $embalagem = $conn->real_escape_string($_POST['emb']); // Corrigido
    //$qtde = $conn->real_escape_string($_POST['qtde']);
    // Inserir dados na tabela
    $sql = "INSERT INTO tabproduto (idproduto, categoria, descricao, undref, embalagem)
            VALUES ('$idproduto', '$categoria', '$descricao', '$undref', '$embalagem')";

    if ($conn->query($sql) === TRUE) {
        // Redirecionar após a inserção
        header('Location: estoque.php');
        exit();
    } else {
        echo "Erro ao cadastrar o produto: " . $conn->error;
    }
}

// Fechar conexão
$conn->close();
?>
