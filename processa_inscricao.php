<?php
include 'include.php';
mysqli_set_charset($conn, "utf8mb4");
// Verifica se o formulário foi enviado via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Obtém os dados do formulário
    $nome = $_POST['nome'] ?? '';
    $fone = $_POST['fone'] ?? '';
    $curso = $_POST['curso'] ?? '';
    $mensagem = $_POST['mensagem'] ?? '';

    // Valida os dados para evitar inserção de dados maliciosos
    $nome = htmlspecialchars(strip_tags($nome));
    $fone = htmlspecialchars(strip_tags($fone));
    $curso = htmlspecialchars(strip_tags($curso));
    $mensagem = htmlspecialchars(strip_tags($mensagem));

    // Prepara a query para inserção dos dados
    $sql = "INSERT INTO tabinscricoes (datareg,nome, fone, curso, mensagem,status) VALUES (CURDATE(),'$nome','$fone','$curso','$mensagem','Aberto')";
    $res = mysqli_query($conn,$sql)or     die("Erro na execução da query: " . mysqli_error($conn));;

    // Executa a query e verifica se a inserção foi bem-sucedida
    if ($res) {
        echo "Inscrição realizada com sucesso!";
		header('Location:index.html');
    } else {
        echo "Erro ao realizar inscrição.";
		header('Location:index.html');
    }
}

?>
