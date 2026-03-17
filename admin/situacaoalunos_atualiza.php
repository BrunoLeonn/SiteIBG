<?php 
include '../include.php';
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
// Verificar se os dados esperados foram recebidos
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verificar se os campos foram definidos
    if (isset($_POST['idaluno'], $_POST['situacao'])) {
        // Sanitizar e validar os dados
        $idaluno = intval($_POST['idaluno']); // assumindo que idaluno é inteiro
        $situacao = trim($_POST['situacao']);

        // Verifica se o valor da situação é válido (valores esperados)
        $situacoesValidas = ['Ativo', 'Trancado', 'Tranferido', 'Cancelada'];
        if (!in_array($situacao, $situacoesValidas)) {
            die('Situação inválida.');
        }

        // Preparar statement para evitar SQL Injection
        $stmt = $conn->prepare("UPDATE tabaluno SET status = ? WHERE idaluno = ?");
        if ($stmt) {
            $stmt->bind_param("si", $situacao, $idaluno);
            $stmt->execute();
            $stmt->close();
        } else {
            // Se falhar a preparação da query
            die("Erro na preparação da consulta: " . $conn->error);
        }

        // Redireciona após a operação
        header('Location: alunos.php');
        exit;
    } else {
        die("Dados incompletos.");
    }
} else {
    die("Requisição inválida.");
}
?>
