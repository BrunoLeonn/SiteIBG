<?php
session_start();
include 'include.php';
mysqli_set_charset($conn, "utf8");

// Filtra e obtém os dados do formulário
  $idturmacomp = filter_input(INPUT_POST, 'idturmacomp', FILTER_SANITIZE_STRING)?? $_SESSION['idturmacomp'] ?? null;
  $idturma = filter_input(INPUT_POST, 'idturma', FILTER_SANITIZE_NUMBER_INT)?? $_SESSION['idturma'] ?? null;
  $idprof = filter_input(INPUT_POST, 'idprof', FILTER_SANITIZE_NUMBER_INT)?? $_SESSION['idprof'] ?? null;
  $idcurso= filter_input(INPUT_POST, 'idcurso', FILTER_SANITIZE_NUMBER_INT)?? $_SESSION['idcurso'] ?? null;
//$idturma = $_SESSION['idturma'];
//$idprof = $_SESSION['idprof'];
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
	<link href="logo2.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">
    <title>Area do professor </title>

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
.accordion-item,
.accordion-button,
.accordion-body,
.table,
.modal-content {
    background-color: #ffffff !important;
}

.accordion-button:not(.collapsed) {
    background-color: #f8f9fa !important;
}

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
		
		
		.accordion-button:not(.collapsed) {
    background-color: #e9f5ff;
    color: #0d6efd;
}
.accordion-body {
    background-color: #f9fbfe;
}
.table th, .table td {
    vertical-align: middle;
    font-size: 0.875rem;
}

.form-check-input:not(:checked) {
    
    background-color: #f8d7da;
}

</style>

<!-- jQuery (necessário para Trumbowyg) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Trumbowyg CSS & JS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/trumbowyg@2.25.1/dist/ui/trumbowyg.min.css">
<script src="https://cdn.jsdelivr.net/npm/trumbowyg@2.25.1/dist/trumbowyg.min.js"></script>

</head>

<body id="page-top">
    <!-- Page Wrapper -->
    <div id="wrapper" style="background-color:#FFFFFF";>
        <!-- Sidebar -->
   
<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion toggled" id="accordionSidebar">
    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="logout.php">
        <i class="fas fa-step-backward fa-sm fa-fw mr-2 text-gray-400" title="Retorne"></i>
        <div class="sidebar-brand-text mx-3">Área do Professor</div>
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
                                    Profile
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
					
                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">                        
                       <?php echo utf8_encode("Professor : " . $_SESSION['nomeprof']);	?>
					   
                    </div>	
					
<?php
$buscaturma = "SELECT * FROM turmas WHERE idturma IN ($idturmacomp)";
$resbuscaturma = mysqli_query($conn, $buscaturma);
$cont_turma = 0;

