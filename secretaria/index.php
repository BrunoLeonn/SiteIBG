<?php
session_start();
include '../include.php';
mysqli_set_charset($conn, "utf8");


// Filtra e obtém os dados do formulário
$usuario = $_SESSION['usuario'];

// Verifica se os dados foram recebidos
if (!$usuario) {
   header ('Location:../login.php');
}
?>

<!DOCTYPE html>
<html lang="pt-br">

  
	<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Painel Secretaria</title>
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
	
	<!-- Bootstrap 5 CSS -->


<!-- Bootstrap 5 Bundle JS (Inclui Popper.js) -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>


</head>


<body id="page-top">
    <!-- Page Wrapper -->
    <div id="wrapper">
        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="../logout.php">                
                <i class="fas fa-step-backward fa-sm fa-fw mr-2 text-gray-400" title="Retorne"></i>
				<div class="sidebar-brand-text mx-3">Painel Secretaria</div>
            </a> 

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
							 <a class="collapse-item" href="">Análise e previsão</a>
							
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
                <a class="nav-link" href="cursosrapidos.php">
			
				<i class="fas fa-fw fa-bolt"></i>
      
                    <span>Cursos rápidos</span></a>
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
				
      
                    <span>Cursos</span></a>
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

            <!-- Sidebar Toggler (Sidebar) -->
            <div class="text-center d-none d-md-inline">
                <a href="../logout.php"><button class="rounded-circle border-0" id="sidebarToggle"></button></a>
            </div>          

        </ul>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

                    <!-- Sidebar Toggle (Topbar) -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>

                    <!-- Topbar Search -->
                    <form
                        class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search">

                    </form>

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
						
												<?php 
													$sqlinc = "Select * from tabinscricoes where status = 'aberto' ";
												    $resinc = mysqli_query($conn,$sqlinc);
													$continc = mysqli_num_rows($resinc);													
												?>
						
						 <li class="nav-item dropdown no-arrow mx-1">
                            <a class="nav-link dropdown-toggle" href="#" id="messagesDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-cloud-download-alt fa-fw"></i>
                                <!-- Counter - Messages -->
								<?php 
									$sqlinc = "Select * from tabinscricoes where status = 'aberto' ";
									$resinc = mysqli_query($conn,$sqlinc);
									$continc = mysqli_num_rows($resinc);													
								?>
                                <span class="badge badge-danger badge-counter"><?php echo $continc; ?></span>
                            </a>
							
                            <!-- Dropdown - Messages -->
                            <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="messagesDropdown">
                                <h6 class="dropdown-header">
                                   Inscrições Web	
                                </h6>
								<?php while ($rowinc = mysqli_fetch_assoc($resinc)) {
								$idinscricao = $rowinc['idinscricao'];
                                $data = $rowinc['datareg'];
                                $nome = $rowinc['nome'];
								$curso = $rowinc['curso'];
                                $fone = $rowinc['fone'];
								$mens = $rowinc['mensagem'];
								$inscricao = 'Meu nome é ' . $nome . ' meu contato é ' . $fone;
							
								?>
								
                                <a class="dropdown-item d-flex align-items-center" href="#" data-bs-toggle="modal" 
								data-bs-target="#inscricao" 
								data-idinscricao="<?php echo $idinscricao; ?>" 								
								data-mensagem="<?php echo $inscricao; ?>" 
								data-mens="<?php echo $mens; ?>" 
								data-curso="<?php echo $curso; ?>">							
                                    <div class="dropdown-list-image mr-3">
                                        <i class="fas fa-cloud-download-alt fa-fw"></i>
                                        <div class="status-indicator bg-success"></div>
                                    </div>
                                    <div class="font-weight-bold">
                                        <div class="small text-gray-500"><?php  echo date('d/m/Y', strtotime($data)); ?></div>
                                    <div class="text-truncate"><?php echo 'Meu nome é ' . utf8_decode($nome) . ' meu contato é ' . $fone; ?>.</div>
                                    </div>
                                </a>                    
                                <?php } ?>                               
                               
                            </div>
                        </li>				

                      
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
                                <a class="dropdown-item" href="../logout.php" >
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
                        <h1 class="h3 mb-0 text-gray-800">Secretaria</h1>
                       
                    </div>

                    <!-- Content Row -->
                    <div class="row">
                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                Alunos</div>
                                             <div class="h6 mb-0 font-weight-bold text-red-800">Chamados</div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-user fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                Financeiro</div>
                                             <div class="h6 mb-0 font-weight-bold text-red-800">Chamados</div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Earnings (Monthly) Card Example -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-info shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Docentes
                                            </div>
											 <div class="h6 mb-0 font-weight-bold text-red-800">Chamados</div>
                                            <div class="row no-gutters align-items-center">
                                                <div class="col-auto">
                                                    
                                                </div>
                                                <div class="col">
                                                    
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-user-graduate fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        
                   <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-warning shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Diretoria</div>
												
											
                                            <div class="h6 mb-0 font-weight-bold text-red-800">Chamados</div>
                                        </div>
                                        <div class="col-auto">
												<span class="badge badge-danger badge-counter"><?php echo $continc; ?></span>
                                            <i class="fas fa-comments fa-2x text-gray-300"></i>					
											
										</div>
                                </div>
                            </div>
                        </div>
                    </div>	
					
					</div><!-- Content Row -->                

            </div>
            <!-- End of Main Content -->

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

 


