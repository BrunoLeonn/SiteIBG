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
    <title>Notas dos alunos</title>
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
	
         
<style>
    body {
        font-family: 'Roboto', sans-serif;
        font-size: 10pt;
    }

    table th, table td {
        padding: 2px !important;
        vertical-align: middle;
    }

    input.form-control {
        padding: 0.1rem 0.25rem;
        height: auto;
    }

    .table-section {
        max-width: 21cm; /* Largura A4 */
        margin: 0 auto;
    }

    @media print {
        body {
            margin: 1cm;
        }

        .btn, .nav, .form-control {
            display: none !important;
        }

        table {
            font-size: 9pt;
        }
    }
</style>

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
    $_SESSION['idcurso'] = filter_input(INPUT_POST, 'idcurso', FILTER_SANITIZE_NUMBER_INT) ?? $_SESSION['idcurso'] ?? null;
    $_SESSION['idprof'] = filter_input(INPUT_POST, 'idprof', FILTER_SANITIZE_NUMBER_INT) ?? $_SESSION['idprof'] ?? null;
    $_SESSION['iddisciplina'] = filter_input(INPUT_POST, 'iddisciplina', FILTER_SANITIZE_NUMBER_INT) ?? $_SESSION['iddisciplina'] ?? null;
    $_SESSION['nomedisc'] = filter_input(INPUT_POST, 'nomedisc', FILTER_SANITIZE_STRING) ?? $_SESSION['nomedisc'] ?? null;
    $_SESSION['idaluno'] = filter_input(INPUT_POST, 'idaluno', FILTER_SANITIZE_STRING) ?? $_SESSION['idaluno'] ?? null;
  
}


// Recupera os valores da sessão
$idturma = $_SESSION['idturma'] ?? null;
$idcurso = $_SESSION['idcurso'] ?? null;
$idprof = $_SESSION['idprof'] ?? null;
$iddisciplina = $_SESSION['iddisciplina'] ?? null;
$nomedisc = $_SESSION['nomedisc'] ?? null;
$idaluno = $_SESSION['idaluno'] ?? null;
$idturmacomp = $_SESSION['idturmacomp'] ?? [];

$sqlnometurma = "Select nometurma From turmas Where idturma = '$idturma' ";
$resnometurma = mysqli_query($conn,$sqlnometurma);
$rownturma = mysqli_fetch_assoc($resnometurma);
$nometurma = $rownturma['nometurma'];

?>
      
    <!-- Header -->
	
    <div class="row">
	
	</div>
    <!-- Boletim -->
  
    <div class="table-section">
       <div class="container bg-light shadow-sm p-3 rounded table-section">
	   <div class="d-none d-md-flex align-items-center gap-2">
						<img src="logo2.png" width="100" alt="Logo">
							<p class="text-navy fw-bold mb-0">Instituto Bruno Gaspar</p>
					</div>
<ul class="nav justify-content-end">
  <li class="nav-item">
    <a class="nav-link active" aria-current="page" href="indexprof.php" title="Fechar" >X</a>
  </li>
  
</ul>
  <b>Turma :</b>  <?php echo $nometurma; ?>&nbsp;
  <b>Disciplina :</b>  <?php echo $nomedisc; ?>
</div>
		<form method="POST" action="atualizar_notasprof.php" >
		  <input type="hidden" name="nomedisc" value="<?php echo $nomedisc;?>" >
		    <input type="hidden" name="idprof" value="<?php echo $idprof;?>" >
       <table class="table table-sm table-striped table-bordered table-hover small">
