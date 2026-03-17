<?php
session_start();
include '../include.php';
mysqli_set_charset($conn, "utf8");
$usuario = $_SESSION['usuario'];
// Verifica se os dados foram recebidos
if (!$usuario) {   
	header('Location:login.php');
}
//date_default_timezone_set('America/Sao_Paulo');

?>

<!DOCTYPE html>
<html lang="pt-br">
 
	<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Planejamento </title>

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
        .table-responsive {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }
    </style>
	
	 <style>
        /* Define a nova largura para a sidebar */
        .sidebar {
            width: 80px; /* Ajuste conforme necessário */
            min-width: 80px;
            transition: all 0.3s;
        }
        
        /* Ajuste quando recolhida */
        .sidebar.collapsed {
            width: 10px; 
            min-width: 30px;
        }

        /* Ajustar o conteúdo para evitar sobreposição */
        .content-wrapper {
            margin-left: 80px; /* Igual à largura da sidebar */
            transition: all 0.3s;
        }

        /* Quando a sidebar está recolhida */
        .content-wrapper.collapsed {
            margin-left: 10px;
        }

        /* Ícones centralizados quando sidebar estiver recolhida */
        .sidebar.collapsed .nav-item span {
            display: none;
        }
    </style>
</head>

<body class="bg-white min-vh-100">

    <!-- Page Wrapper -->
    <div id="wrapper">
	
        <!-- Sidebar -->
         <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.php">                
                <i class="fas fa-step-backward fa-sm fa-fw mr-2 text-gray-400" title="Retorne"></i><div class="sidebar-brand-text mx-3">Turmas</div>
            </a>     
			<div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>

<!-- Divider -->
            <hr class="sidebar-divider my-0">
            <!-- Nav Item - Dashboard -->  

            <!-- Divider -->
            <hr class="sidebar-divider">
            <!-- Nav Item - Pages Collapse Menu -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTwo"
                    aria-expanded="true" aria-controls="collapseTwo">
                    <i class="fas fa-fw fa-cog"></i>
                    <span>Outros Cadastros</span>
                </a>
                <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
					
						   <a class="collapse-item" href="usuariosinternos.php" >"Usuários interno</a>

                    </div>
                </div>
            </li>

           <!-- Nav Item relatorios -->
<li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#relatorios"
                    aria-expanded="true" aria-controls="relatorios">
                    <i class="fas fa-fw fa-cog"></i>
                    <span>Relatórios</span>
                </a>
                <div id="relatorios" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                    <a class="collapse-item" href="" >Estatística Anual</a>					
                         <a class="collapse-item" href="estatisticas_alunos.php">Estatisticas alunos</a>
						 <a class="collapse-item" href="relacao_alunos.php">Relação de alunos</a>
                         <a class="collapse-item" href="relacao_cursos_alunos.php">Relação de cursos</a>
						  <a class="collapse-item" href="">Relação de professores</a>
						   <a class="collapse-item" href="">Relação de transferências</a>
						   <a class="collapse-item" href="">Relação de faltas</a>
						    <a class="collapse-item" href="">Matrícula por Curso</a>
							 <a class="collapse-item" href="estatisticas_pagamentoaluno.php">Análise e previsão</a>
							
                    </div>
                </div>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider">

            <!-- Heading -->
            <div class="sidebar-heading">
                Buscas
            </div>           

            <!-- Nav Item - Charts -->
            <li class="nav-item">
                <a class="nav-link" href="alunos.php">
			
				<i class="fas fa-fw fa-user"></i>
      
                    <span>Alunos</span></a>
            </li>
			
			 <li class="nav-item">
                <a class="nav-link" href="prof.php">
			
				<i class="fas fa-fw fa-user-graduate"></i>
      
                    <span>Docentes</span></a>
            </li>
			<li class="nav-item">
                <a class="nav-link" href="cronograma.php">
			
				<i class="fas fa-fw fa-vote-yea"></i>
      
                    <span>Cronograma de aulas</span></a>
            </li>
			<li class="nav-item">
                <a class="nav-link" href="cursos.php">
			
				<i class="fas fa-fw fa-file-medical-alt"></i>
				
      
                    <span>Anos(Séries)</span></a>
            </li>
			<li class="nav-item">
                <a class="nav-link" href="turmas.php">
			
				<i class="fas fa-fw fa-file-medical-alt"></i>
				
      
                    <span>Turmas</span></a>
            </li>
			<li class="nav-item">
    <a class="nav-link" href="financeiro.php">
        <i class="fas fa-fw fa-money-bill-wave"></i>
        <span>Financeiro</span>
    </a>
</li>	           
            <!-- Divider -->
            <hr class="sidebar-divider d-none d-md-block">    
        </ul>
                </nav>
		
              <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">
            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
					 <div class="d-none d-md-flex align-items-center gap-2">
						<img src="logo2.png" width="100" alt="Logo">
							<p class="text-navy fw-bold mb-0" >Instituto Bruno Gaspar</p>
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
								
                                <a class="dropdown-item" href="../logout.php">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Logout
                                </a>
                            </div>
                        </li>
                    </ul>
                </nav>
                <!-- End of Topbar -->


