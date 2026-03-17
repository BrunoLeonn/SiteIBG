<?php session_start();

?>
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
    body {
        font-family: 'Roboto', sans-serif;
        background-color: #fff;
        padding: 4px;
        margin: 0;
    }

    .container {
        max-width: 100%;
        padding: 8px;
    }

    .header-section {
        text-align: center;
        margin-bottom: 2px;
        font-size: 11px;
    }

    .header-section img {
        width: 35px;
    }

    .table-section {
        margin: 5px 0;
    }

    .table th, .table td {
        text-align: center;
        font-size: 12px;
        padding: 2px !important;
        vertical-align: middle;
    }

    .table input {
        border: none;
        text-align: center;
        width: 100%;
        background: transparent;
        font-size: 10px;
    }

    .table th {
        background-color: #f1f1f1;
    }

    .numerico {
    width: 60px; /* ou ajuste conforme necessário */
    font-size: 11px;
}

.numerico input {
    font-size: 11px;
    padding: 2px;
}

.floating-button {
    position: fixed;
    bottom: 10px;
    right: 120px; 
    
}


    @media print {
        @page {
            size: letter landscape;
            margin: 0.5cm;
        }
		

  .no-print {
    display: none !important;


        body {
            zoom: 90%;
        }

        .floating-button, .btn-flutuante, .navbar {
            display: none !important;
        }

        .container {
            box-shadow: none;
            padding: 0;
        }

        table {
            width: 75% !important;
        }
    }
</style>

</head>

<body>
<div class="container bg-white shadow p-4 rounded">
    <?php
  
    include '../include.php';
	mysqli_set_charset($conn, "utf8");

    if (!$conn) {
        die("Falha na conexão com o banco de dados: " . mysqli_connect_error());
    }
    $usuario = $_SESSION['usuario'];
    $idcurso = filter_input(INPUT_POST, 'idcurso', FILTER_SANITIZE_NUMBER_INT)?? $_SESSION['idcurso'] ?? null;
    $idaluno = filter_input(INPUT_POST, 'idaluno', FILTER_SANITIZE_STRING) ?? $_SESSION['idaluno'] ?? null;
    $nomealuno = filter_input(INPUT_POST, 'nomealuno', FILTER_SANITIZE_STRING) ?? $_SESSION['nomealuno'] ?? null;
    $idturma = filter_input(INPUT_POST, 'idturma', FILTER_SANITIZE_NUMBER_INT) ?? $_SESSION['idturma'] ?? null;

    $sql = "SELECT * FROM boletim WHERE idaluno = '$idaluno'";
    $result = mysqli_query($conn, $sql) or die('Não capturou o id do aluno');
    ?>
    
    <!-- Header -->
	<nav class="navbar bg-body-tertiary">
  <div class="container-fluid justify-content-start">
    <a class="navbar-brand" href="#">
      <a href="alunos.php" class="return"><img src="icones/return.png" width="30" title="Retorne"></a>
    </a>
  </div>
</nav>
    <div class="header-section">        
        <img src="logo2.png" alt="Instituto Bruno Gaspar">
        <h6>INSTITUTO BRUNO GASPAR</h6>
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
        <table class="table table-striped  table-bordered table-sm w-75 mx-auto">
            <tbody>
                <tr>
                    <td><strong>Nome:</strong> <?php echo $nomealuno; ?></td>
                    <td><strong>Nasc:</strong> <?php echo $nasc;?></td>
                </tr>
                <tr>
                    <th colspan="2" class="text-center">
                        BOLETIM NOTAS: <?php echo $curso; ?> - TURMA: <?php echo $turma; ?>
                    </th>
                </tr>
            </tbody>
        </table>
		<form action="atualizar_notas.php" method="POST">
       <table class="table table-striped text-center table-bordered table-hover table-sm w-75 mx-auto">

            <thead>
                <tr>
                    <tr>
            <th class="bg-light" style="font-size: 12px; padding: 4px;">Disciplinas</th>
            <th class="bg-light" style="font-size: 12px; padding: 4px;">Nota</th>
			  <th class="bg-light" style="font-size: 12px; padding: 8px;">Nota 2</th>
			 <th class="bg-light" style="font-size: 12px; padding: 8px;">Rec.</th>
            <th class="bg-light" style="font-size: 12px; padding: 8px;">Faltas</th>
            <th class="bg-light" style="font-size: 12px; padding: 8px;">Média</th>
           <th class="bg-light" style="font-size: 12px; padding: 8px;">Total Faltas</th>
			 <th class="bg-light" style="font-size: 12px; padding: 8px;">Resultado</th>
			 	 <th class="bg-light no-print" style="font-size: 12px; padding: 8px;">Usuário</th>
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
					$nparc = $notas['nparc'];
					$usuario = $notas['usuario'];?>

                    <tr>
    <th style='width: 320px;' class='text-start small'><?= $nomedisc ?></th>
    <td class="numerico"><input type="number" step="0.1" name="nota[<?= $iddisciplina ?>]" value="<?= round($notas['nota'], 1) ?>"></td>
    <td class="numerico"><input type="number" step="0.1" name="nota2[<?= $iddisciplina ?>]" value="<?= round($notas['nota2'], 1) ?>"></td>
    <td class="numerico"><input type="number" step="0.1" name="notarec[<?= $iddisciplina ?>]" value="<?= round($notas['notarec'], 1) ?>"></td>
    <td class="numerico"><input type="number" name="faltas[<?= $iddisciplina ?>]" value="<?= $notas['faltas'] ?>"></td>
    <td class="numerico"><input type="number" step="0.1" name="media[<?= $iddisciplina ?>]" value="<?= round($notas['mediafinal'], 2) ?>" readonly></td>
    <td class="numerico"><input type="number" name="total_faltas[<?= $iddisciplina ?>]" value="<?= $notas['total_faltas'] ?>"></td>
   
    <td><?= (!is_null($notas['nota']) && !is_null($notas['nota2']) && $notas['nota'] > 0 && $notas['nota2'] > 0) ? $resultado : '' ?></td>
	 <td class="no-print"><?= $usuario ?></td>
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
        <th colspan="9" class="text-center">Situação Atual:</th>
    </tr>
    <tr>
        <td colspan="4,5" class="text-center">
            Porcentagem de faltas em relação à carga horária: 1,2% (Máximo permitido: 25%)
        </td>
    
        <td colspan="4,5" class="text-center">RF: Recuperação Final | TF: Total:</td>
    </tr>	
	
	
</tfoot>

</table>

<!-- Campos ocultos para manter ID do aluno -->
    <input type="hidden" name="idaluno" value="<?= $idaluno ?>">
    <input type="hidden" name="idcurso" value="<?= $idcurso ?>">
    <input type="hidden" name="nomealuno" value="<?= $nomealuno ?>">
	<input type="hidden" name="idturma" value="<?= $idturma ?>">
	<input type="hidden" name="usuario" value="<?= $usuario; ?>">
<ul class="nav justify-content-end d-flex gap-3">
 <li class="nav-item">
    <!-- Botão de salvar -->
    <button type="submit" class="btn btn-success btn-sm floating-button">Salvar </button>
	 </li>
</form>	

  
    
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
