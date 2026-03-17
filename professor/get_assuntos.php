

<?php
include("include.php"); // sua conexão com o banco
$id = $_POST['iddisciplina'];

$sql = "SELECT * FROM plano_aula WHERE iddisciplina = '$id'";
$res = mysqli_query($conn, $sql);

$dados = [];
while($row = mysqli_fetch_assoc($res)){
    $dados[] = $row['assunto'];
}

echo json_encode($dados);

}
?>
