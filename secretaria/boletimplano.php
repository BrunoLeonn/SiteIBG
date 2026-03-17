<?php session_start();?>
<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <link href="logo.png" rel="icon">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Controle de Notas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">

         <style>
         body { font-family: 'Roboto', sans-serif; background-color: #f9f9f9; padding: 20px; }
        .header-section { text-align: center; margin-bottom: 20px; }
        .header-section img { width: 60px; }
        .table-section { margin: 10px 0; }
        .table th, .table td { text-align: center; font-size: 0.875rem; padding: 4px; }
        .table input { border: none; text-align: center; width: 100%; background: transparent; }
        .footer-section { text-align: center; margin-top: 20px; }
        @media print { .btn, .navbar { display: none !important; } }
    </style>
</head>

<body>
<div class="container bg-white shadow p-4 rounded">
    <?php
    header('Content-Type: text/html; charset=utf-8');
    include '../include.php';

    if (!$conn) {
        die("Falha na conexão com o banco de dados: " . mysqli_connect_error());
    }
    $idcurso = filter_input(INPUT_POST, 'idcurso', FILTER_SANITIZE_NUMBER_INT)?? $_SESSION['idcurso'] ?? null;
    $idaluno = filter_input(INPUT_POST, 'idaluno', FILTER_SANITIZE_STRING) ?? $_SESSION['idaluno'] ?? null;
    $nomealuno = filter_input(INPUT_POST, 'nomealuno', FILTER_SANITIZE_STRING) ?? $_SESSION['nomealuno'] ?? null;
	$idturma = filter_input(INPUT_POST, 'idturma', FILTER_SANITIZE_STRING) ?? $_SESSION['idturma'] ?? null;
    $sql = "SELECT * FROM boletim WHERE idaluno = '$idaluno' and '$idturma'";
    $result = mysqli_query($conn, $sql) or die('Não capturou o id do aluno');
    ?>
    
    <!-- Header -->
	<nav class="navbar bg-body-tertiary">
	<div class="container-fluid justify-content-start">
    <a class="navbar-brand" href="#">
	<?php  $_SESSION['idturma'] = $idturma; 

	?>
      <a href="listaturmaprof.php" class="return"><img src="icones/return.png" width="30" title="Retorne"></a>
         
    </a>
  </div>
</nav>
    <div class="header-section">        
        <img src="logo2.png" alt="Instituto Bruno Gaspar">
        <h6>Instituto Bruno Gaspar</h6>
        <p>AVENIDA MAJOR WILSON, 2155 – FONTE BOA - CASTANHAL - PARÁ</p>
        <p>brunogaspar@gmail.com</p>
    </div>
    <!-- Boletim -->
    <?php
    while ($row = mysqli_fetch_assoc($result)) {
        $curso = $row['curso'];
        $turno = $row["turno"];
        $turma = $row["turma"];
    ?>
    <div class="table-section">
        <table class="table table-striped  table-bordered table-sm ">
            <tbody>
                <tr>
                    <td><strong>Nome:</strong> <?php echo $nomealuno; ?></td>
                    <td><strong>Nasc:</strong> <?php echo $nasc;?></td>
                </tr>
                <tr>
                    <th colspan="2" class="text-center">
                        BOLETIM NOTAS: <?php echo $curso; ?> - TURMA: <?php echo utf8_encode($turma); ?>
                    </th>
                </tr>
            </tbody>
        </table>
		<form action="atualizar_notasplano.php" method="POST">
       <table class="table table-striped text-center table-bordered table-hover table-sm w-75 mx-auto">
            <thead>
                <tr>
                    <tr>
            <th>Disciplinas</th>
            <th>Nota</th>
			 <th>Nota 2</th>
            <th>Rec.</th>
            <th>Faltas</th>
            <th>Média</th>
            <th>Total Faltas</th>
        </tr>
                </tr>
            </thead>
            <tbody>
                <?php
                $sqldisc = "SELECT * FROM disciplinas WHERE idcurso = '$idcurso'";
                $resdisc = mysqli_query($conn, $sqldisc);

                while ($rowdisc = mysqli_fetch_assoc($resdisc)) {
                    $nomedisc = $rowdisc['nomedisciplina'];
                    $iddisciplina = $rowdisc['iddisciplina'];
                    $sqlnotas = "SELECT * FROM notas WHERE iddisciplina = '$iddisciplina' AND idaluno = '$idaluno'";
                    $resnotas = mysqli_query($conn, $sqlnotas);
                    $notas = mysqli_fetch_assoc($resnotas);
					$resultado = $notas['resultado'];
                    echo "<tr>";
                  echo "<th style='width: 320px;' class='text-start'>" . utf8_encode($nomedisc) . "</th>";
                 
            echo "<td><input type='number' step='0.1' name='nota[$iddisciplina]' value='" . round($notas['nota'], 1) . "' class='form-control input-curto'></td>";
            echo "<td><input type='number' step='0.1' name='nota2[$iddisciplina]' value='" . round($notas['nota2'], 1) . "' class='form-control input-curto'></td>";
		   echo "<td><input type='number' step='0.1' name='notarec[$iddisciplina]' value='" . round($notas['notarec'], 1) . "' class='form-control input-curto'></td>";
            echo "<td><input type='number' name='faltas[$iddisciplina]' value='" . round($notas['faltas'], 1) . "' class='form-control input-curto'></td>";
            echo "<td><input type='number' step='0.1' name='media[$iddisciplina]' value='" . round($notas['mediafinal'], 2) . "' class='form-control input-curto' readonly></td>";
            echo "<td><input type='number' name='total_faltas[$iddisciplina]' value='" . $notas['total_faltas'] . "' class='form-control input-curto'></td>";
          ?>
				<td>
    <?php 
    if (!is_null($notas['nota']) && !is_null($notas['nota2']) && $notas['nota'] > 0 && $notas['nota2'] > 0) { 
        echo $resultado; 
    } 
    ?>
</td>

				</tr>
				<?php
				
                }
                ?>
            </tbody>
        
    </div>
    <?php } mysqli_close($conn); ?>

    <!-- Footer -->
    <tfoot>
    <tr>
        <th colspan="6" class="text-center">Situação Atual:</th>
    </tr>
    <tr>
        <td colspan="6" class="text-center">
            Porcentagem de faltas em relação à carga horária: 1,2% (Máximo permitido: 25%)
        </td>
    </tr>
    <tr>
        <td colspan="6" class="text-center">RF: Recuperação Final | TF: Total:</td>
    </tr>
</tfoot>
</table>

<!-- Campos ocultos para manter ID do aluno -->
    <input type="hidden" name="idaluno" value="<?= $idaluno ?>">
    <input type="hidden" name="idcurso" value="<?= $idcurso ?>">
    <input type="hidden" name="nomealuno" value="<?= $nomealuno ?>">

<ul class="nav justify-content-end d-flex gap-3">
 <li class="nav-item">
    <!-- Botão de salvar -->
    <button type="submit" class="btn btn-success">Salvar </button>
	 </li>
</form>	
		
  <li class="nav-item">

   <button class="btn btn-primary btn-flutuante" onclick="printBoletim()">Imprimir </button>   
 </li>
  </ul>
    
</div>

<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.10.2/dist/umd/popper.min.js" integrity="sha384-S3poIHnkD6llO8d5aBQ6jDCT9FefHFLw4HgIogjZgmiQXPAPF2vJStXyxDYe5PzN" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.min.js" integrity="sha384-QJHtvGhmr9G9K5K2ID0YPSFYrvqIKdYkawFh5YY0M3S2tK9z8i2VJEt0hP0fPbSu" crossorigin="anonymous"></script>
<script>
function printBoletim() {
    window.print();
}
</script>

</body>
</html>