while ($rowbuscaturma = mysqli_fetch_assoc($resbuscaturma)) {
    $cont_turma++;
    $idturma = $rowbuscaturma['idturma'];
    $nometurma = $rowbuscaturma['nometurma'];
    $turno = $rowbuscaturma['turno'];
    $idcurso = $rowbuscaturma['idcurso'];
	$tempo = $rowbuscaturma['tempo'];

    $sqlcs = "SELECT nomecurso FROM cursos WHERE idcurso = '$idcurso'";
    $rescs = mysqli_query($conn, $sqlcs);
    $rowcs = mysqli_fetch_assoc($rescs);
    $nomecurso = $rowcs['nomecurso'];

    // Acordeon da turma
    ?>
    <div class="accordion mb-3" id="accordionTurma<?php echo $cont_turma; ?>">
        <div class="accordion-item shadow-sm border  rounded-2">
		<div class="card">
            <h2 class="accordion-header" id="headingTurma<?php echo $cont_turma; ?>">			
                <button class="accordion-button collapsed fw-semibold" type="button"  style="color: #003366;font-size: 14px;" data-bs-toggle="collapse" data-bs-target="#collapseTurma<?php echo $cont_turma; ?>" aria-expanded="false" aria-controls="collapseTurma<?php echo $cont_turma; ?>">
                    <?php echo $nometurma . ' (' . $nomecurso . ')'; ?>
                </button>
			</h2>
				</div>
            
            <div id="collapseTurma<?php echo $cont_turma; ?>" class="accordion-collapse collapse show" aria-labelledby="headingTurma<?php echo $cont_turma; ?>" data-bs-parent="#accordionTurma<?php echo $cont_turma; ?>">
                <div class="accordion-body">

                    <!-- Disciplinas da turma -->
                    <?php
                    $sqldisc = "SELECT DISTINCT disciplina, iddisciplina FROM plano_aula WHERE idturma = '$idturma' AND idprof = '$idprof'";
                    $resdisc = mysqli_query($conn, $sqldisc);
                    $cont_disc = 0;

                    while ($rowdisc = mysqli_fetch_assoc($resdisc)) {
                        $cont_disc++;
                        $disciplina = $rowdisc['disciplina'];
                        $iddisciplina = $rowdisc['iddisciplina'];
                        ?>

                        <!-- Acordeão da disciplina -->
                        <div class="accordion" id="accordionDisc<?php echo $idturma . $cont_disc; ?>">
                            <div class="accordion-item border-start border-3 border-prymari rounded-2 mb-2 bg-light">
                                <h2 class="accordion-header" id="headingDisc<?php echo $idturma . $cont_disc; ?>">
                                    <button class="accordion-button collapsed bg-light text-primary" style="font-size: 14px;" type="button" data-bs-toggle="collapse" data-bs-target="#collapseDisc<?php echo $idturma . $cont_disc; ?>" aria-expanded="false" aria-controls="collapseDisc<?php echo $idturma . $cont_disc; ?>">
                                        Disciplina : <?php echo $disciplina; ?>
                                    </button>
                                </h2>
                                <div id="collapseDisc<?php echo $idturma . $cont_disc; ?>" class="accordion-collapse collapse" aria-labelledby="headingDisc<?php echo $idturma . $cont_disc; ?>" data-bs-parent="#accordionDisc<?php echo $idturma . $cont_disc; ?>">
                                    <div class="accordion-body">

                                        <!-- Tabela de aulas da disciplina -->
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-striped table-sm">
                                                <thead class="table-white text-center">
                                                    <tr>
                                                        <th>Data</th>
                                                        <th>Assunto</th>
                                                        <th>Status</th>
                                                        <th>Ações</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                        <?php 
						
						
                        $sqlplano = "SELECT * FROM plano_aula WHERE idprof = $idprof and idturma = '$idturma' and iddisciplina= '$iddisciplina' ";
                        $resplano = mysqli_query($conn, $sqlplano);
                        while ($rowplano = mysqli_fetch_assoc($resplano)) {
							$idplano = $rowplano['idplano'];
                            $idturma = $rowplano['idturma'];
                            $dataplano = $rowplano['dataaula'];
                            $disciplina = $rowplano['disciplina'];
                            $assunto = $rowplano['assunto'];							
                            $qtdeaulas = $rowplano['qtdeaulas'];
							$horario = $rowplano['horario'];
							$iddisciplina = $rowplano['iddisciplina'];
							$bibliog = $rowplano['bibliog'];
							$objetivo = $rowplano['objetivo'];
							$pathmaterial = $rowplano['pathmaterial'];
							$naulas = $rowplano['naulas'];
							$status = $rowplano['statusplano'];
							$horfinal = $rowplano['horfinal'];
							$iddisciplina = $rowplano['iddisciplina'];
							//$contaulas = mysqli_num_rows($resplano);
							
// Verifica se há frequência registrada
$sql_freq = "SELECT COUNT(*) FROM frequencia WHERE idplano = ? And idturma = '$idturma' ";
$stmt_freq = $conn->prepare($sql_freq);
$stmt_freq->bind_param("i", $idplano);
$stmt_freq->execute();
$stmt_freq->bind_result($tem_frequencia);
$stmt_freq->fetch();
$stmt_freq->close();

// Verifica se há avaliação registrada
$sql_aval = "SELECT COUNT(*) FROM tabavaliacao WHERE iddisciplina = ?  And idturma = '$idturma' ";
$stmt_aval = $conn->prepare($sql_aval);
$stmt_aval->bind_param("i", $iddisciplina);
$stmt_aval->execute();
$stmt_aval->bind_result($tem_avaliacao);
$stmt_aval->fetch();
$stmt_aval->close();
?>

                                                        <tr>
                                                            <td><?php echo date('d/m/Y', strtotime($dataplano))?></br>
															<?php echo date("H:i", strtotime($horario)) . '-' . date("H:i", strtotime($horfinal)) ; ?></br></td>
                                                            <td><?php echo $assunto; ?></td>
                                                            <td>
                                                                <?php
                                                                if ($status == "Diário Entregue") {
                                                                    echo '<span class="badge bg-success">Finalizada</span>';
                                                                } else {
                                                                    echo '<span class="badge bg-warning text-dark">Pendente</span>';
                                                                }
                                                                ?>
                                                            </td>												
				
										
                         <td>
                                                                
                        <div style="display: flex; gap: 0.5rem;">
    <button type="button" class="btn btn-light btn-sm border-primary d-flex align-items-center gap-1" data-bs-toggle="modal" data-bs-target="#edicao_planoaula"
       style="--bs-btn-padding-y: .25rem; --bs-btn-padding-x: .5rem; --bs-btn-font-size: .55rem;"
        data-idplanoedit="<?php echo $idplano; ?>"
        data-dataulaedit="<?php echo $dataplano;?>"
        data-horedit="<?php echo $horario;?>"
        data-discedit="<?php echo $disciplina;?>"
        data-assunto="<?php echo $assunto;?>"
        data-bibliog="<?php echo $bibliog;?>"
        data-objetivo="<?php echo $objetivo;?>"
        data-material="<?php echo $pathmaterial;?>"
        title="clique para detalhes da aula" <?php if ($status == "Diário Entregue") echo 'disabled'; ?>>
       <img src="icones/editar.png" width="12" alt="Edição">
        <span style="font-size: 0.75rem;">Editar</span>
    </button>
	<?php // Verifica se existe alguma frequência lançada para esse plano
$sql_check_frequencia = "SELECT COUNT(*) as total FROM frequencia 
                         WHERE idplano = '$idplano' AND (presenca IS NOT NULL AND presenca != '')";
$res_check = mysqli_query($conn, $sql_check_frequencia);
$row_check = mysqli_fetch_assoc($res_check);
$frequencia_lancada = $row_check['total'] > 0;?>


   <button type="button" 
    class="btn btn-light btn-sm border-primary d-flex align-items-center gap-1 abrir-modal-presenca"
    style="--bs-btn-padding-y: .25rem; --bs-btn-padding-x: .5rem; --bs-btn-font-size: .55rem;"
    data-idplano="<?php echo $idplano;?>"
    data-idturma="<?php echo $idturma;?>"
    data-iddiscfreq="<?php echo $iddisciplina;?>"
    data-tempo="<?php echo $tempo;?>"        
    data-bs-toggle="modal"
    data-bs-target="#modalPresenca"
    <?php if ($status == "Diário Entregue") echo 'disabled'; ?>>

    <img src="icones/presenca.png" width="12" alt="Frequência">
    <span style="font-size: 0.75rem;">
        Frequência <?php if ($frequencia_lancada) echo '✔️'; ?>
    </span>
</button>

</div>

                        </td>
                                                        </tr>
                                                        <?php
                                                    } ?>
                                                </tbody>
                                            </table>
                                        </div>
                                        <!-- Fim tabela aulas -->								
										
                                    </div>
                                </div>
                            </div>
							
							
							<!--STATUS DISCIPLINA e BOTOES PARA ADICIONAR ROTINAS ---->
										<span style="font-size:12px;">Status:</span>
    <?php
    if ($status == "Diário Entregue") {
        echo '<span class="badge text-bg-success text-white">Diário Entregue</span>';
    } elseif ($tem_frequencia > 0 && $tem_avaliacao > 0) {
       echo '<button class="btn btn-warning btn-sm text-white"
    style="--bs-btn-padding-y: .25rem; --bs-btn-padding-x: .5rem; --bs-btn-font-size: .65rem;font-weight: bold;"
    onclick="confirmarEntrega(' . $iddisciplina . ', ' . $idturma . ')" title="Clique para efetuar a entrega do diário">
    Diário não entregue
</button>';

    } else {
        echo '<span class="badge text-bg-danger text-white" title="Não foram encontradas frequencia/avaliação para esta aula">Ação pendente</span>';
    }
    ?>
		
	<?php											
		$sqlativ = "Select idatividade From atividades Where iddisc = '$iddisciplina' And idturma = '$idturma' ";
		$resativ = mysqli_query($conn,$sqlativ);
		$contatividades = mysqli_num_rows($resativ);
		$rowativ = mysqli_fetch_assoc($resativ);
		$idatividade = $rowativ['idatividade'];
											
		$sqlaval = "Select idavaliacao From tabavaliacao Where iddisciplina = '$iddisciplina' And idturma = '$idturma' ";
		$resaval = mysqli_query($conn,$sqlaval);
		$contaval = mysqli_num_rows($resaval);  											  

		$sqlalunos = "SELECT idaluno FROM tabaluno WHERE idturma = '$idturma'";
		$resalunos = mysqli_query($conn, $sqlalunos);
		$contaluno = mysqli_num_rows($resalunos);?>	

		
	<button type="button" class="btn btn-primary btn-sm position-relative border border-primary" style="--bs-btn-padding-y: .25rem; --bs-btn-padding-x: .5rem; --bs-btn-font-size: .45rem;"
			data-bs-toggle="modal" 
            data-bs-target="#listaatividades" 
            data-idturma="<?php echo $idturma; ?>"
            data-idplanolistaativ="<?php echo $idplano;?>"
            data-idprof="<?php echo $idprof;?>"
            data-idcurso="<?php echo $idcurso;?>"
            data-dataprazo="<?php echo $dataprazo;?>"
            data-assunto="<?php echo $assunto;?>"
            data-iddiscativ="<?php echo $iddisciplina;?>"
            data-nomedisc="<?php echo $disciplina;?>" 
			data-idatividade="<?php echo $idatividade;?>" 
			 <?php if ($status == "Diário Entregue") echo 'disabled'; ?>
			title="atividades da aula">	     
		<span class="text small" style="font-size:8pt;"><?php echo $contatividades . ' ' . "Atividades";?></span>		
    </button>
	
	<button type="button" class="btn btn-primary btn-sm border border-primary"
    style="--bs-btn-padding-y: .25rem; --bs-btn-padding-x: .5rem; --bs-btn-font-size: .45rem;"
    data-bs-toggle="modal" 
    data-bs-target="#listaavaliacao"
    data-idplanoeditaaval="<?php echo $idplano;?>"
	data-iddiscaval="<?php echo $iddisciplina;?>"
	data-idturmaaval="<?php echo $idturma;?>"
    title="Visualizar avaliações"
    <?php if ($status == "Diário Entregue") echo 'disabled'; ?>>
    
    <span class="text small" style="font-size:8pt;">
        <?php echo $contaval . ' ' . "Avaliações"; ?>		
    </span>
</button>	
	
	<div class="d-flex flex-wrap justify-content-end gap-2">
    <!-- Frequência -->
	
   

    <!-- Boletim -->
    <form method="POST" action="boletimprof.php" class="d-inline">
        <input type="hidden" name="idcurso" value="<?php echo $idcurso; ?>">
        <input type="hidden" name="idturma" value="<?php echo $idturma; ?>">
        <input type="hidden" name="iddisciplina" value="<?php echo $iddisciplina; ?>">
        <input type="hidden" name="nomedisc" value="<?php echo $disciplina; ?>">
        <input type="hidden" name="idturmacomp" value="<?php echo $idturmacomp; ?>">

        <button type="submit" class="btn btn-light btn-sm border-primary d-flex align-items-center gap-1"
		style="--bs-btn-padding-y: .25rem; --bs-btn-padding-x: .5rem; --bs-btn-font-size: .55rem;"
            <?php if ($status == "Diário Entregue") echo 'disabled'; ?>>
            <img src="icones/boletim.png" width="12" alt="Notas">
            <span style="font-size: 0.75rem;">Notas</span>
        </button>
    </form>

    <!-- Adicionar Avaliação -->
    <button type="button" class="btn btn-light btn-sm border-primary d-flex align-items-center gap-1"
	style="--bs-btn-padding-y: .25rem; --bs-btn-padding-x: .5rem; --bs-btn-font-size: .55rem;"
        data-bs-toggle="modal"
        data-bs-target="#addavaliacao"
        data-idturmaaval="<?php echo $idturma; ?>"
        data-idplanoaval="<?php echo $idplano;?>"
        data-idprofaval="<?php echo $idprof;?>"
        data-idcursoaval="<?php echo $idcurso;?>"
        data-assuntoaval="<?php echo $assunto;?>"
        data-iddiscaval="<?php echo $iddisciplina;?>"
        data-nomediscaval="<?php echo $disciplina;?>"
        <?php if ($status == "Diário Entregue") echo 'disabled'; ?>>
        <img src="icones/add.png" width="12" title="Registrar avaliação">
        <span style="font-size: 0.75rem;">Avaliação</span>
    </button>

    <!-- Adicionar Atividade -->
    <button type="button" class="btn btn-light btn-sm border-primary d-flex align-items-center gap-1"
	style="--bs-btn-padding-y: .25rem; --bs-btn-padding-x: .5rem; --bs-btn-font-size: .55rem;"
        data-bs-toggle="modal"
        data-bs-target="#addatividade"
        data-idturma="<?php echo $idturma; ?>"
        data-idplano="<?php echo $idplano;?>"
        data-idprof="<?php echo $idprof;?>"
        data-idcurso="<?php echo $idcurso;?>"
        data-dataprazo="<?php echo $dataprazo;?>"
        data-assunto="<?php echo $assunto;?>"
        data-iddisc="<?php echo $iddisciplina;?>"
        data-nomedisc="<?php echo $disciplina;?>"
        <?php if ($status == "Diário Entregue") echo 'disabled'; ?>>
        <img src="icones/add.png" width="12" title="Registrar atividade">
        <span style="font-size: 0.75rem;">Atividade</span>
    </button>

</div>
<hr></hr>

                        </div>
                        <!-- Fim acordeão da disciplina -->

                        <?php
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
    <?php
}
?>

    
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
	


<!-- Modal Frequência -->
<div class="modal fade" id="modalPresenca" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white small">
                <h6 class="modal-title">Registro de frequência</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
			<form method="POST" action="processa_frequencia.php">                           
                            <input type="hidden" id="idturmafreq_input" name="idturmafreq" value="">
							 <input type="hidden" id="idplanofreq_input" name="idplano" value="">
							  <input type="hidden" id="naulasfreq_input" name="naulasfreq" value="">
							  <input type="hidden" id="iddiscfreq_input" name="iddiscfreq" value="">
							    <input type="hidden" id="tempo_input" name="tempo" value="">
			
                <table id="tabela-alunos" class="table table-bordered table-sm">				
                    <tbody>
                        

                    </tbody>
                </table>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger btn-sm" data-bs-dismiss="modal">Fechar</button>
                        <button type="submit" class="btn btn-success btn-sm">Salvar</button>
                    </div>	      
                </form>
            </div>
        </div>
    </div>
</div>

<!--Modal atividades--->
<div class="modal fade" id="addatividade" tabindex="-1" aria-labelledby="meuModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
          
            <div class="modal-header py-2">
                <small class="fw-bold">Atividades </small>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <form  method="POST" action="uploadatividade.php" enctype="multipart/form-data" class="p-3 shadow-sm rounded bg-light" >
                    <input type="hidden" name="idprof" id="idprof_input">  
					<input type="hidden" name="idturma" id="idturma_input">  
					<input type="hidden" name="idcurso" id="idcurso_input"> 
					<input type="hidden" name="idplano" id="idplano_input"> 
					<input type="hidden" name="iddisciplina" id="iddisciplina_input"> 
					<input type="hidden" name="nomedisc" id="nomedisc_input" value="<?php echo $disciplina;?>"> 					
					<div class="mb-2">
                        <input type="text" name="disciplina" class="form-control form-control-sm" id="disciplina_input" value="<?php echo $disciplina;?>" readOnly >
                    </div>					
                    <div class="mb-2">
    <label class="form-label">Descrição</label>
    <textarea name="descricao" id="editorDescricao" class="form-control form-control-sm"  required></textarea>
</div>                               

                 <div class="mb-2">
                        <label class="form-label">Material de Apoio</label>
                        <input type="file" name="pathatividade[]" class="form-control form-control-sm" multiple>
                        <small class="text-muted">Aceita PDFs, imagens e vídeos.</small>
                    </div>                
					
					
                    <div class="row mb-2">
    <div class="col-md-6">
        <label class="form-label">Data Final</label>
        <input type="date" name="dataativ" class="form-control form-control-sm" required>
    </div>

    <div class="col-md-6">
        <label class="form-label">Hora prazo</label>
        <input type="time" name="horario" class="form-control form-control-sm" >
    </div>
</div>                 
                   
                        <button type="submit" class="btn btn-success btn-sm">Salvar</button>
                        <button type="button" class="btn btn-danger btn-sm" data-bs-dismiss="modal">Fechar</button>
                  
                </form>
            </div>
        </div>
    </div>
</div>


<!--Inicio edição do plano de aula -->
<div class="modal fade" id="edicao_planoaula" tabindex="-1" aria-labelledby="meuModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <!-- Cabeçalho menor -->
            <div class="modal-header py-2">
                <small class="fw-bold">Editar Plano de Aulas</small>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="atualiza_planoaula.php" method="post" enctype="multipart/form-data" class="p-3 shadow-sm rounded bg-light">
                    <input type="hidden" name="idplano" id="idplanoedit_input" value="">				
					<input type="hidden" name="idprofedicao" id="idprof" value="<?php echo $idprof;?>">
					
						
					<div class="row mb-2">
    <div class="col-md-6">
        <label class="form-label">Data da Aula</label>
        <input type="date" name="dataaula" id= "dataaulaedit_input" class="form-control form-control-sm" value="" readonly>
    </div>

    <div class="col-md-6">
        <label class="form-label">Horário</label>
        <input type="time" name="horario" id="horario_input" class="form-control form-control-sm" value="" readonly >
    </div>
</div>

                    <div class="mb-2">
    <label class="form-label">Disciplina</label>
    <input type="text" name="disciplina" id="discedit_input" class="form-control form-control-sm" value="" readonly >
</div>


                    <div class="mb-2">
                        <label class="form-label">Assunto</label>
                        <input type="text" id="assunto_input" name="assunto" class="form-control form-control-sm" value="">
                    </div>

                    <div class="mb-2">
                        <label class="form-label">Objetivo</label>
                        <Input type="text"  id="objetivo_input" name="objetivo" class="form-control form-control-sm" rows="2" value="">
                    </div>

                    <div class="mb-2">
                        <label class="form-label">Conteudo programático</label>
                        <textarea  name="bibliog" id="bibliog_input" class="form-control form-control-sm" rows="2" value="" ></textarea>
                    </div>

                   <div class="mb-2">
    <label class="form-label">Material de Apoio</label>
    
    <div id="material_existente">
        <!-- Os arquivos existentes serão inseridos aqui via JavaScript -->
    </div>

    <!-- Input para adicionar novos arquivos -->
    <input type="file" name="pathmaterial[]" class="form-control form-control-sm" multiple>
    <small class="text-muted">Aceita PDFs, imagens e vídeos.</small>
</div>


                    <div class="mb-2">
                        <label class="form-label">Link de Vídeo</label>
                        <input type="url" name="videolink" class="form-control form-control-sm">
                    </div>

                    <!-- Footer mais compacto -->
                    <div class="modal-footer py-2">
                        <button type="submit" class="btn btn-success btn-sm">Salvar</button>
                        <button type="button" class="btn btn-danger btn-sm" data-bs-dismiss="modal">Fechar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!--Avaliacoes modal---->

<div class="modal fade" id="addavaliacao" tabindex="-1" aria-labelledby="meuModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">          
            <div class="modal-header py-2">
                <small class="fw-bold">Avaliações </small>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form  method="POST" action="addavaliacao.php" enctype="multipart/form-data" class="p-3 shadow-sm rounded bg-light" >
                    <input type="hidden" name="idprofaval" id="idprofaval_input">  
					<input type="hidden" name="idturmaaval" id="idturmaaval_input">  
					<input type="hidden" name="idcursoaval" id="idcursoaval_input"> 
					<input type="hidden" name="idplanoaval" id="idplanoaval_input">
					<input type="hidden" name="nomediscaval" id="nomediscaval_input" value="<?php echo $disciplina;?>">
					<input type="hidden" name="iddisciplinaaval" id="iddisciplinaaval_input"> 					
					<div class="mb-2">
                        <input type="text" name="disciplinaaval" class="form-control form-control-sm" id="discaval_input" value="<?php echo $disciplina;?>" readOnly >
                    </div>		
                    <div class="mb-2">
                        <label class="form-label">Assunto</label>
                        <input type="text" name="assuntoaval" id="assuntoaval_input" class="form-control form-control-sm" readonly>
                    </div>
					 <div class="row mb-2">
    <div class="col-md-6">
        <label class="form-label">Data</label>
        <input type="date" name="dataaval" class="form-control form-control-sm" required>
    </div>

    <div class="col-md-6">
        <label class="form-label">Hora</label>
        <input type="time" id="horaval" name="horario" class="form-control form-control-sm" >
    </div>
</div>    					
                    <div class="mb-2">
    <label class="form-label">Recomendações</label>
    <textarea name="recomendacao" id="editor" class="form-control form-control-sm" rows="2" ></textarea>
</div>					
                   
                    <div class="modal-footer py-2">
                        <button type="submit" class="btn btn-success btn-sm">Salvar</button>
                        <button type="button" class="btn btn-danger btn-sm" data-bs-dismiss="modal">Fechar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!--listagem de avaliações--->

     <div class="modal fade" id="listaavaliacao" tabindex="-1" aria-labelledby="meuModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">          
            <div class="modal-header py-2">
                <small class="fw-bold">Avaliações</small>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
               <div id="avaliacoes-content" class="p-2">
			
			   
			   </div>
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
               <div id="atividades-content" class="p-2"></div>
            </div>
            </div>
        </div>
    </div>
</div>



<!--Inicio edição do plano de aula -->
<div class="modal fade" id="edicao_planoaula" tabindex="-1" aria-labelledby="meuModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <!-- Cabeçalho menor -->
            <div class="modal-header py-2">
                <small class="fw-bold">Editar Plano de Aulas</small>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="atualiza_planoaula.php" method="post" enctype="multipart/form-data" class="p-3 shadow-sm rounded bg-light">
                    <input type="hidden" name="idplano" id="idplanoedit_input" value="">				
					<input type="hidden" name="idprofedicao" id="idprof" value="<?php echo $idprof;?>">
					
						
					<div class="row mb-2">
    <div class="col-md-6">
        <label class="form-label">Data da Aula</label>
        <input type="date" name="dataaula" id= "dataaulaedit_input" class="form-control form-control-sm" value="" readonly>
    </div>

    <div class="col-md-6">
        <label class="form-label">Horário</label>
        <input type="time" name="horario" id="horario_input" class="form-control form-control-sm" value="" readonly >
    </div>
</div>

                    <div class="mb-2">
    <label class="form-label">Disciplina</label>
    <input type="text" name="disciplina" id="discedit_input" class="form-control form-control-sm" value="" readonly >
</div>


                    <div class="mb-2">
                        <label class="form-label">Assunto</label>
                        <input type="text" id="assunto_input" name="assunto" class="form-control form-control-sm" value="">
                    </div>

                    <div class="mb-2">
                        <label class="form-label">Objetivo</label>
                        <Input type="text"  id="objetivo_input" name="objetivo" class="form-control form-control-sm" rows="2" value="">
                    </div>

                    <div class="mb-2">
                        <label class="form-label">Conteudo programático</label>
                        <textarea  name="bibliog" id="bibliog_input" class="form-control form-control-sm" rows="2" value="" ></textarea>
                    </div>                

                    <!-- Footer mais compacto -->
                    <div class="modal-footer py-2">
                        <button type="submit" class="btn btn-success btn-sm">Salvar</button>
                        <button type="button" class="btn btn-danger btn-sm" data-bs-dismiss="modal">Fechar</button>
                    </div>
                </form>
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
document.getElementById("uploadatividade").addEventListener("change", function() {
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
        var Assunto = button.getAttribute('data-assunto');
        var Bibliog = button.getAttribute('data-bibliog');
        var Objetivo = button.getAttribute('data-objetivo');
        var MaterialApoio = button.getAttribute('data-material'); // Novo atributo para arquivos

        console.log("Assunto:", Assunto);
        console.log("Bibliografia:", Bibliog);
        console.log("Material de Apoio:", MaterialApoio);

        document.getElementById('idplanoedit_input').value = idPlano;
        document.getElementById('dataaulaedit_input').value = dataAula;
        document.getElementById('horario_input').value = Horario;
        document.getElementById('discedit_input').value = Disc;
        document.getElementById('assunto_input').value = Assunto;
        document.getElementById('bibliog_input').value = Bibliog;
        document.getElementById('objetivo_input').value = Objetivo;
	 document.getElementById('objetivo_input').value = Objetivo;

        // Exibir arquivos já cadastrados
        var materialContainer = document.getElementById('material_existente');
        materialContainer.innerHTML = ""; // Limpar antes de preencher novamente

        if (MaterialApoio) {
            var arquivos = MaterialApoio.split(',');
            arquivos.forEach(function(arquivo) {
                var nomeArquivo = arquivo.substring(arquivo.lastIndexOf('/') + 1); // Pegar apenas o nome do arquivo
                var divArquivo = document.createElement('div');
                divArquivo.classList.add('d-flex', 'align-items-center', 'mb-1');
                divArquivo.innerHTML = `
                    <a href="${arquivo}" target="_blank">${nomeArquivo}</a>
                    <a href="remover_arquivo.php?arquivo=${arquivo}&idplano=${idPlano}" class="text-danger ms-2"><img src="icones/excluedisc.png" width="15"></a>
                    <input type="hidden" name="arquivos_existentes[]" value="${arquivo}">
                `;
                materialContainer.appendChild(divArquivo);
				

            });
        }
    });
});


