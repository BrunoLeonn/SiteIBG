<?php
session_start();
include '../include.php';
//mysqli_set_charset($conn, "utf8");

// Filtra e obtém os dados do formulário

  $idturma = filter_input(INPUT_POST, 'idturma', FILTER_SANITIZE_NUMBER_INT)?? $_SESSION['idturma'] ?? null;
  $idaluno = filter_input(INPUT_POST, 'idaluno', FILTER_SANITIZE_NUMBER_INT)?? $_SESSION['idaluno'] ?? null;
  $idcurso= filter_input(INPUT_POST, 'idcurso', FILTER_SANITIZE_NUMBER_INT)?? $_SESSION['idcurso'] ?? null;
  $nomealuno= filter_input(INPUT_POST, 'nomealuno', FILTER_SANITIZE_NUMBER_INT)?? $_SESSION['nomealuno'] ?? null;
  $usuario = $_SESSION['usuario'];


// Verifica se os dados foram recebidos
if (!$usuario) {   
	header('Location:login.php');
}

?>

<!DOCTYPE html>
<html lang="pt-br">
 
	<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Area do aluno </title>
  <link href="logo2.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">
    <!-- Custom fonts for this template -->
	
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <!-- Custom styles for this template -->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">

    <!-- Custom styles for this page -->
    <link href="vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">

<!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
	
<!-- Bootstrap 5 Bundle JS (Inclui Popper.js) -->

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
	

	
	
<style>
html, body {
    overflow-x: hidden; /* Impede rolagem horizontal */
}

.table th, .table td {
    padding: 6px;
    text-align: left; 
    border: 1px solid #dee2e6; /* Define bordas mais visíveis */
}

.num-col {
    min-width: 60px; /* Define um tamanho mínimo */
    max-width: 90px; /* Evita que fique muito grande */
    text-align: center; /* Centraliza os números */
    white-space: nowrap; /* Impede que o texto quebre */
}

 .text-navy {
            color: #1F3A93 !important; /* Azul marinho */
        }


</style>


</head>

<body id="page-top">
    <!-- Page Wrapper -->
    <div id="wrapper">
        <!-- Sidebar -->
   
<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion toggled" id="accordionSidebar">
    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="login.php">
        <i class="fas fa-step-backward fa-sm fa-fw mr-2 text-gray-400" title="Retorne"></i>
        <div class="sidebar-brand-text mx-3">Área do Aluno</div>
    </a>
    <!-- Divider -->
    <hr class="sidebar-divider my-0">
    <!-- Nav Item - Rotinas-->  
    <hr class="sidebar-divider d-none d-md-block">    
</ul> 

<!-- Botão flutuante para abrir sidebar no mobile--> 
<button id="openSidebar" class="btn btn-light	 d-md-none" style="position: fixed; top: 10px; left: 10px; z-index: 1000;">
   <img src="logo2.png" width="80">
