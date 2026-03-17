<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatório Escolar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { 
            font-family: 'Arial', sans-serif; 
            background-color: #fff; 
            padding: 10px; 
            font-size: 12px; 
            max-width: 21cm; 
            margin: auto;
        }
        .container {
            max-width: 100%;
            padding: 10px;
        }
        .header-section { 
            text-align: center; 
            margin-bottom: 10px; 
        }
        .header-section img { width: 60px; }
        .table { font-size: 11px; }
        .table th, .table td { text-align: center; padding: 2px; }
        .table input { border: none; text-align: center; width: 100%; background: transparent; }
        
    @media print {
       /* Configurações padrão para impressão */
        @page {
            /*size: letter landscape; /* PADRÃO: Sugere paisagem, mas o usuário pode mudar */
            margin: 0.5cm; /* Margens reduzidas */
        }
        
        /* Oculta elementos não essenciais para impressão */
        .no-print {
            display: none !important;
        }

        body {
            zoom: 70%; /* Reduz o zoom geral da página para caber mais conteúdo */
            -webkit-print-color-adjust: exact; /* Para imprimir cores de fundo (background-color) */
            print-color-adjust: exact;
        }

        .floating-button, .btn-flutuante, .navbar, .print-button {
            display: none !important;
        }

        .container {
            box-shadow: none;
            padding: 0;
        }

        /* Ajusta o tamanho da tabela principal para ocupar quase toda a largura */
        table {
            width: 98% !important; /* Aumenta a largura da tabela */
            margin-left: auto;
            margin-right: auto;
        }

        /* Ajusta o tamanho da fonte para a impressão */
        .table th, .table td {
            font-size: 9px !important; /* Reduz a fonte das células */
            padding: 1px !important; /* Reduz o padding das células */
        }

        .table input {
            font-size: 8px !important; /* Reduz a fonte dos inputs */
        }

        .header-section {
            font-size: 9px !important; /* Reduz a fonte do cabeçalho */
            margin-bottom: 0 !important;
        }

        .header-section img {
            width: 25px; /* Reduz o tamanho da logo */
        }

        .table-section {
            margin: 2px 0; /* Reduz a margem da seção da tabela */
        }

        tfoot tr th, tfoot tr td {
            font-size: 9px !important; /* Reduz a fonte do rodapé */
            padding: 1px !important;
        }
    }
    </style>
</head>


<header>

</header>
<body>
 
    <div class="container bg-white shadow p-4 rounded">
	 <ul class="nav justify-content-end">
  <li class="nav-item">
    <a class="nav-link active" aria-current="page" href="alunos.php" title="Fechar" >X</a>
  </li>
  
</ul>
        <div class="container border rounded p-2 mb-3 shadow-sm bg-light">
  <div class="row align-items-center">
    <div class="col-auto">
      <img src="logo2.png" width="60" alt="Logo Instituto">
    </div>
    <div class="col ps-3">
      <h6 class="mb-1 fw-bold text-uppercase text-primary">Instituto Bruno Gaspar</h6>
      <p class="mb-0 small">AV. COMANDANTE ASSIS 2136A – ESTRELA – CASTANHAL – PARÁ</p>
      <p class="mb-0 small">CNPJ: 44.387.534/0001-98</p>
      <p class="mb-0 small">brunojgaspar@gmail.com</p>
    </div>
  </div>
</div>

		
		
		<?php
    header('Content-Type: text/html; charset=utf-8');
    include '../include.php';
mysqli_set_charset($conn, "utf8");
    if (!$conn) {
        die("Falha na conexão com o banco de dados: " . mysqli_connect_error());
    }

    $idcurso = filter_input(INPUT_POST, 'idcurso', FILTER_SANITIZE_NUMBER_INT) ?? $_SESSION['idcurso'] ?? null;
    $idaluno = filter_input(INPUT_POST, 'idaluno', FILTER_SANITIZE_STRING) ?? $_SESSION['idaluno'] ?? null;
    $nomealuno = filter_input(INPUT_POST, 'nomealuno', FILTER_SANITIZE_STRING) ?? $_SESSION['nomealuno'] ?? null; ?>
        
        <table class="table table-bordered table-sm">
            <tbody>
			
			<?php $sqlaluno = "SELECT * FROM tabaluno WHERE idaluno = '$idaluno'";
		  $resultaluno = mysqli_query($conn, $sqlaluno) or die('Não capturou o id do aluno');
		  While ($rowaluno = mysqli_fetch_assoc($resultaluno)){
			  $nomealuno = $rowaluno['nomealuno'];
			  $nasc = $rowaluno["nasc"]; 
			  $filiacao = $rowaluno['filiacao'];
			  $matricula = $rowaluno['matricula'];
			  $natur = $rowaluno['naturalidade'];
			  $est = $rowaluno['estado'];
			  $cpf = $rowaluno['cpf'];
			  $rg = $rowaluno['rg'];
			  $profissao =$rowaluno['profissao'];
			  $curso = $rowaluno['curso'];
			  $anoletivo = $rowaluno['anoletivo'];
			  $nacion = $rowaluno['nacion'];
			  $filpai = $rowaluno['filpai'];
			  $orgexp = $rowaluno['orgexp'];
			  $dataexp = $rowaluno['dataexp'];
			
			  
		  }	?>		  
                <tr>
            <th class="table-light"> Nome:</th> <td><?php echo $nomealuno; ?></td>
           <th class="table-light">Nasc:</th>
