<?php
include '../include.php';
mysqli_set_charset($conn, "utf8");
// Verificar conexão
if (!$conn) {
    die("Erro ao conectar com o banco de dados: " . mysqli_connect_error());
}

// Verificar se o formulário foi enviado
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Obter dados do formulário e sanitizar
    $nometurma = isset($_POST['nometurma']) ? trim($_POST['nometurma']) : '';
    $idturma = isset($_POST['idturma']) ? trim($_POST['idturma']) : '';
	$idcurso = isset($_POST['curso']) ? trim($_POST['curso']) : '';
	$turno = isset($_POST['turno']) ? trim($_POST['turno']) : '';
	$tempo = isset($_POST['tempo']) ? trim($_POST['tempo']) : '';
    // Validar os dados
    if (!empty($nometurma)) {
        // Escapar caracteres especiais
        $nometurma = mysqli_real_escape_string($conn, $nometurma);
        $curso = mysqli_real_escape_string($conn, $idcurso);
        // Construir a consulta SQL
        $sql = "UPDATE turmas Set nometurma= '$nometurma', turno = '$turno', tempo = '$tempo' Where idturma ='$idturma' ";

        // Executar a consulta
        if (mysqli_query($conn, $sql)) {
            // Redirecionar de volta após o sucesso
            header('Location: turmas.php?status=success');
            exit();
        } else {
            echo "Erro ao inserir a turma: " . mysqli_error($conn);
        }
    } else {
        echo "Dados inválidos. Por favor, preencha todos os campos corretamente.";
    }
}

// Fechar a conexão
mysqli_close($conn);
?>
