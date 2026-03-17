

<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Centro de Aprendizagem Crescer</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="logo.ico" rel="icon">
  <link href="logo.ico" rel="apple-touch-icon">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script>
  
  <!--<meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">-->
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css" integrity="sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO" crossorigin="anonymous">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script>

  <!-- Template Main CSS File -->
  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <link rel="stylesheet" href="css/owl.theme.default.min.css">
  <link rel="stylesheet" href="css/style.css">


  <style>
    body {
      background-color: #FFFAFA;
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }

    th, td {
      padding: 8px;
      text-align: left;
    }

    th {
      background-color: #f2f2f2;
    }

    input[type="text"] {
      border: none;
      width: 100%;
      box-sizing: border-box;
      text-align: center;
    }

    .no-border-input {
      border: none;
      text-align: center;
    }

    .no-border-input:focus {
      outline: none;
	}
	  @media print {
      .btn {
        display: none;
      }
  </style>
</head>

<body>
  

  <header id="header" class="header d-flex align-items-center">

      </header><!-- End Header -->
  <!-- End Header -->

  <main id="main">

    <section class="sample-page">
		
      <div class="container" data-aos="fade-up">
    
	   <?php 
	   $conn = mysqli_connect("186.202.152.141", "agendacrescer", "C@rd710!*", "agendacrescer") or die("Não foi possível conectar ao banco de dados");
		 $id = filter_input(INPUT_POST, 'codaluno', FILTER_VALIDATE_INT);
		 $anoletivo = filter_input(INPUT_POST, 'anoletivo', FILTER_SANITIZE_STRING);
		 $ano_atual = date("Y");
	    $sql = "SELECT * FROM TabBoletim  WHERE codaluno = '$id' and Anoletivo = ' $anoletivo' " ;
	    $result = mysqli_query($conn, $sql) or die('Informe o códido e o ano pretendido para a visualização'); 
        ?>
<div class="alert alert-success" role="alert">
Centro de Aprendizagem Crescer
<ul class="nav justify-content-end">
  <li class="nav-item">
     <img src = "assets\img\logo.png" width="60">
  </li>  
</ul>

</div>
<nav aria-label="breadcrumb">
  <ol class="breadcrumb">
  
       <li class="breadcrumb-item"><a href="..\Busca.php">Busca</a></li>
    <li class="breadcrumb-item active" aria-current="page">Boletim</li>
	</ol>
</nav>

<div class="container" >
<!--<div class="mx-auto"  align="center" style="width: 980px;">-->
  
  <div class="container" >
   <div class="container-fluid ">
    <div class="row justify-content-begin">
<table class="table-sm table-bordered ">    
  
  <tbody>
  

  <thead >
    <tr >
				<tr><th>Código</th>
                <th>Nome</th>
				<th>Ano</th>
				<th>Turma</th>
				<th>Turno</th>
				<th>Ano Letivo</th></tr>	</br></br>
				
    </tr>
 
   <form method="POST" action ="processa_notasmedio.php" target="_blanck">
    
    <tr>
		<?php
 while ($row = mysqli_fetch_assoc($result)) {
 ?>	
	<td><?php echo $row["codaluno"];?></td>
    <td><?php echo utf8_encode($row["nome"]);?></td>
	   <td><?php echo utf8_encode($row["serie"]);?></td>
	   <td><?php echo utf8_encode($row["turma"]);?></td>
	   <td><?php echo utf8_encode($row["turno"]);?></td>
	   <td><?php echo $row["Anoletivo"] ;?></td>	 
	<input type = "hidden" value=<?php echo $row["codaluno"] ;?>" name="codaluno">
	<input type = "hidden"  value="<?php echo $row["Anoletivo"] ;?>" name="anoletivo">
    </tr></br>
       
  <tbody>
  
</table>
</br>
<table class="table-sm table-bordered "></br>

  <thead>
    <tr class="table-success">
      <th scope="col">Disciplina</th>
      <th scope="col">1ª Bim</th>
      <th scope="col">2ª Bim</th>
	       <th scope="col">Recup</th>
      <th scope="col">3ª Bim</th>
	  <th scope="col">4ª Bim</th>
	       <th scope="col">Recup</th>
		        <th scope="col">Média</th>
				<th scope="col">Resultado</th>
    </tr>
  </thead>
  
  
  
  
  <tbody>
  
 <tr >
      <th scope="row">Língua Portuguesa</th>
   <td><input type = "text" size = "3" value="<?php echo round($row["portn1"],1);?>" name="portn1"></td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["portn2"],1);?>" name="portn2"></td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["portnrec1"],1);?>"name="portnrec1"></td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["portn3"],1);?>" name="portn3"></td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["portn4"],1);?>" name="portn4"></td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["portnrec2"],1);?>" name="portnrec2"></td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["portn5"],1);?>" name="portn5"></td>
	

	<?php if (!empty($_POST["portn4"])): ?>
            <td><?php echo $row["port"]; ?></td>
        <?php endif; ?>
	
	<tr>
      <th scope="row">Literatura</th>     
	  
     <td><input type = "text" size = "3"  value="<?php echo round($row ["lit1"],1);?>" name="lit1"></td>
	<td><input type = "text" size = "3"  value="<?php echo round($row ["lit2"],1);?>" name="lit2"></td>
	<td><input type = "text" size = "3"  value="<?php echo round($row ["litrec1"],1);?>" name="litrec1"></td>
	<td><input type = "text" size = "3"  value="<?php echo round($row ["lit3"],1);?>" name="lit3"></td>
	<td><input type = "text" size = "3"  value="<?php echo round($row ["lit4"],1);?>" name="lit4"></td>
	<td><input type = "text"  size = "3"   value="<?php echo round($row ["litrec2"],1);?>" name="litrec2"></td>
	<td><input type = "text" size = "3"  value="<?php echo round($row ["lit5"],1);?>" name="lit5"></td>
			<?php if (!empty($_POST["lit4"])): ?>
            <td><?php echo $row["literatura"]; ?></td>
        <?php endif; ?>
    </tr>	  
          
		  
		  
	 <tr>
      <th scope="row">Artes</th>     
	  
         <td><input type = "text" size = "3"  value="<?php echo round($row["ensart1"],1);?>" name="ensart1"></td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["ensart2"],1);?>" name="ensart2"></td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["ensartrec1"],1);?>" name="ensartrec1"></td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["ensart3"],1);?>" name="ensart3"></td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["ensart4"],1);?>" name="ensart4"></td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["ensartrec2"],1);?>" name="ensartrec2"></td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["ensart5"],1);?>" name="ensart5"></td>
	<?php if (!empty($_POST["ensart4"])): ?>
            <td><?php echo $row["artes"]; ?></td>
        <?php endif; ?>
	 </tr>
		   
    </tr>
	  
	  
	  <tr>
		   
      <th scope="row">Redação</th>     
	  
     <td><input type = "text" size = "3"  value="<?php echo round($row ["red1"],1);?> " name="red1"></td>
	<td><input type = "text" size = "3"  value="<?php echo round($row ["red2"],1);?>" name="red2"></td>
	<td><input type = "text" size = "3"  value="<?php echo round($row ["redrec1"],1);?>" name="redrec1"></td>
	<td><input type = "text" size = "3"  value="<?php echo round($row ["red3"],1);?>" name="red3"></td>
	<td><input type = "text" size = "3"  value="<?php echo round($row ["red4"],1);?>" name="red4"></td>
	<td><input type = "text" size = "3"  value="<?php echo round($row ["redrec1"],1);?>" name="redrec2"></td>
	<td><input type = "text" size = "3"  value="<?php echo round($row ["red5"],1);?>" name="red5"></td>
	<?php if (!empty($_POST["red4"])): ?>
            <td><?php echo $row["redacao"]; ?></td>
        <?php endif; ?>
    </tr>
	
	<tr>
      <th scope="row">Inglês</th>     
	  
         <td><input type = "text" size = "3"  value="<?php echo round($row["ingles1"],1);?>" name="ingles1"> </td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["ingles2"],1);?>" name="ingles2"> </td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["ingrec1"],1);?>" name="inglesrec1"></td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["ingles3"],1);?>" name="ingles3"> </td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["ingles4"],1);?>" name="ingles4"></td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["ingrec2"],1);?>" name="inglesrec2"> </td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["ingles5"],1);?>" name="ingles5"></td>
	 <?php if (!empty($_POST["ingles4"])): ?>
            <td><?php echo $row["ingles"]; ?></td>
        <?php endif; ?>
    </tr>
	
	  <tr>
      <th scope="row">Matemática</th>     
	  
      <td><input type = "text" size = "3"  value="<?php echo round($row["mat1"],1);?>" name="mat1"> </td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["mat2"],1);?>" name="mat2"> </td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["matrec1"],1);?>" name="matrec1"> </td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["mat3"],1);?>" name="mat3"> </td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["mat4"],1);?>" name="mat4"> </td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["matrec2"],1);?>" name="matrec2"> </td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["mat5"],1);?>" name="mat5"> </td>
	<?php if (!empty($_POST["mat4"])): ?>
            <td><?php echo $row["mat"]; ?></td>
        <?php endif; ?>	    
		   
    </tr>
	
	
	<tr>