</button>

              <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">
            <!-- Main Content -->
            <div id="content">
                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
					<div class="d-none d-md-flex align-items-center gap-2">
						<img src="logo2.png" width="100" alt="Logo">
							<p class="text-navy fw-bold mb-0">Instituto Bruno Gaspar</p>
					</div>
                    <!-- Sidebar Toggle (Topbar) -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>                  

                    <!-- Topbar Navbar -->
                    <ul class="navbar-nav ml-auto">		
			
                        <!-- Nav Item - Search Dropdown (Visible Only XS) -->
                        <li class="nav-item dropdown no-arrow d-sm-none">
                            <a class="nav-link dropdown-toggle" href="#" id="searchDropdown" role="button"
                                data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-search fa-fw"></i>
                            </a>
							
                            <!-- Dropdown Inscrições-->
                            <div class="dropdown-menu dropdown-menu-right p-3 shadow animated--grow-in" aria-labelledby="searchDropdown">
                                <form class="form-inline mr-auto w-100 navbar-search">
                                    <div class="input-group">
                                        <input type="text" class="form-control bg-light border-0 small"
                                            placeholder="Search for..." aria-label="Search"
                                            aria-describedby="basic-addon2">
                                        <div class="input-group-append">
                                            <button class="btn btn-primary" type="button">
                                                <i class="fas fa-caret-down fa-sm"></i>
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </li>																
						
						 <li class="nav-item dropdown no-arrow mx-1">
                                                 
                        <!-- Nav Item - Messages -->
                        <li class="nav-item dropdown no-arrow mx-1">
                            <a class="nav-link dropdown-toggle" href="#" id="messagesDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-envelope fa-fw"></i>
                                <!-- Counter - Messages -->
                                <span class="badge badge-danger badge-counter"></span>
                            </a>
                            <!-- Dropdown - Messages -->
                            <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="messagesDropdown">
                                <h6 class="dropdown-header">
                                   Centro de Mensagem	
                                </h6>
                                <a class="dropdown-item d-flex align-items-center" href="#">
                                    <div class="dropdown-list-image mr-3">
                                        <img class="rounded-circle" src="img/undraw_profile_1.svg"
                                            alt="...">
                                        <div class="status-indicator bg-success"></div>
                                    </div>
                                    <div class="font-weight-bold">
                                        <div class="text-truncate">Nenhuma nova messagem</div>
                                        <div class="small text-gray-500"></div>
                                    </div>
                                </a>                     
              
                            </div>
                        </li>

                        <div class="topbar-divider d-none d-sm-block"></div>

                        <!-- Nav Item - User Information -->
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small"><?php echo $usuario; ?></span>
                                <img class="img-profile rounded-circle"
                                    src="img/undraw_profile.svg">
                            </a>
                            <!-- Dropdown - User Information -->
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="userDropdown">
                                <a class="dropdown-item" href="#">
                                    <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                                    <?php echo $usuario;?>
                                </a>
                                
                                <div class="dropdown-divider"></div>
								
                                <a class="dropdown-item" href="logout.php">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Logout
                                </a>
                            </div>
                        </li>
                    </ul>
                </nav>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                  <div class="container-fluid">
	<?php $sqlaluno = "Select * From tabaluno Where idaluno = '$idaluno' ";
          $resaluno = mysqli_query($conn,$sqlaluno);
while($rowaluno = mysqli_fetch_assoc($resaluno)){

$nomealuno = $rowaluno['nomealuno'];
$turma = $rowaluno['turma']	;
$curso = $rowaluno['curso']	;
$idturma = $rowaluno['idturma']	;
$idcurso = $rowaluno['idcurso']	;
$statusaluno = $rowaluno['statusaluno'];
}
?>

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">                        
                       <?php echo utf8_encode($nomealuno);	?> </br> 
					   Curso : <?php echo $curso;?></br> 
					   Turma : <?php echo utf8_encode($turma);?></br>
					   Status : <?php echo $statusaluno;?>
                    </div>	
						  
							  
								
