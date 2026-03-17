<?php
session_start();
include '../include.php';
mysqli_set_charset($conn, "utf8");

// Filtra e obtém os dados do formulário
$usuario = $_SESSION['usuario'];


// Verifica se os dados foram recebidos
if (!$usuario) {
     header('Location:../login.php');
}
?>

<?php

// Consulta para buscar registros
$sqlbusca = "SELECT * FROM turmas ";
$resultbusca = mysqli_query($conn, $sqlbusca);?>        

<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

   
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Turmas </title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom fonts for this template -->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">


    <!-- Custom styles for this template -->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">

    <!-- Custom styles for this page -->
    <link href="vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">

</head>

<body id="page-top">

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
        </ul>

                </nav>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">
                    <!-- DataTales Example -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Turmas cadastradas</h6>
								<div class="d-none d-lg-block">							
									<ul class="nav justify-content-end">
<li><nav class="navbar">
     <input type="text" id="searchInput" class="form-control mb-3" placeholder="Buscar turma..." style="width: 300px;" autocomplete="off">
  </nav></li>									
									<li class="nav-item">
										<button type="button" class="btn btn-ligth" data-bs-toggle="modal" 
										
										data-bs-target="#cadturma"><img src="icones/add.png" width="30" title="Cadastrar turmas"></button>
									</li>
									 
									</ul>
								</div> 
                       </div>
                        <div class="card-body">						
                            <div class="table-responsive">
                                <table class="table table-bordered table-sm .table-striped" id="turmaTable" width="100%" cellspacing="0" id="turmaTable">
                                    <thead>
                                        <tr>
												<th style="color: navy; font-size: 10pt;">Turma</th>							
                                            <th style="color: navy; font-size: 10pt;">Curso</th>																					
											<th style="color: navy; font-size: 10pt;">Turno</th> 
											<th style="color: navy; font-size: 10pt;"></th> 
                                             											 
                                        </tr>
                                    </thead>                                  
                                   
									
									
                                      
			<?php while ($row = mysqli_fetch_assoc($resultbusca)){
				$idturma = $row['idturma'];	
				$nometurma = $row['nometurma'];
				$idcurso = $row['idcurso'];		
            $selcurso = "Select nomecurso From cursos where idcurso = '$idcurso' ";	
			$rescurso = mysqli_query($conn,$selcurso);
			$rowcurso = mysqli_fetch_assoc($rescurso);
			$nomecurso = $rowcurso['nomecurso'];
				 ?>      
				  <tbody>
                 <tr>
               <td class="text-small turma-description d-flex justify-content-between align-items-center" style="color: navy; font-size: 10pt;">
    <?php echo htmlspecialchars($nometurma); ?>
    <button class="btn btn-outline-ligth btn-sm ms-2"
            type="button" 
            data-bs-toggle="collapse" 
            data-bs-target="#collapse-<?php echo $idturma; ?>" 
            aria-expanded="false" 
            aria-controls="collapse-<?php echo $idturma; ?>" 
            title="Detalhes da turma...">
        +
    </button>
</td>

				
					<td class="text-small" style="color: navy; font-size: 10pt;"><?php echo utf8_encode($rowcurso["nomecurso"]); ?></td> 
					<td class="text-small" style="color: navy; font-size: 10pt;"><?php echo ($row["turno"]); ?><td>
    <div class="d-flex flex-wrap gap-1 align-items-center">
        <!-- Associar cursos -->
        <button type="button" class="btn btn-light btn-sm border border-primary" 
                data-bs-toggle="modal" data-bs-target="#addcurso" 
                data-idturma="<?php echo $idturma; ?>">
            <img src="icones/cursos.png" width="15" title="Associar a cursos">
        </button>

        <!-- Associar alunos -->
		<button class="btn btn-light btn-sm border border-primary btnAluno" type="button" id="btnAluno" 
		data-bs-toggle="offcanvas" data-bs-target="#alunos" aria-controls="alunos"        
                data-idturma ="<?php echo $idturma; ?>">
            <img src="icones/alunosclass.png" width="15" title="Alunos">
        </button>
		        <!-- Associar professores -->
        <button class="btn btn-light btn-sm border border-primary btnAluno btnProfs" type="button" id="btnProfs" 
		data-bs-toggle="offcanvas" data-bs-target="#profs" aria-controls="profs"        
                data-idturma ="<?php echo $idturma; ?>">
            <img src="icones/docentealt.png" width="15" title="Gerenciar professores">
        </button>

        <!-- Editar turma -->
        <button type="button" class="btn btn-light btn-sm border border-primary"
                data-idturmaedicao="<?php echo $idturma; ?>" 
                data-nometurmaedicao="<?php echo $nometurma; ?>"
                data-bs-toggle="modal" data-bs-target="#edicaoturma">
            <img src="icones/editar.png" width="15" title="Edição">
        </button>

        <!-- Excluir turma -->
        <form method="post" action="excluir_turma.php" onsubmit="return confirm('Tem certeza que deseja excluir esta turma?');" class="m-0 p-0">
            <input type="hidden" name="idturma" value="<?php echo $idturma; ?>">
            <button type="submit" class="btn btn-light btn-sm border border-primary">
                <img src="icones/delete.png" width="15" title="Excluir">
            </button>
        </form>
    </div>
</td>


<tr class="collapse" style="font-size: 12px; padding: 4px;" id="collapse-<?php echo $idturma; ?>">

    <td colspan="3">
        <div class="card card-body">
            <ul class="list-group">
                <?php
                include '../include.php';
                if ($conn->connect_error) {
                    die("Erro de conexão: " . $conn->connect_error);
                }

                // Consultar alunos da turma
                $sqlAlunos = "SELECT * FROM tabaluno WHERE idturma = '$idturma' and status = 'Ativo' ORDER BY nomealuno";
                $resultAlunos = mysqli_query($conn, $sqlAlunos);

                // Exibir alunos
                if ($resultAlunos && mysqli_num_rows($resultAlunos) > 0) {
                    echo "<li class='list-group-item active'>Alunos</li>";
                    while ($aluno = mysqli_fetch_assoc($resultAlunos)) {
                        $idaluno = $aluno['idaluno'];
                        $nomealuno = $aluno['nomealuno'];
                        ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span style='font-size: 12px';><?php echo utf8_encode($nomealuno); ?></span>
                           
                            
                        </li>
                        <?php
                    }
                } else {
                    echo "<li class='list-group-item'>Nenhum aluno cadastrado nesta turma.</li>";
                }
				
				
				

                // Buscar o ID do curso da turma
                $sqlCurso = "SELECT idcurso FROM tabaluno WHERE idturma = '$idturma'  LIMIT 1";
                $resultCurso = mysqli_query($conn, $sqlCurso);

                if ($resultCurso && $curso = mysqli_fetch_assoc($resultCurso)) {
                    $idcurso = $curso['idcurso'];

                    // Consultar disciplinas da turma
                    $sqlDisciplinas = "SELECT * FROM disciplinas WHERE idcurso = '$idcurso'";
                    $resultDisciplinas = mysqli_query($conn, $sqlDisciplinas);

                    // Exibir disciplinas
                    if ($resultDisciplinas && mysqli_num_rows($resultDisciplinas) > 0) {
                        echo "<li class='list-group-item active mt-2'>Disciplinas e Professores</li>";
                        while ($disciplina = mysqli_fetch_assoc($resultDisciplinas)) {
                            $iddisciplina = $disciplina['iddisciplina'];
                            $nomedisciplina = $disciplina['nomedisciplina'];
							$idprof = $disciplina['idprof'];
                            ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <span><?php echo utf8_encode($nomedisciplina); ?></span>

                                <!-- Botão para Expandir os Professores 
                                <button class="btn btn-outline-info btn-sm" 
                                        type="button" 
                                        data-bs-toggle="collapse" 
                                        data-bs-target="#professores-<?php echo $iddisciplina; ?>" 
                                        aria-expanded="false" 
                                        aria-controls="professores-<?php echo $iddisciplina; ?>">
                                    👨‍🏫									
							
                                </button>-->

                                <!-- Botão para Remover Disciplina 
                                <button type="button" class="btn btn-outline-light btn-sm remove-disciplina" 
                                    data-id="<?php echo $iddisciplina; ?>">
                                    <img src="icones/excluedisc.png" width="20" title="Remover disciplina">
                                </button>-->
								 
								<ul class="list-group">
    <?php
    // Consultar professores associados à disciplina
    $sqlProfessores = "SELECT * FROM professores WHERE idprof = '$idprof'";
    $resultProfessores = mysqli_query($conn, $sqlProfessores);

    if ($resultProfessores && mysqli_num_rows($resultProfessores) > 0) {
        while ($professor = mysqli_fetch_assoc($resultProfessores)) {
            $idProfessor = $professor['idprof'];
            $nomeProfessor = $professor['nomeprof'];
			$idturma = $professor['idturma'];
            ?>
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <span>
                    <button type="button" class="btn btn-outline-light btn-sm" data-bs-toggle="modal"
                            data-bs-target="#modalAlterarProfessor"
                            data-id="<?php echo $idProfessor; ?>"
                            data-disc="<?php echo $iddisciplina; ?>"
                            data-nome="<?php echo utf8_encode($nomeProfessor); ?>"
							data-idturma="<?php echo $idturma; ?>"
							>
                        <img src="icones/docentealt.png" width="20" title="Alterar professor">
                    </button>
                    &nbsp; <?php echo utf8_encode($nomeProfessor); ?>
                </span>
               <!-- Botão de Exclusão com Confirmação JavaScript -->
			   <Form method="POST" action="excluir_associacao.php">
                <button type="submit" class="btn btn-outline-ligth btn-sm btnExcluir"
                        onclick="confirmarExclusao()">
                    <img src="icones/excluedisc.png" width="20" title="Excluir professor">
					<input type="hidden" name="iddisc" value="<?php echo $iddisciplina; ?>"> 
					<input type="hidden" name="idprof" value="<?php echo $idprof; ?>"> 
                </button>
				</Form>
            </li>
            <?php
        }
    } else { ?>
        <li class="list-group-item">
            <button type="button" class="btn btn-outline-light btn-sm" data-bs-toggle="modal"
                    data-bs-target="#modalAlterarProfessor"
					data-id="<?php echo $idProfessor; ?>"
                            data-disc="<?php echo $iddisciplina; ?>"
                            data-nome="<?php echo utf8_encode($nomeProfessor); ?>"
							data-idturma="<?php echo $idturma; ?>">
                <img src="icones/question.png" width="20" title="Adicione um professor">
            </button>
        </li>
    <?php } ?>
</ul>

<!-- Modal de Confirmação de Exclusão -->
<div class="modal fade" id="modalExcluirProfessor" tabindex="-1" aria-labelledby="modalExcluirProfessorLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalExcluirProfessorLabel">Excluir Associação</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Tem certeza que deseja excluir o professor <strong id="professorNome"></strong> desta disciplina?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <a href="#" id="confirmarExclusao" class="btn btn-danger">Excluir</a>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    var modalExcluir = document.getElementById('modalExcluirProfessor');
    modalExcluir.addEventListener('show.bs.modal', function (event) {
        var button = event.relatedTarget;
        var idProfessor = button.getAttribute('data-id');
        var nomeProfessor = button.getAttribute('data-nome');
        var idDisciplina = button.getAttribute('data-disc');

        document.getElementById('professorNome').textContent = nomeProfessor;
        
        var confirmarExclusao = document.getElementById('confirmarExclusao');
        confirmarExclusao.href = "excluir_associacao.php?idprof=" + idProfessor + "&iddisc=" + idDisciplina;
    });
});
</script>

                            </li>

                            <!-- Lista de Professores da Disciplina -->
                            <li class="list-group-item">
                                <div class="collapse" id="professores-<?php echo $iddisciplina; ?>">
                                    <div class="card card-body">
                                        <ul class="list-group">
                                            <?php
                                            // Consultar professores associados à disciplina
                                            $sqlProfessores = "SELECT * FROM professores WHERE iddisciplina = '$iddisciplina'";
                                            $resultProfessores = mysqli_query($conn, $sqlProfessores);

                                            if ($resultProfessores && mysqli_num_rows($resultProfessores) > 0) {
                                                while ($professor = mysqli_fetch_assoc($resultProfessores)) {
                                                    $idProfessor = $professor['idprof'];
                                                    $nomeProfessor = $professor['nomeprof'];
                                                    ?>
                                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                                        <span><?php echo utf8_encode($nomeProfessor); ?></span>
                                                        
                                                    </li>
                                                    <?php
                                                }
                                            } else {
                                                echo "<li class='list-group-item small'>Nenhum professor cadastrado para esta disciplina.</li>";
                                            }
                                            ?>
                                        </ul>
                                    </div>
                                </div>
                            </li>
                            <?php
                        }
                    } else {
                        echo "<li class='list-group-item small'>Nenhuma disciplina cadastrada nesta turma.</li>";
                    }
                }
                ?>
            </ul>
        </div>
    </td>    
