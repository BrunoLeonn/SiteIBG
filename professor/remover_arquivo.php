<?php
include 'include.php';

if (isset($_GET['arquivo']) && isset($_GET['idplano'])) {
    $arquivo = $_GET['arquivo'];
    $idplano = $_GET['idplano'];

    // Remove o arquivo do servidor
    if (file_exists($arquivo)) {
        unlink($arquivo);
    }

    // Atualiza o banco para remover o arquivo
    $sql = "SELECT pathmaterial FROM plano_aula WHERE idplano = '$idplano'";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);
    
    if ($row) {
        $arquivos = explode(',', $row['pathmaterial']);
        $arquivos = array_diff($arquivos, [$arquivo]); // Remove o arquivo da lista
        
        $novo_path = implode(',', $arquivos);
        $updateSql = "UPDATE plano_aula SET pathmaterial = '$novo_path' WHERE idplano = '$idplano'";
        mysqli_query($conn, $updateSql);
    }

    header("Location: indexprof.php?id=$idplano"); // Redireciona de volta para edição
    exit;
}
?>