<div class="accordion" id="accordionExample">
  <div class="accordion-item">
  
    <h2 class="accordion-header" id="headingOne">
	
      <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
        <img src="icones/class.png" width="20"> - Cronograma de aulas
      </button> 

    </h2>
    <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
      <div class="accordion-body">
       <div class="row">
        <div class="table-responsive">
           <table class="table table-hover align-middle shadow-sm bg-white rounded">
                <thead class="table-light">
                    <tr>
                        <th class="bg-light" style="font-size: 14px; padding: 8px;">Data</th>
                       <th class="bg-light" style="font-size: 14px; padding: 8px;">Disciplina</th>
                      <th class="bg-light" style="font-size: 14px; padding: 8px;">Assunto</th>
                       <th class="bg-light" style="font-size: 14px; padding: 8px;">Material</th>
                        <th class="bg-light" style="font-size: 14px; padding: 8px;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                        $sqlplano = "SELECT * FROM plano_aula WHERE idturma = '$idturma' ";
                        $resplano = mysqli_query($conn, $sqlplano);
                        while ($rowplano = mysqli_fetch_assoc($resplano)) {
							$idplano = $rowplano['idplano'];
                            $idturma = $rowplano['idturma'];
                            $dataplano = $rowplano['dataaula'];
                            $disciplina = $rowplano['disciplina'];
                            $assunto = $rowplano['assunto'];							
                            $qtdeaulas = $rowplano['qtdeaulas'];
							$status = $rowplano['status'];
							$horario = $rowplano['horario'];
							$iddisciplina = $rowplano['nometurma'];
							$cargahor = $rowplano['cargahor'];
							$idprof = $rowplano['idprof'];
							$path= $rowplano['pathmaterial'];
							$horfinal = $rowplano['horfinal'];
							
							?>
							
							<?php $buscaprof = "Select nomeprof From professores Where idprof = '$idprof' ";
							$resbuscaprof = mysqli_query($conn,$buscaprof);
							$rowbuscaprof = mysqli_fetch_assoc($resbuscaprof);
							$nomeprof = $rowbuscaprof['nomeprof'];
							
                    ?>
                    <tr>
                          <td class="text-dark small" style="color: navy; font-size: 10pt;mb-1"><?php echo date('d/m/Y', strtotime($dataplano)); ?></br>
						  <?php echo date("H:i", strtotime($horario)). '-' . date("H:i", strtotime($horfinal))  ; ?>
						  
						  </td>
                       <td class="text-dark small" style="color: navy; font-size: 10pt;"><?php echo utf8_encode($disciplina); ?></br>
					
						<img src="icones/docentealt.png" width="12"><?php echo utf8_encode($nomeprof); ?></td>
						  
                        <td class="text-dark small" style="color: navy; font-size: 10pt;"><?php echo $assunto; ?> </br>
						<?php $sqlnaulas = "Select naulas From plano_aula Where idplano = '$idplano' ";
										      $resnaulas = mysqli_query($conn,$sqlnaulas);
											  $rownaulas = mysqli_fetch_assoc($resnaulas); ?>
											
										<?php											
											  $sqlativ = "Select idatividade From atividades Where idplano = '$idplano' ";
										      $resativ = mysqli_query($conn,$sqlativ);
											  $contatividades = mysqli_num_rows($resativ);	

												$sqlaval = "Select idavaliacao From tabavaliacao Where idplano = '$idplano' ";
										      $resaval = mysqli_query($conn,$sqlaval);
											  $contaval = mysqli_num_rows($resaval);												  
											  
										?>
											  
											  
                                        <span class="text-primary small">
                                         
											<?php echo $rownaulas['naulas'] . " aulas" ; ?></br>
										<!--avaliaçoes-->
											<a href="#" class="text-primary text-decoration-none"   data-bs-toggle="modal" 
											data-bs-target="#listaavaliacao"             
											data-idplanoeditaaval="<?php echo $idplano;?>"           
											title="Visualiza avaliações" 												>     
										   <span class="text small" style="font-size:8pt;"><?php echo $contaval . ' ' . "Avaliações"; ?>		
											</span>		
											</a></br>
											<!--botao lista atividades--->
			<a href="#" class="text-primary text-decoration-none"  data-bs-toggle="modal" 
            data-bs-target="#listaatividades" 
            data-idturma="<?php echo $idturma; ?>"
            data-idplanolistaativ="<?php echo $idplano;?>"
            data-idprof="<?php echo $idprof;?>"
            data-idcurso="<?php echo $idcurso;?>"
            data-dataprazo="<?php echo $dataprazo;?>"
            data-assunto="<?php echo $assunto;?>"
            data-iddisc="<?php echo $iddisciplina;?>"
            data-nomedisc="<?php echo $disciplina;?>" title="atividades da aula">			 
     
		<span class="text small" style="font-size:8pt;"><?php echo $contatividades . ' ' . "Atividades";?></span>
			</a> 
                                        </span>
						
						</td>
						<td>
						<?php
						
if (!empty($rowplano["pathmaterial"])) {       
    echo '<a href="../professor/' . htmlspecialchars($rowplano["pathmaterial"]) . '" download>
            <img src="icones/clipsmaterial.png" width="20" title="Material de estudo">
          </a>';
} else {
      '<img src="icones/vazio.png" width="20" title="Nenhum arquivo anexado" >';
}
?>
</td>						
                        <td class="text-dark small" style="color: navy; font-size: 10pt;"><?php echo $qtdeaulas; ?></td>                     

                    </tr>
                 <?php } ?>	
                </tbody>
            </table>
        </div>
    </div>
      </div>
    </div>
  </div> 
  
  <!--financeiro -->
  <div class="accordion" id="accordionFinan">
  <div class="accordion-item">
    <h2 class="accordion-header" id="headingFinan">
	
      <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFinan" aria-expanded="true" aria-controls="collapseFinan">
        <img src="icones/money2.png" width="20"> - Financeiro
      </button> 

    </h2>
    <div id="collapseFinan" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
      <div class="accordion-body">
       <div class="row">
        <div class="table-responsive">
           <table class="table table-hover align-middle shadow-sm bg-white rounded w-75">
                <thead class="table-light">
                    <tr>
                         <th class="bg-light" style="font-size: 14px; padding: 8px;">*</th>
                        <th class="bg-light" style="font-size: 14px; padding: 8px;">Valor</th>
                         <th class="bg-light" style="font-size: 14px; padding: 8px;">Vencimento</th>
                        <th class="bg-light" style="font-size: 14px; padding: 8px;">Status</th>
                         <th class="bg-light" style="font-size: 14px; padding: 8px;">DT Pgto</th>
						    <th class="bg-light" style="font-size: 14px; padding: 8px;">Recibo</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                        $sqlfinan = "SELECT * FROM tabfinanceiro WHERE idaluno = '$idaluno' ";
                        $resfinan = mysqli_query($conn, $sqlfinan);
                        while ($rowfinan = mysqli_fetch_assoc($resfinan)) {
							$idfinan = $rowfinan['idfinanceiro'];
                            $nparcela = $rowfinan['nparcela'];
                            $vlparcela = $rowfinan['vlparcela'];
                            $status = $rowfinan['status'];
                            $datapgto = $rowfinan['datapgto'];
							$vencimento = $rowfinan['vencimento'];
							
						$recibo = "../admin/recibos/recibo_" . $idfinan . ".pdf";							
                    ?>
                 <tr>
                         
                <td class="text-dark small" style="color: navy; font-size: 10pt;"><?php echo $nparcela; ?></td>
					
				<td class="text-dark small" style="color: navy; font-size: 10pt;"><?php echo 'R$ ' . number_format($vlparcela, 2, ',', '.'); ?></td>		  
                    
						 
						 <td class="text-dark small" style="color: navy; font-size: 10pt;"><?php echo date('d/m/Y', strtotime($vencimento)); ?></td> 						  
						
                       <td class="text-primary small" style="color: navy; font-size: 9pt;">
                            <?php
                            // Conversão de datas para timestamps Unix
                            $hoje = date("Y-m-d");

                            // Exibe o status com base nas condições
                            if (strtolower($status) === "pago") {
                            ?>
                                <span class="badge bg-success" style="font-size: 12px;"><?php echo $status; ?></span>
                            <?php
                            } elseif (($status) === "Pendente" && ($vencimento) < ($hoje)) {
                                echo $status;
								
                            ?>
                                <span class="badge bg-danger" style="font-size: 12px;">Atrasado</span>
								<?php
                            } elseif (($status) === "Pendente" && ($vencimento) >= ($hoje)) {
                              echo $status;
								
                            ?>
                                
                            <?php
                            } else {
                                echo $status;
                            }
                            ?>
                        </td>
						<td class="text-black small" style="color: navy; font-size: 9pt;">
                            <?php
                            if (!empty($datapgto)) {
                                echo date("d/m/Y", strtotime($datapgto)) . "<br>";
                            }
                            ?>
                            <span class="badge bg-primary" style="font-size: 12px;"><?php echo $tipobaixa; ?></span>
                        </td>
						<td>
						<?php
							if (file_exists($recibo)) {
    echo '<a href="' . $recibo . '" download><img src="icones/recibo1.png" width="20" title="Download Recibo"></a>';
} else {
    echo ''; // Ou pode deixar em branco, ou exibir algo como "Sem recibo"
}
?>
						
						</td>                       
                    </tr>
                 <?php } ?>	
                </tbody>
            </table>
        </div>
    </div>
      </div>
    </div>
  </div>
  