</tr>						
				                                 
				</tr>  
			<?php } ?>										
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>	
				</div>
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
	
<!-- Cadastro de Turmas -->
<div class="modal fade" id="cadturma" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-md">
    <div class="modal-content">
      <div class="modal-header">
        <h3 class="modal-title fs-5" id="exampleModalLabel">Cadastro de Turmas</h3>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
      </div>
      <div class="modal-body bg-white">
        <form class="row g-3" method="post" action="processa_turma.php">
          
          <div class="col-md-6">
            <label for="nometurma" class="form-label">Nome da Turma</label>
            <input type="text" class="form-control" id="nometurma" name="nometurma" required>
          </div>

          <div class="col-md-4">
            <label for="curso" class="form-label">Curso</label>            
         <select class="form-select" id="curso" name="curso" required>
		  <option selected disabled>Selecione</option>
		  <?php 
		  $sqlano = "Select * From cursos";
		  $resano = mysqli_query($conn,$sqlano);
		  while($rowano = mysqli_fetch_assoc($resano)){
			  $idcurso = $rowano['idcurso'];
			   $nomecurso = $rowano['nomecurso'];
		  ?>
		  <option value="<?php echo $idcurso;?>"><?php echo utf8_encode($nomecurso);?></option>
		  <?php } ?>
            </select>
          </div>

          <div class="col-md-6">
            <label for="turno" class="form-label">Turno</label>
            <select class="form-select" id="turno" name="turno" required>
              <option selected disabled>Selecione</option>
              <option value="Matutino">Matutino</option>
              <option value="Integral">Integral</option>
              <option value="Vespertino">Vespertino</option>
            </select>
          </div> 
		   <div class="col-md-6">
            <label for="tempos" class="form-label">Tempos</label>
            <input type ="text" name="tempo" id="tempo" class="form-control" >
          </div> 

         


          <div class="modal-footer mt-3">
            <button type="submit" class="btn btn-success ">Salvar</button>
            <button type="button" class="btn btn-secondary  mt-2" data-bs-dismiss="modal">Fechar</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>