<!-- Modal inscricoes web-->
<style>
.text-navy {
    color: #001f3f; /* Azul-marinho */
}

</style>


<div class="modal fade" id="inscricao" tabindex="-1" aria-labelledby="messageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="messageModalLabel">Pré-Inscrição</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>
            <div class="modal-body">
                <!-- Formulário com o ID da inscrição -->
               <form id="modalForm" method="post" action="atualiza_leitura.php">
                    <input type="hidden" id="idinscricao" name="idinscricao" value="" />

                    <p><strong>Mensagem:</strong> <span id="mensagem" class="text-navy"></span></p>
                    <p><strong>Mensalidade:</strong> <span id="mens" class="text-navy"></span></p>
                    <p><strong>Interesse:</strong> <span id="curso" class="text-navy"></span></p>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Fechar</button>
                <button type="submit" form="modalForm" class="btn btn-success btn-sm">Confirmar leitura</button>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="cadaluno" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title fs-5" id="exampleModalLabel">Cadastro de Alunos</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form class="row g-3" method="POST" action ="processa_cadaluno.php">
          <div class="col-md-8">
            <label for="nome" class="form-label">Nome</label>
            <input type="text" class="form-control" id="nome" name="nomealuno" placeholder="Nome completo">
          </div>
		  
		  <!--select do curso-->
		 <div class="col-md-4">
            <label for="curso" class="form-label">Curso escolhido</label>
		<select id="materia" name="curso" class="form-control" onchange="update()">
		 <option selected>Selecione...</option>
		<?php 
    $sql = "SELECT * FROM cursos ORDER BY nomecurso";
    $res = mysqli_query($conn, $sql);
    while ($row = mysqli_fetch_assoc($res)) {
        $curso = $row['nomecurso'];
        $idcurso = $row['idcurso'];  ?>
    
    <option value="<?php echo $idcurso ; ?>"><?php echo $curso; ?></option>
    <?php } ?>

</select>
<input type="hidden" id="text" name="nomecurso">
<script type="text/javascript">

    function update() {
    const select = document.getElementById('materia');
    const option = select.options[select.selectedIndex];
        document.getElementById('text').value = option.text;
           }
</script>

