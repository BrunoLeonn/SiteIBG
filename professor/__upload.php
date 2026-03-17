<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);
$idprof = $_POST['idprof'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Conexão com o banco de dados (ajuste as credenciais conforme necessário)
    include 'include.php';
mysqli_set_charset($conn, "utf8");
    if (!$conn) {
        die("Erro na conexão com o banco de dados: " . mysqli_connect_error());
    }

    // Obtém os dados do formulário
    $idprof = $_POST['idprof'] ?? '';
    $dataaula = $_POST['dataaula'] ?? '';
    $disciplina = $_POST['disciplina'] ?? '';
    $assunto = $_POST['assunto'] ?? '';
    $objetivo = $_POST['objetivo'] ?? '';
    $bibliog = $_POST['bibliog'] ?? '';
	$idturma = $_POST['idturma'];
	$idcurso = $_POST['idcurso'];
	$iddisc = $_POST['iddisc'];

    // Verifica se todos os campos obrigatórios foram preenchidos
    if (empty($idprof) || empty($dataaula) || empty($disciplina) || empty($assunto) || empty($objetivo) || empty($bibliog)) {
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

    var_dump($pathmaterial);

    // Verifica se há erro na conexão antes da execução da query
    if (!$conn) {
        die("Erro ao conectar ao banco de dados: " . mysqli_connect_error());
    }

    // Executa a inserção no banco
    $sql = "INSERT INTO plano_aula (idprof, dataaula, disciplina, assunto, objetivo, bibliog, pathmaterial,statusplano) 
            VALUES ('$idprof', '$dataaula', '$disciplina', '$assunto', '$objetivo', '$bibliog', '$pathmaterial','aberto')";

    if (!mysqli_query($conn, $sql)) {
        die("Erro ao inserir no banco: " . mysqli_error($conn));
    }

    header('Location: indexprof.php');
}

mysqli_close($conn);



?>
