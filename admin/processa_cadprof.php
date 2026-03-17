<?php 
error_reporting(E_ALL);
ini_set('display_errors', 1);

include '../include.php'; // Conexão com o banco de dados
mysqli_set_charset($conn, "utf8");


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Obtém os dados do formulário e sanitiza
    $nomeprof = mysqli_real_escape_string($conn, $_POST['nomeprof']);
    $cpf = mysqli_real_escape_string($conn, $_POST['cpf']);
    $rg = mysqli_real_escape_string($conn, $_POST['rg']);
    $nascimento = mysqli_real_escape_string($conn, $_POST['nascimento']);
    $endereco = mysqli_real_escape_string($conn, $_POST['endereco']);
    $bairro = mysqli_real_escape_string($conn, $_POST['bairro']);
    $cidade = mysqli_real_escape_string($conn, $_POST['cidade']);
    $estado = mysqli_real_escape_string($conn, $_POST['estado']);
    $cep = mysqli_real_escape_string($conn, $_POST['cep']);
    $email = mysqli_real_escape_string($conn, $_POST['emailprof']);
    $fone = mysqli_real_escape_string($conn, $_POST['foneprof']);

    // Prepara a query para inserir na tabela professores
    $sql = "INSERT INTO professores (nomeprof, cpf, rg, nasc,end, bairro, cidade, estado, cep, emailprof, foneprof,login,senha) 
            VALUES ('$nomeprof', '$cpf', '$rg', '$nascimento','$endereco', '$bairro', '$cidade', '$estado', '$cep', 
			'$email', '$fone','$email','1234')";

    // Executa a query de inserção
    if (mysqli_query($conn, $sql)) {
        // Obtém o id do professor recém-inserido
        $idprof = mysqli_insert_id($conn);

       
			

            // Redirecionar após sucesso
            header("Location: prof.php?cadastro=sucesso");
            exit;
        
    } else {
        echo "Erro ao cadastrar o professor: " . mysqli_error($conn);
    }
} else {
    echo "Dados não recebidos.";
}


?>