<!--edicao de turma--->

<!-- edicao de turma-->
<div class="modal fade" id="edicaoturma" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-md">
    <div class="modal-content">
      <div class="modal-header">
        <h3 class="modal-title fs-5" id="exampleModalLabel">Edição de Turma</h3>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
     <div class="modal-body" style="background-color:#fff;">
  <form class="row g-3" method="POST" action="edita_turma.php" autocomplete="off">
  <input type="hidden" class="form-control" id="idturmaedicao_input" name="idturma">
    <div class="col-md-8">
      <label for="nome" class="form-label">Nome da turma</label>
	   
      <input type="text" class="form-control" id="nometurmaedicao_input" name="nometurma">
    </div>
	<div class="col-md-4">
            <label for="curso" class="form-label">Curso</label>            
         <select class="form-select" id="curso" name="curso" required>
		  <option selected disabled>Selecione</option>
		  <?php 
		  $sqlano = "Select * From cursos";
		  $resano = mysqli_query($conn,$sqlano);
		  while($rowano = mysqli_fetch_assoc($resano)){
			  $idcurso = $rowano['idcurso'];
			   $nomecurso = $rowano['nomecurso'];
		  ?>
		  <option value="<?php echo $idcurso;?>"><?php echo utf8_encode($nomecurso);?></option>
		  <?php } ?>
            </select>
    </div>

          <div class="col-md-6">
            <label for="turno" class="form-label">Turno</label>
            <select class="form-select" id="turno" name="turno" required>
              <option selected disabled>Selecione</option>
              <option value="Matutino">Matutino</option>
              <option value="Integral">Integral</option>
              <option value="Vespertino">Vespertino</option>
            </select>
          </div> 
		   <div class="col-md-6">
            <label for="tempos" class="form-label">Tempos</label>
            <input type ="text" name="tempo" id="tempo" class="form-control" >
          </div> 
   
