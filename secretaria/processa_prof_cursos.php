<?php
session_start();
include '../include.php';
mysqli_set_charset($conn, "utf8");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $idprof = isset($_POST['idprof']) ? (int)$_POST['idprof'] : 0;
    $cursos = isset($_POST['curso']) ? $_POST['curso'] : []; // IDs dos cursos
   

    if (empty($cursos)) {
        die("Erro: Nenhum curso selecionado.");
    }

    

    // Limpar e formatar os dados
    $idcursos_string = implode(',', array_map('intval', $cursos));
   

    // Recuperar os cursos já existentes (para adicionar aos novos, sem sobrescrever)
    $sqlAtual = "SELECT idcurso FROM professores WHERE idprof = $idprof";
    $resAtual = mysqli_query($conn, $sqlAtual);
    $dados = mysqli_fetch_assoc($resAtual);

    $ids_atuais = !empty($dados['idcurso']) ? explode(',', $dados['idcurso']) : [];
   

    // Mesclar com os atuais e remover duplicatas
    $ids_finais = array_unique(array_merge($ids_atuais, $cursos));
  

    // Limpeza final
    $ids_finais = array_filter(array_map('intval', $ids_finais));
 

    // Reconvertendo para string
    $idcurso_final = implode(',', $ids_finais);
   

    // Atualizar banco
    $sqlupdate = "UPDATE professores SET idcurso = '$idcurso_final' WHERE idprof = $idprof";
    $resupdate = mysqli_query($conn, $sqlupdate);

    if (!$resupdate) {
        die("Erro na atualização: " . mysqli_error($conn));
    }

    mysqli_close($conn);
    header('Location:prof.php');
    exit;
}
?>