<div class="container-fluid mt-4">
    
	
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
					<h5 class="text-primary mb-4">Cronograma de Aulas</h5>
						<input type="text" id="searchInput" class="form-control mb-3" placeholder="Buscar turma..." style="width: 300px;" autocomplete="off">
						 
					</div>

    <?php
    $buscaturma = "SELECT * FROM turmas ORDER BY nometurma";
    $resbuscaturma = mysqli_query($conn, $buscaturma);
    $cont_turma = 0;

    while ($rowbuscaturma = mysqli_fetch_assoc($resbuscaturma)) {
        $cont_turma++;
        $idturma = $rowbuscaturma['idturma'];
        $nometurma = $rowbuscaturma['nometurma'];
        $idcurso = $rowbuscaturma['idcurso'];

        $rescs = mysqli_query($conn, "SELECT nomecurso FROM cursos WHERE idcurso = '$idcurso'");
        $nomecurso = mysqli_fetch_assoc($rescs)['nomecurso'];
		
		$sqldisc = "SELECT iddisciplina, idprof FROM disciplinas WHERE idcurso = '$idcurso'";
        $resdisc = mysqli_query($conn, $sqldisc);
        $rowdisc = mysqli_fetch_assoc($resdisc);
        $iddisc = $rowdisc['iddisciplina'];    
        $idprofdisc = $rowdisc['idprof'];

        $sqlalunos = "SELECT idaluno FROM tabaluno WHERE idturma = '$idturma'";
        $resalunos = mysqli_query($conn, $sqlalunos);
        $contaluno = mysqli_num_rows($resalunos);    

        $sqlplano = "SELECT * FROM plano_aula WHERE idturma = '$idturma'";
        $resplano = mysqli_query($conn, $sqlplano);
        $contplano = mysqli_num_rows($resplano);?>
     

        <div class="accordion mb-3" id="accordionTurma<?php echo $cont_turma; ?>">
		
            <div class="accordion-item border rounded-2 shadow-sm">
			
                <h2 class="accordion-header" id="headingTurma<?php echo $cont_turma; ?>">
				
                    <button class="accordion-button collapsed fw-semibold" type="button" style="color:#003366; font-size:14px;" data-bs-toggle="collapse" data-bs-target="#collapseTurma<?php echo $cont_turma; ?>" aria-expanded="false" aria-controls="collapseTurma<?php echo $cont_turma; ?>">
                        <?php echo "$nometurma ($nomecurso)"; ?>
						
                    </button>     

                </h2>
				<?php
                        $sqldisc = "SELECT DISTINCT disciplina, iddisciplina FROM plano_aula WHERE idturma = '$idturma' ";
                        $resdisc = mysqli_query($conn, $sqldisc);
                        $cont_disc = 0;
						$contdisc = mysqli_num_rows($resdisc);
					?>
                <div id="collapseTurma<?php echo $cont_turma; ?>" class="accordion-collapse collapse show " aria-labelledby="headingTurma<?php echo $cont_turma; ?>" data-bs-parent="#accordionTurma<?php echo $cont_turma; ?>">
                    <div class="accordion-body">
                        
				<?php 
                        while ($rowdisc = mysqli_fetch_assoc($resdisc)) {
                            $cont_disc++;
                            $disciplina = $rowdisc['disciplina'];
                            $iddisciplina = $rowdisc['iddisciplina'];
                        
      // Conta as aulas registradas por disciplina e turma
            $sql_count = "SELECT COUNT(*) AS total FROM plano_aula WHERE idturma = '$idturma' AND iddisciplina = '$iddisciplina'";
            $res_count = mysqli_query($conn, $sql_count);
            $row_count = mysqli_fetch_assoc($res_count);
            $contplano = $row_count['total'];?>

                           <div class="accordion mb-2" id="accordionDisc<?php echo $idturma . $cont_disc; ?>">
            <div class="accordion-item bg-light border-start border-3 border-primary rounded-2">
                <h2 class="accordion-header" id="headingDisc<?php echo $idturma . $cont_disc; ?>">
                    <button class="accordion-button collapsed text-primary" type="button" style="font-size:14px;" data-bs-toggle="collapse" data-bs-target="#collapseDisc<?php echo $idturma . $cont_disc; ?>" aria-expanded="false" aria-controls="collapseDisc<?php echo $idturma . $cont_disc; ?>">&nbsp;
                        <?php echo $disciplina; ?>
                        <?php if ($contplano > 0) { ?>
                            &nbsp;&nbsp;<img src="icones/clips.png" width="15">&nbsp;
                            <span class="text-warning"><?php echo $contplano . " aula(s) registrada(s)"; ?></span>
                        <?php } ?>
                    </button>
                                    </h2>
                                   <div id="collapseDisc<?php echo $idturma . $cont_disc; ?>" class="accordion-collapse collapse" aria-labelledby="headingDisc<?php echo $idturma . $cont_disc; ?>" data-bs-parent="#accordionDisc<?php echo $idturma . $cont_disc; ?>">
                                        <div class="accordion-body">
	<!-- Abas -->
<ul class="nav nav-tabs mb-3" id="tabsPlanoAula<?php echo $idturma . $cont_disc; ?>" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active"
            id="tab-pendentes-<?php echo $idturma . $cont_disc; ?>"
            data-bs-toggle="tab"
            data-bs-target="#conteudo-pendentes-<?php echo $idturma . $cont_disc; ?>"
            type="button"
            role="tab"
            aria-controls="conteudo-pendentes-<?php echo $idturma . $cont_disc; ?>"
            aria-selected="true">
           <span class="text small" style="font-size:8pt;"> Pendentes</span>
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link"
            id="tab-finalizados-<?php echo $idturma . $cont_disc; ?>"
            data-bs-toggle="tab"
            data-bs-target="#conteudo-finalizados-<?php echo $idturma . $cont_disc; ?>"
            type="button"
            role="tab"
            aria-controls="conteudo-finalizados-<?php echo $idturma . $cont_disc; ?>"
            aria-selected="false">
            <span class="text small" style="font-size:8pt;">Finalizados</span>
        </button>
    </li>
</ul>

<div class="tab-content" id="conteudoPlanoAula<?php echo $idturma . $cont_disc; ?>">

    <div class="tab-pane fade show active"
         id="conteudo-pendentes-<?php echo $idturma . $cont_disc; ?>"
         role="tabpanel"
         aria-labelledby="tab-pendentes-<?php echo $idturma . $cont_disc; ?>">
        <!-- TABELA DE PLANOS PENDENTES AQUI -->
		<!---aba aulas finalizadas ---->
											<div class="table-responsive"  >
                                                <table class="table table-sm table-bordered border-light table-striped" id="conteudo-pendentes">
                                                    <thead class="text-left table-white">
                                                        <tr>
                                                            <th class="text-dark small" style="color: navy; font-size: 10pt;">Data</th>
                                                           <th class="text-dark small" style="color: navy; font-size: 10pt;">Assunto</th>
                                                           <th class="text-dark small" style="color: navy; font-size: 10pt;">Status</th>
                                                           <th class="text-dark small" style="color: navy; font-size: 10pt;">Ações</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
    <?php
    $sqlplano = "SELECT * FROM plano_aula WHERE  idturma = '$idturma' AND iddisciplina = '$iddisciplina' And statusplano = 'Diário não entregue' ORDER BY dataaula DESC";
    $resplano = mysqli_query($conn, $sqlplano);
    while ($rowplano = mysqli_fetch_assoc($resplano)) {
    $idplano = $rowplano['idplano'];
   $dataplano = date('d/m/Y', strtotime($rowplano['dataaula']));


    $horario = $rowplano['horario'];
    $assunto = $rowplano['assunto'];
    $status = $rowplano['statusplano'];
	$objetivo = $rowplano['objetivo'];
	$bibliog = $rowplano['bibliog'];
	$horfinal = $rowplano['horfinal'];
	
	?>

                                                <tr>
												   <td class="text-dark small"><?php echo $dataplano ;?></br>
                                               <?php echo date("H:i", strtotime($horario)). '-' . date("H:i", strtotime($horfinal)) ; ?></td>
                                                 <td style="color: navy; font-size: 10pt;"><?php echo htmlspecialchars($assunto); ?></td>

                                                                <td>
                                                                    <?php
                                                                    echo $status === "Diário Entregue"
                                                                        ? '<span class="badge bg-success">Concluida</span>'
                                                                        : '<span class="badge bg-warning text-dark">Pendente</span>';
                                                                    ?>
                                                                </td>
    <td>
    <div class="d-flex flex-wrap gap-1">
        <button class="btn btn-light btn-sm border-primary d-flex align-items-center gap-1"
                style="--bs-btn-padding-y: .25rem; --bs-btn-padding-x: .5rem; --bs-btn-font-size: .55rem;"
                data-bs-toggle="modal"
                data-bs-target="#edicao_planoaula"
                data-idplanoedit="<?php echo $idplano; ?>"
                data-dataulaedit="<?php echo $rowplano['dataaula']; ?>"
                data-horedit="<?php echo $horario; ?>"
                data-discedit="<?php echo $disciplina; ?>"
                data-objetivo="<?php echo $objetivo; ?>"
                data-assunto="<?php echo $assunto; ?>"
                data-bibliog="<?php echo $bibliog; ?>"
                title="Editar plano de aula">
            <img src="icones/editar.png" width="15">
            <span class="text small" style="font-size:8pt;">Editar</span>
        </button>

        <button class="btn btn-light btn-sm border-primary d-flex align-items-center gap-1 abrir-modal-presenca"
                style="--bs-btn-padding-y: .25rem; --bs-btn-padding-x: .5rem; --bs-btn-font-size: .55rem;"
                data-bs-toggle="modal"
                data-bs-target="#modalPresenca"
                data-idplano="<?php echo $idplano; ?>"
                data-idturma="<?php echo $idturma; ?>">
            <img src="icones/freq.png" width="15">
            <span class="text small" style="font-size:8pt;">Frequência</span>
        </button>

        <button type="button" class="btn btn-light btn-sm border-primary d-flex align-items-center gap-1"
                style="--bs-btn-padding-y: .25rem; --bs-btn-padding-x: .5rem; --bs-btn-font-size: .55rem;"
                data-bs-toggle="modal"
                data-bs-target="#confirmarExclusaoModal"
                data-idplano="<?php echo $idplano; ?>">
            <img src="icones/delete.png" width="15">
            <span class="text small" style="font-size:8pt;">Excluir</span>
        </button>
    </div>
</td>

     </tr>
                  <?php
             } // fim while plano
                                                        ?>
                                                    </tbody>
                                                </table>
                                            </div>
											<!--Fim da abas de classificação pendentes  --->
		
    </div>

    <div class="tab-pane fade"
         id="conteudo-finalizados-<?php echo $idturma . $cont_disc; ?>"
         role="tabpanel"
         aria-labelledby="tab-finalizados-<?php echo $idturma . $cont_disc; ?>">
        <div class="table-responsive" >
                                                <table class="table table-sm table-bordered border-light table-striped" id="conteudo-finalizadas">
                                                    <thead class="text-left table-white">
                                                        <tr>
                                                            <th class="text-dark small" style="color: navy; font-size: 10pt;">Data</th>
                                                           <th class="text-dark small" style="color: navy; font-size: 10pt;">Assunto</th>
                                                           <th class="text-dark small" style="color: navy; font-size: 10pt;">Status</th>
                                                           <th class="text-dark small" style="color: navy; font-size: 10pt;">Ações</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                        $sqlplano = "SELECT * FROM plano_aula WHERE  idturma = '$idturma' AND iddisciplina = '$iddisciplina' And statusplano = 'Diário entregue' ORDER BY dataaula DESC";
                                                        $resplano = mysqli_query($conn, $sqlplano);

                                                        while ($rowplano = mysqli_fetch_assoc($resplano)) {
                                                            $idplano = $rowplano['idplano'];
                                                            $dataplano = $rowplano['dataaula'];
                                                            $horario = $rowplano['horario'];
                                                            $assunto = $rowplano['assunto'];
                                                            $status = $rowplano['statusplano'];
															$objetivo = $rowplano['objetivo'];
															$bibliog = $rowplano['bibliog'];
															$horfinal = $rowplano['horfinal'];
                                                            ?>

                                                            <tr>
                                                                <td class="text-dark small"> 
																<?php echo $dataplano; ?></br>
																<?php echo date("H:i", strtotime($horario)). '-' . date("H:i", strtotime($horfinal)) ; ?></td>
                                                              <td style="color: navy; font-size: 10pt;"><?php echo htmlspecialchars($assunto); ?></td>

                                                                <td>
                                                                    <?php
                                                                    echo $status === "Diário Entregue"
                                                                        ? '<span class="badge bg-success">Concluida</span>'
                                                                        : '<span class="badge bg-warning text-dark">Pendente</span>';
                                                                    ?>
                                                                </td>
    <td>
    <div class="d-flex flex-wrap gap-1">
        <button class="btn btn-light btn-sm border-primary d-flex align-items-center gap-1"
                style="--bs-btn-padding-y: .25rem; --bs-btn-padding-x: .5rem; --bs-btn-font-size: .55rem;"
                data-bs-toggle="modal"
                data-bs-target="#edicao_planoaula"
                data-idplanoedit="<?php echo $idplano; ?>"
                data-dataulaedit="<?php echo $rowplano['dataaula']; ?>"
                data-horedit="<?php echo $horario; ?>"
                data-discedit="<?php echo $disciplina; ?>"
                data-objetivo="<?php echo $objetivo; ?>"
                data-assunto="<?php echo $assunto; ?>"
                data-bibliog="<?php echo $bibliog; ?>"
                title="Editar plano de aula">
            <img src="icones/editar.png" width="15">
            <span class="text small" style="font-size:8pt;">Editar</span>
        </button>

        <button class="btn btn-light btn-sm border-primary d-flex align-items-center gap-1 abrir-modal-presenca"
                style="--bs-btn-padding-y: .25rem; --bs-btn-padding-x: .5rem; --bs-btn-font-size: .55rem;"
                data-bs-toggle="modal"
                data-bs-target="#modalPresenca"
                data-idplano="<?php echo $idplano; ?>"
                data-idturma="<?php echo $idturma; ?>">
            <img src="icones/freq.png" width="15">
            <span class="text small" style="font-size:8pt;">Frequência</span>
        </button>

        <button type="button" class="btn btn-light btn-sm border-primary d-flex align-items-center gap-1"
                style="--bs-btn-padding-y: .25rem; --bs-btn-padding-x: .5rem; --bs-btn-font-size: .55rem;"
                data-bs-toggle="modal"
                data-bs-target="#confirmarExclusaoModal"
                data-idplano="<?php echo $idplano; ?>">
            <img src="icones/delete.png" width="15">
            <span class="text small" style="font-size:8pt;">Excluir</span>
        </button>
    </div>
</td>

     </tr>
                  <?php
             } // fim while plano
                                                        ?>
                                                    </tbody>									
													
													
                                                </table>
                                            </div>
    </div>

</div>
                											
											
											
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
                                            <!-- Botões de ação -->
                                            <div class="d-flex gap-2 mt-2 flex-wrap">
											
											<td>
                                                                <?php
                                                                if ($status == "Diário Entregue") {
                                                                    echo '<span class="badge bg-success">Finalizada</span>';
                                                                } else {
                                                                    echo '<span class="badge bg-warning text-dark">Diário não entregue</span>';
                                                                }
                                                                ?>
                                                            </td>
                                                <button class="btn btn-sm btn-outline-primary"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#listaavaliacao"
                                                    data-idplanoeditaaval="<?php echo $idplano; ?>">
                                                    Avaliações
                                                </button>
                                                <button class="btn btn-sm btn-outline-success"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#listaatividades"
                                                    data-idplanolistaativ="<?php echo $idplano; ?>">
                                                    Atividades
                                                </button>
                                                
												  <button type="button" class="btn btn-light btn-sm btn-devolver"
												data-idplanodev="<?php echo $idplano; ?>">
												<img src="icones/return.png" width="15"><span font-size="9px"></span> Devolver 
											</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
							
                                          

											
											<!-- Botão que abre o modal -->

                                        
                            <?php
                        } // fim while disciplinas
                        ?>
						<ul class="nav justify-content-end">
  <li class="nav-item">
    <a href="#" 
          class="text-black text-decoration-none me-2" 
          data-bs-toggle="modal" 
          data-bs-target="#addplano_aula" 
          data-idcurso="<?php echo $idcurso; ?>"
          data-idturma="<?php echo $idturma; ?>"
          data-iddisc="<?php echo $iddisc; ?>"
		  data-idprofdisc="<?php echo $idprofdisc; ?>">
          <img src="icones/add.png" width="20" title="Adicionar plano para <?php echo $nometurma; ?>">
        </a>
  </li>	
<li>
<a href="#" class="me-2">
          <img src="icones/impressao.png" width="20" title="Imprimir">
        </a>
</li>       
    </ul>    
                    </div>
                </div>
				<!--fim da condição para que extenda o acordeon--->
            </div>
        </div>
        <?php
    } // fim while turmas
    ?>