</div>
      <div class="modal-footer">       
        <button type="submit" class="btn btn-success">Salvar</button>
		 <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Fechar</button>
      </div>	    
        </form>
    </div>
  </div>
</div>

    <style>
        .modal-header {
            /* background-color: #003366; Azul-marinho */
            color: #003366;
        }
        .modal-body {
            background-color: #f5f5f5; /* Cinza-claro */
        }
        
        .form-label {
            color: #003366; /* Azul-marinho */
        }
        .form-control {
            border-radius: 8px;
        }
    </style>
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
	
	<!--Modal-->
	<div class="modal fade" id="addcurso" tabindex="-1" aria-labelledby="meuModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="meuModalLabel">Associar Curso</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="formCurso" action="processa_cursoemturmaedicao.php" method="post">
                  
                    <input type="hidden" id="idturma" name="idturma" value=""> 

                    <div class="row g-2" id="cursoContainer"> 
                        <?php
                        include '../include.php';
                        $sqlcurso = "SELECT * FROM cursos ORDER BY nomecurso";
                        $rescurso = mysqli_query($conn, $sqlcurso);
                        while ($rowcurso = mysqli_fetch_assoc($rescurso)) {
                            $idcurso = $rowcurso['idcurso'];
                            $nomecurso = utf8_encode($rowcurso['nomecurso']);
                        ?>
                        <div class="col-6 col-md-3"> <!-- Ajusta para 4 itens por linha -->
                            <label class="w-100">
                                <input type="checkbox" name="curso[]" value="<?= $idcurso ?>" class="btn-check turma-checkbox" 
								data-nomecurso="<?= $nomecurso ?>" autocomplete="off">
                                <div class="btn btn-primary btn-sm w-100 py-2">
                                    <?= $nomecurso ?>
                                </div>
                            </label>
                        </div>
                        <?php } ?>
                    </div>

                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success">Salvar</button>
                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Fechar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Offcanvas alunos por turma -->