</div>					
	<div class="row">	
      	<!--boletim-->
		 <div class="accordion" id="accordionBoletim">
  <div class="accordion-item">
    <h2 class="accordion-header" id="headingFinan">
	
      <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseBoletim" aria-expanded="true" aria-controls="collapseFinan">
        <img src="icones/documentos.png" width="20"> - Boletim 
      </button> 

    </h2>
    <div id="collapseBoletim" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionBoletim">
      <div class="accordion-body">
       <div class="row">
        <div class="table-responsive">
           <table class="table table-hover table-bordered align-middle shadow-sm bg-white rounded w-75">

                <thead class="table-light">
                    <tr>
                         <th class="bg-light" style="font-size: 12px; padding: 10px;">Disciplinas.</th>
                        <th class="bg-light" style="font-size: 12px; padding: 8px; width:60px;">Nota1</th>
                         <th  class="bg-light" style="font-size: 12px; padding: 8px;width:60px;">Nota2</th>
                       <th class="bg-light" style="font-size: 12px; padding: 8px; width: 60px;">NRec.</th>
                         <th  class="bg-light" style="font-size: 12px; padding: 8px;width:60px;">Média</th>
						  <th  class="bg-light" style="font-size: 12px; padding: 8px;">Result</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                        $sqlnotas = "SELECT * FROM notas WHERE idaluno = '$idaluno' ";
                        $resnotas = mysqli_query($conn, $sqlnotas);
                        while ($rownotas = mysqli_fetch_assoc($resnotas)) {
							
							$n1 = $rownotas['nota'];
                            $n2 = $rownotas['nota2'];
                            $nrec = $rownotas['notarec'];
                            $media = $rownotas['mediafinal'];
                             $res = $rownotas['resultado'];
							 $iddisc = $rownotas['iddisciplina'];
							 
							 $bcnomedisc = "Select nomedisciplina From disciplinas Where iddisciplina = '$iddisc' ";
							 $resbcdisc = mysqli_query($conn,$bcnomedisc);
							 $rowbcdisc = mysqli_fetch_assoc($resbcdisc);
							 $nomedisc = $rowbcdisc['nomedisciplina'];                 ?>
                    <tr>
                         
                       <td class="text-dark small" style="color: navy; font-size: 10pt;"><?php echo utf8_encode($nomedisc); ?></td>					
						<td class="text-dark small" style="color: navy; font-size: 10pt;width:60px;"><?php echo $n1; ?></td>					 
						 <td class="text-dark small" style="color: navy; font-size: 10pt;width:60px;"><?php echo $n2; ?></td> 
						 <td class="text-dark small" style="color: navy; font-size: 10pt;width:60px;"><?php echo $nrec; ?></td> 
						 <td class="text-dark small" style="color: navy; font-size: 10pt;width:60px;"><?php echo $media; ?></td>
						 
						  <td class="text-dark small" style="color: navy; font-size: 10pt;"><?php echo utf8_encode($res); ?></td> 
                       
						  
                        
                    </tr>
                 <?php } ?>	
                </tbody>
            </table>
        </div>
    </div>
      </div>
    </div>
  </div>
  