</div>



            <!-- Footer -->
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; 2025</span>
                    </div>
                </div>
            </footer>
            <!-- End of Footer -->
        </div>
        <!-- End of Content Wrapper -->
    </div>
    <!-- End of Page Wrapper -->
    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>
	
	<!--Modal criar plano de aula--->	
	
<div class="modal fade" id="addplano_aula" tabindex="-1" aria-labelledby="meuModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <!-- Cabeçalho menor -->
            <div class="modal-header py-2">
                <small class="fw-bold">Criar Plano de Aulas</small>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">				
                <form action="upload.php" method="post" enctype="multipart/form-data" class="p-3 shadow-sm rounded bg-light">				
				 <input type="hidden" name="idcurso" id="idcurso_input" value="">
                 <input type="hidden" name="idturma" id="idturma_input" value="">		     
                    <div class="row mb-2">
						<div class="col-md-4">
						<label class="form-label">Datas das Aulas</label>
							<input type="text" name="dataaulas" id="dataaulas" class="form-control form-control-sm" required>
							<small class="text-muted">Selecione uma ou mais datas</small>
							</div>
 
					<div class="col-md-4">
						<label class="form-label">Hor.Inicio</label>
							<input type="time" name="horario" class="form-control form-control-sm" required value="00:00">
					</div>
					<div class="col-md-4">
						<label class="form-label">Hor.final</label>
							<input type="time" name="horfinal" class="form-control form-control-sm" required value="00:00">
					</div>					
					
					</div>

                    <div class="mb-2">						
												
                        <label class="form-label">Disciplina</label>
						
                        <select name="disciplinabusca" id="disc"  class="form-control form-control-sm" onchange="updatedisc()" required>
						<option value="">Selecione a disciplina</option>                         
						<?php $bcdisc = "Select iddisciplina,nomedisciplina From disciplinas Where idcurso = '$idcurso' ";
							  $resbcdisc= mysqli_query($conn,$bcdisc);
							  while ($rowbcdisc = mysqli_fetch_assoc($resbcdisc)){
							  $iddisc = $rowbcdisc['iddisciplina'];
							  $nomedisc = $rowbcdisc['nomedisciplina'];?>
                             
                          <option value="<?php echo $iddisc;?>"><?php echo $nomedisc;?></option> 
							  <?php }?>
                        </select>	
						
						<input type="hidden" name="nomedisc" id="nomedisc">
						<script type="text/javascript">
        function updatedisc() {
            const select = document.getElementById('disc');
            const option = select.options[select.selectedIndex];
            document.getElementById('nomedisc').value = option.text;
        }
    </script>
                    </div>
					
					<div class="mb-2">						
						
                        <label class="form-label">Professor</label>
						
                        <select name="idprof" id="prof" class="form-control form-control-sm" onchange="updateturma()"  required>
						<option value="">Selecione o professor</option> 
                            <?php
							$sqlprof = "SELECT * FROM professores WHERE idturma IN ('$idturma') " ;
                            $resprof = mysqli_query($conn, $sqlprof);
                             while ($rowprof = mysqli_fetch_assoc($resprof)) {
								$idprof = $rowprof['idprof'];
                                $nomeprof = $rowprof['nomeprof'];
								
								?>
								
                              <option value="<?php echo $idprof;?>"><?php echo $nomeprof;?></option>
                           <?php }?>
                        </select>	
						<input type="hidden" name="nomeprof" id="nomeprof">
						<script type="text/javascript">
             function updateturma() {
            const select = document.getElementById('prof');
            const option = select.options[select.selectedIndex];
            document.getElementById('nomeprof').value = option.text;
        }
    </script>
                    </div>
					
                    <div class="mb-2">
                        <label class="form-label">Assunto</label>
                        <input type="text" name="assunto" class="form-control form-control-sm" >
                    </div>

                    <div class="mb-2">
                        <label class="form-label">Objetivo</label>
                        <textarea name="objetivo" class="form-control form-control-sm" rows="2" ></textarea>
                    </div>

                    <div class="mb-2">
                        <label class="form-label">Conteudo programático</label>
                        <textarea name="bibliog" class="form-control form-control-sm" rows="2" ></textarea>
                    </div>

                    <div class="mb-2">
                        <label class="form-label">Material de Apoio</label>
                        <input type="file" name="pathmaterial[]" class="form-control form-control-sm" >
                        <small class="text-muted">Aceita PDFs, imagens e vídeos.</small>
                    </div>

                    <!--<div class="mb-2">
                        <label class="form-label">Link de Vídeo</label>
                        <input type="url" name="videolink" class="form-control form-control-sm">
                    </div>-->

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
					<input type="hidden" name="idpprofedit" id="idprofedit_input" value="">					
					<div class="row mb-2">
    <div class="col-md-6">
        <label class="form-label">Data da Aula</label>
        <input type="date" name="dataaula" id= "dataaulaedit_input" class="form-control form-control-sm" value="" >
    </div>

    <div class="col-md-6">
        <label class="form-label">Horário</label>
        <input type="time" name="horario" id="horario_input" class="form-control form-control-sm" value="" >
    </div>
