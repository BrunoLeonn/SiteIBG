<?php
session_start();

if (!isset($_GET['idturma'])) {
    die("Erro: Nenhuma turma foi selecionada.");
}

// Salva a turma na sessão
$_SESSION['turmasel'] = intval($_GET['idturma']);

// Redireciona para listaturmaprof.php
header("Location: listaturmaprof.php");
exit;
