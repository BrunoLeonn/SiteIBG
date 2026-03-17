<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);



if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Conexão com o banco de dados
    include 'include.php';
mysqli_set_charset($conn, "utf8");
    if (!$conn) {
        die("Erro na conexão com o banco de dados: " . mysqli_connect_error());
    }

    // Obtém os dados do formulário
    $idplano = $_POST['idplano'] ?? '';
    $idprof = $_POST['idprofedicao'] ?? '';
    $dataaula = $_POST['dataaula'] ?? '';
    $disciplina = mysqli_real_escape_string($conn, $_POST['disciplina']);
    $assunto = $_POST['assunto'] ?? '';
    $objetivo = $_POST['objetivo'] ?? '';
    $bibliog = $_POST['bibliog'] ?? '';
	$horario = $_POST['horario'];
	


    // Verifica se o ID do plano foi passado
    if (empty($idplano)) {
        die("Erro: ID do plano não especificado.");
    }

    // Verifica se todos os campos obrigatórios foram preenchidos
    if (empty($dataaula) || empty($disciplina) ) {
        die("Erro: Todos os campos devem ser preenchidos.");
    }

    // Processa o upload dos arquivos
    $uploadDir = 'uploads/';
    $uploadedFiles = [];

    if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true)) {
        die("Erro: Não foi possível criar a pasta de uploads.");
    }

    foreach ($_FILES['pathmaterial']['tmp_name'] as $key => $tmpName) {
        if (!empty($tmpName)) {
            $fileName = basename($_FILES['pathmaterial']['name'][$key]);
            $targetFilePath = $uploadDir . $fileName;

            if (move_uploaded_file($tmpName, $targetFilePath)) {
                $uploadedFiles[] = $targetFilePath;
            } else {
                die("Erro no upload do arquivo: " . $_FILES['pathmaterial']['name'][$key]);
            }
        }
    }

    $pathmaterial = implode(',', $uploadedFiles);

    // Monta a query de atualização
    $sql = "UPDATE plano_aula SET idprof='$idprof', dataaula='$dataaula', disciplina='$disciplina', 
            assunto='$assunto', objetivo='$objetivo', bibliog='$bibliog', pathmaterial='$pathmaterial',
			statusplano='Iniciar aula',horario='$horario'
            WHERE idplano='$idplano'";

    if (!mysqli_query($conn, $sql)) {
        die("Erro ao atualizar o banco: " . mysqli_error($conn));
    }

   header('Location: indexprof.php');
    exit();
}

mysqli_close($conn);

?>
