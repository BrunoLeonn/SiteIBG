<?php
session_start();
include '../include.php';

// Filtra e obtém os dados do formulário
$usuario = $_SESSION['usuario'];

// Verifica se os dados foram recebidos
if (!$usuario) {
    die('Usuário ou senha não informados.');
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Professores cadastrados</title>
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
        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.php">                
                <i class="fas fa-step-backward fa-sm fa-fw mr-2 text-gray-400" title="Retorne">
				</i><div class="sidebar-brand-text mx-3">Professores</div>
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
            

           <!-- Nav Item relatorios 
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
            </li>-->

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
	
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
				

    <?php
        if (!$conn) {
    die("Conexão falhou: " . mysqli_connect_error());
}

// Definir charset para a conexão MySQL
mysqli_set_charset($conn, "utf8");


$limit = 25; // Número de registros por página
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;


// Consulta para contagem de registros
$sqlCount = "SELECT COUNT(*) AS total FROM professores $whereSQL";
$resultCount = mysqli_query($conn, $sqlCount);
$total = $resultCount ? mysqli_fetch_assoc($resultCount)['total'] : 0;

// Consulta para buscar registros
$sqlbusca = "SELECT * FROM professores  ORDER BY nomeprof LIMIT $limit OFFSET $offset";
$resultbusca = mysqli_query($conn, $sqlbusca);?>                       

                    <!-- Topbar Navbar -->
                    <ul class="navbar-nav ml-auto">                        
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
                                   Retornar ao painel
                                </a>                                
                                
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="#">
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
                    <!-- DataTales Example -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3 d-flex justify-content-between align-items-center">
                            <h6 class="m-0 font-weight-bold text-primary">Professores cadastrados</h6>
								<div class="d-none d-lg-block">							
									<ul class="nav justify-content-end">  
									<li><nav class="navbar">
     <input type="text" id="searchInput" class="form-control mb-3" placeholder="Buscar prof..." style="width: 300px;" autocomplete="off">
  </nav></li>
									<li class="nav-item">
										<button type="button" class="btn btn-ligth" data-bs-toggle="modal" data-bs-target="#cadprof"><img src="icones/add.png" width="30" title="Cadastrar docente"></button>
									</li>									 
									</ul>
								</div> 
                       </div>
                        <div class="card-body">						
                            <div class="table-responsive">
                                <table class="table table-bordered table-sm .table-striped table-hover" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th class="bg-light" style="font-size: 12px; padding: 4px;">Name</th>
                                            <th class="bg-light" style="font-size: 12px; padding: 4px;">Cursos</th>
											<th class="bg-light" style="font-size: 12px; padding: 4px;">Turmas</th>
                                            <th class="bg-light" style="font-size: 12px; padding: 4px;">Email</th>
                                            <th class="bg-light" style="font-size: 12px; padding: 4px;">Fone</th>  
											
											
                                        </tr>
                                    </thead>
                                  
                                    <tbody>
                                
			<?php while ($row = mysqli_fetch_assoc($resultbusca)) {
					$idprof = $row['idprof'];
					$nomeprof = $row['nomeprof'];
					$emailprof = $row['emailprof'];
					$foneprof = $row['foneprof'];
					$turma = $row['turma'];
				?>
            <tr>
				
                <td class="prof-description text-small" style="color: navy; font-size: 10pt;mb-1"><?php echo ($row["nomeprof"]); ?> <a href="https://wa.me/+55<?php echo ($row['foneprof']); ?>" target="_blank"><img src="icones/whatsapp.png" width="15" title="Chamar no whats"></a></td>
               
				<td class="text-small" style="color: navy; font-size: 10pt;mb-1">
    <?php
    if (isset($row["idprof"])) {
    $idprof = (int) $row["idprof"];

    // Obter os IDs dos cursos associados salvos como string (ex: "1,2,3")
    $sqlIds = "SELECT idcurso FROM professores WHERE idprof = $idprof";
    $resIds = mysqli_query($conn, $sqlIds);
    $rowIds = mysqli_fetch_assoc($resIds);

    if (!empty($rowIds['idcurso'])) {
        $array_ids = array_map('intval', explode(',', $rowIds['idcurso']));
        $ids_string = implode(',', $array_ids); // Garantir formato correto

        // Pegar os nomes dos cursos a partir dos IDs
        $sql_cursos = "SELECT nomecurso FROM cursos WHERE idcurso IN ($ids_string)";
        $res_cursos = mysqli_query($conn, $sql_cursos);

        $cursos = [];
        while ($curso = mysqli_fetch_assoc($res_cursos)) {
            $cursos[] = htmlspecialchars($curso["nomecurso"]);
        }

        echo implode(", ", $cursos);
    } else {
        echo "Nenhum curso associado";
    }
}
?>
</td>			
                 <td class="text-small" style="color: navy; font-size: 10pt;mb-1"><?php echo ($row["turma"]); ?></td>
                <td class="text-small" style="color: navy; font-size: 10pt;mb-1"><?php echo ($row["emailprof"]); ?></td>
				<td class="text-small telefone" style="color: navy; font-size: 9pt;mb-1"><?php echo $row["foneprof"]; ?></td>

			
				 <td><button type="button" class="btn btn-ligth btn-sm border border-primary" data-bs-toggle="modal" data-bs-target="#addcurso" 
				 data-idprof="<?php echo $idprof;?>"> <img src="icones/cursos.png" width="15" title="Associar ao curso">  </button></td> 
		 			
				<td>								
				<button type="button" class="btn btn-ligth btn-sm border border-primary" data-bs-toggle="modal" data-bs-target="#addturma" 
				 data-idprofturma="<?php echo $idprof;?>"> <img src="icones/class.png" width="15" title="Associar a turmas">  </button></td> 
				 
				 <td><button type="button" class="btn btn-ligth btn-sm border border-primary" data-bs-toggle="modal" data-bs-target="#loginprof" 
				 data-idproflog="<?php echo $idprof;?>"> <img src="icones/logincad.png" width="15" title="Cadastrar login">  </button></td> 
		 
				<td>
			<Form method="POST" action="profed.php">				
				<button type="submit"   class="btn btn-ligth btn-sm border border-primary">
					<img src="icones/editar.png" width="15" title="Editar cadastro">		
				</button>
				<input type="hidden" name="idprof" value="<?php echo $idprof;?>" >
			</form>
				</td>
<!--excluir cadastro do prof-->
				<td>
				<form method="POST" action="excluir_professor.php">
				<input type="hidden" value="<?php echo $idprof; ?>" name="idprof">			
				<button type="submit" class="btn btn-ligth btn-sm border border-primary" onclick="confirmDelete(event);" ><img src="icones/delete.png"
				width="15" title="Excluir"></button>
				</button>
				</form>
				</td>		   
			            
				</tr>		
				
			<?php } ?>										
                                    </tbody>
                                </table>							
                            </div>
                        </div>
                    </div>	
				</div><!--final-->
            </div>      

            <!-- Footer -->
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy;  2025</span>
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
	
<!-- cadastro professor-->
<div class="modal fade" id="cadprof"  tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title fs-5" id="exampleModalLabel">Cadastro de Professores</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form class="row g-3" method="POST" action ="processa_cadprof.php">
          <div class="col-md-8">
            <label for="nomeprof" class="form-label">Nome</label>
            <input type="text" class="form-control" id="nomeprof" name="nomeprof" placeholder="Nome completo">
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
            <label for="naturalidade" class="form-label">Est.Cívil</label>
            <input type="text" class="form-control" id="estcivil" name="estcivil" >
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
			  <option>RR</option>
            </select>
          </div>
          <div class="col-md-3">
            <label for="cep" class="form-label">CEP</label>
            <input type="text" class="form-control" id="cep" name="cep" placeholder="00000-000">
          </div>
		   <div class="col-md-5" >
            <label for="email" class="form-label">Email</label>
            <input type="text" class="form-control" id="email" name="emailprof" >
          </div>
		   <div class="col-md-4" >
            <label for="fone" class="form-label">Fone</label>
            <input type="text" class="form-control" id="fone" name="foneprof" placeholder="Fone ou Whatsapp">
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


<!--final do cadastro de professores-->

<!-- Modal -->

<div class="modal fade" id="addcurso" tabindex="-1" aria-labelledby="meuModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="meuModalLabel">Associar cursos</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="formCurso" action="processa_prof_cursos.php" method="post">
          <input type="hidden" id="idprof" name="idprof" value="">
          <input type="hidden" id="nomecursos" name="nomecurso"> <!-- campo oculto com os nomes -->

          <div class="row g-2" id="cursoContainer">
            <?php
            include '../include.php';
            $sqlCurso = "SELECT * FROM cursos ORDER BY nomecurso";
            $resCurso = mysqli_query($conn, $sqlCurso);
            while ($curso = mysqli_fetch_assoc($resCurso)) {
              $idcurso = $curso['idcurso'];
              $nomecurso = utf8_encode($curso['nomecurso']);
              ?>
              <div class="col-6 col-md-4 col-lg-3">
                <label class="w-100">
                  <input type="checkbox" name="curso[]" value="<?= $idcurso ?>" class="btn-check curso-checkbox"
                         data-nomecurso="<?= $nomecurso ?>" autocomplete="off">
                  <div class="btn btn-outline-primary btn-sm w-100 py-2">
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

<script>
document.addEventListener("DOMContentLoaded", function () {
  const cursoContainer = document.getElementById("cursoContainer");
  const inputNomeCursos = document.getElementById("nomecursos");

  cursoContainer.addEventListener("change", function () {
    const selecionados = document.querySelectorAll(".curso-checkbox:checked");
    const nomes = Array.from(selecionados).map(cb => cb.getAttribute("data-nomecurso"));
    inputNomeCursos.value = nomes.join(", ");
  });

  // Preencher id do professor ao abrir o modal
  const modalCurso = document.getElementById("addcurso");
  modalCurso.addEventListener("show.bs.modal", function (event) {
    const button = event.relatedTarget;
    const idprof = button.getAttribute("data-idprof");
    document.getElementById("idprof").value = idprof;
  });
});
</script>



<script>
    function atualizarNomeCurso(selectElement) {
        let selectedOption = selectElement.options[selectElement.selectedIndex];
        let nomeCurso = selectedOption.getAttribute("data-nomecurso");
        let hiddenInput = selectElement.parentElement.querySelector('input[type="hidden"]');
        hiddenInput.value = nomeCurso || '';
    }

    document.getElementById('adicionarCurso').addEventListener('click', function() {
        let container = document.getElementById('cursoContainer');
        let newField = document.createElement('div');
        newField.classList.add('curso-item', 'mt-2');
        newField.innerHTML = `
            <label for="curso" class="form-label">Curso escolhido</label>
            <select name="curso[]" class="form-control" onchange="atualizarNomeCurso(this)">
                <option selected>Selecione...</option>
                <?php 
                $res = mysqli_query($conn, "SELECT * FROM cursos ORDER BY nomecurso");
                while ($row = mysqli_fetch_assoc($res)) {
                    echo utf8_encode( '<option value="' . $row['idcurso'] . '" data-nomecurso="' . $row['nomecurso'] . '">' . $row['nomecurso'] . '</option>');
                }
                ?>
            </select>
            <input type="hidden" name="nomecurso[]" value="">
        `;
        container.appendChild(newField);
    });
</script>

<style>
        .modal-header {
            background-color: #836FFF; /* Azul-marinho */
            color: #fff;
        }
        .modal-body {
            background-color: #f5f5f5; /* Cinza-claro */
        }
        
        .form-label {
            color: #191970; 
        }
        .form-control {
            border-radius: 8px;
        }
    </style>

<!--Inicio cadastro de turmas -->
<!-- Modal -->
<div class="modal fade" id="addturma" tabindex="-1" aria-labelledby="meuModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg"> <!-- Aumenta a largura do modal -->
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="meuModalLabel">Associar turmas</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="formCurso" action="processa_prof_turmasedicao.php" method="post">
                    <input type="hidden" id="idprofturma" name="idprof" value="">
                    <input type="hidden" id="nometurmas" name="nometurma"> <!-- Input oculto para os nomes -->

                    <div class="row g-2" id="turmaContainer"> 
                        <?php
                        include '../include.php';
                        $sqlturma = "SELECT * FROM turmas ORDER BY nometurma";
                        $resturma = mysqli_query($conn, $sqlturma);
                        while ($rowturma = mysqli_fetch_assoc($resturma)) {
                            $idturma = $rowturma['idturma'];
                            $nometurma = utf8_encode($rowturma['nometurma']);
                        ?>
                        <div class="col-6 col-md-3"> <!-- Ajusta para 4 itens por linha -->
                            <label class="w-100">
                                <input type="checkbox" name="turma[]" value="<?= $idturma ?>" class="btn-check turma-checkbox" data-nometurma="<?= $nometurma ?>" autocomplete="off">
                                <div class="btn btn-primary btn-sm w-100 py-2">
                                    <?= $nometurma ?>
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


<script>
    document.addEventListener("DOMContentLoaded", function () {
        let turmaContainer = document.getElementById("turmaContainer");
        let inputNomes = document.getElementById("nometurmas");

        turmaContainer.addEventListener("change", function () {
            let checkboxes = document.querySelectorAll(".turma-checkbox:checked"); // Pegando os checkboxes selecionados
            let nomesSelecionados = Array.from(checkboxes).map(cb => cb.getAttribute("data-nometurma"));
            inputNomes.value = nomesSelecionados.join(", "); // Atualiza o input oculto com os nomes das turmas
        });
    });
</script>

<!-- Modal -->
<style>
    /* Ajustar a largura do modal */
	#loginprof
    .modal-dialog {
        max-width: 400px; /* Define a largura máxima do modal */
        margin: auto; /* Centraliza o modal */
    }


</style>

<div class="modal fade" id="loginprof" tabindex="-1" aria-labelledby="cadastroProfessorLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="cadastroProfessorLabel">Login do Professor</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>
            <div class="modal-body">
                <form method="post" action="processa_loginprof.php" autocomplete="off">
                    <!-- Campo oculto para armazenar o ID do professor -->
                    <input type="hidden" id="idproflog" name="idprof">
                    
                    <div class="mb-3">
                        <label for="usuario" class="form-label">Usuário:</label>
                        <input type="text" id="usuario" name="usuario" class="form-control" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="senha" class="form-label">Senha:</label>
                        <input type="password" id="senha" name="senha" class="form-control" required>
                    </div>

                    <!-- Rodapé do modal para centralizar o botão -->
                    <div class="modal-footer">
				
					<ul class="nav justify-content-end">
					<li class="nav-item">
                        <button type="submit" class="btn btn-primary btn-sm">Cadastrar</button>
						</li>
						</ul>
                    </div>
					</div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    var modal = document.getElementById("loginprof");
    modal.addEventListener("show.bs.modal", function (event) {
        // Botão que acionou o modal
        var button = event.relatedTarget;
        
        // Pegar o valor do atributo data-idprof
        var idproflog = button.getAttribute("data-idproflog");
        
        // Definir o valor do input dentro do modal
        document.getElementById("idproflog").value = idproflog;
    });
});
</script>


<!--final do cadastro de turmas --->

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

    <!-- Page level custom scripts 
    <script src="js/demo/datatables-demo.js"></script> -->
	<script>
document.addEventListener('DOMContentLoaded', function () {
    document.getElementById('searchInput').addEventListener('input', function () {
        const searchValue = this.value.toLowerCase();
        const tableRows = document.querySelectorAll('#dataTable tbody tr');

        tableRows.forEach(row => {
            const descriptionElement = row.querySelector('.prof-description');
            if (descriptionElement) {
                const description = descriptionElement.textContent.toLowerCase();
                row.style.display = description.includes(searchValue) ? '' : 'none';
            }
        });
    });
});
</script>
<script>

    function confirmDelete(event) {
        // Exibe a pergunta de confirmação
        const confirmDelete = confirm("Você tem certeza que deseja excluir este cadastro?");
        
        // Se o usuário cancelar, impede a navegação
        if (!confirmDelete) {
            event.preventDefault(); // Cancela a ação padrão do link
            return false;
        }

        // Caso contrário, permite a navegação
        return true;
    }
</script>
<script>
  // Capturar o evento de tecla pressionada
  document.addEventListener("keydown", function(event) {
    if (event.key === "Enter") {
      event.preventDefault(); // Impede a ação padrão (envio do formulário)
    }
  });
</script>

<script>
document.addEventListener("DOMContentLoaded", function () {
    var addCursoModal = document.getElementById("addcurso");

    addCursoModal.addEventListener("show.bs.modal", function (event) {
        var button = event.relatedTarget; // Botão que acionou o modal
        var idprof = button.getAttribute("data-idprof"); // Obtém o idprof do botão

        // Define o valor do campo no modal
        document.getElementById("idprof").value = idprof;
    });
});
</script>

<script>
document.addEventListener("DOMContentLoaded", function () {
    var addTurmaModal = document.getElementById("addturma");

    addTurmaModal.addEventListener("show.bs.modal", function (event) {
        var button = event.relatedTarget; // Botão que acionou o modal
        var idprofturma = button.getAttribute("data-idprofturma"); // Obtém o idprof do botão

        // Define o valor do campo no modal
        document.getElementById("idprofturma").value = idprofturma;
    });
});
</script>


<!--<script>
document.addEventListener("DOMContentLoaded", function() {
    var modal = document.getElementById("addturma"); // Modal
    var inputIdProf = document.getElementById("idprofmodal"); // Campo oculto

    modal.addEventListener("show.bs.modal", function(event) {
        var button = event.relatedTarget; // Botão que acionou o modal
        var idprofturma = button.getAttribute("data-idprofturma"); // Pega o ID do professor
        inputIdProf.value = idprofturma; // Atribui ao input no modal
    });
});
</script>-->


<script>
    function confirmDelete(event) {
        // Exibe a pergunta de confirmação
        const confirmDelete = confirm("Você tem certeza que deseja excluir este cadastro?");
        
        // Se o usuário cancelar, impede a navegação
        if (!confirmDelete) {
            event.preventDefault(); // Cancela a ação padrão do link
            return false;
        }

        // Caso contrário, permite a navegação
        return true;
    }
</script>

<script>
function formatarTelefone(numero) {
    numero = numero.replace(/\D/g, ""); // Remove caracteres não numéricos
    
    if (numero.length === 11) { // Formato (XX) XXXXX-XXXX
        return numero.replace(/(\d{2})(\d{5})(\d{4})/, "($1) $2-$3");
    } else if (numero.length === 10) { // Formato (XX) XXXX-XXXX
        return numero.replace(/(\d{2})(\d{4})(\d{4})/, "($1) $2-$3");
    }
    return numero; // Retorna o número original se não for válido
}

// Aplica a máscara nos elementos da tabela com classe "telefone"
document.addEventListener("DOMContentLoaded", function() {
    document.querySelectorAll(".telefone").forEach(function(elemento) {
        elemento.textContent = formatarTelefone(elemento.textContent);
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

<?php mysqli_close($conn);?>

</body>

</html>