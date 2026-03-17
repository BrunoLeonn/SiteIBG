<?php
include '../include.php';
mysqli_set_charset($conn, "utf8");

// Verifica conexão
if (!$conn) {
    die("Erro de conexão: " . mysqli_connect_error());
}

// Coletando e escapando os dados
$idaluno = mysqli_real_escape_string($conn, $_POST['idaluno']);
$nomealuno = mysqli_real_escape_string($conn, $_POST['nomealuno']);
$turno = mysqli_real_escape_string($conn, $_POST['turno']);
$cpf = mysqli_real_escape_string($conn, $_POST['cpf']);
$rg = mysqli_real_escape_string($conn, $_POST['rg']);
$endereco = mysqli_real_escape_string($conn, $_POST['endereco']);
$bairro = mysqli_real_escape_string($conn, $_POST['bairro']);
$estado = mysqli_real_escape_string($conn, $_POST['estado']);
$nasc = mysqli_real_escape_string($conn, $_POST['nascimento']); // ✅ name="nasc"
$curso_id = mysqli_real_escape_string($conn, $_POST['curso']); // ID do curso
$nomecurso = mysqli_real_escape_string($conn, $_POST['nomecurso']);
$sexo = mysqli_real_escape_string($conn, $_POST['sexo']);
$fone = mysqli_real_escape_string($conn, $_POST['fone']);
$email = mysqli_real_escape_string($conn, $_POST['email']);
$estcivil = mysqli_real_escape_string($conn, $_POST['estcivil']);
$profissao = mysqli_real_escape_string($conn, $_POST['profissao']);
$naturalidade = mysqli_real_escape_string($conn, $_POST['naturalidade']);
$cep = mysqli_real_escape_string($conn, $_POST['cep']);
$filiacao = mysqli_real_escape_string($conn, $_POST['filiacao']); 
$idturma = mysqli_real_escape_string($conn, $_POST['idturmaaltera']); 
$nometurma = mysqli_real_escape_string($conn, $_POST['nometurma']); 


// Converter nasc se for dd/mm/yyyy
if ($nasc && preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $nasc)) {
    $data = DateTime::createFromFormat('d/m/Y', $nasc);
    $nasc = $data ? $data->format('Y-m-d') : null;
}


$senha = substr(preg_replace('/\D/', '', $cpf), 0, 4);



$sql = "UPDATE tabaluno SET 
    nomealuno = '$nomealuno',
    idcurso = '$curso_id',
    turno = '$turno',
    cpf = '$cpf',
    rg = '$rg',
    endereco = '$endereco',
    bairro = '$bairro',
    cep = '$cep',
    estado = '$estado',
    nasc = '$nasc',
    sexo = '$sexo',
    fone = '$fone',
    email = '$email',
    estcivil = '$estcivil',
    profissao = '$profissao',
    filiacao = '$filiacao',
    curso = '$nomecurso',
    naturalidade = '$naturalidade',
    login = '$email',
    senha = '$senha',
	idturma = '$idturma',
	turma = '$nometurma'
 ";
 


// Finaliza a query com a condição WHERE
$sql .= " WHERE idaluno = '$idaluno'";

// Executa a query
$res = mysqli_query($conn, $sql);

// Verificação de erro
if (!$res) {
    die("Erro ao atualizar: " . mysqli_error($conn));
}
if (!empty($_POST['turma']))  {
    // Prepara a query para inserir na tabela boletim
    $sqlboletim = "UPDATE  boletim  Set idcurso = '$curso', curso='$nomecurso',idturma = '$idturma', turma = '$nometurma',
	turno = '$turno', anoletivo = YEAR(CURDATE()),filiacao = '$filiacao'  Where idaluno = '$idaluno' ";

    // Executa a query de inserção em boletim
    $resboletim = mysqli_query($conn, $sqlboletim);
}

// Redireciona após atualização
header('Location: alunos.php');
exit;

// Fecha conexão
mysqli_close($conn);
?>
