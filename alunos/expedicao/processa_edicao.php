<?php
// Configuração do banco de dados
include 'include.php';

// Verificar conexão
if ($conn->connect_error) {
    die("Erro na conexão com o banco de dados: " . $conn->connect_error);
}

// Verificar se o formulário foi enviado
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Obter os dados do formulário
	$idproduto = $conn->real_escape_string($_POST['idproduto']);
    $codinterno = $conn->real_escape_string($_POST['codinterno']);
    $categoria = $conn->real_escape_string($_POST['categoria']);
    $descricao = $conn->real_escape_string($_POST['descricao']);
    $undref = $conn->real_escape_string($_POST['undref']);
    $validade = $conn->real_escape_string($_POST['validade']);
	$emb = $conn->real_escape_string($_POST['emb']);

    // Inserir dados na tabela
    $sql = "UPDATE tabproduto (codinterno = '$codinterno' , categoria = '$categoria', descricao = '$descricao',undref = '$undref',
	validade = '$validade',embalagem = '$emb') Where idproduto = '$idproduto' ";

    if ($conn->query($sql) === TRUE) {
        echo "Produto cadastrado com sucesso!";
    } else {
        echo "Erro ao cadastrar o produto: " . $conn->error;
    }
}
 header('Location:estoque.php');

// Fechar conexão
$conn->close();
?>
