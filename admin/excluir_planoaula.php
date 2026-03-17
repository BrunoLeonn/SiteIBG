<?php

include '../include.php';

$idplano = $_POST['idplano'];

$excplano = "Delete from plano_aula Where idplano = '$idplano' ";
$rsexplano =mysqli_query($conn,$excplano);

header('Location:cronograma.php'); 
?>