</div>

<!--botao para alteraçao de disciplina no plano-->
	<div class="mb-2">
    <label class="form-label">Disciplina</label>
    <div class="d-flex gap-2">
        <input type="text" name="discedit" id="discedit_input" class="form-control form-control-sm" value="">
        <button type="button" class="btn btn-secondary btn-sm" 
		data-bs-toggle="modal" 
		data-bs-target="#alteradisc"
		data-idplanoaltera ="<?php echo $idplano;?>" title="Alterar disciplina">
            ...
        </button>
    </div>
</div>
					
						
					
					<div class="mb-2">
  <label class="form-label">Professor atual</label>
  <input type="text" id="nomeprofedit_input" class="form-control form-control-sm" readonly>
</div>

                    <div class="mb-2">
                        <label class="form-label">Assunto</label>
                        <input type="text" id="assunto_input" name="assunto" class="form-control form-control-sm" value="<?php echo $assunto;?>">
                    </div>

                    <div class="mb-2">
                        <label class="form-label">Objetivo</label>
                        <Input type="text"  id="objetivo_input" name="objetivo" class="form-control form-control-sm" rows="2" value="<?php echo $objetivo; ?>">
                    </div>

                    <div class="mb-2">
                        <label class="form-label">Conteudo programático</label>
                        <textarea  name="bibliog" id="bibliog_input" class="form-control form-control-sm" rows="2" value="" ></textarea>
                    </div>

                    <div class="mb-2">
    <label class="form-label">Material de Apoio</label>
    
    <?php 
    if (!empty($path)) {
        $arquivos = explode(',', $path); // Divide os arquivos salvos em um array
        echo '<div class="mb-2">';
        foreach ($arquivos as $arquivo) {
            echo "<div class='d-flex align-items-center mb-1'>";
            echo "<a href='$arquivo' target='_blank'>" . basename($arquivo) . "</a>";
            echo " <a href='remover_arquivo.php?arquivo=$arquivo&idplano=$idplano' class='text-danger ms-2'>[Remover]</a>";
            echo "</div>";
        }
        echo '</div>';
    }
    ?>

    <input type="file" name="pathmaterial[]" class="form-control form-control-sm" multiple>
    <small class="text-muted">Aceita PDFs, imagens e vídeos.</small>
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


