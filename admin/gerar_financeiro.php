<?php
session_start();
include '../include.php';

$usuario = $_SESSION['usuario'] ?? null;

// 🔒 Verifica se o usuário está autenticado
if (!$usuario) {
    $_SESSION['erro'] = "Usuário não autenticado. Faça login novamente.";
    header("Location: ../login.php");
    exit;
}

// 🔎 Só aceita POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['erro'] = "Acesso inválido.";
    header("Location: indivfinanceiro.php");
    exit;
}

// 📥 Recebe os dados
$nomealuno   = trim($_POST['nomealuno'] ?? '');
$idaluno     = trim($_POST['idaluno'] ?? '');
$valorcurso  = trim($_POST['valorcurso'] ?? '');
$qtdeparcelas= trim($_POST['qtdeparcelas'] ?? '');
$vencimento  = trim($_POST['vencimento'] ?? '');
$idcurso     = trim($_POST['idcurso'] ?? '');
$idturma     = trim($_POST['idturma'] ?? '');
$desconto = trim($_POST['desconto'] ?? '');

// 📌 Verificação de campos obrigatórios
if (!$idaluno || !$valorcurso || !$qtdeparcelas || !$vencimento || !$idcurso || !$idturma) {
    $_SESSION['erro'] = "⚠️ Dados incompletos. Verifique se não faltou preencher alguma informação no cadastro do aluno.";
    header("Location: indivfinanceiro.php");
    exit;
}

// Proteção contra SQL Injection
$idaluno     = mysqli_real_escape_string($conn, $idaluno);
$nomealuno   = mysqli_real_escape_string($conn, $nomealuno);
$valorcurso  = (float) $valorcurso;
$qtdeparcelas= (int) $qtdeparcelas;
$vencimento  = mysqli_real_escape_string($conn, $vencimento);
$idcurso     = (int) $idcurso;
$idturma     = (int) $idturma;
$desconto = (int)$desconto;

// Definir charset
mysqli_set_charset($conn, "utf8");

// 💰 Calcula valor de cada parcela
if ($qtdeparcelas <= 0) {
    $_SESSION['erro'] = "O número de parcelas deve ser maior que zero.";
    header("Location: indvfinanceiro.php");
    exit;
}

$valor_parcela = number_format($valorcurso / $qtdeparcelas, 2, '.', '');

// 🚀 Insere as parcelas no banco
for ($i = 0; $i < $qtdeparcelas; $i++) {
    $data_vencimento = date('Y-m-d', strtotime("+$i month", strtotime($vencimento)));

    $sql = "INSERT INTO tabfinanceiro 
            (idcurso, idturma, idaluno, nomealuno, vlparcela, nparcela, vencimento, status,desconto)
            VALUES ('$idcurso','$idturma','$idaluno','$nomealuno','$valor_parcela','" . ($i + 1) . "','$data_vencimento','Pendente','$deconto')";

    if (!mysqli_query($conn, $sql)) {
        $_SESSION['erro'] = "Erro ao inserir parcela: " . mysqli_error($conn);
        header("Location: indivfinanceiro.php");
        exit;
    }
}

// 🔁 Guarda o aluno em sessão e redireciona
$_SESSION['idaluno'] = $idaluno;
$_SESSION['sucesso'] = "Parcelas geradas com sucesso!";
header("Location: indivfinanceiro.php");
exit;
