<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
  <link href="logo.png" rel="icon">
    <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">
    <link rel="stylesheet" href="css/style.css">
    <title>Controle de Notas</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css" integrity="sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO" crossorigin="anonymous">
    <link rel="stylesheet" href="css/bootstrap.min.css">
	   <!--<link rel="stylesheet" href="css/bootstrap.min.css">-->
    <link rel="stylesheet" href="css/owl.theme.default.min.css">
    
    <style>
        body {
            font-family: 'Roboto', sans-serif;
        }
        .table-sm th, .table-sm td {
            font-size: 0.875rem; /* Diminuir tamanho da fonte */
        }
        .thead th {
            font-weight: 700; /* Negrito */
        }
        .btn-flutuante {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 1000;
        }
		

        /* Estilos para ocultar elementos durante a impressão */
        @media print {
            .btn-flutuante,.breadcrumb,.pagination {
                display: none !important;
            }

            /* Configuração da orientação para paisagem */
            @page {
                size: landscape;
            }
        }
    </style>    
    <script>
      

            $('input').keypress(function (e) {
                var code = null;
                code = (e.keyCode ? e.keyCode : e.which);
                return (code == 13) ? false : true;
            });
        });

        function printPage() {
            window.print();
        }
		
		
    </script>
</head>

<body>
<div class="container">
    <?php
	header('Content-Type: text/html; charset=utf-8');
     include '../include.php';
     
    if (!$conn) {
        die("Falha na conexão com o banco de dados: " . mysqli_connect_error());
    }
		$idcurso = 	filter_input(INPUT_POST, 'idcurso', FILTER_SANITIZE_NUMBER_INT);
		 $idaluno = filter_input(INPUT_POST, 'idaluno', FILTER_SANITIZE_STRING);
		 $nomealuno = filter_input(INPUT_POST, 'nomealuno', FILTER_SANITIZE_STRING);
	     $sql = "SELECT * FROM tabalunos WHERE idaluno = '$idaluno'  " ;
	     $result = mysqli_query($conn, $sql) or die('Não capturou o id do aluno'); 

    ?>
 <div class="alert alert-primary text-center">
        <img src="logo2.png" width="80">
        <h6 class="transparent-text">Instituto Bruno Gaspar</h6>
        <p class="transparent-text">AVENIDA MAJOR WILSON, 2155 – FONTE BOA - CASTANHAL - PARÁ</p>
		<p class="transparent-text"> CNPJ: 44.387.534/0001-98</p>
        <p class="transparent-text">brunogaspar@gmail.com</p>
    </div>


 <?php
 while ($row = mysqli_fetch_assoc($result)) {
	 
	
	 $turno = $row["turno"];
	 $turma = $row["turma"];
	 $serie = $row["serie"];
 ?>		   
	<input type = "hidden" value="<?php echo $row["idaluno"] ;?>" name="codaluno">
	<input type = "hidden"  value="<?php echo $row["Anoletivo"] ;?>" name="anoletivo">
	
	<table class="table table-bordered table-sm">
    <tbody>
        <tr>
            <td><?php echo "Nome: " . $nomealuno; ?></td>
            <td><?php echo "Ano: " . $serie . ' - Turma: ' . $turno . " " . $turma; ?></td>
        </tr>
        <tr>
            <th colspan="8" align="center">
                BOLETIM NOTAS   <?php echo $nomecurso;?>  - TURMA: 
            </th>
        </tr>
    </tbody>
</table>


        <?php
		

        // Consulta as disciplinas
        $sqldisc = "SELECT * FROM disciplinas WHERE idcurso = '$idcurso'";
        $resdisc = mysqli_query($conn, $sqldisc);

        while ($rowdisc = mysqli_fetch_assoc($resdisc)) {
            $nomedisc = $rowdisc['nomedisciplina'];

          
	<?php 
 }
    mysqli_close($conn);
?>




  <ul class="nav nav-pills nav-fill">
 
 
  <li class="nav-item">
  <p>____________________</p>
    <a class="nav-link" href="#">Resultado</a>
  </li>
  
</ul>

	
<div class="mx-auto" style="width: 980px;">
<ul class="nav justify-content-end">	
		
  <li class="nav-item">

   <button class="btn btn-primary" onclick="printBoletim()">Imprimir </button>   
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