<!--listagem de avaliações--->

     <div class="modal fade" id="listaavaliacao" tabindex="-1" aria-labelledby="meuModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">          
            <div class="modal-header py-2">
                <small class="fw-bold">Avaliações</small>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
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
               <div id="atividades-content" class="p-2"></div>
            </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal de confirmação de exclusao de plano de aulas -->
<div class="modal fade" id="confirmarExclusaoModal" tabindex="-1" aria-labelledby="confirmarExclusaoLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="POST" action="excluir_planoaula.php">
        <div class="modal-header">
          <h5 class="modal-title" id="confirmarExclusaoLabel">Confirmar exclusão</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
        </div>
        <div class="modal-body">
          Tem certeza que deseja excluir este plano de aula?
        </div>
        <input type="hidden" name="idplano" id="modal-idplano">
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-danger btn-sm">Excluir</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal altera disciplina-->
<div class="modal fade" id="alteradisc" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Alterar disciplina </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
       <div class="mb-2">						
												
                        <label class="form-label">Disciplina</label>
						<form method="POST" action="alteradisciplina.php">
						<input type="hidden" name="alteradisc" id="alteradisc" value="" >
						
                        <select name="disciplinabusca" id="disc"  class="form-control form-control-sm" onchange="updatedisc()" required>
						<option value="">Selecione a disciplina</option>                         
						<?php $bcdisc = "Select iddisciplina,nomedisciplina From disciplinas  ";
							  $resbcdisc= mysqli_query($conn,$bcdisc);
							  while ($rowbcdisc = mysqli_fetch_assoc($resbcdisc)){
							  $iddisc = $rowbcdisc['iddisciplina'];
							  $nomedisc = $rowbcdisc['nomedisciplina'];?>
                             
                          <option value="<?php echo $iddisc;?>"><?php echo $nomedisc;?></option> 
							  <?php }?>
                        </select>	
						
						<input type="hidden" name="nomedisc" id="nomedisc">
						<script type="text/javascript">
        function updatedisc() {
            const select = document.getElementById('disc');
            const option = select.options[select.selectedIndex];
            document.getElementById('nomedisc').value = option.text;
        }
    </script>
                    </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
        <button type="button" class="btn btn-primary">Salvar</button>
      </div>
	  </form>
    </div>
  </div>
