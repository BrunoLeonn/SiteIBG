<?php
include '../include.php';
mysqli_set_charset($conn, "utf8");

// Verificar conexão
if (!$conn) {
    die("Erro ao conectar com o banco de dados: " . mysqli_connect_error());
}

// Verificar se o formulário foi enviado
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Obter dados do formulário
    $nomecurso = isset($_POST['nomecurso']) ? mysqli_real_escape_string($conn, trim($_POST['nomecurso'])) : null;
   $valorcurso = isset($_POST['valorcurso']) ? mysqli_real_escape_string($conn, trim($_POST['valorcurso'])) : null;

    // Validar os dados
    if (!empty($nomecurso) && !empty($valorcurso) && is_numeric($valorcurso)) {
        // Construir a consulta SQL
        $sql = "INSERT INTO cursos (nomecurso,valorcurso) VALUES ('$nomecurso','$valorcurso')";

        // Executar a consulta
        if (mysqli_query($conn, $sql)) {
            // Redirecionar de volta após o sucesso
            header('Location: cursos.php?status=success');
            exit();
        } else {
            echo "Erro ao inserir o curso: " . mysqli_error($conn);
        }
    } else {
        echo "Dados inválidos. Por favor, preencha todos os campos corretamente.";
    }
}

// Fechar a conexão
mysqli_close($conn);

// Redirecionar de volta caso algo dê errado
//header('Location: cursos.php?status=error');
//exit();
?>
