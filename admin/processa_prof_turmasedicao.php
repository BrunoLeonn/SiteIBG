<?php
session_start();
include '../include.php';
mysqli_set_charset($conn, "utf8");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $idprof = (int) ($_POST['idprof'] ?? 0);
    $novasTurmas = array_map('intval', $_POST['turma'] ?? []);
    $novosNomes = array_map('htmlspecialchars', explode(',', $_POST['nometurma'] ?? ''));

    if ($idprof === 0 || empty($novasTurmas)) {
        die("Erro: Dados incompletos.");
    }

    // Buscar turmas atuais associadas
    $sqlAtual = "SELECT idturma, turma FROM professores WHERE idprof = $idprof";
    $resAtual = mysqli_query($conn, $sqlAtual);
    $dados = mysqli_fetch_assoc($resAtual);

    $turmasAtuais = explode(',', $dados['idturma']);
    $nomesAtuais = explode(',', $dados['turma']);

    // Mesclar e remover duplicatas
    $turmasCombinadas = array_unique(array_merge($turmasAtuais, $novasTurmas));
    $nomesCombinados = array_unique(array_merge($nomesAtuais, $novosNomes));

    // Limpar espaços em branco
    $turmasCombinadas = array_filter(array_map('trim', $turmasCombinadas));
    $nomesCombinados = array_filter(array_map('trim', $nomesCombinados));

    // Atualizar banco
    $idsFinal = implode(',', $turmasCombinadas);
    $nomesFinal = implode(',', $nomesCombinados);

    $update = "UPDATE professores SET idturma = '$idsFinal', turma = '$nomesFinal' WHERE idprof = $idprof";
    $res = mysqli_query($conn, $update);

    if (!$res) {
        die("Erro ao atualizar: " . mysqli_error($conn));
    }

    mysqli_close($conn);
    header("Location:prof.php");
    exit;
}
?>
