<?php
include("../include.php");
mysqli_set_charset($conn, "utf8");

if (isset($_POST['idplano'])) {
    $idplano = intval($_POST['idplano']);
    var_dump($idplano);

    // 1. Buscar os dados da linha original para obter iddisciplina, idturma, idcurso
    $sql_select = "SELECT iddisciplina, idturma, idcurso FROM plano_aula WHERE idplano = $idplano LIMIT 1";
    $res_select = mysqli_query($conn, $sql_select);
    
    if ($res_select && mysqli_num_rows($res_select) > 0) {
        $row = mysqli_fetch_assoc($res_select);
        $iddisciplina = $row['iddisciplina'];
        $idturma = $row['idturma'];
        $idcurso = $row['idcurso'];

        // 2. Atualizar TODAS as linhas com os mesmos iddisciplina, idturma, idcurso
        $sql_update = "UPDATE plano_aula 
                       SET statusplano = 'Diário não entregue' 
                       WHERE iddisciplina = $iddisciplina 
                         AND idturma = $idturma 
                         AND idcurso = $idcurso";

        $res_update = mysqli_query($conn, $sql_update);

        if ($res_update) {
            echo "Status atualizado para todas as aulas da disciplina/turma/curso.";
        } else {
            echo "Erro ao atualizar: " . mysqli_error($conn);
        }
    } else {
        echo "Plano de aula não encontrado.";
    }
}

mysqli_close($conn);
header('Location: cronograma.php');
exit; // Sempre use exit após header para evitar execução adicional
?>