</div>	
  
</div>
</div>			 				
            </div>
    
    <!-- Footer -->
    <footer class="sticky-footer bg-white shadow-sm mt-4 p-3 text-center rounded">
        <span class="text-muted">Copyright &copy; 2025</span>
    </footer>
</div>

    <!-- End of Page Wrapper -->
    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

</div>
<!--listagem de avaliações--->

     <div class="modal fade" id="listaavaliacao" tabindex="-1" aria-labelledby="meuModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">          
            <div class="modal-header py-2">
                <small class="fw-bold">Avaliações</small>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
			<div class="table-responsive">
               <div id="avaliacoes-content" class="p-2"></div>
            </div>
			 </div>
            </div>
        </div>
    </div>


<!--listagem de atividades--->

     <div class="modal fade" id="listaatividades" tabindex="-1" aria-labelledby="meuModalLabel" aria-hidden="true">
   <div class="modal-dialog modal-lg">
        <div class="modal-content">          
            <div class="modal-header py-2">
                <small class="fw-bold">Atividades registradas</small>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
			<div class="table-responsive">
               <div id="atividades-content" class="p-2"></div>
            </div>
			 </div>
            </div>
        </div>
    </div>
	
	



<script>
document.getElementById("upload").addEventListener("change", function() {
    let fileList = document.getElementById("file-list");
    fileList.innerHTML = "";
    
    for (let file of this.files) {
        fileList.innerHTML += `<div class="badge bg-secondary me-1">${file.name}</div>`;
    }
});
</script>






<script>
document.getElementById("upload").addEventListener("change", function() {
    let fileList = document.getElementById("file-list");
    fileList.innerHTML = "";
    
    for (let file of this.files) {
        fileList.innerHTML += `<div class="badge bg-secondary me-1">${file.name}</div>`;
    }
});
</script>




