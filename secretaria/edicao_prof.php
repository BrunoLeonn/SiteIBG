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
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.php" title="Retornar">
                
                <img src="icones/return.png" width="20">
				<div class="sidebar-brand-text mx-3">Professores</div>
            </a>   
			<li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTwo"
                    aria-expanded="true" aria-controls="collapseTwo">
                    <i class="fas fa-fw fa-cog"></i>
                    <span>Edição de Cadastros</span>
                </a>
                
            </li>			

            <!-- Divider -->
            <hr class="sidebar-divider d-none d-md-block">

            <!-- Sidebar Toggler (Sidebar) -->
            <div class="text-center d-none d-md-inline">
               <button class="rounded-circle border-0" id="sidebarToggle" title="Retorna ao painel"></button>
            </div>		

        </ul>
	
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
				

<?php   

// Consulta para buscar registros
$sqlbusca = "SELECT * FROM professores Where idprof = '$idprof' ";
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
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Professores cadastrados</h6>
								<div class="d-none d-lg-block">							
									<ul class="nav justify-content-end">  
									<li class="nav-item">
										<button type="button" class="btn btn-ligth" data-bs-toggle="modal" data-bs-target="#cadprof"><img src="icones/add.png" width="30" title="Cadastrar aluno"></button>
									</li>									 
									</ul>
								</div> 
                       </div>
                        <div class="card-body">						
                            <div class="table-responsive">
                                <table class="table table-bordered table-sm .table-striped" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Cursos</th>
											<th>Turmas</th>
                                            <th>Email</th>
                                            <th>Fone</th>  
											 <th></th> 
											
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
				
                <td><?php echo ($row["nomeprof"]); ?> <a href="https://wa.me/+55<?php echo ($row['foneprof']); ?>" target="_blank"><img src="icones/whatsapp.png" width="15" title="Chamar no whatsapp"></a></td>
               
				<td>
    <?php
    // Verifica se o ID do professor está definido
    if (isset($row["idprof"])) {
        $idprof = (int) $row["idprof"];

        // Query para buscar os cursos associados ao professor
        $sql_cursos = "SELECT c.nomecurso FROM cursos c 
                       INNER JOIN prof_cursos pc ON c.idcurso = pc.idcurso 
                       WHERE pc.idprof = $idprof";
        $res_cursos = mysqli_query($conn, $sql_cursos);

        // Exibir os cursos associados separados por vírgula
        $cursos = [];
        while ($curso = mysqli_fetch_assoc($res_cursos)) {
            $cursos[] = htmlspecialchars($curso["nomecurso"]);
        }

        echo implode(", ", $cursos);
    } else {
        echo "Nenhum curso associado";
    }
    ?>
</td>			
                 <td><?php echo ($row["turma"]); ?></td>
                <td><?php echo ($row["emailprof"]); ?></td>
				<td><?php echo ($row["foneprof"]); ?></td> 
				<td></td>
				 <td><button type="button" class="btn btn-ligth" data-bs-toggle="modal" data-bs-target="#addcurso" 
				 data-idprof="<?php echo $idprof;?>"> <img src="icones/cursos.png" width="20" title="Associar ao curso">  </button></td> 
		 
			
				<td><button type="button" class="btn btn-ligth" data-bs-toggle="modal" data-bs-target="#addturma" 
				 data-idprof="<?php echo $idprof;?>"> <img src="icones/class.png" width="20" title="Associar a turmas">  </button></td> 
				 
				 <td><button type="button" class="btn btn-ligth" data-bs-toggle="modal" data-bs-target="#loginprof" 
				 data-idproflog="<?php echo $idprof;?>"> <img src="icones/logincad.png" width="20" title="Cadastrar login">  </button></td> 
		 
				<td>	
    <button 
        type="button" 
        class="btn btn-light" 
        data-bs-toggle="modal" 
        data-bs-target="#edicaoprof" 
        data-id="<?php echo $idprof; ?>" 
        data-nome="<?php echo $nomeprof; ?>">
        <img src="icones/editar.png" width="20" title="Editar cadastro">
    </button>
