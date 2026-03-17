
 
 <?php
include 'include.php';
$cod = filter_input(INPUT_POST, 'idproduto', FILTER_SANITIZE_STRING);
var_dump($cod);

$sql = "Select * FROM tabproduto WHERE idproduto = '$cod' ";
$result = mysqli_query($conn , $sql) or die("");
$sql2 = "DELETE FROM tabproduto WHERE idproduto = '$cod' ";
 $result2 = mysqli_query($conn , $sql2) or die("");

 header('Location:estoque.php');
  ?>
  
 
<script>
    window.onload = fechaEstaAtualizaAntiga;
    function fechaEstaAtualizaAntiga() {
        window.opener.location.reload();
		window.close();
		
    }
	 
</script>
	 
	 <?php mysqli_close($conn);?>

 

 




	  


 
 
 