<th scope="row">Biologia</th>
	
<td><input type = "text" size = "3"  value="<?php echo round($row["biol1"],1);?>" name="biol1"> </td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["biol2"],1);?>" name="biol2"> </td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["biolrec1"],1);?>" name="biolrec1"> </td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["biol3"],1);?>" name="biol3"> </td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["biol4"],1);?>" name="biol4"> </td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["biolrec2"],1);?>" name="biolrec2"> </td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["biol5"],1);?>" name="biol5"> </td>
<?php if (!empty($_POST["biol4"])): ?>
            <td><?php echo $row["Biologia"]; ?></td>
        <?php endif; ?>
	
	</tr>
	
		<tr>
<th scope="row">Física</th>

	
<td><input type = "text" size = "3"  value="<?php echo round($row["fisica1"],1);?>" name="fisica1"> </td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["fisica2"],1);?>" name="fisica2"> </td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["fisicarec1"],1);?>" name="fisicarec1"> </td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["fisica3"],1);?>" name="fisica3"> </td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["fisica4"],1);?>" name="fisica4"> </td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["fisicarec2"],1);?>" name="fisicarec2"> </td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["fisica5"],1);?>" name="fisica5"> </td>
	<?php if (!empty($_POST["fisica4"])): ?>
            <td><?php echo $row["Fisica"]; ?></td>
        <?php endif; ?>
	
