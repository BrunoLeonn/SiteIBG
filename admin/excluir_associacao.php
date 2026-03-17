<?php
include '../include.php';

if (isset($_POST['idassocia'])) {
    $idassocia = (int)$_POST['idassocia']; // forçar inteiro, ou usar bind seguro abaixo

    // Usar prepared statement corretamente
    $stmt = $conn->prepare("DELETE FROM associaprof_disc WHERE idassocia = ?");
    if ($stmt === false) {
        die("Erro ao preparar statement: " . $conn->error);
    }

    $stmt->bind_param("i", $idassocia); // apenas 1 parâmetro inteiro
    $stmt->execute();
    $stmt->close();
}

mysqli_close($conn);
header('Location:turmas.php');
exit;
?>