</td>
<!--excluir cadastro do prof-->
				<td>
				<form method="post" action="excluir_professor.php">
				<input type="hidden" value="<?php echo $idprof; ?>" name="idprof">
			
				<button type="submit" class="btn btn-ligth" onclick="confirmDelete(event);" ><img src="icones/delete.png" width="20" title="Excluir"></button>
				

				</button>
				</form>
				</td>

				
				<!--Inicio financeiro-->
				<td><form method="post" ">
				<input type="hidden" value="<?php echo $idprof; ?>" name="idprof">
				<input type="hidden" value="<?php echo $nomeprof; ?>" name="nomeprof">
				<input type="hidden" value="<?php echo $idcurso; ?>" name="idcurso">
				
				</form>
				</td>	
				<!--final financeiro-->			
					
			    <form method="post" action="">
				<input type="hidden" value="<?php echo $idprof; ?>" name="idprof">
				<input type="hidden" value="<?php echo $nomeprof; ?>" name="nomeprof">			
				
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
				</div>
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
	
<!-- cadastro alunos-->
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
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="meuModalLabel">Associar Professor ao Curso</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="formCurso" action="processa_prof_cursos.php" method="post">
                    <input type="hidden" id="idprof" name="idprof" value="">

                    <div id="cursoContainer">
                        <div class="curso-item">
                            <label for="curso" class="form-label">Curso escolhido</label>
                            <select name="curso[]" class="form-control" onchange="atualizarNomeCurso(this)">
                                <option selected>Selecione...</option>
                                <?php 
                                include '../include.php'; 
                                $sql = "SELECT * FROM cursos ORDER BY nomecurso";
                                $res = mysqli_query($conn, $sql);
                                while ($row = mysqli_fetch_assoc($res)) {
                                    echo '<option value="' . $row['idcurso'] . '" data-nomecurso="' . $row['nomecurso'] . '">' . $row['nomecurso'] . '</option>';
                                }
                                ?>
                            </select>
                            <input type="hidden" name="nomecurso[]" value="">
                        </div>
                    </div>

                    <button type="button" class="btn btn-primary mt-3" id="adicionarCurso">Adicionar Curso</button>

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
                    echo '<option value="' . $row['idcurso'] . '" data-nomecurso="' . $row['nomecurso'] . '">' . $row['nomecurso'] . '</option>';
                }
                ?>
            </select>
            <input type="hidden" name="nomecurso[]" value="">
        `;
        container.appendChild(newField);
    });
</script>

<!--Inicio cadastro de turmas -->

<div class="modal fade" id="addturma" tabindex="-1" aria-labelledby="meuModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="meuModalLabel">Associar turmas</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="formCurso" action="processa_prof_turmas.php" method="post">
                    <input type="hidden" id="idprof" name="idprof" value="<?php echo $idprof;?>">

                    <div id="cursoContainer">
                        <div class="turma-item">
                            <label for="turma" class="form-label">Turmas</label>
                            <select name="turma[]" class="form-control" onchange="atualizarNomeTurma(this)" multiple >
                                <option selected>Selecione...</option>
                                <?php 
                                include '../include.php'; 
                                $sql = "SELECT * FROM turmas ORDER BY nometurma";
                                $res = mysqli_query($conn, $sql);
                                while ($row = mysqli_fetch_assoc($res)) {
                                    echo utf8_encode ('<option value="' . $row['idturma'] . '" data-nometurma="' . $row['nometurma'] . '">' . $row['nometurma'] . '</option>' );
                                }
                                ?>
                            </select>
                            <input type="hidden" name="nometurma[]" value="">
                        </div>
                    </div>

                    <button type="button" class="btn btn-primary mt-3" id="adicionarTurma">Adicionar Turma</button>

                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success">Salvar</button>
                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Fechar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


<!--Modal de cadastro de login dos professores-->


<!-- Modal -->
<style>
    /* Ajustar a largura do modal */
	#loginprof
    .modal-dialog {
        max-width: 400px; /* Define a largura máxima do modal */
        margin: auto; /* Centraliza o modal */
    }

    /* Ajuste para alinhar o botão corretamente */
    .modal-footer {
        display: flex;
        justify-content: end; /* Centraliza o botão */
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



<script>
function atualizarNomeTurma(selectElement) {
    let hiddenInputsContainer = selectElement.closest('.turma-item').querySelectorAll('input[name="nometurma[]"]');

    // Limpa os inputs ocultos antes de adicionar os novos
    hiddenInputsContainer.forEach(input => input.remove());

    // Para cada opção selecionada, cria um novo input hidden com o nome da turma correspondente
    Array.from(selectElement.selectedOptions).forEach(option => {
        let nomeTurma = option.getAttribute("data-nometurma");
        let hiddenInput = document.createElement("input");
        hiddenInput.type = "hidden";
        hiddenInput.name = "nometurma[]";
        hiddenInput.value = nomeTurma || '';
        selectElement.closest('.turma-item').appendChild(hiddenInput);
    });
}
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




<?php mysqli_close($conn);?>

</body>

</html>