</div>
			<div class="col-md-4">
            <label for="turno" class="form-label">Turno</label>
		<select id="turno" name="turno" class="form-control" >
		 <option selected>Selecione...</option>	    
			<option value="Matutino">Matutino</option>
			<option value="Vespertino">Vespertino</option>
			<option value="Noturno">Noturno</option>
        </select>
		</div>
		  
          <div class="col-md-4">
            <label for="cpf" class="form-label">CPF</label>
            <input type="text" class="form-control" id="cpf" name="cpf" placeholder="000.000.000-00">
          </div>
          <div class="col-md-4">
            <label for="rg" class="form-label">RG</label>
            <input type="text" class="form-control" id="rg" name="rg" placeholder="00.000.000-0">
          </div>
          <div class="col-md-4">
            <label for="nascimento" class="form-label">Nascimento</label>
            <input type="date" class="form-control" id="nascimento" name="nascimento">
          </div>
		   <div class="col-md-4">
            <label for="naturalidade" class="form-label">Naturalidade</label>
            <input type="text" class="form-control" id="naturalidade" name="naturalidade" placeholder="">
          </div>
		  <div class="col-md-4">
            <label for="naturalidade" class="form-label">Est.Cívil</label>
            <input type="text" class="form-control" id="rstcivil" name="estcivil" >
          </div>
		   <div class="col-md-4">
            <label for="profissao" class="form-label">Profissão</label>
            <input type="text" class="form-control" id="profissao" name="profissao" >
          </div>
          <div class="col-md-8">
            <label for="endereco" class="form-label">Endereço</label>
            <input type="text" class="form-control" id="endereco" name="endereco" placeholder="Rua, nº, complemento">
          </div>
          <div class="col-md-4">
            <label for="bairro" class="form-label">Bairro</label>
            <input type="text" class="form-control" id="bairro" name="bairro" placeholder="Bairro">
          </div>
          <div class="col-md-6" >
            <label for="cidade" class="form-label">Cidade</label>
            <input type="text" class="form-control" id="cidade" placeholder="Cidade" name="cidade">
          </div>
          <div class="col-md-4">
            <label for="estado" class="form-label">Estado</label>
            <select id="estado" name="estado" class="form-control"  class="form-select">
              <option selected>Selecione...</option>
              <option>PA</option>
              <option>MA</option>
              <option>AC</option>
              <option>AM</option>
            </select>
          </div>
          <div class="col-md-3">
            <label for="cep" class="form-label">CEP</label>
            <input type="text" class="form-control" id="cep" name="cep" placeholder="00000-000">
          </div>
		   <div class="col-md-5" >
            <label for="email" class="form-label">Email</label>
            <input type="text" class="form-control" id="email" name="email" >
          </div>
		   <div class="col-md-4" >
            <label for="fone" class="form-label">Fone</label>
            <input type="text" class="form-control" id="fone" name="fone" placeholder="Fone ou Whatsapp">
          </div> 
   
      </div>
	  
      <div class="modal-footer">
       
        <button type="submit" class="btn btn-primary">Salvar</button>
		 <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
      </div>
	      </form>
    </div>
  </div>
</div>

<!--Modal de cadastro de login dos professores-->


<!-- Modal -->
<div class="modal fade" id="4323413" tabindex="-1" aria-labelledby="cadastroProfessorLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="cadastroProfessorLabel">Login Usuários</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>
            <div class="modal-body">
                <form method="post" action="processa_cadastro_professor.php">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="nome" class="form-label">Nome:</label>
                            <input type="text" id="nome" name="nome" class="form-control" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="usuario" class="form-label">Usuário:</label>
                            <input type="text" id="usuario" name="usuario" class="form-control" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="senha" class="form-label">Senha:</label>
                            <input type="password" id="senha" name="senha" class="form-control" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="curso" class="form-label">Curso:</label>
                            <input type="text" id="curso" name="curso" class="form-control" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="turmas" class="form-label">Turmas:</label>
                            <input type="text" id="turmas" name="turmas" class="form-control" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="disciplinas" class="form-label">Disciplinas:</label>
                            <input type="text" id="disciplinas" name="disciplinas" class="form-control" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="status" class="form-label">Status:</label>
                            <select id="status" name="status" class="form-control" required>
                                <option value="Ativo">Ativo</option>
                                <option value="Inativo">Inativo</option>
                            </select>
                        </div>
                        <div class="col-md-8 mb-3 text-end">
                            <button type="submit" class="btn btn-custom w-100">Cadastrar</button>
                        </div>
                    </div>
                </form>
                </form>
            </div>
        </div>
    </div>
</div>

<!--logins internos--->
<!-- Button trigger modal -->


