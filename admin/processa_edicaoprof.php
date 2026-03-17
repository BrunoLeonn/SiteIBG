<?php
include '../include.php'; // Certifique-se de incluir o arquivo de conexão com o banco

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Obtendo os valores do formulário
    $idProfessor = isset($_POST['novoProfessor']) ? intval($_POST['novoProfessor']) : 0;
  $iddisciplina = isset($_POST['iddisciplina']) ? trim($_POST['iddisciplina']) : '';

 
 $sqlatualizaprof = "Update disciplinas Set idprof = '$idProfessor' Where iddisciplina = '$iddisciplina' ";
 $resatualizaprof = mysqli_query($conn,$sqlatualizaprof);
    
	
}

// Fecha a conexão com o banco de dados
mysqli_close($conn);
header('Location:turmas.php');
exit;
?>