<td><?php echo date('d/m/Y', strtotime($nasc)); ?></td>

           <th class="table-light"> Nome Pai:</th><td> <?php echo $filpai; ?></td>
          <th class="table-light">Matrícula:</th><td> <?php echo $matricula; ?> </td>	
                </tr>
                
                <tr>
                   <div class="row">      
        <th class="table-light">Nome Mãe:</th> <td><?php echo $filiacao; ?></td>
		<th class="table-light"> Naturalidade:</th> <td><?php echo $natur; ?> </td>
        <th class="table-light"> UF:</th> <td><?php echo $est; ?></td>
         <th class="table-light"> Nacionalidade: </th><td><?php echo $nacion; ?></td>
    </div>
                </tr>
				
				<tr>
				<div class="row">
       <th class="table-light">CPF:</th><td> <?php echo $cpf; ?></td>
       <th class="table-light">RG:</th> <td><?php echo $rg; ?></td>
       <th class="table-light">Órgão Expedidor:</th> <td><?php echo $orgexp; ?></td>
      <th class="table-light">Data Expedição:</th><td><?php echo date('d/m/Y', strtotime($dataexp)); ?></td>
    </div>   
	</tr></br>
	<tr>
				<div class="row">
       <th class="table-light">Curso:</th><td> <?php echo $curso; ?></td>
       <th class="table-light">Ano Letivo:</th> <td><?php echo $anoletivo; ?></td>
       <th class="table-light">Inicio:</th> <td></td>
      <th class="table-light">Colação:</th><td></td>
    </div>   
	</tr></br>
	
	
	<?php $sql = "SELECT * FROM boletim WHERE idaluno = '$idaluno'";
					  $result = mysqli_query($conn, $sql) or die('Não capturou o id do aluno');
					
					while ($row = mysqli_fetch_assoc($result)) {
					$curso = $row['curso'];
					$turno = $row["turno"];
					$turma = $row["turma"];
					}
					    ?>
            </tbody>
        </table>

        <table class="table table-striped table-bordered table-sm mt-4">
            <thead>
                <tr>
                    <th>Ano / Sem</th>
                    <th>Período</th>
                    <th>Componentes Curriculares</th>
                    <th>Nota</th>
                    <th>C H</th>
                    <th>Situação</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    $sqldisc = "SELECT * FROM disciplinas WHERE idcurso = '$idcurso'";
                    $resdisc = mysqli_query($conn, $sqldisc);

                    while ($rowdisc = mysqli_fetch_assoc($resdisc)) {
                        $nomedisc = $rowdisc['nomedisciplina'];
                        $iddisciplina = $rowdisc['iddisciplina'];
						//Buscar notas do aluno
                        $sqlnotas = "SELECT * FROM notas WHERE iddisciplina = '$iddisciplina' And idaluno = '$idaluno'";
                        $resnotas = mysqli_query($conn, $sqlnotas);
                        $notas = mysqli_fetch_assoc($resnotas);
						$media = $notas['mediafinal'];
						$resultado = $notas['resultado'];
						$anoletivo = $notas['anoletivo'];
						$cargahor = $notas['cargahor'];
						
						?>
						<tr>
                    <td style="width: 80px;" class="text-start">2025</td>
					<td><input type="text" value="1">  </td>
                        <th style='width: 370px;' class='text-start'><?php echo $nomedisc;?></th>				         
                         <td><?php echo $media;?></td>						 
                       <td><?php echo $cargahor;?></td>
                        <td style="width: 140px;' class='text-start"><?php echo $resultado;?> </td>
                </tr>
					<?php }?>
            </tbody>
			 <tfoot>
    <tr>
        <td colspan="3" class="text-left">
            Porcentagem de faltas em relação à carga horária: 1,2% (Máximo permitido: 25%)
        </td>
		
        <td colspan="3" class="text-left">
            Resultado:
        </td>
    </tr>
    <tr>
        <td colspan="3" class="text-left">
            Carga Horária Total do Curso: 1.670
        </td>
        <td colspan="3" class="text-center">
            Carga Horária Cursada: 1.670
        </td>
    </tr>
	 <tr>
        <td colspan="3" class="text-left">
            Conclusão do Curso: 
        </td>
        <td colspan="3" class="text-left">
            Frequência mínima – 75%
        </td>
    </tr>
</tfoot>



		<script>
function imprimirPagina() {
    window.print();
}
</script>
	
        </table>
    </div>
	
	
<div class="container">
 <li class="nav-item no-print">
        <button class="btn btn-info btn-sm print-button" onclick="imprimirPagina()">Imprimir</button>
    </li>
</div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
	<?php mysqli_close($conn);?>
</body>
</html>
