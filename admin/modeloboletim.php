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
	
	<style>
  .smaller-font {
    font-size: 0.85rem; /* Ajuste o tamanho da fonte */
  }
  
  .tight-spacing li {
    padding: 0.25rem 1rem; /* Diminui o espaçamento interno (padding) */
    margin-bottom: 0.2rem; /* Diminui o espaçamento entre os itens */
  }
  
  @media print {
      .btn {
        display: none;
      }
	  
	  .transparent-text {
    color: rgba(0, 0, 0, 0.5); /* Define transparência no texto */
    text-align: center; /* Alinha o texto ao centro */
}

.smaller-font {
    font-size: 0.9rem; /* Ajusta o tamanho da fonte */
}

.tight-spacing {
    line-height: 1.2; /* Reduz o espaçamento entre linhas */
}

</style>

    
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const inputs = Array.from(document.querySelectorAll('input[type="text"]'));

            document.addEventListener('keydown', function (event) {
                const index = inputs.indexOf(document.activeElement);
                if (event.key === 'ArrowDown' && index !== -1) {
                    event.preventDefault();
                    const nextInput = inputs[index + 1] || inputs[0];
                    nextInput.focus();
                } else if (event.key === 'ArrowUp' && index !== -1) {
                    event.preventDefault();
                    const prevInput = inputs[index - 1] || inputs[inputs.length - 1];
                    prevInput.focus();
                } else if (event.key === 'ArrowLeft' && index !== -1) {
                    event.preventDefault();
                    const currentRow = inputs.slice(index - (index % 7), index - (index % 7) + 7);
                    const currentIndex = currentRow.indexOf(document.activeElement);
                    const prevInput = currentRow[currentIndex - 1] || currentRow[currentRow.length - 1];
                    prevInput.focus();
                } else if (event.key === 'ArrowRight' && index !== -1) {
                    event.preventDefault();
                    const currentRow = inputs.slice(index - (index % 7), index - (index % 7) + 7);
                    const currentIndex = currentRow.indexOf(document.activeElement);
                    const nextInput = currentRow[currentIndex + 1] || currentRow[0];
                    nextInput.focus();
                }
            });

            inputs.forEach(input => {
                input.addEventListener('focus', function () {
                    this.select();
                });

                input.addEventListener('blur', function () {
                    const row = this.closest('tr');
                    const tm = parseFloat(row.querySelector('input[name^="tarefamin1"]').value.replace(',', '.')) || 0;
                    const tc = parseFloat(row.querySelector('input[name^="tc"]').value.replace(',', '.')) || 0;
                    const p1 = parseFloat(row.querySelector('input[name^="p1"]').value.replace(',', '.')) || 0;
                    const aval = parseFloat(row.querySelector('input[name^="aval1"]').value.replace(',', '.')) || 0;
                    const mg = tm + tc + p1 + aval;
                    row.querySelector('.mg-value').textContent = mg.toFixed(2).replace('.', ',');
                });
            });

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
     include '../include.php';
     
    if (!$conn) {
        die("Falha na conexão com o banco de dados: " . mysqli_connect_error());
    }
		 $id = filter_input(INPUT_POST, 'idaluno', FILTER_SANITIZE_STRING);
		 $nomealuno = filter_input(INPUT_POST, 'nomealuno', FILTER_SANITIZE_STRING);
	     $sql = "SELECT * FROM boletim  WHERE idaluno = '$id'  " ;
	     $result = mysqli_query($conn, $sql) or die('Informe o códido e o ano pretendido para a visualização'); 
  
    ?>
<div class="alert alert-primary" role="alert">
  <ul class="nav justify-content-center">
    <li class="nav-item">
      <img src="logo2.png" width="80">
    </li>
    <li class="nav-item">
      <h6 class="transparent-text">Instituto Bruno Gaspar</h6>
    </li>
	
  </ul>
</div>
  <ul class=" text-center smaller-font tight-spacing">
  
    <li class=" transparent-text">AVENIDA MAJOR WILSON, 2155 – FONTE BOA - CASTANHAL - PARÁ</li>
    <li class=" transparent-text">brunogaspar@gmail.com</li>
  </ul>


 <?php
 while ($row = mysqli_fetch_assoc($result)) {
	 
	 $nomealuno = $row["nome"];
	 $turno = $row["turno"];
	 $turma = $row["turma"];
	 $serie = $row["serie"];
 ?>		   
	<input type = "hidden" value=<?php echo $row["idaluno"] ;?>" name="codaluno">
	<input type = "hidden"  value="<?php echo $row["Anoletivo"] ;?>" name="anoletivo">
	
	
       <table class="table table-bordered table-sm">
   <tbody>
    <tr>
	
	
	<td><?php echo 'Nome :'. $nomealuno ?></td>
	<td><?php echo "Ano : " . $serie. '' .  ' Turma  : '. $turno . " " . $turma ?></td>
   
    </tr> 
   <tr>	
	<th colspan="8" align="center">BOLETIM NOTAS TÉCNICO DE ENFERMAGEM - TÉCNICO DE ENFERMAGEM - TURMA: HERÓIS DA SAÚDE 2023</th>
	 </tr> 
  </tbody>
</table>       
    

    <div class="mx-auto">
        <form method="POST" action="" autocomplete="off">
		<div class="container">
  <div class="row justify-content-md-center">
   <div class="col col-lg-4">
		
		  </div>
   	 
</div>
</div>

            <table class="table table-striped text-start align-middle table-bordered table-hover mb-0 table-sm">
			 <thead class="thead">
    <tr>
       
        <th rowspan="2">Disciplinas</th>
		<th colspan="3" align="center" text="center">Notas</th>
		
    </tr>
    <tr>
        <th>Nota</th>
      	<th>Rec.</th>
		<th>Faltas</th>
        <th>Média</th>
         <th>Total </br>faltas.</th>
    
               
    </tr>
</thead>
               <tbody>
  
 <tr>
 <?php 
 $sqldisc="Select * from disciplinas where idcurso = '1' ";
 $resdisc = mysqli_query($conn,$sqldisc);
 while ($rowdisc = mysqli_fetch_assoc($resdisc)){
	 
	 $nomedisc = $rowdisc['nomedisciplina'];
 
 ?>
      <th scope="row"><?php echo $nomedisc; ?></th>
	  <td><?php echo round($row["portn1"],1);?></td>
	<td><?php echo round($row["portn2"],1);?></td>
	<td><?php echo round($row["portnrec1"],1);?></td>	
	<td><?php echo round($row["faltas1"],1);?></td>	
	<td><?php echo round($row["portn5"],1);?> </td>
	<td align="center"> <?php echo $row["qtdefalta"];?></p></td>
 <?php } ?> 
   
	
	
	   
    </tr>


    <tr>
        <th>Situação Atual:</th>
    </tr>
    <tr>
        <th>Porcentagem de faltas em relação à carga horária: 1,2% (Máximo permitido: 25%)</th>
    </tr>
    <tr>
        <td>RF: Recuperação Final TF: Total:</td>
    </tr>


	
  </tbody> 
	
	</table></br>


<?php 
 }
    mysqli_close($conn);
?>



  <ul class="nav nav-pills nav-fill">
  <li class="nav-item ">
									<p>____________________</p>
    <a class="nav-link " href="#">Secretaria</a>
  </li>
  <li class="nav-item">
  <p>____________________</p>
    <a class="nav-link" href="#">Diretora</a>
  </li>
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