<script>
document.addEventListener("DOMContentLoaded", function () {
    const sidebar = document.getElementById("accordionSidebar");
    const toggleButton = document.getElementById("sidebarToggle");
    const openSidebarButton = document.getElementById("openSidebar");

    // Alternar sidebar ao clicar no botão dentro da sidebar
    toggleButton.addEventListener("click", function () {
        sidebar.classList.toggle("toggled");
    });

    // Exibir sidebar quando o botão flutuante for clicado
    openSidebarButton.addEventListener("click", function () {
        sidebar.classList.remove("toggled");
    });
});
</script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    var modaleditaplano = document.getElementById('edicao_planoaula');
    
    modaleditaplano.addEventListener('show.bs.modal', function(event) {
        var button = event.relatedTarget;
        if (!button) return;

        var idPlano = button.getAttribute('data-idplanoedit');
        var dataAula = button.getAttribute('data-dataulaedit');
        var Horario = button.getAttribute('data-horedit');
		var Disc = button.getAttribute('data-discedit');
		
        console.log("ID Plano:", idPlano);
        console.log("Data Aula:", dataAula);
        console.log("Horário:", Horario);

        document.getElementById('idplanoedit_input').value = idPlano;
        document.getElementById('dataaulaedit_input').value = dataAula;
        document.getElementById('horario_input').value = Horario;
		document.getElementById('discedit_input').value = Disc;
    });
});

</script>

<script>
document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll(".abrir-modal-presenca").forEach(function (botao) {
        botao.addEventListener("click", function () {
            let idTurma = this.getAttribute("data-idturma");
		
            document.getElementById("idturmafreq_input").value = idTurma;
			

            // Faz a requisição AJAX para buscar os alunos
            fetch("buscar_alunos.php", {
                method: "POST",
                headers: { "Content-Type": "application/x-www-form-urlencoded" },
                body: "idturma=" + encodeURIComponent(idTurma)
				
            })
            .then(response => response.text())
            .then(data => {
                document.getElementById("tabela-alunos").innerHTML = data;
            })
            .catch(error => console.error("Erro ao carregar alunos:", error));
        });
    });
});


document.addEventListener("DOMContentLoaded", function () {
    document.getElementById("modalPresenca").addEventListener("click", function (event) {
        let button = event.target.closest(".presenca-btn, .falta-btn");
        if (!button) return;

        let id = button.getAttribute("data-id");

        let presencaBtn = document.querySelector(`.presenca-btn[data-id='${id}']`);
        let faltaBtn = document.querySelector(`.falta-btn[data-id='${id}']`);

        let presencaInput = document.querySelector(`.presenca[name='presenca[${id}]']`);
        let faltaInput = document.querySelector(`.falta[name='falta[${id}]']`);

        if (button.classList.contains("falta-btn")) {
            faltaInput.value = "1";
            presencaInput.value = "0";
            presencaBtn.style.display = "none";
            faltaBtn.style.display = "block";
        } else if (button.classList.contains("presenca-btn")) {
            presencaInput.value = "1";
            faltaInput.value = "0";
            faltaBtn.style.display = "none";
            presencaBtn.style.display = "block";
        }
    });
});

</script>

<script>
$('#listaavaliacao').on('show.bs.modal', function (event) {
    var button = $(event.relatedTarget); 
    var idplano = button.data('idplanoeditaaval'); 

    $.ajax({
        url: 'carrega_avaliacoes.php',
        type: 'POST',
        data: { idplano: idplano },
        success: function (data) {
            $('#avaliacoes-content').html(data);
        },
        error: function () {
            $('#avaliacoes-content').html('<div class="text-danger">Erro ao carregar avaliações.</div>');
        }
    });
});
</script>

<script>
$('#listaatividades').on('show.bs.modal', function (event) {
    var button = $(event.relatedTarget); 
    var idplano = button.data('idplanolistaativ'); 

    $.ajax({
        url: 'busca_atividades.php',
        type: 'POST',
        data: { idplano: idplano },
        success: function (data) {
            $('#atividades-content').html(data);
        },
        error: function () {
            $('#atividades-content').html('<div class="text-danger">Erro ao carregar atividades.</div>');
        }
    });
});

</script>

<?php mysqli_close($conn);?>
</body>

</html>