</div>

<!--modal frequencia--->
<!-- Modal Frequência -->
<div class="modal fade" id="modalPresenca" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white small">
                <h6 class="modal-title">Registro de frequência</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
			<form method="POST" action="">                           
                            <input type="hidden" id="idturmafreq_input" name="idturmafreq" value="">
							 <input type="hidden" id="idplanofreq_input" name="idplano" value="">				
                <table id="tabela-alunos" class="table table-bordered table-sm">				
                    <tbody>                       

                    </tbody>
					
                </table>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger btn-sm" data-bs-dismiss="modal">Fechar</button>
                       
                    </div>	      
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="js/sb-admin-2.min.js"></script>

    <!-- Page level plugins -->
    <script src="vendor/datatables/jquery.dataTables.min.js"></script>
    <script src="vendor/datatables/dataTables.bootstrap4.min.js"></script>

    <!-- Page level custom scripts -->	
    <script src="js/demo/datatables-demo.js"></script>

<!-- Script para passar o idplano para o modal -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    var excluirModal = document.getElementById('confirmarExclusaoModal');
    excluirModal.addEventListener('show.bs.modal', function (event) {
        var button = event.relatedTarget;
        var idplano = button.getAttribute('data-idplano');
        var inputIdplano = excluirModal.querySelector('#modal-idplano');
        inputIdplano.value = idplano;
    });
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

