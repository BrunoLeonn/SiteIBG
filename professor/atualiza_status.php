<?php
include("include.php");
mysqli_set_charset($conn, "utf8");

if (isset($_POST['iddisciplina']) && isset($_POST['idturma'])) {
    $iddisciplina = intval($_POST['iddisciplina']);
    $idturma = intval($_POST['idturma']);

    $sql = "UPDATE plano_aula 
            SET statusplano = 'Diário Entregue' 
            WHERE iddisciplina = $iddisciplina AND idturma = '$idturma'";

    $res = mysqli_query($conn, $sql);

    if ($res) {
        echo "ok";
    } else {
        echo "Erro ao atualizar: " . mysqli_error($conn);
    }
} else {
    echo "Parâmetros incompletos.";
}

mysqli_close($conn);
exit;