</script>

<script>
document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll(".abrir-modal-presenca").forEach(function (botao) {
        botao.addEventListener("click", function () {
            let idTurma = this.getAttribute("data-idturma");
            let idPlano = this.getAttribute("data-idplano");
            let idDisc = this.getAttribute("data-iddiscfreq");
            let Tempo = this.getAttribute("data-tempo");

            document.getElementById("idturmafreq_input").value = idTurma;
            document.getElementById("idplanofreq_input").value = idPlano;
            document.getElementById("iddiscfreq_input").value = idDisc;
             document.getElementById("tempo_input").value = Tempo;

            // Faz a requisição AJAX para buscar os alunos
            fetch("buscar_alunos.php", {
                method: "POST",
                headers: { "Content-Type": "application/x-www-form-urlencoded" },
                body: "idturma=" + encodeURIComponent(idTurma) + "&iddisc=" + encodeURIComponent(idDisc) + "&idplano=" + encodeURIComponent(idPlano)
				+ "&tempo=" + encodeURIComponent(Tempo)
            })
            .then(response => response.text())
            .then(data => {
                // Insere os alunos no DOM
                document.getElementById("tabela-alunos").innerHTML = data;

                // Switch presença/falta
                document.querySelectorAll(".switch-frequencia").forEach(function (switchEl) {
                    const idAluno = switchEl.dataset.idaluno;
                    const presencaInput = document.querySelector(`.presenca_${idAluno}`);
                    const faltaInput = document.querySelector(`.falta_${idAluno}`);

                    // Define o valor inicial com base no estado do switch
                    if (!switchEl.checked) { // Se o switch estiver OFF (não marcado)
                        faltaInput.value = Tempo;
                        presencaInput.value = "0";
                    } else { // Se o switch estiver ON (marcado) inicialmente (opcional, dependendo do seu HTML)
                        presencaInput.value = Tempo;
                        faltaInput.value = "0";
                    }

                    switchEl.addEventListener("change", function () {
                        if (this.checked) {
                            presencaInput.value = Tempo;
                            faltaInput.value = "0";
                        } else {
                            presencaInput.value = "0";
                            faltaInput.value = Tempo;
                        }
                    });
                });

                // Switch justificada → Mostra campo de descrição
                document.querySelectorAll(".switch-justificada").forEach(function (checkbox) {
                    checkbox.addEventListener("change", function () {
                        const idAluno = this.dataset.idaluno;
                        const campoDescricao = document.getElementById("descricao_justificativa_" + idAluno);

                        if (this.checked) {
                            campoDescricao.style.display = "block";
                        } else {
                            campoDescricao.style.display = "none";
                        }
                    });
                });
            })
            .catch(error => console.error("Erro ao carregar alunos:", error));
        });
    });
});