<!--recuperar dados no modal addplano_aula---> 
<script>
	document.addEventListener('DOMContentLoaded', function() {
    var addPlanoAulaModal = document.getElementById('addplano_aula');
    if (addPlanoAulaModal) {
        addPlanoAulaModal.addEventListener('show.bs.modal', function (event) {
            var button = event.relatedTarget; // Botão que acionou o modal
            var idcurso = button.getAttribute('data-idcurso');
            var idturma = button.getAttribute('data-idturma');
            //var iddisc = button.getAttribute('data-iddisc');
            //var idprofdisc = button.getAttribute('data-idprofdisc');

            // Verifica se os inputs existem antes de definir valores
            if (document.getElementById('idcurso_input')) {
                document.getElementById('idcurso_input').value = idcurso || "";
            }
            if (document.getElementById('idturma_input')) {
                document.getElementById('idturma_input').value = idturma || "";
            }
                      

            // Recarrega as opções de disciplina e professor com os novos valores
            carregarDisciplinas(idcurso);
            carregarProfessores(idcurso); 
        });
    }
});


function carregarDisciplinas(idcurso) {
    var selectDisciplina = document.getElementById('disc');
    if (!selectDisciplina) return; // Evita erro caso o elemento não exista
    
    selectDisciplina.innerHTML = '<option value="">Carregando...</option>';

    fetch('buscar_disciplinas.php?idcurso=' + idcurso)
        .then(response => response.text())
        .then(data => {
            selectDisciplina.innerHTML = data;
        })
        .catch(error => {
            console.error('Erro ao carregar disciplinas:', error);
            selectDisciplina.innerHTML = '<option value="">Erro ao carregar</option>';
        });
}

function carregarProfessores(idcurso) {
    var selectProfessor = document.getElementById('prof');
    if (!selectProfessor) return;

    selectProfessor.innerHTML = '<option value="">Carregando...</option>';

    fetch('buscar_professores.php?idcurso=' + idcurso) 
        .then(response => response.text())
        .then(data => {
            selectProfessor.innerHTML = data;
        })
        .catch(error => {
            console.error('Erro ao carregar professores:', error);
            selectProfessor.innerHTML = '<option value="">Erro ao carregar</option>';
        });
}

</script>

<!---Editar planos de aulas--->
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
		var idProf = button.getAttribute('data-idprofedit');
		var nomeProf = button.getAttribute('data-nomeprofedit');
		var Objetivo = button.getAttribute('data-objetivo');
		var Assunto = button.getAttribute('data-assunto');
		var Bibliog = button.getAttribute('data-Bibliog');
		
        console.log("ID Plano:", idPlano);
        console.log("Data Aula:", dataAula);
        console.log("Horário:", Horario);

        document.getElementById('idplanoedit_input').value = idPlano;
        document.getElementById('dataaulaedit_input').value = dataAula;
        document.getElementById('horario_input').value = Horario;
		document.getElementById('discedit_input').value = Disc;
		document.getElementById('idprofedit_input').value = idProf;
		document.getElementById('nomeprofedit_input').value = nomeProf; 
		document.getElementById('objetivo_input').value = Objetivo;
		document.getElementById('assunto_input').value = Assunto;
		document.getElementById('bibliog_input').value = Bibliog; 	 		
		 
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

