<?php
include '../include.php'; // Certifique-se de incluir sua conexão ao banco

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["idplano"])) {
    $idplano = $_POST["idplano"];

    $sql = "DELETE FROM plano_aula WHERE idplano = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $idplano);

    if ($stmt->execute()) {
        echo "success";
    } else {
        echo "error";
    }

    $stmt->close();
    $conn->close();
}
?>