<thead>

					   <tr>
				 <th class="bg-light" style="font-size: 12px; padding: 4px;">Alunos</th>
				<th class="bg-light" style="font-size: 12px; width: 40px">Nota</th>
				  <th class="bg-light" style="font-size: 12px; width: 40px;">Nota 2</th>
				 <th class="bg-light" style="font-size: 12px; padding: 2px;width: 40px">Rec.</th>
				<th class="bg-light" style="font-size: 12px; padding: 2px;width: 40px">Faltas</th>
				<th class="bg-light" style="font-size: 12px; padding: 2px;width: 40px">Média</th>
			   
				 
					 
				<!--<th>Total Faltas</th>-->
			</tr>
                
            </thead>
            <tbody>
			
                <?php
				$sqlal = "SELECT idaluno,nomealuno FROM tabaluno WHERE idturma = '$idturma' ORDER BY nomealuno ";
                $resal = mysqli_query($conn, $sqlal);
				while ($rowal = mysqli_fetch_assoc($resal)){
				$idaluno = $rowal['idaluno'];
				$nomealuno = $rowal['nomealuno'];        
                     					
                $sqlnotas = "SELECT * FROM notas WHERE  idaluno = '$idaluno' And  iddisciplina = '$iddisciplina'    ";
                $resnotas = mysqli_query($conn, $sqlnotas);
				while ($notas=mysqli_fetch_assoc($resnotas)){
				$resultado = $notas['resultado'];
				//$iddisciplinanotas = $notas['iddisciplina'];
					?>
                     
			  
        <tr>
			
		<td style='width: 190px;' class='text-start small'>
    <?php echo $nomealuno; ?>
</td>

                            
 <td class="text-dark small" style="color: navy; font-size: 10pt;"><input type="number"  step="0.1" class="form-control " name="nota[<?php echo $idaluno; ?>]" value="<?php echo round($notas['nota'], 2); ?>" style="font-size: 10pt; width: 60px;"></td>
 
	<td class="text-dark small" style="color: navy;"><input type="number" class="form-control input-curto" step="0.1" name="nota2[<?php echo $idaluno; ?>]" value="<?php echo round($notas['nota2'], 2); ?>" style="font-size: 10pt; width: 60px;"></td>
	
	<td class="text-dark small" style="color: navy; font-size: 10pt;"><input type="number" class="form-control input-curto" step="0.1" name="notarec[<?php echo $idaluno; ?>]" value="<?php echo $notas['notarec']; ?>" style="font-size: 10pt; width: 60px;"></td>
	
	<?php 
$sql_faltas = "SELECT SUM(falta) AS total_faltas 
               FROM frequencia 
               WHERE idaluno = $idaluno AND iddisc = $iddisciplina AND falta > 0";

$result_faltas = mysqli_query($conn, $sql_faltas);

$total_faltas = 0;
if ($result_faltas && $row = mysqli_fetch_assoc($result_faltas)) {
    $total_faltas = intval($row['total_faltas']);
}
?>

	
		   <td class="text-dark small" style="color: navy; font-size: 10pt;"><input type="number" 
           class="form-control input-curto" 
           name="faltas[<?php echo $idaluno; ?>]" 
           value="<?php echo $total_faltas; ?>" 
           style="font-size: 10pt; width: 60px;" 
           readonly></td> 

	<td class="text-dark small" style="color: navy; font-size: 10pt;"><input type="number" class="form-control input-curto" step="0.1"  name="mediafinal[<?php echo $idaluno; ?>]" value="<?php echo $notas['mediafinal']; ?>" style="font-size: 10pt; width: 60px;" readonly></td>		   
		     <input type="hidden" name="idaluno[]" value="<?= $idaluno ?>">
			  <input type="hidden" name="iddisciplina" value="<?= $iddisciplina ?>">
				</tr>
				<?php				
                }
                ?>
				<!-- Campos ocultos para manter ID do aluno -->
    <input type="hidden" name="idcurso" value="<?= $idcurso ?>">
	<input type="hidden" name="idturma" value="<?= $idturma ?>">
	<input type="hidden" name="idturmacomp" value="<?= $idturmacomp ?>">
	<input type="hidden" name="nomealuno" value="<?= $nomealuno ?>">
   <input type="hidden" name="idprof" value="<?= $idprof ?>">
  <?php } ?>
            </tbody>
			
    </div>
    <!-- Footer -->
    <tfoot>
   <ul class="nav position-fixed bottom-0 end-0 p-3">
    <li class="nav-item">
        <!-- Botão de salvar -->
        <button type="submit" class="btn btn-success btn-sm">Salvar</button>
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