// Remova este bloco duplicado
// document.querySelectorAll(".switch-justificada").forEach(function (checkbox) {
//     checkbox.addEventListener("change", function () {
//         const idAluno = this.dataset.idaluno;
//         const campoDescricao = document.getElementById("descricao_justificativa_" + idAluno);

//         if (this.checked) {
//             campoDescricao.style.display = "block";
//         } else {
//             campoDescricao.style.display = "none";
//         }
//     });
// });

</script>


<script>
document.addEventListener("DOMContentLoaded", function () {
    var addAtividadeModal = document.getElementById("addatividade");
    
    addAtividadeModal.addEventListener("show.bs.modal", function (event) {
        var button = event.relatedTarget; // Botão que acionou o modal
        
        // Captura os valores dos atributos data-
        var idturma = button.getAttribute("data-idturma");
        var idplano = button.getAttribute("data-idplano");
        var idprof = button.getAttribute("data-idprof");
        var idcurso = button.getAttribute("data-idcurso");
		var idDisciplina = button.getAttribute("data-iddisc");
		var nomeDisciplina = button.getAttribute("data-nomedisc");
        
        // Insere os valores nos inputs ocultos dentro do modal
        document.getElementById("idturma_input").value = idturma;
        document.getElementById("idplano_input").value = idplano;
        document.getElementById("idprof_input").value = idprof;
        document.getElementById("idcurso_input").value = idcurso;
		document.getElementById("iddisciplina_input").value = idDisciplina;
		document.getElementById("nomedisc_input").value = nomeDisciplina;
    });
});

