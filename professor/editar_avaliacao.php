<?php 
include 'include.php';
$idativ=$_POST['idavaliacao'];
$dataaval = $_POST['dataval'];
$hos = $_POST['horario'];

$sql = "Update  tabavaliacao Set dataaval = '$dataaval' ,horario = '$hor' Where idavaliacao = '$idaval' ";
$res = mysqli_query($conn,$sql);

header('Location:indexprof.php');
?>