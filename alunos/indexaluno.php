<?php
session_start();
include '../include.php';
mysqli_set_charset($conn, "utf8");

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
					   Turma : <?php echo ($turma);?></br>
					   Status : <?php echo $statusaluno;?>
                    </div>	
						  
							  
								
<style>

  .accordion-button {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px 20px;
    font-weight: 600;
    font-size: 1rem;
    border-radius: 15px;
    background-color: #e6f0ff; /* cinza claro iOS */
    border: none;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    transition: background-color 0.3s ease, box-shadow 0.3s ease;
    color: #1c1c1e;
  }

  .accordion-button:hover, 
  .accordion-button:not(.collapsed) {
    background-color: #007aff; /* azul iOS */
    color: white;
    box-shadow: 0 4px 10px rgba(0,122,255,0.4);
  }

  /* Ícone arredondado estilo app iPhone */
  .accordion-button img {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    background-color: white;
    padding: 6px;
    box-shadow: 0 1px 4px rgba(0,0,0,0.15);
    transition: background-color 0.3s ease;
  }

  /* Ícone também muda no hover */
  .accordion-button:hover img,
  .accordion-button:not(.collapsed) img {
    background-color: white;
  }

  /* Remover setinha padrão do accordion do bootstrap */
  .accordion-button::after {
    display: none;
  }

  /* Ajuste do corpo do accordion para suavidade */
  .accordion-body {
    padding-top: 15px;
  }
</style>

<style>
  /* Accordion principal "Cronograma de aulas" com cor diferente */
  #accordionCronograma .accordion-button {
    background-color: #e6f0ff; /* azul clarinho */
    color: #003399;
    font-weight: 600;
    border-radius: 0.375rem;
  }

  #accordionCronograma .accordion-button:not(.collapsed) {
    background-color: #cce0ff;
    color: #001f66;
    box-shadow: inset 0 -2px 0 #0056b3;
  }

  /* Accordion das disciplinas com cor padrão */
  #accordionDisciplinas .accordion-button {
    background-color: #f8f9fa;
    color: #333;
  }

  #accordionDisciplinas .accordion-button:not(.collapsed) {
    background-color: #dee2e6;
    color: #000;
  }
</style>

