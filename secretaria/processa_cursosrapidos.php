<?php
session_start();
include '../include.php';
mysqli_set_charset($conn, "utf8");

// Apenas POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Método inválido.");
}

// Sanitização básica
$nomealuno   = mysqli_real_escape_string($conn, $_POST['nomealuno']);
$idcurso     = mysqli_real_escape_string($conn, $_POST['curso']);
$curso       = mysqli_real_escape_string($conn, $_POST['nomecurso']);
$valorcurso  = mysqli_real_escape_string($conn, $_POST['valorcurso']);
$cpf         = mysqli_real_escape_string($conn, $_POST['cpf']);
$rg          = mysqli_real_escape_string($conn, $_POST['rg']);
$email       = mysqli_real_escape_string($conn, $_POST['email']);
$whatsapp    = mysqli_real_escape_string($conn, $_POST['whatsapp']); // estava faltando

// Senha = 4 primeiros dígitos do CPF
$cpf_limpo = preg_replace('/\D/', '', $cpf);
$senha     = substr($cpf_limpo, 0, 4);

// --------------------------------------------
//  INSERT na tabaluno (agora sem duplicação)
// --------------------------------------------
$sql = "
INSERT INTO tabaluno 
(
    nomealuno,
    curso,
    idcurso,
    valorcurso,
    cpf,
    rg,
    email,
    fone,
    status,
    login,
    tipocurso,
    senha
) VALUES (
    '$nomealuno',
    '$curso',
    '$idcurso',
    '$valorcurso',
    '$cpf',
    '$rg',
    '$email',
    '$whatsapp',
    'Ativo',
    '$email',
    'rapido',
    '$senha'
)
";



if (!mysqli_query($conn, $sql)) {
    die("Erro ao inserir aluno: " . mysqli_error($conn));
}

// --------------------------------------------
// Sessão (opcional)
// --------------------------------------------
$idaluno = mysqli_insert_id($conn); // CORRIGIDO — antes nem existia!
$_SESSION['idaluno'] = $idaluno;
$_SESSION['idcurso'] = $idcurso;

// Redireciona
header("Location: cursosrapidos.php");
exit;

?>
