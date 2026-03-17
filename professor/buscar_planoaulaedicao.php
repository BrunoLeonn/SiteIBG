<?php
include 'include.php'; // Arquivo de conexão com o banco

if (isset($_POST['idplano'])) {
    $idplano = $_POST['idplano'];
    
    $sql = "SELECT * FROM planosaula WHERE idplano = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $idplano);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        echo json_encode($row);
    } else {
        echo json_encode(["erro" => "Plano de aula não encontrado"]);
    }
    
    $stmt->close();
    $conn->close();
}
?>