</tr>
	<tr>
<th scope="row">Química</th>
<td><input type = "text" size = "3"  value="<?php echo round($row["quim1"],1);?>" name="quim1"> </td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["quim2"],1);?>" name="quim2"> </td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["quimrec1"],1);?>" name="quimrec1"> </td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["quim3"],1);?>" name="quim3"> </td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["quim4"],1);?>" name="quim4"> </td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["quimrec2"],1);?>" name="quimrec2"> </td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["quim5"],1);?>" name="quim5"> </td>
	
	<?php if (!empty($_POST["quim4"])): ?>
            <td><?php echo $row["Quimica"]; ?></td>
        <?php endif; ?>
</tr>
      <tr>
      <th scope="row">História</th>     
	  	  
     <td><input type = "text" size = "3"  value="<?php echo round($row["hist1"],1);?>" name="hist1"> </td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["hist2"],1);?>" name="hist2"> </td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["histrec1"],1);?>" name="histrec1"> </td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["hist3"],1);?>" name="hist3"> </td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["hist4"],1);?>" name="hist4"> </td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["histrec2"],1);?>" name="histrec2"> </td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["hist5"],1);?>" name="hist5"> </td>
		<?php if (!empty($_POST["hist4"])): ?>
            <td><?php echo $row["Hist"]; ?></td>
        <?php endif; ?>	    
	
				    
		   
    </tr>
      
    <tr>
      <th scope="row">Geografia</th>     
	<td><input type = "text" size = "3"  value="<?php echo round($row["geog1"],1);?>" name="geog1"> </td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["geog2"],1);?>" name="geog2"> </td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["geogrec1"],1);?>" name="geogrec1"> </td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["geog3"],1);?>" name="geog3"> </td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["geog4"],1);?>" name="geog4"> </td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["geogrec2"],1);?>" name="geogrec2"> </td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["geog5"],1);?>" name="geog5"> </td>
	 <?php if (!empty($_POST["geog4"])): ?>
            <td><?php echo $row["geog"]; ?></td>
        <?php endif; ?>
    </tr>
	
	<tr >
      <th scope="row">Filosofia</th>
 	<td><input type = "text" size = "3"  value="<?php echo round($row["filosofia1"],1);?>" name="filosofia1"> </td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["filosofia2"],1);?>" name="filosofia2"> </td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["filrec1"],1);?>" name="filrec1"> </td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["filosofia3"],1);?>" name="filosofia3"> </td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["filosofia4"],1);?>" name="filosofia4"> </td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["filrec2"],1);?>" name="filrec2"> </td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["filosofia5"],1);?>" name="filosofia5"> </td>
	<?php if (!empty($_POST["filosofia4"])): ?>
            <td><?php echo $row["Filosofia"]; ?></td>
        <?php endif; ?>
	 	   
    </tr>
		
		
	<tr>