<!-- Modal -->
<div class="modal fade" id="usuariosinternos" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h6 class="modal-title fs-5" id="staticBackdropLabel">Logins Usuários </h6>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
     <div class="table-responsive">
                                <table class="table table-bordered table-sm .table-striped table-hover" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
										      <th>ID</th>
                                            <th>Usuário</th>
                                            <th>Senha</th>
											<th>Função</th>
                                           
											
											
                                        </tr>
                                    </thead>
                                  
                                    <tbody>
                                
			<?php 
			$sqlusuario = "Select * From tabusuario";
			$resusuario = mysqli_query($conn,$sqlusuario);
			while ($rowusuario = mysqli_fetch_assoc($resusuario)){
						
					$idusuario= $rowusuario['idusuario'];
					$usuario = $rowusuario['usuario'];
					$senha = $rowusuario['senha'];
					$funcao = $rowusuario['funcao'];
					$status = $rowusuario['status'];
				?>
            <tr>
				
                <td><?php echo $idusuario; ?></td>			
                 <td><?php echo $usuario; ?></td>
				 <td><?php echo $senha; ?></td>
                <td><?php  echo $funcao ?></td>
				<td class="telefone"><?php echo $status; ?></td>

			
				 		 			
				<td>								
				<button type="button" class="btn btn-ligth" data-bs-toggle="modal" data-bs-target="#addturma" 
				 data-idprofturma="<?php echo $idprof;?>"> <img src="icones/class.png" width="20" title="Associar a turmas">  </button></td> 				 
				 <td><button type="button" class="btn btn-ligth" data-bs-toggle="modal" data-bs-target="#loginprof" 
				 data-idproflog="<?php echo $idprof;?>"> <img src="icones/logincad.png" width="20" title="Cadastrar login">  </button></td> 
		 
				<td>
			<Form method="POST" action="profed.php">				
				<button type="submit"   class="btn btn-light">
					<img src="icones/editar.png" width="20" title="Editar cadastro">		
				</button>
				<input type="hidden" name="idprof" value="<?php echo $idprof;?>" >
			</form>
				</td>

				<td>
				<form method="POST" action="excluir_usuario.php">
				<input type="hidden" value="<?php echo $idprof; ?>" name="idprof">			
				<button type="submit" class="btn btn-ligth" onclick="confirmDelete(event);" ><img src="icones/delete.png"
				width="20" title="Excluir"></button>
				</button>
				</form>
				</td>		   
			            
				</tr>		
				
			<?php } ?>										
                                    </tbody>
                                </table>							
                            </div
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
          <button type="button" class="btn btn-success" data-bs-dismiss="modal">Salvar</button>
      </div>
    </div>
  </div>
</div>
  
<script>
document.addEventListener('DOMContentLoaded', function () {
    const modalElement = document.getElementById('inscricao');

    // Verifica se o modal existe
    if (!modalElement) {
        console.error('Modal #inscricao não encontrado no DOM.');
        return;
    }

    // Ouvinte de evento para quando o modal for aberto
    modalElement.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget; // Botão que abriu o modal

        // Captura os dados do botão
        const idinscricao = button.getAttribute('data-idinscricao');
        const mensagem = button.getAttribute('data-mensagem');
        const mens = button.getAttribute('data-mens');
        const curso = button.getAttribute('data-curso');

        console.log('Dados recebidos no modal:', { idinscricao, mensagem, mens, curso }); // Para depurar

        // Elementos dentro do modal
        const modalId = modalElement.querySelector('#idinscricao');
        const modalMsg = modalElement.querySelector('#mensagem');
        const modalMens = modalElement.querySelector('#mens');
        const modalCurso = modalElement.querySelector('#curso');

        // Atualiza os valores
        if (modalId) modalId.value = idinscricao || '';
        if (modalMsg) modalMsg.textContent = mensagem || 'Não informado';
        if (modalMens) modalMens.textContent = mens || 'Não informado';
        if (modalCurso) modalCurso.textContent = curso || 'Não informado';
    });

    // Opcional: resetar o modal ao fechar (evita cache visual)
    modalElement.addEventListener('hidden.bs.modal', function () {
        const modalId = modalElement.querySelector('#idinscricao');
        const modalMsg = modalElement.querySelector('#mensagem');
        const modalMens = modalElement.querySelector('#mens');
        const modalCurso = modalElement.querySelector('#curso');

        if (modalId) modalId.value = '';
        if (modalMsg) modalMsg.textContent = '';
        if (modalMens) modalMens.textContent = '';
        if (modalCurso) modalCurso.textContent = '';
    });
});
</script>




</body>

</html>