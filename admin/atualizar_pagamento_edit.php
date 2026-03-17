<?php
session_start();
include '../include.php';
mysqli_set_charset($conn, 'utf8mb4');

// Recebe os dados do formulário
$idfinanceiro = $_POST['idfinanceiro'] ?? null;
$idaluno      = $_POST['idaluno'] ?? null;
$nomealuno    = $_POST['nomealuno'] ?? null;
$vencimento   = $_POST['vencimento'] ?? null;
$datapgto     = $_POST['dataPagamento'] ?? null;
$valorparcela = (float)($_POST['valorparcela'] ?? 0);
$diasAtraso   = (int)($_POST['diasAtraso'] ?? 0);
$juros        = (float)($_POST['juros'] ?? 0);
$multa        = (float)($_POST['multa'] ?? 0);
$desconto     = (float)($_POST['desconto'] ?? 0);
$total        = (float)($_POST['valordevido'] ?? 0);
$formapgto    = $_POST['formaPagamento'] ?? null;

// Verificação básica
if (!$idfinanceiro || !$idaluno || !$datapgto) {
    $_SESSION['erro'] = '❌ Dados obrigatórios ausentes.';
    header('Location: indivfinanceiro.php');
    exit;
}

// Garante status
$status = 'Pago';

// Atualiza o registro no banco
$sql = "
    UPDATE tabfinanceiro 
    SET 
        datapgto    = ?,
        valorparcela = ?,
        diasatraso  = ?,
        juros       = ?,
        multa       = ?,
        desconto    = ?,
        valordevido = ?,
        valorpago   = ?,
        formapgto   = ?,
        status      = ?
    WHERE idfinanceiro = ?
";

$stmt = mysqli_prepare($conn, $sql);
if (!$stmt) {
    $_SESSION['erro'] = 'Erro ao preparar a atualização: ' . mysqli_error($conn);
    header('Location: indivfinanceiro.php');
    exit;
}

mysqli_stmt_bind_param(
    $stmt,
    'sdidddddssi',
    $datapgto,
    $valorparcela,
    $diasAtraso,
    $juros,
    $multa,
    $desconto,
    $total,
    $total,         // valorpago = total final
    $formapgto,
    $status,
    $idfinanceiro
);

if (mysqli_stmt_execute($stmt)) {
    $_SESSION['sucesso'] = '✅ Pagamento atualizado com sucesso.';
} else {
    $_SESSION['erro'] = '❌ Erro ao atualizar: ' . mysqli_stmt_error($stmt);
}

mysqli_stmt_close($stmt);

// Redireciona de volta com o aluno filtrado
if ($idaluno && $nomealuno) {
    echo "<form id='redirect' method='POST' action='indivfinanceiro.php'>
            <input type='hidden' name='idaluno' value='{$idaluno}'>
            <input type='hidden' name='nomealuno' value='{$nomealuno}'>
          </form>
          <script>document.getElementById('redirect').submit();</script>";
} else {
    header('Location: indivfinanceiro.php');
}

mysqli_close($conn);
exit;
?>
