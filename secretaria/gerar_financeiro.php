<?php
session_start();
include '../include.php';

$usuario = $_SESSION['usuario'] ?? null;

// Verifica se o usuário está autenticado
if (!$usuario) {
    die('Usuário não autenticado.');
}
// Verifica se os dados necessários foram recebidos
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
	$nomealuno = $_POST['nomealuno'] ?? null;
    $idaluno = $_POST['idaluno'] ?? null;
    $valorcurso = $_POST['valorcurso'] ?? null;
    $qtdeparcelas = $_POST['qtdeparcelas'] ?? null;
    $vencimento = $_POST['vencimento'] ?? null;
	$idcurso = $_POST['idcurso'] ?? null;
	$idturma = $_POST['idturma'] ?? null;
	


    if (!$idaluno || !$valorcurso || !$qtdeparcelas || !$vencimento || !$idcurso || !$idturma) {
        die('Dados incompletos.Verifique se não faltou algum dado a ser preenchido no cadastro do aluno');
    }

    // Proteção contra SQL Injection
    $idaluno = mysqli_real_escape_string($conn, $idaluno);
    $valorcurso = mysqli_real_escape_string($conn, $valorcurso);
    $qtdeparcelas = (int) $qtdeparcelas;
    $vencimento = mysqli_real_escape_string($conn, $vencimento);
	$nomealuno = mysqli_real_escape_string($conn, $nomealuno);
	$idcurso = (int) $idcurso;
	$idturma = (int) $idturma;
	var_dump($idcurso);
	var_dump($idturma);
    // Definir charset para a conexão MySQL
    mysqli_set_charset($conn, "utf8");

    // Calcula o valor de cada parcela
    $valor_parcela = number_format($valorcurso / $qtdeparcelas, 2, '.', '');
	
	

    // Insere as parcelas no banco de dados
    for ($i = 0; $i < $qtdeparcelas; $i++) {
        $data_vencimento = date('Y-m-d', strtotime("+$i month", strtotime($vencimento)));

        $sql = "INSERT INTO tabfinanceiro (idcurso,idturma,idaluno,nomealuno, vlparcela, nparcela, vencimento,status)
                VALUES ('$idcurso','$idturma','$idaluno','$nomealuno', '$valor_parcela', '" . ($i + 1) . "', '$data_vencimento','Pendente')";

        if (!mysqli_query($conn, $sql)) {
            die("Erro ao inserir parcela: " . mysqli_error($conn));
        }
    }
   $_SESSION['idaluno'] = $idaluno;
header("Location: indivfinanceiro.php");
exit;


    echo "Parcelas geradas com sucesso!";
} else {
    die("Acesso inválido.");
}
?>
