<?php
   include 'include.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);
mysqli_set_charset($conn, "utf8"); // <- Aqui faltava um ponto e vírgula
 

    if (!$conn) {
        die("Erro na conexão com o banco de dados: " . mysqli_connect_error());
    }

    // Obtém os dados do formulário
	$idcurso = $_POST['idcurso'] ?? '';
	$idplano = $_POST['idplano'] ?? '';
	$idturma = $_POST['idturma'] ?? '';
    $idprof = $_POST['idprof'] ?? '';
    $dataaula = $_POST['dataativ'] ?? '';
    $disciplina = $_POST['disciplina'] ?? '';
    $assunto = $_POST['assunto'] ?? '';
    $descricao = $_POST['descricao'] ?? '';
    $bibliog = $_POST['bibliog'] ?? '';
	$horario = $_POST['horario'] ?? '';
$iddisc = $_POST['iddisciplina'] ?? '';

  
    

    // Processa o upload dos arquivos
    $uploadDir = 'uploadativ/';
    $uploadedFiles = [];

    if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true)) {
        die("Erro: Não foi possível criar a pasta de uploads.");
    }

    foreach ($_FILES['pathatividade']['tmp_name'] as $key => $tmpName) {
        if (!empty($tmpName)) {
            $fileName = basename($_FILES['pathatividade']['name'][$key]);
            $targetFilePath = $uploadDir . $fileName;

            if (move_uploaded_file($tmpName, $targetFilePath)) {
                $uploadedFiles[] = $targetFilePath;
            } else {
                die("Erro no upload do arquivo: " . $_FILES['pathmaterial']['name'][$key]);
            }
        }
    }

    $pathmaterial = implode(',', $uploadedFiles);

   

    // Verifica se há erro na conexão antes da execução da query
    if (!$conn) {
        die("Erro ao conectar ao banco de dados: " . mysqli_connect_error());
    }

    // Executa a inserção no banco
    $sql = "INSERT INTO atividades (idcurso,idturma,idprof, dataativ,dataprazo,horaprazo, disciplina, assunto, descricao, bibliog, pathatividade,idplano,iddisc) 
            VALUES ('$idcurso','$idturma','$idprof', CURDATE(),'$dataaula','$horario', '$disciplina', '$assunto', '$descricao', '$bibliog', '$pathmaterial',
			'$idplano','$iddisc')";

    if (!mysqli_query($conn, $sql)) {
        die("Erro ao inserir no banco: " . mysqli_error($conn));
    }

    header('Location: indexprof.php');


mysqli_close($conn);



?>