<th scope="row">Líng.Extr.Espanhol</th>

	
	<td><input type = "text" size = "3"  value="<?php echo round($row["espan1"],1);?>" name="espan1"> </td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["espan2"],1);?>" name="espan2"> </td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["espanrec1"],1);?>" name="espanrec1"> </td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["espan3"],1);?>" name="espan3"> </td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["espan4"],1);?>" name="espan4"> </td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["espanrec2"],1);?>" name="espanrec2"> </td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["espan5"],1);?>" name="espan5"> </td>
	<?php if (!empty($_POST["espan4"])): ?>
            <td><?php echo $row["espanhol"]; ?></td>
        <?php endif; ?>
		
</tr>
	
    
	<tr>
<th scope="row">Sociologia</th>
	
<td><input type = "text" size = "3"  value="<?php echo round($row["sociol1"],1);?>" name="sociol1"> </td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["sociol2"],1);?>" name="sociol2"> </td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["sociolrec1"],1);?>" name="sociolrec1"> </td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["sociol3"],1);?>" name="sociol3"> </td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["sociol4"],1);?>" name="sociol4"> </td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["sociolrec2"],1);?>" name="sociolrec2"> </td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["sociol5"],1);?>" name="sociol5"> </td>
	<?php if (!empty($_POST["sociol4"])): ?>
            <td><?php echo $row["Sociologia"]; ?></td>
        <?php endif; ?>
