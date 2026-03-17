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

    <title>Financeiro</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>



    <!-- Custom fonts for this template -->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>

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
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.html">
                
                <div class="sidebar-brand-text mx-3">Financeiro</div>
            </a>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Nav Item - Dashboard -->
            <li class="nav-item">
                <a class="nav-link" href="index.php">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Painel Secretaria</span></a>
            </li>           

            <!-- Divider -->
            <hr class="sidebar-divider d-none d-md-block">

            <!-- Sidebar Toggler (Sidebar) -->
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>
			

        </ul>
	
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
				
<div class="d-none d-lg-block">
	<div class="container">
		<nav class="navbar">
			<form method="GET" action="<?php echo $_SERVER["PHP_SELF"]; ?>" class="row g-2 d-flex align-items-center">	
				<div class="col-auto">
					<input type="text" size="20" class="form-control" id="busca" name="busca" placeholder="Nome ou cpf">
				</div>
			<div class="col-auto">
				<select  class="form-control" id="turma" name="turma">
			<option value="">Selecione a Turma</option>
          <!-- Substitua pelos valores reais das turmas -->
					<option value="A">A</option>
					<option value="B">B</option>
				</select>
			</div>
	  
      <div class="col-auto" >
        <select class="form-control" id="curso" name="curso">
          <option value="">Selecione o Curso</option>
          <!-- Substitua pelos valores reais dos cursos -->
          <option value="Matemática">Matemática</option>
          <option value="História">História</option>
        </select>
      </div>
      <div class="col-auto">
        <button type="submit" value="buscar" class="btn btn-primary">Buscar</button>
      </div>
    </form>
  </nav>
</div>
</div>
    <?php
        if (!$conn) {
    die("Conexão falhou: " . mysqli_connect_error());
}

// Definir charset para a conexão MySQL
mysqli_set_charset($conn, "utf8");

// Captura os valores enviados no formulário
$busca = isset($_GET['busca']) ? mysqli_real_escape_string($conn, $_GET['busca']) : '';
$turma = isset($_GET['turma']) ? mysqli_real_escape_string($conn, $_GET['turma']) : '';
$curso = isset($_GET['curso']) ? mysqli_real_escape_string($conn, $_GET['curso']) : '';

$limit = 10; // Número de registros por página
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Construção da cláusula WHERE dinamicamente
$whereClauses = [];
if ($busca !== '') {
    $whereClauses[] = "nomealuno LIKE '$busca%' COLLATE utf8_general_ci";
}
if ($turma !== '') {
    $whereClauses[] = "turma = '$turma'";
}
if ($curso !== '') {
    $whereClauses[] = "curso = '$curso'";
}
$whereSQL = $whereClauses ? 'WHERE ' . implode(' AND ', $whereClauses) : '';

// Consulta para contagem de registros
$sqlCount = "SELECT COUNT(*) AS total FROM tabaluno $whereSQL";
$resultCount = mysqli_query($conn, $sqlCount);
$total = $resultCount ? mysqli_fetch_assoc($resultCount)['total'] : 0;