<script>
document.addEventListener('DOMContentLoaded', function () {
  const toggles = document.querySelectorAll('.toggle-icon');

  toggles.forEach(function (btn) {
    const targetSelector = btn.getAttribute('data-bs-target');
    const target = document.querySelector(targetSelector);
    const icon = btn.querySelector('.icon');

    // Atualiza ícone no clique
    btn.addEventListener('click', function () {
      setTimeout(function () {
        if (target.classList.contains('show')) {
          icon.textContent = '+';
        } else {
          icon.textContent = '–';
        }
      }, 300); // Aguarda animação do collapse
    });

    // Se estiver aberto inicialmente (opcional)
    if (target.classList.contains('show')) {
      icon.textContent = '–';
    }
  });
});
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
  const toggleBtn = document.getElementById('sidebarToggle');
  if (toggleBtn) {
    toggleBtn.click(); // simula clique para retrair
  }
});
</script>
<script>
table td, table th {
  border: 1px solid #ccc;
}
table tr {
  border: none; /* evita borda duplicada */
}
</script>

<script>
document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll(".abrir-modal-presenca").forEach(function (botao) {
        botao.addEventListener("click", function () {
            let idTurma = this.getAttribute("data-idturma");
            let idPlano = this.getAttribute("data-idplano");
            

            document.getElementById("idturmafreq_input").value = idTurma;
            document.getElementById("idplanofreq_input").value = idPlano;
            

            // Faz a requisição AJAX para buscar os alunos
            fetch("buscar_alunos.php", {
                method: "POST",
                headers: { "Content-Type": "application/x-www-form-urlencoded" },
                body: "idturma=" + encodeURIComponent(idTurma) + "&idplano=" + encodeURIComponent(idPlano)
				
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



</script>

<!-- Flatpickr -->
<!-- Flatpickr CSS (opcional, mas recomendado) -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

<!-- Flatpickr JS -->
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

<!-- Tradução para Português -->
<script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/pt.js"></script>

<script>
  flatpickr("#dataaulas", {
    locale: "pt",
    mode: "multiple",
    dateFormat: "Y/m/d"
  });
</script>

<script>
    let flatpickrInstance;

    document.addEventListener('DOMContentLoaded', function () {
        // Inicializa o Flatpickr e guarda a instância
        flatpickrInstance = flatpickr("#dataaulas", {
            mode: "multiple",
            dateFormat: "Y-m-d",
            locale: "pt"
        });

        const modalPlano = document.getElementById('addplano_aula');
        const formPlano = modalPlano.querySelector('form');

        // Função que limpa tudo
        function limparFormulario() {
            formPlano.reset();

            // Campos adicionais que não são resetados automaticamente
            document.getElementById('idcurso_input').value = '';
            document.getElementById('idturma_input').value = '';
            document.getElementById('nomedisc').value = '';
            document.getElementById('nomeprof').value = '';
            document.getElementById('disc').selectedIndex = 0;
            document.getElementById('prof').selectedIndex = 0;

            // Limpa o Flatpickr
            if (flatpickrInstance) {
                flatpickrInstance.clear();
            }
        }

        // Ao fechar o modal
        modalPlano.addEventListener('hidden.bs.modal', limparFormulario);

        // Ao enviar o formulário (depois de enviar, limpa)
        formPlano.addEventListener('submit', function () {
            setTimeout(() => {
                limparFormulario();
            }, 500); // Ajuste o tempo se quiser mais ou menos
        });
    });
</script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).on('click', '.btn-devolver', function() {
    var idplano = $(this).data('idplanodev');

    $.ajax({
        url: 'atualiza_status.php',
        type: 'POST',
        data: { idplano: idplano },
        success: function(response) {
            alert('Status atualizado com sucesso!');
            // Aqui você pode recarregar algo ou atualizar a interface
        },
        error: function(xhr, status, error) {
            alert('Erro ao atualizar o status.');
            console.log(error);
        }
    });
});
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
  const toggleBtn = document.getElementById('sidebarToggle');
  if (toggleBtn) {
    toggleBtn.click(); // simula clique para retrair
  }
});
</script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const turmaAccordions = document.querySelectorAll('.accordion.mb-3');

    searchInput.addEventListener('input', function() {
        const searchTerm = searchInput.value.toLowerCase();

        turmaAccordions.forEach(function(accordion) {
            const accordionButton = accordion.querySelector('.accordion-button');
            const turmaText = accordionButton.textContent.toLowerCase();

            if (turmaText.includes(searchTerm)) {
                accordion.style.display = ''; // Exibe o accordion
            } else {
                accordion.style.display = 'none'; // Oculta o accordion
            }
        });
    });
});
</script>

<?php mysqli_close($conn);?>
</body>

</html>