<div class="offcanvas offcanvas-end w-50" tabindex="-1" id="alunos" aria-labelledby="offcanvasalunos">
    <div class="offcanvas-header">
        <p class="offcanvas-title">Alunos por turma</p>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Fechar"></button>
    </div>
    <div class="offcanvas-body">
        <ul class="list-group" id="lista-alunos">
            <li class="list-group-item">Carregando alunos...</li>
        </ul>
    </div>
</div>


<!-- Offcanvas profs por turma -->
<div class="offcanvas offcanvas-end w-50" tabindex="-1" id="profs" aria-labelledby="offcanvasprofs">
    <div class="offcanvas-header">
        <p class="offcanvas-title">Disciplinas e Professores</p>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Fechar"></button>
    </div>
    <div class="offcanvas-body">
        <ul class="list-group" id="lista-profs">
            <li class="list-group-item">Carregando professores...</li>
        </ul>
		

    </div>
</div>



<script>
    document.addEventListener("DOMContentLoaded", function () {
        let cursoContainer = document.getElementById("cursoContainer");
        let inputNomes = document.getElementById("nomecurso");

        turmaContainer.addEventListener("change", function () {
            let checkboxes = document.querySelectorAll(".curso-checkbox:checked"); // Pegando os checkboxes selecionados
            let nomesSelecionados = Array.from(checkboxes).map(cb => cb.getAttribute("data-nomecurso"));
            inputNomes.value = nomesSelecionados.join(", "); // Atualiza o input oculto com os nomes das turmas
        });
    });