// Consulta para buscar registros
$sqlbusca = "SELECT * FROM tabfinanceiro  $whereSQL ORDER BY nomealuno LIMIT $limit OFFSET $offset";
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
                                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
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
                            <h6 class="m-0 font-weight-bold text-primary">Cadastro do financeiro</h6>
								<div class="d-none d-lg-block">							
									<ul class="nav justify-content-end">  
									<li class="nav-item">
										<button type="button" class="btn btn-ligth" data-bs-toggle="modal" data-bs-target="#cadaluno"><img src="icones/add.png" width="30" title="Cadastrar aluno"></button>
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
                                            <th>Curso</th>
                                            <th>Email</th>
                                            <th>Turma</th>                                       
                                        </tr>
                                    </thead>
                                  
                                    <tbody>
                                
			<?php while ($row = mysqli_fetch_assoc($resultbusca)) {
					$idaluno = $row['idaluno'];
					$nomealuno = $row['nomealuno'];
					$idcurso = $row['idcurso'];
					$curso = $row['curso'];
					$turno = $row['turno'];
				?>
            <tr>
				
                <td><?php echo ($row["nomealuno"]); ?> <a href="https://wa.me/+55<?php echo ($row['fone']); ?>" target="_blank"><img src="icones/whatsapp.png" width="15" title="Chamar no whatsapp"></a></td>
               
				<td>
					<?php echo htmlspecialchars($row["curso"]); ?>
				</td>
				
             
                <td><?php echo ($row["email"]); ?></td>
				<td><?php echo ($row["turma"]); ?></td> 
				<td>
    <button 
        type="button" 
        class="btn btn-light" 
        data-bs-toggle="modal" 
        data-bs-target="#edicaoaluno" 
        data-id="<?php echo $idaluno; ?>" 
        data-nome="<?php echo $nomealuno; ?>">
        <img src="icones/editar.png" width="20" title="Editar cadastro">
    </button>
</td>

				<td><button type="button" class="btn btn-ligth"><img src="icones/finan.png" width="20" title="Financeiro"></button></td>
				
				<td><form method="post" action="boletim.php">
				<input type="hidden" value="<?php echo $idaluno; ?>" name="idaluno">
				<input type="hidden" value="<?php echo $nomealuno; ?>" name="nomealuno">
				<input type="hidden" value="<?php echo $idcurso; ?>" name="idcurso">
				<button type="submit" class="btn btn-ligth">
				<img src="icones/boletim.png" width="20" title="avaliação">
				</button>
				</form>
				</td>				
				</form>				
				<td>
				<form method="post" action="excluir_aluno.php">
				<input type="hidden" value="<?php echo $idaluno; ?>" name="idaluno">
				<input type="hidden" value="<?php echo $nomealuno; ?>" name="nomealuno">
				<button type="submit" class="btn btn-ligth" onclick="confirmDelete(event);" ><img src="icones/delete.png" width="20" title="Excluir"></button>
				

				</button>
				</form>
				</td>
				
				<td>
					<form method="post" action="trancar.php">
					
				<input type="hidden" value="<?php echo $idaluno; ?>" name="idaluno">
				<input type="hidden" value="<?php echo $nomealuno; ?>" name="nomealuno">
				<input type="hidden" value="<?php echo $curso; ?>" name="curso">
				<input type="hidden" value="<?php echo $turno; ?>" name="turno">
				<button type="submit" class="btn btn-ligth"><img src="icones/Lock.png" width="20" title="Trancar"></button>
				</button>
				</form>
				</td>
				
				
				<td>
					<form method="post" action="atestadomatricula.php">
					
				<input type="hidden" value="<?php echo $idaluno; ?>" name="idaluno">
				<input type="hidden" value="<?php echo $nomealuno; ?>" name="nomealuno">
				<input type="hidden" value="<?php echo $curso; ?>" name="curso">
				<input type="hidden" value="<?php echo $turno; ?>" name="turno">
				<button type="submit" class="btn btn-ligth"><img src="icones/declaracao.png" width="20" title="Atestado"></button>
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
                        <span>Copyright &copy;  2024</span>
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
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
        <button type="submit" class="btn btn-primary">Salvar Alterações</button>
      </div>
	      </form>
    </div>
  </div>
</div>


<!--final do cadastro de alunos-->

<!--Iniicio edição do cadastro de alunos-->
<!-- cadastro alunos-->

<div class="modal fade" id="edicaoaluno" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h3 class="modal-title fs-5" id="exampleModalLabel">Edição de Alunos</h3>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
	  <form class="row g-3" method="post" action="salvar_edicao.php">
                    <input type="hidden" id="modalIdAluno" name="idaluno">
       <?php 
			$sqlaluno = "Select * from tabalunos where idaluno = '$idaluno' ";
			$realuno = mysqli_query($conn,$sqlaluno);
			while ($rowaluno = mysqli_fetch_assoc($resaluno)){
			$nomealuno = $rowaluno['nomealuno'];
		}?>
          <div class="col-md-8">
            <label for="nome" class="form-label">Nome</label>
            <input type="text" class="form-control" id="nome" value="<?php echo $nomealuno; ?>" placeholder="Nome completo">
          </div>
		 <div class="col-md-4">
		     
            <label for="materia" class="form-label">Curso escolhido</label>
            <select id="materia" class="form-control"  class="form-select" onchange="update()">
			<?php 
		
				$sqlcurso = "Select * from cursos ORDER BY nomecurso ";
				$rescurso = mysqli_query($conn,$sqlcurso);
				while ($rowcurso = mysqli_fetch_assoc($rescurso)){
					$curso = $rowcurso['nomecurso'];
			?>
              <option>Selecione...</option>
              <option value="<?php echo $idcurso;?>"><?php echo $curso;?></option>
				<?php } ?>
            </select>
          </div>
          <div class="col-md-4">
            <label for="cpf" class="form-label">CPF</label>
            <input type="text" class="form-control" id="cpf" placeholder="000.000.000-00">
          </div>
          <div class="col-md-4">
            <label for="rg" class="form-label">RG</label>
            <input type="text" class="form-control" id="rg" placeholder="00.000.000-0">
          </div>
          <div class="col-md-4">
            <label for="nascimento" class="form-label">Nascimento</label>
            <input type="date" class="form-control" id="nascimento">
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
            <input type="text" class="form-control" id="endereco" placeholder="Rua, nº, complemento">
          </div>
          <div class="col-md-4">
            <label for="bairro" class="form-label">Bairro</label>
            <input type="text" class="form-control" id="bairro" placeholder="Bairro">
          </div>
          <div class="col-md-6" >
            <label for="cidade" class="form-label">Cidade</label>
            <input type="text" class="form-control" id="cidade" placeholder="Cidade">
          </div>
          <div class="col-md-4">
            <label for="estado" class="form-label">Estado</label>
            <select id="estado" class="form-control"  class="form-select">
              <option selected>Selecione...</option>
              <option>PA</option>
              <option>MA</option>
              <option>AC</option>
              <option>AM</option>
            </select>
          </div>
          <div class="col-md-3">
            <label for="cep" class="form-label">CEP</label>
            <input type="text" class="form-control" id="cep" placeholder="00000-000">
          </div>
		   <div class="col-md-5" >
            <label for="email" class="form-label">Email</label>
            <input type="text" class="form-control" id="email" name="email" >
          </div>
		   <div class="col-md-4" >
            <label for="fone" class="form-label">Fone</label>
            <input type="text" class="form-control" id="fone" placeholder="Fone ou Whatsapp">
          </div>
		
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
        <button type="button" class="btn btn-primary">Salvar Alterações</button>
      </div>
    </div>
  </div>
</div><!--Final do cadastro de alunos--->
						



    <style>
        .modal-header {
            background-color: #003366; /* Azul-marinho */
            color: #fff;
        }
        .modal-body {
            background-color: #f5f5f5; /* Cinza-claro */
        }
        .modal-footer {
            background-color: #003366; /* Azul-marinho */
            color: #fff;
        }
        .form-label {
            color: #003366; /* Azul-marinho */
        }
        .form-control {
            border-radius: 8px;
        }
    </style>

    

    <!-- Modal -->
     <div class="modal fade" id="boletim" tabindex="-1" aria-labelledby="boletimModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="boletimModalLabel">Editar Notas</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="editForm">
            <input type="hidden" id="rowIndex" />
            <div class="mb-3">
              <label for="modalDisciplina" class="form-label">Disciplina</label>
              <input type="text" class="form-control" id="modalDisciplina" readonly>
            </div>
            <div class="mb-3">
              <label for="modalCurso" class="form-label">Curso</label>
              <input type="text" class="form-control" id="modalCurso" readonly>
            </div>
            <div class="row">
              <div class="col-md-6 mb-3">
                <label for="modalNota" class="form-label">Nota</label>
                <input type="number" class="form-control" id="modalNota" step="0.01" min="0" max="10">
              </div>
              <div class="col-md-6 mb-3">
                <label for="modalNotaRec" class="form-label">Nota Rec.</label>
                <input type="number" class="form-control" id="modalNotaRec" step="0.01" min="0" max="10">
              </div>
            </div>
            <div class="mb-3">
              <label for="modalFaltas" class="form-label">Faltas</label>
              <input type="number" class="form-control" id="modalFaltas" min="0">
            </div>
            <div class="mb-3">
              <label for="modalStatus" class="form-label">Status</label>
              <select class="form-select" id="modalStatus">
                <option>Aprovado</option>
                <option>Reprovado</option>
                <option>Recuperação</option>
              </select>
            </div>
          </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
          <button type="button" class="btn btn-primary" id="saveChanges">Salvar Alterações</button>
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

    <!-- Page level custom scripts 
    <script src="js/demo/datatables-demo.js"></script> -->
	<script>
	document.addEventListener('DOMContentLoaded', function () {
    var edicaoAlunoModal = document.getElementById('edicaoaluno');
    edicaoAlunoModal.addEventListener('show.bs.modal', function (event) {
        var button = event.relatedTarget; // Botão que abriu o modal
        var idAluno = button.getAttribute('data-id');
        var nomeAluno = button.getAttribute('data-nome');

        // Inserindo os valores nos inputs do modal
        document.getElementById('modalIdAluno').value = idAluno;
        document.getElementById('modalNomeAluno').value = nomeAluno;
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