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

    <title>Usuários internos</title>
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
                <i class="fas fa-step-backward fa-sm fa-fw mr-2 text-gray-400" title="Retorne"></i>
				<div class="sidebar-brand-text mx-3">Usuários internos</div>
            </a> 
			<li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTwo"
                    aria-expanded="true" aria-controls="collapseTwo">
                    <i class="fas fa-fw fa-cog"></i>
                    <span>Cadastros</span>
                </a>
                <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">            
                        
						<a class="collapse-item" href="#" <button type="button" class="btn btn-custom" 
						  data-bs-toggle="modal" data-bs-target="#cadprof">Novo </button></a>
						  <!--<a class="collapse-item" href="#" <button type="button" class="btn btn-custom" 
						  data-bs-toggle="modal" data-bs-target="#loginprof">Login </button></a>
						    <a class="collapse-item" href="#" onclick="alert('Atualizando o arquivo!');">Cursos </a>
						   <a class="collapse-item" href="#" onclick="alert('Atualizando o arquivo!');">Turmas</a>-->

                    </div>
                </div>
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
        if (!$conn) {
    die("Conexão falhou: " . mysqli_connect_error());
}

// Definir charset para a conexão MySQL
mysqli_set_charset($conn, "utf8");


$limit = 25; // Número de registros por página
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;


// Consulta para contagem de registros
$sqlCount = "SELECT COUNT(*) AS total FROM tabusuario $whereSQL";
$resultCount = mysqli_query($conn, $sqlCount);
$total = $resultCount ? mysqli_fetch_assoc($resultCount)['total'] : 0;

// Consulta para buscar registros
$sqlbusca = "SELECT * FROM tabusuario ORDER BY usuario LIMIT $limit OFFSET $offset";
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
                            <h6 class="m-0 font-weight-bold text-primary">Usuários internos cadastrados</h6>
								<div class="d-none d-lg-block">							
									<ul class="nav justify-content-end">  
									<li><nav class="navbar">
     <input type="text" id="searchInput" class="form-control mb-3" placeholder="Buscar usuario..." style="width: 300px;" autocomplete="off">
  </nav></li>
									<li class="nav-item">
										<button type="button" class="btn btn-ligth" data-bs-toggle="modal" data-bs-target="#cadusuariosinternos">
										<img src="icones/add.png" width="30" title="Cadastrar usuarios"></button>
									</li>									 
									</ul>
								</div> 
                       </div>
                        <div class="card-body">						
                            <div class="table-responsive">
                                <table class="table table-bordered table-sm .table-striped table-hover" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Usuário</th>
											<th>Senha</th>
                                            <th>Função</th>
                                            <th>Status</th>  
											
											
                                        </tr>
                                    </thead>
                                  
                                    <tbody>
                                
			<?php while ($row = mysqli_fetch_assoc($resultbusca)) {
					$idusuario = $row['idusuario'];
					$usuario = $row['usuario'];
					$senha = $row['senha'];
					$funcao = $row['funcao'];
					$status = $row['status'];
				?>
            <tr>
				 <td><?php echo $idusuario; ?></td>
                <td><?php echo $usuario; ?></td>
               <td><input type="password" id="senha" name="senha" class="border-0" value="<?php echo $senha;?>" >
        <button class="btn btn-outline-light border-0" type="button" onclick="togglePassword()">
            <i class="fas fa-eye"></i>  </button>
</div></td>
			   <td><?php echo $funcao; ?></td>
			   <td><?php echo $status; ?></td>
				
              <td>
							
				<button type="button"   class="btn btn-light border-0" data-bs-toggle="modal" data-bs-target="#editarusuariosinternos">>
					<img src="icones/editar.png" width="20" title="Editar cadastro">		
				</button>
			
	
				</td>
			<!--excluir cadastro -->
				<td>
				<form method="POST" action="excluir_usuariointerno.php">
				<input type="hidden" value="<?php echo $idusuario; ?>" name="idprof">			
				<button type="submit" class="btn btn-ligth" onclick="confirmDelete(event);" ><img src="icones/delete.png"
				width="20" title="Excluir"></button>
				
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
	
<!-- cadastro usuario-->
<div class="modal fade" id="cadusuariosinternos"  tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title fs-5" id="exampleModalLabel">Cadastro de usuário</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form class="row g-3" method="POST" action ="processa_cadusuariointerno.php">
          <div class="col-md-8">
            <label for="nomeprof" class="form-label">Usuário</label>
            <input type="text" class="form-control" id="usuario" name="usuario" placeholder="Usuário">
          </div>
		  	  		  
          <div class="col-md-4">
            <label for="senha" class="form-label">Senha</label>
            <input type="password" class="form-control" id="senha" name="senha" >
          </div>
           <div class="col-md-4">
            <label for="funcao" class="form-label">Funcao</label>
            <select id="funcao" name="funcao" class="form-control"  class="form-select">
              <option selected>Selecione...</option>
              <option>Adm</option>
              <option>Coordenador</option>
			   <option>Secretaria</option>
              
            </select>
          </div>
          
		  
		  
          <div class="col-md-4">
            <label for="status" class="form-label">Status</label>
            <select id="status" name="status" class="form-control"  class="form-select">
              <option selected>Selecione...</option>
              <option>Ativo</option>
              <option>Inativo</option>
              
            </select>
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


<!-- Editar usuario-->
<div class="modal fade" id="editarusuariosinternos"  tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title fs-5" id="exampleModalLabel">Editar Usuário</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form class="row g-3" method="POST" action ="processa_cadusuariointerno.php">
          <div class="col-md-8">
            <label for="nomeprof" class="form-label">Usuário</label>
            <input type="text" class="form-control" id="usuario" name="usuario" placeholder="Usuário">
          </div>
		  	  		  
          <div class="col-md-4">
            <label for="senha" class="form-label">Senha</label>
            <input type="password" class="form-control" id="senha" name="senha" >
          </div>
           <div class="col-md-4">
            <label for="funcao" class="form-label">Funcao</label>
            <select id="funcao" name="funcao" class="form-control"  class="form-select">
              <option selected>Selecione...</option>
              <option>Adm</option>
              <option>Coordenador</option>
			   <option>Secretaria</option>
              
            </select>
          </div>
          
		  
		  
          <div class="col-md-4">
            <label for="status" class="form-label">Status</label>
            <select id="status" name="status" class="form-control"  class="form-select">
              <option selected>Selecione...</option>
              <option>Ativo</option>
              <option>Inativo</option>
              
            </select>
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
    <div class="input-group">
        <input type="password" id="senha" name="senha" class="form-control" required>
        <button class="btn btn-outline-secondary" type="button" onclick="togglePassword()">
            <i class="fas fa-eye"></i>
        </button>
    </div>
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
            const descriptionElement = row.querySelector('prof-description');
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
function togglePassword() {
    var senhaInput = document.getElementById("senha");
    var icon = event.currentTarget.querySelector("i");
    if (senhaInput.type === "password") {
        senhaInput.type = "text";
        icon.classList.remove("fa-eye");
        icon.classList.add("fa-eye-slash");
    } else {
        senhaInput.type = "password";
        icon.classList.remove("fa-eye-slash");
        icon.classList.add("fa-eye");
    }
}
</script>

<?php mysqli_close($conn);?>

</body>

</html>