<?php
session_start();
include '../include.php';
mysqli_set_charset($conn, "utf8");
var_dump($_POST['curso'];
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $idprof = isset($_POST['idprof']) ? (int)$_POST['idprof'] : 0;
    $cursos = isset($_POST['curso']) ? $_POST['curso'] : []; // IDs dos cursos
    $nomecursos = isset($_POST['nomecurso']) ? $_POST['nomecurso'] : ''; // Nomes dos cursos (string)

    if (empty($cursos) || empty($nomecursos)) {
        die("Erro: Nenhum curso selecionado.");
    }

    // Converter nomecursos para array (caso venha como string)
    if (is_string($nomecursos)) {
        $nomecursos = explode(',', $nomecursos);
    }

    // Limpar e formatar os dados
    $idcursos_string = implode(',', array_map('intval', $cursos));
    $nomecursos_string = implode(',', array_map('trim', array_map('htmlspecialchars', $nomecursos)));

    // Recuperar os cursos já existentes (para adicionar aos novos, sem sobrescrever)
    $sqlAtual = "SELECT idcurso, curso FROM professores WHERE idprof = $idprof";
    $resAtual = mysqli_query($conn, $sqlAtual);
    $dados = mysqli_fetch_assoc($resAtual);

    $ids_atuais = !empty($dados['idcurso']) ? explode(',', $dados['idcurso']) : [];
    $nomes_atuais = !empty($dados['curso']) ? explode(',', $dados['curso']) : [];

    // Mesclar com os atuais e remover duplicatas
    $ids_finais = array_unique(array_merge($ids_atuais, $cursos));
    $nomes_finais = array_unique(array_merge($nomes_atuais, $nomecursos));

    // Limpeza final
    $ids_finais = array_filter(array_map('intval', $ids_finais));
    $nomes_finais = array_filter(array_map('trim', $nomes_finais));

    // Reconvertendo para string
    $idcurso_final = implode(',', $ids_finais);
    $nomecurso_final = implode(',', array_map('htmlspecialchars', $nomes_finais));

    // Atualizar banco
    $sqlupdate = "UPDATE professores SET idcurso = '$idcurso_final', curso = '$nomecurso_final' WHERE idprof = $idprof";
    $resupdate = mysqli_query($conn, $sqlupdate);

    if (!$resupdate) {
        die("Erro na atualização: " . mysqli_error($conn));
    }

    mysqli_close($conn);
    header('Location: prof.php');
    exit;
}
?>
