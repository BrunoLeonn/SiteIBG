<?php session_start();

?>
<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <link href="logo.png" rel="icon">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
	<link href="logo2.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Frequencia</title>
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
</head>

<body>
<div class="container bg-white shadow p-4 rounded">
    <?php
    
    include 'include.php';
mysqli_set_charset($conn, "utf8");
    
	if (!$conn) {
        die("Falha na conexão com o banco de dados: " . mysqli_connect_error());   }

	 // Verifica se há POST e salva na sessão
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $_SESSION['idturma'] = filter_input(INPUT_POST, 'idturma', FILTER_SANITIZE_NUMBER_INT) ?? $_SESSION['idturma'] ?? null;
	$_SESSION['idplano'] = filter_input(INPUT_POST, 'idplano', FILTER_SANITIZE_NUMBER_INT) ?? $_SESSION['idplano'] ?? null;
    $_SESSION['idcurso'] = filter_input(INPUT_POST, 'idcurso', FILTER_SANITIZE_NUMBER_INT) ?? $_SESSION['idcurso'] ?? null;   
    $_SESSION['iddisciplina'] = filter_input(INPUT_POST, 'iddisciplina', FILTER_SANITIZE_NUMBER_INT) ?? $_SESSION['iddisciplina'] ?? null;
    $_SESSION['nomedisc'] = filter_input(INPUT_POST, 'nomedisc', FILTER_SANITIZE_STRING) ?? $_SESSION['nomedisc'] ?? null;
  
  
}


// Recupera os valores da sessão
$idturma = $_SESSION['idplano'] ?? null;
$idturma = $_SESSION['idturma'] ?? null;
$idcurso = $_SESSION['idcurso'] ?? null;
$iddisciplina = $_SESSION['iddisciplina'] ?? null;
$nomedisc = $_SESSION['nomedisc'] ?? null;

?>
      
    <!-- Header -->
	
    <div class="row">
	</div>
    <!-- Boletim -->
  
    <div class="table-section">
        <div class="alert alert-primary w-75 mx-auto" role="alert" >
  <?php echo $nomedisc; ?>
</div>
		<form method="POST" action="atualizar_notasprof.php" >
		  <input type="hidden" name="nomedisc" value="<?php echo $nomedisc;?>" >
		    <input type="hidden" name="idprof" value="<?php echo $idprof;?>" >
       <table class="table table-striped text-center table-bordered table-hover table-sm w-75 mx-auto">

                   <tr>
			<th  style="font-size: 12px; padding: 10px;">Aluno </th>
             
            <!--<th>Total Faltas</th>-->
        </tr>
                
            </thead>
            <tbody>
			
                <?php
				$sqlal = "SELECT idaluno,nomealuno FROM tabaluno WHERE idturma = '$idturma'";
                $resal = mysqli_query($conn, $sqlal);
				while ($rowal = mysqli_fetch_assoc($resal)){
				$idaluno = $rowal['idaluno'];
				$nomealuno = $rowal['nomealuno']; ?>                 
			  
        <tr>
			
		<td class="text-dark small text-start" style="color: navy; font-size: 10pt;">
    <?php echo $nomealuno; ?>
</td>                            
 <td class="text-dark small" style="color: navy; font-size: 10pt;"><input type="number" class="form-control " name="nota[<?php echo $idaluno; ?>]" value="<?php echo round($notas['nota'], 1); ?>" style="font-size: 10pt; width: 60px;"></td>
 
	<td class="text-dark small" style="color: navy;"><input type="number" class="form-control input-curto" name="nota2[<?php echo $idaluno; ?>]" value="<?php echo round($notas['nota2'], 1); ?>" style="font-size: 10pt; width: 60px;"></td>
	
	<td class="text-dark small" style="color: navy; font-size: 10pt;"><input type="number" class="form-control input-curto" name="notarec[<?php echo $idaluno; ?>]" value="<?php echo round($notas['notarec'], 1); ?>" style="font-size: 10pt; width: 60px;"></td>
	
	<td class="text-dark small" style="color: navy; font-size: 10pt;"><input type="number" class="form-control input-curto" name="notarec[<?php echo $idaluno; ?>]" value="<?php echo round($notas['mediafinal'], 1); ?>" style="font-size: 10pt; width: 60px;" readonly></td>
	
		   <td class="text-dark small" style="color: navy; font-size: 10pt;"><input type="number" class="form-control input-curto" name="faltas[<?php echo $idaluno; ?>]" value="<?php echo round($notas['faltas'], 1); ?>" style="font-size: 10pt; width: 60px;" readonly></td>

           
		     <input type="hidden" name="idaluno[]" value="<?= $idaluno ?>">
			  <input type="hidden" name="iddisciplina" value="<?= $iddisciplina ?>">
			 
				<!--<td>



    
  
            </tbody>
			
    </div>
				<?php } ?>

    <!-- Footer -->
    <tfoot>
   <ul class="nav position-fixed bottom-0 end-0 p-3">
    <li class="nav-item">
        <!-- Botão de salvar -->
        <button type="submit" class="btn btn-success">Salvar</button>
    </li>
</ul>
</tfoot>
</table>
</form>	    
</div>

<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.10.2/dist/umd/popper.min.js" integrity="sha384-S3poIHnkD6llO8d5aBQ6jDCT9FefHFLw4HgIogjZgmiQXPAPF2vJStXyxDYe5PzN" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.min.js" integrity="sha384-QJHtvGhmr9G9K5K2ID0YPSFYrvqIKdYkawFh5YY0M3S2tK9z8i2VJEt0hP0fPbSu" crossorigin="anonymous"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    document.querySelector("form").addEventListener("keydown", function (event) {
        if (event.key === "Enter") {
            event.preventDefault();
        }
    });
});
</script>

				<?php 
				mysqli_close($conn); ?>

</body>
</html>