</script>

<!--avaliação adicionar-->
<script>
document.addEventListener("DOMContentLoaded", function () {
    var addAvaliacaoModal = document.getElementById("addavaliacao");
    
    addAvaliacaoModal.addEventListener("show.bs.modal", function (event) {
        var button = event.relatedTarget; // Botão que acionou o modal
        
        // Captura os valores dos atributos data-
        var idturmaaval = button.getAttribute("data-idturmaaval");
        var idplanoaval = button.getAttribute("data-idplanoaval");
        var idprofaval = button.getAttribute("data-idprofaval");
        var idcursoaval = button.getAttribute("data-idcursoaval");
		var idDisciplinaaval = button.getAttribute("data-iddiscaval");
		var nomeDisciplinaaval = button.getAttribute("data-nomediscaval");
		var assuntoaval = button.getAttribute("data-assuntoaval");
        
        // Insere os valores nos inputs ocultos dentro do modal
        document.getElementById("idturmaaval_input").value = idturmaaval;
        document.getElementById("idplanoaval_input").value = idplanoaval;
        document.getElementById("idprofaval_input").value = idprofaval;
        document.getElementById("idcursoaval_input").value = idcursoaval;
		document.getElementById("iddisciplinaaval_input").value = idDisciplinaaval;
		document.getElementById("nomediscaval_input").value = nomeDisciplinaaval;
		document.getElementById("assuntoaval_input").value = assuntoaval;
    });
});