</tr>
		  
		  
		  <tr>
      <th scope="row">Ed.Física</th>     
	  
        <td><input type = "text" size = "3"  value="<?php echo round($row["edfis1"],1);?>" name="edfis1"> </td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["edfis2"],1);?>" name="edfis2"> </td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["edfisrec1"],1);?>" name="edfisrec1"> </td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["edfis3"],1);?>" name="edfis3"> </td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["edfis4"],1);?>" name="edfis4"> </td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["edfisrec2"],1);?>" name="edfisrec2"> </td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["edfis5"],1);?>" name="edfis5"> </td>
	<?php if (!empty($_POST["edfis4"])): ?>
            <td><?php echo $row["edfisica"]; ?></td>
        <?php endif; ?>
    </tr>
	
	  
	 <tr>
      <th scope="row">Debates Conteporâneos</th>     
	  
        <td><input type = "text" size = "3"  value="<?php echo round($row["debatescont1"],1);?>" name="debatescont1"> </td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["debatescont2"],2);?>" name="debatescont2"> </td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["debatescont5"],5);?>" name="debatescont5"> </td>
		
	 <td><?php echo $row["DebatesContemporaneos"];?></td>
    </tr>
	<tr>
      <th scope="row">Projeto de Vida</th>     
	  
        <td><input type = "text" size = "3"  value="<?php echo round($row["projvida1"],1);?>" name="projvida1"> </td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["projvida2"],2);?>" name="projvida2"> </td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["projvida5"],5);?>" name="projvida5"> </td>
		
	 <td><?php echo $row["projetodevida"];?></td>
    </tr>
	
	<tr>
      <th scope="row">Prática da argumentação</th>     
	  
        <td><input type = "text" size = "3"  value="<?php echo round($row["pratarg1"],1);?>" name="pratarg1"> </td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["pratarg2"],2);?>" name="pratarg2"> </td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["pratarg5"],5);?>" name="pratarg5"> </td>
		
	 <td><?php echo $row["praticaargumentacao"];?></td>
    </tr>
	
	<tr>
      <th scope="row">Núcleo de Invest.Mat.</th>     
	  
        <td><input type = "text" size = "3"  value="<?php echo round($row["nucleoInvMatemat1"],1);?>" name="nucleoInvMatemat1"> </td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["nucleoInvMatemat2"],2);?>" name="nucleoInvMatemat2"> </td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["nucleoInvMatemat5"],5);?>" name="nucleoInvMatemat5"> </td>
		
	 <td><?php echo $row["nucleoinvestmatematica"];?></td>
    </tr>
		    
	<tr>
      <th scope="row">Obs.Fen.Biológicos</th>     
	  
        <td><input type = "text" size = "3"  value="<?php echo round($row["obsfenomenosbiol1"],1);?>" name="obsfenomenosbiol1"> </td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["obsfenomenosbiol2"],2);?>" name="obsfenomenosbiol2"> </td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["obsfenomenosbiol5"],5);?>" name="obsfenomenosbiol5"> </td>
		
	 <td><?php echo $row["obsfenomenosbiol"];?></td>
    </tr>
	<tr>
      <th scope="row">Inv.Quimicas</th>     
	  
        <td><input type = "text" size = "3"  value="<?php echo round($row["invquimica1"],1);?>" name="invquimica1"> </td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["invquimica2"],2);?>" name="invquimica2"> </td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["invquimica5"],5);?>" name="invquimica5"> </td>
		
	 <td><?php echo $row["invquimica"];?></td>
    </tr>
		   <tr>
      <th scope="row">Of.Fisica Investigat.</th>     
	  
        <td><input type = "text" size = "3"  value="<?php echo round($row["oficinafisicainvestigativa1"],1);?>" name="oficinafisicainvestigativa1"> </td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["oficinafisicainvestigativa2"],2);?>" name="oficinafisicainvestigativa2"> </td>
	<td><input type = "text" size = "3"  value="<?php echo round($row["oficinafisicainvestigativa5"],5);?>" name="oficinafisicainvestigativa5"> </td>
		
	 <td><?php echo $row["oficinafisicainvestigativa"];?></td>
    </tr> 
	 
  </tbody>
  
  
  
	<tr>
        <th scope="row">Faltas</th>
        <td align="center"><input type = "text" size = "3"  value=" <?php echo $row["qtdefalta"];?>" name="faltas"></p></td>
		<th scope="row">Freq.:</th>
        <td align="center"><input type = "text" size = "3"  value=" <?php echo $row["freq"];?>" name="freq"></p></td>
    </tr><br/>
	
</tbody>

  <?php
 }
	 ?>
</table><br/><br/>
<!--<div class="mx-auto" style="width: 480px;">-->
<div class="mx-auto" style="width: 780px;">
<ul class="nav justify-content-end">	
		
  <li class="nav-item">
<button type="submit" class="btn btn-primary">Atualiza</button>
   <button class="btn btn-primary" onclick="printBoletim()">Imprimir </button>   
 </li>
  </ul>
    </div>
    </form> 

        </div>    

 
</div>
</div>
<!--</div>-->
</div>
	</div>	 	
  

	  
 <?php

     mysqli_close($conn);
	 
     echo "</table>"
	 
	 
?>


<div class="mx-auto"  align="center" style="width: 980px;"
  <div class="row justify-content-center">
		
               
 </div>

	</div>
	  	  
	  
	  
  

  </main><!-- End #main -->

</div>
</div>

</section>
  <!-- ======= Footer ======= -->
  <footer id="footer" class="footer">

    

    

  </footer><!-- End Footer -->
  <!-- End Footer -->

  <a href="#" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <div id="preloader"></div>

  <!-- Vendor JS Files -->
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/aos/aos.js"></script>
  <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>
  <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>
  <script src="assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>

 <!-- Template Main JS File -->
  <script src="assets/js/main.js"></script>
<script>
function printBoletim() {
    window.print();
}
</script>

</body>

</html>

