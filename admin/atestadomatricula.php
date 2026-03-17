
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
    max-width: 750px; /* Largura ideal para impressão */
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
    white-space: normal;
    overflow-wrap: break-word; /* Quebra palavras longas */
    word-wrap: break-word;     /* Garante compatibilidade */
    word-break: break-word;     /* Força a quebra se necessário */
  }

  .text-center {
    text-align: center !important;
  }

  .btn-flutuante {
    margin-top: 20px;
  }

  /* Impressão */
  @media print {
    @page {
      size: A4 portrait;
      margin: 20mm 20mm; /* Margens menores para mais conteúdo */
    }

    body {
      background-color: white;
      -webkit-print-color-adjust: exact;
      margin: 0;  /* Resetar margens do body */
      padding: 0; /* Resetar padding do body */
      font-size: 12px;
    }

    .container {
      max-width: 100%;
      width: 100%; /* Usar toda a largura disponível */
      padding: 0;  /* Resetar padding do container */
      margin: 0;  /* Resetar margens do container */
    }

    .texto-justificado {
      text-align: justify !important;
    }

    .btn-flutuante,
    .nav,
    .nav-item,
    .breadcrumb,
    .pagination,
    .nav-link {
      display: none !important;
    }
  }

  .btn-flutuante {
    position: fixed;
    bottom: 20px;
    right: 20px;
    z-index: 1000;
  }
</style>
    <script>
      

            $('input').keypress(function (e) {
                var code = null;
                code = (e.keyCode ? e.keyCode : e.which);
                return (code == 13) ? false : true;
            });
        });
		
		
    </script>
</head>

<body>
<div class="wrapper">
  <div class="container">

<?php
session_start(); // ✅ OBRIGATÓRIO
header('Content-Type: text/html; charset=utf-8');
include '../include.php';

$usuario = $_SESSION['usuario'];

if (!$conn) {
    die("Falha na conexão com o banco de dados: " . mysqli_connect_error());
}

$idcurso = filter_input(INPUT_POST, 'idcurso', FILTER_SANITIZE_NUMBER_INT);
$idaluno = filter_input(INPUT_POST, 'idaluno', FILTER_SANITIZE_STRING);
$nomealuno = filter_input(INPUT_POST, 'nomealuno', FILTER_SANITIZE_STRING);
$curso = filter_input(INPUT_POST, 'curso', FILTER_SANITIZE_STRING);
$turno = filter_input(INPUT_POST, 'turno', FILTER_SANITIZE_STRING);

$sql = "SELECT * FROM tabaluno WHERE idaluno = '$idaluno'";
$result = mysqli_query($conn, $sql) or die('Não capturou o id do aluno');

$_SESSION['usuario'] = $usuario; // ✅ Sessão salva
?>
 
<div class="container border rounded p-2 mb-3 shadow-sm bg-light">
  <div class="row align-items-center">
    <div class="col-auto">
      <img src="logo2.png" width="60" alt="Logo Instituto">
    </div>
    <div class="col ps-3">
      <ul class="nav justify-content-end">
        <li class="nav-item">
          <!-- Link para alunos.php - a sessão será mantida automaticamente -->
          <a class="nav-link text-danger fw-bold" href="alunos.php" title="Fechar">✖</a>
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
	$filiacao = $row['filiacao'];
	$rg = $row['rg'];
	 
 ?>		   
	<input type = "hidden" value="<?php echo $row["idaluno"] ;?>" name="codaluno">
	<input type = "hidden"  value="<?php echo $row["Anoletivo"] ;?>" name="anoletivo">
	<div class="text-center"><h6>ATESTADO DE MATRÍCULA</h6>
	<div class="texto-justificado">
    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Declaro para os devidos fins que <?php echo $nomealuno; ?>, com o CPF: <?php echo $cpf; ?>, 
    filho(a) de <?php echo $filiacao; ?>, aluno(a) regularmente matriculado(a) neste estabelecimento em <?php echo $anoletivo;?>, cursando 
    <?php echo $curso;?>, turno <?php echo $turno;?>.
</div>

<br><br>

<div class="texto-justificado">
    Por ser esta expressão da verdade, firmo o presente documento.
</div>

     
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
	
	<p class="texto-justificado">Atenciosamente,</p></br></br></br></br>



_<p style="text-align: center;">
    __________________________ <br><br>
    BRUNO JOSÉ GASPAR DA SILVA<br>
    Diretor do Instituto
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