</script>


<!--Editar avaliação---->
<script>
$('#listaavaliacao').on('show.bs.modal', function (event) {
    var button = $(event.relatedTarget);
    var idplano = button.data('idplanoeditaaval');
	var idDiscaval = button.data('iddiscaval');
	var idTurma = button.data('idturmaaval');

    $.ajax({
        url: 'carrega_avaliacoes.php',
        type: 'POST',
        data: { iddisciplina: idDiscaval,idturma: idTurma,idplano: idplano },
        success: function (data) {
            $('#avaliacoes-content').html(data);

            // Atualiza os inputs ocultos antes do envio do formulário de edição
            $('#avaliacoes-content').find('form[action="editar_avaliacao.php"]').on('submit', function (e) {
                var form = $(this);
                var id = form.find('input[name="idavaliacao"]').val();
                var dataInput = $('input[name="dataaval"][data-id="' + id + '"]').val();
                var horarioInput = $('input[name="horario"][data-id="' + id + '"]').val();

                form.find('input[name="dataaval"]').val(dataInput);
                form.find('input[name="horario"]').val(horarioInput);
            });

            // Código de edição inline aqui, executado após o conteúdo ser carregado
            $('.editable').click(function() {
                var cell = $(this);
                var field = cell.data('field');
                var id = cell.data('id');
                var currentValue = cell.text();

                cell.html('<input type="text" value="' + currentValue + '" class="edit-input">');
                cell.find('input').focus();

                cell.find('input').blur(function() {
                    var newValue = $(this).val();
                    cell.html(newValue);

                    $.ajax({
                        url: 'salvar_avaliacao.php',
                        type: 'POST',
                        data: {
                            idavaliacao: id,
                            field: field,
                            value: newValue
                        },
                        success: function(response) {
                            if (response === 'success') {
                                if (field === 'dataaval') {
                                    var date = new Date(newValue);
                                    var day = date.getDate().toString().padStart(2, '0');
                                    var month = (date.getMonth() + 1).toString().padStart(2, '0');
                                    var year = date.getFullYear();
                                    cell.html(day + '/' + month + '/' + year);
                                } else {
                                    cell.html(newValue);
                                }
                            } else {
                                alert('Erro ao salvar a alteração.');
                                cell.html(currentValue);
                            }
                        }
                    });
                });
            });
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

    var idplano   = button.data('idplanolistaativ');
    var iddisc    = button.data('iddiscativ');
    var idturma   = button.data('idturma');
    var idprof    = button.data('idprof');
    var idcurso   = button.data('idcurso');
    var dataprazo = button.data('dataprazo');
    var assunto   = button.data('assunto');
    var nomedisc  = button.data('nomedisc');
	var idatividade  = button.data('idatividade');

    $.ajax({
        url: 'busca_atividades.php',
        type: 'POST',
        data: {
            idplano: idplano,
            iddisc: iddisc,
            idturma: idturma,
            idprof: idprof,
            idcurso: idcurso,
            dataprazo: dataprazo,
            assunto: assunto,
            nomedisc: nomedisc,
			idatividade:idatividade
        },
        success: function (data) {
            $('#atividades-content').html(data);
        },
        error: function () {
            $('#atividades-content').html('<div class="text-danger">Erro ao carregar atividades.</div>');
        }
    });
});

console.log({
    idplano, iddisc, idturma, idprof, idcurso, dataprazo, assunto, nomedisc, idatividade
});

</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('addatividade');

    modal.addEventListener('shown.bs.modal', function () {
        // Só inicia o editor se ainda não estiver iniciado
        if (!$('#editorDescricao').hasClass('trumbowyg-editor')) {
            $('#editorDescricao').trumbowyg();
        }
    });
});


</script>

<script>
function confirmarEntrega(iddisciplina, idturma) {
    if (confirm("Tem certeza que deseja marcar o diário como entregue? Essa ação não poderá ser desfeita.")) {
        fetch('atualiza_status.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'iddisciplina=' + encodeURIComponent(iddisciplina) +
                  '&idturma=' + encodeURIComponent(idturma)
        })
        .then(response => response.text())
        .then(data => {
            if (data.trim() === "ok") {
                location.reload();
            } else {
                alert("Erro ao atualizar status: " + data);
            }
        })
        .catch(error => {
            alert("Erro na requisição: " + error.message);
        });
    }
}
</script>




<?php mysqli_close($conn);?>
</body>

</html>