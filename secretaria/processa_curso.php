<?php
include '../include.php';
mysqli_set_charset($conn, "utf8mb4");

// Verificar conexão
if (!$conn) {
    die("Erro ao conectar com o banco de dados: " . mysqli_connect_error());
}

// Verificar envio POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Recebendo dados
    $nomecurso  = trim($_POST['nomecurso'] ?? '');
    $valorcurso = trim($_POST['valorcurso'] ?? '');
    $cargahor   = trim($_POST['cargahor'] ?? '');
	$tipo   = trim($_POST['tipo'] ?? '');

    // ===== VALIDAÇÕES =====
    if ($nomecurso === '' || $valorcurso === '' || $cargahor === '') {
        die("Por favor, preencha todos os campos.");
    }

    if (!is_numeric($valorcurso)) {
        die("O valor do curso deve ser numérico.");
    }

    if (!is_numeric($cargahor)) {
        die("A carga horária deve ser um número inteiro.");
    }

    // ===== SQL SEGURO - PREPARED STATEMENT =====
    $sql = "INSERT INTO cursos (nomecurso, valorcurso, cargahor,tipocurso) 
            VALUES (?, ?, ?,?)";

    $stmt = mysqli_prepare($conn, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "sdis", $nomecurso, $valorcurso, $cargahor, $tipo);

        if (mysqli_stmt_execute($stmt)) {
            header("Location: cursos.php?status=success");
            exit();
        } else {
            echo "Erro ao inserir o curso: " . mysqli_error($conn);
        }

        mysqli_stmt_close($stmt);

    } else {
        die("Erro ao preparar a consulta.");
    }
}

mysqli_close($conn);
?>
