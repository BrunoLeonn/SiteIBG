<?php
   include 'include.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);
mysqli_set_charset($conn, "utf8"); // <- Aqui faltava um ponto e vírgula 

    if (!$conn) {
        die("Erro na conexão com o banco de dados: " . mysqli_connect_error());
    }

    // Obtém os dados do formulário
	$idcurso = $_POST['idcursoaval'] ?? '';
	$idplano = $_POST['idplanoaval'] ?? '';
	$idturma = $_POST['idturmaaval'] ?? '';
    $idprof = $_POST['idprofaval'] ?? '';
    $dataaval = $_POST['dataaval'] ?? '';
    $disciplina = $_POST['disciplinaaval'] ?? '';
    $assunto = $_POST['assuntoaval'] ?? '';    
	$horario = $_POST['horario'] ?? '';
  $recomendacao = $_POST['recomendacao'];
	$iddisciplina = $_POST['iddisciplinaaval'] ?? '';
  
      

    // Verifica se há erro na conexão antes da execução da query
    if (!$conn) {
        die("Erro ao conectar ao banco de dados: " . mysqli_connect_error());
    }

    // Executa a inserção no banco
    $sql = "INSERT INTO tabavaliacao (idcurso,idturma,idprof, dataaval,horario, disciplina, assunto,recomendacao,idplano,iddisciplina) 
            VALUES                   ('$idcurso','$idturma','$idprof', '$dataaval','$horario', '$disciplina', '$assunto', '$recomendacao','$idplano','$iddisciplina')";

    if (!mysqli_query($conn, $sql)) {
        die("Erro ao inserir no banco: " . mysqli_error($conn));
    }

    header('Location: indexprof.php');


mysqli_close($conn);



?>