</script>
	
	<script>
document.addEventListener('DOMContentLoaded', function () {
    const botaoAlunos = document.querySelectorAll('.btnAluno');
    const listaAlunos = document.getElementById('lista-alunos');

    botaoAlunos.forEach(btn => {
        btn.addEventListener('click', function () {
            const idturma = this.getAttribute('data-idturma');

            // Exibe mensagem de carregando
            listaAlunos.innerHTML = '<li class="list-group-item">Carregando alunos...</li>';

            // Requisição AJAX
            fetch('buscar_alunos_por_turma.php?idturma=' + idturma)
                .then(response => response.text())
                .then(html => {
                    listaAlunos.innerHTML = html;
                })
                .catch(error => {
                    listaAlunos.innerHTML = '<li class="list-group-item text-danger">Erro ao carregar alunos.</li>';
                    console.error(error);
                });
        });
    });
});
</script>

	<!--buscando o offcanvas professores------>
	<script>
document.addEventListener('DOMContentLoaded', function () {
    const botaoProfs = document.querySelectorAll('.btnProfs');
    const listaProfs = document.getElementById('lista-profs');

    botaoProfs.forEach(btn => {
        btn.addEventListener('click', function () {
            const idturma = this.getAttribute('data-idturma');

            // Exibe mensagem de carregando
            listaProfs.innerHTML = '<li class="list-group-item">Carregando professores...</li>';

            // Requisição AJAX
            fetch('get_disciplinas_professores.php?idturma=' + idturma)
                .then(response => response.text())
                .then(html => {
                    listaProfs.innerHTML = html;
                })
                .catch(error => {
                    listaProfs.innerHTML = '<li class="list-group-item text-danger">Erro ao carregar alunos.</li>';
                    console.error(error);
                });
        });
    });
});
</script>

<!---------------------------------------000000000000000----------------------------------------------->	
	
<script>
function abrirModal(button) {
    // Obter o ID do curso do atributo data-idcurso
    const idTurma = button.getAttribute('data-idturma');

    // Definir o valor do campo oculto no modal
    document.getElementById('idturma').value = idCurso;

}

</script>

<script>
	document.addEventListener("DOMContentLoaded", function () {
    var addCursoModal = document.getElementById("edicaoturma");

    addCursoModal.addEventListener("show.bs.modal", function (event) {
        var button = event.relatedTarget; // Botão que acionou o modal
        var idTurmaedicao = button.getAttribute("data-idturmaedicao"); 
		 var nomeTurmaedicao = button.getAttribute("data-nometurmaedicao"); 

        // Define o valor do campo no modal
        document.getElementById("idturmaedicao_input").value = idTurmaedicao;
		document.getElementById("nometurmaedicao_input").value = nomeTurmaedicao;
    });
});
</script>


<script>
document.addEventListener('DOMContentLoaded', function () {
    document.getElementById('searchInput').addEventListener('input', function () {
        const searchValue = this.value.toLowerCase();
        const tableRows = document.querySelectorAll('#turmaTable tbody tr');

        tableRows.forEach(row => {
            const descriptionElement = row.querySelector('.turma-description');
            if (descriptionElement) {
                const description = descriptionElement.textContent.toLowerCase();
                row.style.display = description.includes(searchValue) ? '' : 'none';
            }
        });
    });
});
</script>