<div class="card mb-3">
  <div class="card-body">
    <!-- Accordion principal -->
    <div class="accordion" id="accordionCronograma">
      <div class="accordion-item">
        <h2 class="accordion-header" id="headingCronograma">
          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseCronograma" aria-expanded="false" aria-controls="collapseCronograma">
            <img src="icones/class.png" width="24" style="border-radius:50%; background:#007aff; padding:4px; box-shadow:0 2px 8px rgba(0,122,255,0.5); margin-right:10px;">
            Cronograma de aulas
          </button>
        </h2>
        <div id="collapseCronograma" class="accordion-collapse collapse" aria-labelledby="headingCronograma" data-bs-parent="#accordionCronograma">
          <div class="accordion-body p-0">
            <!-- Aqui fica o accordion das disciplinas, já existente -->
            <div class="card mb-0">
              <div class="card-body p-2">
                <div class="accordion" id="accordionDisciplinas">
                  <?php
                  $sqlDisc = "SELECT DISTINCT disciplina, iddisciplina FROM plano_aula WHERE idturma = '$idturma' ORDER BY disciplina ASC";
                  $resDisc = mysqli_query($conn, $sqlDisc);
                  $cont = 0;
                  while ($rowDisc = mysqli_fetch_assoc($resDisc)) {
                      $disciplinaAtual = $rowDisc['disciplina'];
                      $iddisciplina = $rowDisc['iddisciplina'];
                      $cont++;
                      $accordionId = "disciplina" . $cont;

                      $sql_count = "SELECT COUNT(*) AS total FROM plano_aula WHERE idturma = '$idturma' AND iddisciplina = '$iddisciplina'";
                      $res_count = mysqli_query($conn, $sql_count);
                      $row_count = mysqli_fetch_assoc($res_count);
                      $contplano = $row_count['total'];
                  ?>
                  <div class="accordion-item mb-3">
                    <h2 class="accordion-header" id="heading<?= $accordionId ?>">
                      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#collapse<?= $accordionId ?>" aria-expanded="false" aria-controls="collapse<?= $accordionId ?>">
                        <?= ($disciplinaAtual) ?>
                        <span class="badge text-bg-secondary ms-2">
                          <?php if ($contplano > 0) { ?>
                            <span class="text-warning"><?= $contplano ?></span>
                          <?php } ?>
                        </span>
                      </button>
                    </h2>
                    <div id="collapse<?= $accordionId ?>" class="accordion-collapse collapse"
                      aria-labelledby="heading<?= $accordionId ?>" data-bs-parent="#accordionDisciplinas">
                      <div class="accordion-body p-0">
                        <div class="table-responsive">
                          <table class="table table-hover align-middle shadow-sm bg-white rounded mb-0">
                            <thead class="table-light">
                              <tr>
                                <th class="bg-light" style="font-size: 14px; padding: 8px;">Data</th>
                                <th class="bg-light" style="font-size: 14px; padding: 8px;">Assunto</th>
                                <th class="bg-light" style="font-size: 14px; padding: 8px;">Professor</th>
                                <th class="bg-light" style="font-size: 14px; padding: 8px;">Material</th>
                                <th class="bg-light" style="font-size: 14px; padding: 8px;">Info</th>
                                <th class="bg-light" style="font-size: 14px; padding: 8px;">Status</th>
                              </tr>
                            </thead>
                            <tbody>
                              <?php
                              $sqlPlano = "SELECT * FROM plano_aula WHERE idturma = '$idturma' AND disciplina = '$disciplinaAtual' ORDER BY dataaula ASC";
                              $resPlano = mysqli_query($conn, $sqlPlano);
                              while ($plano = mysqli_fetch_assoc($resPlano)) {
                                  $idplano = $plano['idplano'];
                                  $dataplano = date('d/m/Y', strtotime($plano['dataaula']));
                                  $horario = date("H:i", strtotime($plano['horario'])) . " - " . date("H:i", strtotime($plano['horfinal']));
                                  $assunto = $plano['assunto'];
                                  $status = $plano['status'];
                                  $path = $plano['pathmaterial'];
                                  $idprof = $plano['idprof'];

                                  $nomeprof = '';
                                  $resProf = mysqli_query($conn, "SELECT nomeprof FROM professores WHERE idprof = '$idprof'");
                                  if ($profRow = mysqli_fetch_assoc($resProf)) {
                                      $nomeprof = ($profRow['nomeprof']);
                                  }

                                  $resAtiv = mysqli_query($conn, "SELECT COUNT(*) as total FROM atividades WHERE idplano = '$idplano'");
                                  $contAtiv = mysqli_fetch_assoc($resAtiv)['total'];

                                  $resAval = mysqli_query($conn, "SELECT COUNT(*) as total FROM tabavaliacao WHERE idplano = '$idplano'");
                                  $contAval = mysqli_fetch_assoc($resAval)['total'];
                              ?>
                              <tr>
                                 <td class="text-dark small" style="color: navy; font-size: 10pt;"><?= $dataplano ?><br><small><?= $horario ?></small></td>
                                 <td class="text-dark small" style="color: navy; font-size: 10pt;"><?= utf8_encode($assunto); ?></td>
                                 <td class="text-dark small" style="color: navy; font-size: 10pt;"><img src="icones/docentealt.png" width="12" alt="Professor" /> <?= $nomeprof ?></td>
                                <td>
                                  <?php if (!empty($path)) { ?>
                                    <a href="../professor/<?= htmlspecialchars($path) ?>" download>
                                      <img src="icones/clipsmaterial.png" width="20" title="Material de estudo" />
                                    </a>
                                  <?php } ?>
                                </td>
                                <td><span class="badge bg-info"><?= $contAtiv ?> atividades</span>
                                <span class="badge bg-warning"><?= $contAval ?> avaliações</span></td>
                                <td><?= $status ?></td>
                              </tr>
                              <?php } ?>
                            </tbody>
                          </table>
                        </div>
                      </div>
                    </div>
                  </div>
                  <?php } ?>
                </div>
              </div>
            </div>
            <!-- Fim accordion disciplinas -->
          </div>
        </div>
      </div>
    </div>
    <!-- Fim accordion principal -->
  </div>
</div>




  
  <!--financeiro -->
  <div class="card mb-3">
  <div class="card-body">
  <div class="accordion" id="accordionFinan">
  <div class="accordion-item">
    <h2 class="accordion-header" id="headingFinan">
	
      <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFinan" aria-expanded="true" aria-controls="collapseFinan">
        <img src="icones/money2.png" width="20"> - Financeiro
      </button> 

    </h2>
    <div id="collapseFinan" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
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
</div>				
  </div>
	 <div class="card mb-3">
  <div class="card-body">
	<div class="row">	
      	<!--boletim-->
		 <div class="accordion" id="accordionBoletim">
  <div class="accordion-item">
    <h2 class="accordion-header" id="headingFinan">
	
      <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseBoletim" aria-expanded="true" aria-controls="collapseFinan">
        <img src="icones/documentos.png" width="20"> - Boletim 
      </button> 

    </h2>
    <div id="collapseBoletim" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#accordionBoletim">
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
							 $nomedisc = utf8_decode($rowbcdisc['nomedisciplina']);                 ?>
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