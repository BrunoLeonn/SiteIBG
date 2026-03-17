<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
  <link href="logo.png" rel="icon">
    <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">
    <link rel="stylesheet" href="css/style.css">
    <title>Declarações</title>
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
    font-family: Arial, sans-serif;
    font-size: 12px;
    margin: 0;
    padding: 0;
    background-color: #fff;
  }

  .wrapper {
    width: 100%;
    display: flex;
    justify-content: center;
  }

  .container {
    max-width: 750px; /* largura ideal para impressão */
    width: 100%;
    margin: 20px auto;
    padding: 20px;
    box-sizing: border-box;
  }

  .alert-primary {
    text-align: center;
    font-size: 11px;
    padding: 10px 0;
    margin-bottom: 10px;
  }

  .texto-justificado {
    text-align: justify;
    line-height: 1.5;
    font-size: 12px;
    margin-bottom: 10px;
  }

  .text-center {
    text-align: center !important;
  }

  .btn-flutuante {
    margin-top: 20px;
  }

  /* Impressão */
  @media print {
    body {
      margin: 0;
      padding: 0;
    }

    .wrapper {
      display: block;
    }

    .container {
      margin: 0 auto;
      padding: 0;
      width: 100%;
      max-width: 750px;
    }

    .btn-flutuante, .nav, .nav-item {
      display: none !important;
    }

    @page {
      size: A4 portrait;
      margin: 20mm 25mm;
    }
  }
</style>


    <style>
        
        .btn-flutuante {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 1000;
        }
		

        /* Estilos para ocultar elementos durante a impressão */
        @media print {
            .btn-flutuante,.breadcrumb,.pagination,.nav-link {
                display: none !important;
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
<div class="wrapper">
  <div class="container">

    <?php
	header('Content-Type: text/html; charset=utf-8');
     include '../include.php';
	 mysqli_set_charset($conn, "utf8");
	 
     
    if (!$conn) {
        die("Falha na conexão com o banco de dados: " . mysqli_connect_error());
    }
		$idcurso = 	filter_input(INPUT_POST, 'idcurso', FILTER_SANITIZE_NUMBER_INT);
		 $idaluno = filter_input(INPUT_POST, 'idaluno', FILTER_SANITIZE_STRING);
		 $nomealuno = filter_input(INPUT_POST, 'nomealuno', FILTER_SANITIZE_STRING);
		 $curso = filter_input(INPUT_POST, 'curso', FILTER_SANITIZE_STRING);
		  $turno = filter_input(INPUT_POST, 'turno', FILTER_SANITIZE_STRING);
	     $sql = "SELECT * FROM tabaluno WHERE idaluno = '$idaluno'  " ;
	     $result = mysqli_query($conn, $sql) or die('Não capturou o id do aluno'); 
      
    ?>
 <div class="container border rounded p-2 mb-3 shadow-sm bg-light">
  <div class="row align-items-center">
    <div class="col-auto">
      <img src="logo2.png" width="60" alt="Logo Instituto">
    </div>
    <div class="col ps-3">
	<ul class="nav justify-content-end">
  <li class="nav-item">
    <a class="nav-link active" aria-current="page" href="alunos.php" title="Fechar">X</a>
  </li>
  
</ul>
      <h6 class="mb-1 fw-bold text-uppercase text-primary">Instituto Bruno Gaspar</h6>
      <p class="mb-0 small">AV. COMANDANTE ASSIS 2136A – ESTRELA – CASTANHAL – PARÁ</p>
      <p class="mb-0 small">CNPJ: 44.387.534/0001-98</p>
      <p class="mb-0 small">brunogaspar@gmail.com</p>
    </div>
  </div>
</div>



 <?php
 while ($row = mysqli_fetch_assoc($result)) {
	 
	 $cpf = $row['cpf'];
	$anoletivo = $row['anoletivo'];
		$turma = $row['turma'];
	 
 ?>		   
	<input type = "hidden" value="<?php echo $row["idaluno"] ;?>" name="codaluno">
	<input type = "hidden"  value="<?php echo $row["Anoletivo"] ;?>" name="anoletivo">
	<div class="text-center">
	<h6>DESLIGAMENTO</h6>
	<p class="texto-justificado">
     &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; A empresa IBG INSTITUTO BRUNO GASPAR, CNPJ: 44.387.534/0001-98 informa a estudante <?php echo $nomealuno; ?> com CPF:<?php echo $cpf; ?>, matriculada no Curso <?php echo $curso;?>, na turma <?php echo $turma;?>, cursando o 1º período, venho, por meio deste, informar o desligamento por inadimplência financeira. Ficando ciente de que a partir dessa documentação o desligamento do curso, perderá o vínculo com o mesmo e com a instituição, bem como o direito da condição de aluno regular.
	 </br></br>

     
	 <p style="text-align: right;">
	
    <?php
    // Define o timezone para garantir que a data esteja correta
    date_default_timezone_set('America/Sao_Paulo');

    // Obtem a data atual
    $cidade = "Castanhal";
    $dia = date('d');
    $mes = date('m');
    $ano = date('Y');

    // Array para os meses em português
    $meses = [
        1 => "janeiro", 2 => "fevereiro", 3 => "março", 4 => "abril",
        5 => "maio", 6 => "junho", 7 => "julho", 8 => "agosto",
        9 => "setembro", 10 => "outubro", 11 => "novembro", 12 => "dezembro"
    ];

    // Formatação da data por extenso
    echo $cidade . ", " . $dia . " de " . $meses[(int)$mes] . " de " . $ano;"</br></br>"
    ?>
</p>

</br></br>
	
	<p class="texto-justificado"></br></br></br></br>



_<p style="text-align: center;">
    __________________________ <br><br>
    BRUNO JOSÉ GASPAR DA SILVA<br>
    Diretor do Instituto
</p>

</p>
	</div>
	</div>
	</div>          
	<?php 
 }
    mysqli_close($conn);
?>
 

	
<div class="mx-auto" style="width: 780px;">
<ul class="nav justify-content-end">	
		
  <li class="nav-item">

   <button class="btn-flutuante btn btn-primary btn-sm" onclick="printBoletim()">Imprimir </button>   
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
