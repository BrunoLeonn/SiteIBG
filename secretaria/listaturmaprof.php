<?php
session_start();
// Filtra e obtém os dados do formulário
$usuario = $_SESSION['usuario'];
$idturma = filter_input(INPUT_POST, 'idturma', FILTER_SANITIZE_STRING) ?? $_SESSION['idturma'] ?? null;
$idprof = $_POST['idprof'];

// Verifica se os dados foram recebidos
if (!$usuario) {
    die('Usuário ou senha não informados.');
}
include '../include.php';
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
    <title>Minhas Turmas </title>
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
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="cronograma.php">                
                <i class="fas fa-step-backward fa-sm fa-fw mr-2 text-gray-400" title="Retorne"></i>
				<div class="sidebar-brand-text mx-3">Rotinas</div>
            </a>                          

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
                        <div class="card-header py-2">
                            <h6 class="m-0 font-weight-bold text-primary">Alunos por Turmas</h6>
								<div class="d-none d-lg-block">	  								
									<ul class="nav justify-content-end"> 								
									<li class="nav-item">
										<nav class="navbar">
											<input type="text" id="searchInput" class="form-control mb-3" placeholder="Buscar aluno..." 
												style="width: 300px;" autocomplete="off">
										</nav>
									</li>
									</ul>															
									
								</div> 
                       </div>
                        <div class="card-body">						
                            <div class="table-responsive">
                                <table class="table table-bordered table-sm .table-striped" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>Aluno</th>
                                                                           
                                        </tr>
                                    </thead>                                  
                                    <tbody>
									
								<?php mysqli_set_charset($conn, "utf8");

								$sqlbusca = "SELECT * FROM tabaluno where idturma = '$idturma' ";
								$resultbusca = mysqli_query($conn, $sqlbusca);    
                                
								while ($row = mysqli_fetch_assoc($resultbusca)) {
									$idaluno = $row['idaluno'];
									$nomealuno = $row['nomealuno'];
									$idcurso = $row['idcurso'];
									$curso = $row['curso'];
									$turno = $row['turno'];
									$turma = $row['turma'];	
									$idturma = $row['idturma'];	?>
            <tr>			
                <td class="aluno-description"><?php echo ($row["nomealuno"]); ?> </td>  		      			
<td>
				
				<Form method="POST" action="boletimplano.php">
    <button 
        type="submit" class="btn btn-ligth" ><img src="icones/boletim.png" width="20" title="Avaliação">
		
    </button>
	<input type="hidden" name="idaluno" value="<?php echo $idaluno ; ?>" >
	<input type="hidden" name="nomealuno" value="<?php echo $nomealuno ; ?>" >
	<input type="hidden" value="<?php echo $curso; ?>" name="curso">
	<input type="hidden" value="<?php echo $turno; ?>" name="turno">	
	<input type="hidden" value="<?php echo $turma; ?>" name="turma">
	<input type="hidden" value="<?php echo $idcurso; ?>" name="idcurso">
	<input type="hidden" value="<?php echo $idprof; ?>" name="idprof">
	<input type="hidden" value="<?php echo $idturma; ?>" name="idturma">
	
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
	<script>

document.addEventListener('DOMContentLoaded', function () {
    document.getElementById('searchInput').addEventListener('input', function () {
        const searchValue = this.value.toLowerCase();
        const tableRows = document.querySelectorAll('#dataTable tbody tr');

        tableRows.forEach(row => {
            const descriptionElement = row.querySelector('.aluno-description');
            if (descriptionElement) {
                const description = descriptionElement.textContent.toLowerCase();
                row.style.display = description.includes(searchValue) ? '' : 'none';
            }
        });
    });
});
</script>
 

<?php mysqli_close($conn);?>

</body>

</html>