<!-- Modal -->
<div class="modal fade" id="modalAlterarProfessor" tabindex="-1" aria-labelledby="modalAlterarProfessorLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm"> <!-- Tamanho pequeno -->
        <div class="modal-content">
            <div class="modal-header py-2">
                <h6 class="modal-title" id="modalAlterarProfessorLabel">Associar professor</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>

            <div class="modal-body py-2">
                <form id="formAlterarProfessor" method="POST" action="processa_alteracao_professor.php">
                    <input type="hidden" name="idProfessor" id="idProfessor">
                    <input type="hidden" name="iddisciplina" id="iddisciplina">
                    <input type="hidden" id="text" name="profalt">
					<input type="hidden" id="idturmaprof" name="idturma" value="">

                    <?php
                    $sqlaltprof = "SELECT idprof,nomeprof FROM professores ORDER BY nomeprof  ";
                    $resaltprof = mysqli_query($conn, $sqlaltprof);
                    ?>

                    <div class="mb-2">
                        <label for="novoProfessor" class="form-label small mb-1">Professor</label>
                        <select class="form-select form-select-sm" id="novoProfessor" name="novoProfessor" onchange="update()" required>
                            <?php while ($rowaltprof = mysqli_fetch_array($resaltprof)) {
                                $idprofalt = $rowaltprof['idprof'];
                                $nomeprof = $rowaltprof['nomeprof'];
								
                            ?>
                                <option value="<?php echo $idprofalt; ?>"><?php echo utf8_encode($nomeprof); ?></option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="d-grid mt-3">
                        <button type="submit" class="btn btn-primary btn-sm">Salvar</button>
                    </div>
                </form>

                <script>
                    function update() {
                        const select = document.getElementById('novoProfessor');
                        const option = select.options[select.selectedIndex];
                        document.getElementById('text').value = option.text;
                    }
                </script>
            </div>
        </div>
    </div>
</div>


<script>
document.addEventListener("DOMContentLoaded", function() {
    var modalAlterarProfessor = document.getElementById('modalAlterarProfessor');
    modalAlterarProfessor.addEventListener('show.bs.modal', function(event) {
        var button = event.relatedTarget;
        var idProfessor = button.getAttribute('data-id');
        var nomeProfessor = button.getAttribute('data-nome');
		 var iddisciplina = button.getAttribute('data-disc');
		 var idturma = button.getAttribute('data-idturma');

        document.getElementById('idProfessor').value = idProfessor;
        document.getElementById('novoProfessor').value = nomeProfessor;
		document.getElementById('iddisciplina').value = iddisciplina;
		document.getElementById('idturmaprof').value = idturma;
    });
});
</script>

<script>
$(document).ready(function() {
    $('.collapse').on('shown.bs.collapse', function() {
        localStorage.setItem('collapseState-' + this.id, 'show');
    });

    $('.collapse').on('hidden.bs.collapse', function() {
        localStorage.setItem('collapseState-' + this.id, 'hide');
    });

    // Ao carregar a página, restaure o estado
    $('.collapse').each(function() {
        if (localStorage.getItem('collapseState-' + this.id) === 'show') {
            $(this).collapse('show');
        }
    });
});
</script>


<script>
	document.addEventListener("DOMContentLoaded", function () {
    var addCursoModal = document.getElementById("addcurso");

    addCursoModal.addEventListener("show.bs.modal", function (event) {
        var button = event.relatedTarget; // Botão que acionou o modal
        var idturma = button.getAttribute("data-idturma"); // Obtém o idprof do botão

        // Define o valor do campo no modal
        document.getElementById("idturma").value = idturma;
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
    const urlParams = new URLSearchParams(window.location.search);
    const idturma = urlParams.get('idturma');
    if (idturma && window.location.hash === "#profs") {
        const offcanvas = new bootstrap.Offcanvas(document.getElementById('profs'));
        offcanvas.show();

        // Aqui você pode também acionar o carregamento via AJAX novamente com idturma
        carregarProfessores(idturma);
    }
});

function carregarProfessores(idturma) {
    fetch('buscar_profs.php?idturma=' + idturma)
        .then(response => response.text())
        .then(data => {
            document.getElementById('lista-profs').innerHTML = data;
        });
}
</script>

<?php mysqli_close($conn);?>

</body>

</html>