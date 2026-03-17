<?php
// Conexão com o banco de dados
include '../include.php';

if ($conn->connect_error) {
    die("Erro de conexão: " . $conn->connect_error);
}

// Pegando o ID da turma via GET ou outra forma segura
$idturma = isset($_GET['idturma']) ? intval($_GET['idturma']) : 0;

if ($idturma > 0) {
    // Buscar alunos
    $sql_alunos = "SELECT idaluno, nomealuno FROM tabaluno WHERE idturma = ?";
    $stmt_alunos = $conn->prepare($sql_alunos);
    $stmt_alunos->bind_param("i", $idturma);
    $stmt_alunos->execute();
    $result_alunos = $stmt_alunos->get_result();

    // Buscar professores
    $sql_professores = "SELECT idprof, nomeprof FROM professores WHERE idturma = ?";
    $stmt_professores = $conn->prepare($sql_professores);
    $stmt_professores->bind_param("i", $idturma);
    $stmt_professores->execute();
    $result_professores = $stmt_professores->get_result();

    echo "<h5>Alunos:</h5>";
    if ($result_alunos->num_rows > 0) {
        echo "<ul>";
        while ($aluno = $result_alunos->fetch_assoc()) {
            echo "<li>" . htmlspecialchars($aluno['nomealuno']) . "</li>";
        }
        echo "</ul>";
    } else {
        echo "<p>Nenhum aluno encontrado.</p>";
    }

    echo "<h5>Professores:</h5>";
    if ($result_professores->num_rows > 0) {
        echo "<ul>";
        while ($professor = $result_professores->fetch_assoc()) {
            echo "<li>" . htmlspecialchars($professor['nomeprof']) . "</li>";
        }
        echo "</ul>";
    } else {
        echo "<p>Nenhum professor encontrado.</p>";
    }
}

$conn->close();
?>
