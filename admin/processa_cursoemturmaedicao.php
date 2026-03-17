<?php
session_start();
include '../include.php'; // Conexão com o banco
mysqli_set_charset($conn, "utf8");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Verifica se os dados foram recebidos corretamente
    if (!isset($_POST['idturma']) || !isset($_POST['curso'])) {
        die("Erro: Dados insuficientes.");
    }

    // Obtém os valores do POST e protege contra SQL Injection
    $idturma = intval($_POST['idturma']); // Garante que é um número
    $curso = $_POST['curso']; // Pode ser um array

    // Debug
    var_dump($idturma);
    var_dump($curso);

    // Se o array de curso estiver vazio, encerra o script
    if (empty($curso)) {
        die("Erro: Nenhuma turma selecionada.");
    }

    // Converte os valores do array para inteiros e separa por vírgula
    $curso_string = implode(',', array_map('intval', $curso));

    // Monta a query SQL corretamente
    $sqlupdate = "UPDATE turmas SET idcurso = '$curso_string' WHERE idturma = $idturma";

    // Executa a query e verifica erro
    if (!mysqli_query($conn, $sqlupdate)) {
        die("Erro na atualização: " . mysqli_error($conn));
    }

    // Fecha a conexão
    mysqli_close($conn);

    // Redireciona para a página desejada
    header('Location: turmas.php');
    exit();
}
?>
