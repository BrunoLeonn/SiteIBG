<?php
session_start();
// Filtra e obtém os dados do formulário
$usuario = $_SESSION['usuario'];
$idturma = $_POST['turmasel'];
$idprof = $_POST['idprof'];
$idcurso = $_POST['idcurso'];
$nomealuno = $_POST['nomealuno'];

// Verifica se os dados foram recebidos
if (!$usuario) {
    header("Location: login.php");
    exit; // Garante que o script pare aqui
}

include '../include.php';
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">    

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
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="indexprof.php">                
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
    <li class="nav-item text-center me-3">
	<button type="button" class="btn btn-light" 
							data-bs-toggle="modal" 
							data-bs-target="#addatividade" 
							data-idprof="<?php echo $idprof; ?>"
							data-idturma="<?php echo $idturma;?>"
							data-idcurso="<?php echo $idcurso;?>">
								
        <div>
            <img src="icones/notas.png" width="20" title="Criar Atividades" class="mb-1">
        </div>
		 				
        <div class="small text-secondary">Atividades</div>
		</button>
    </li>
    <!--<li class="nav-item text-center me-3">
        <div>
            <img src="icones/mens.png" width="20" title="Mensagens para a turma" class="mb-1">
        </div>
        <div class="small text-secondary">Mensagens</div>
    </li>-->
    <li class="nav-item text-center">
	<button type="button" class="btn btn-light" >
        <div>
            <img src="icones/trabalhos.png" width="20" title="Trabalhos para a turma" class="mb-1">
        </div>
        <div class="small text-secondary">Trabalhos</div>
		</button>
    </li>
</ul>

									<ul class="nav justify-content-start"> 								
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
									
<?php
mysqli_set_charset($conn, "utf8");

$sqlbusca = "SELECT * FROM tabaluno where idturma = '$idturma' ";
$resultbusca = mysqli_query($conn, $sqlbusca);    
                                
			 while ($row = mysqli_fetch_assoc($resultbusca)) {
					$idaluno = $row['idaluno'];
					$nomealuno = $row['nomealuno'];
					$idcurso = $row['idcurso'];
					$curso = $row['curso'];
					$turno = $row['turno'];
					$turma = $row['turma'];	
					$idturma = $row['idturma'];	
					$nasc	= $row['nasc'];				
				?>
            <tr>			
                <td class="aluno-description"><?php echo ($row["nomealuno"]); ?> </td>       			
				<td>				
				<Form method="POST" action="boletim.php">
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
	<input type="hidden" value="<?php echo $nomealuno; ?>" name="nomealuno">
	
	</form>
	</td>
	
	<td>
	<button type="button" class="btn btn-ligth" data-bs-toggle="modal" data-bs-target="#addatividade">
	
	<?php $sqlativ = "Select * From atividades Where idprof = '$idprof' " ;
       $resativ = mysqli_query($conn,$sqlativ);
	  
	   while($rowativ = mysqli_fetch_assoc($resativ))
	   $idativ = $rowativ['idatividade'];
	   
	   ?>
	   <img src="icones/notas.png" width="20" title="Criar Atividades" class="mb-1"><?php echo $contativ;?>
	   
	   </button>
</td>				      
				</tr>		
				
			<?php } ?>					

<?php $sqlativ = "Select * FROM atividades Where idprod = '$idprof'  ";
      $resativ = mysqli_query($conn,$sqlativ);
	  $contaativ = mysqli_num_rows($resativ);?>
		<td><span class="badge bg-danger position-absolute top-0 start-100 translate-middle"><?php echo $contativ;?>	 
<img src="icones/notas.png" width="20" title="Criar Atividades" class="mb-1"></span>

</td>			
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
	
	<!--Modal atividades--->
<div class="modal fade" id="addatividade" tabindex="-1" aria-labelledby="meuModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
          
            <div class="modal-header py-2">
                <small class="fw-bold">Atividades </small>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <form action="uploadatividade.php" method="post" enctype="multipart/form-data" class="p-3 shadow-sm rounded bg-light" >
                    <input type="hidden" name="idprof" id="idprof_input">  
					<input type="hidden" name="idturma" id="idturma_input">  
					<input type="hidden" name="idcurso" id="idcurso_input"> 
					
					<div class="mb-2">
                        <label class="form-label">Disciplina</label>
                        <select name="disciplina" id="disc" class="form-control form-control-sm" required>
						<option value="">Selecione a disciplina</option> 
                            <?php
                            $sqldisc = "SELECT nomedisciplina FROM disciplinas WHERE idprof = '$idprof'";
                            $resdisc = mysqli_query($conn, $sqldisc);
                             while ($rowdisc = mysqli_fetch_assoc($resdisc)) {
                                $nomedisciplina = $rowdisc['nomedisciplina'];
                                echo "<option value=\"$nomedisciplina\">$nomedisciplina</option>";
                            }
                            ?>
                        </select>
                    </div>					

                    <div class="mb-2">
                        <label class="form-label">Título</label>
                        <input type="text" name="assunto" class="form-control form-control-sm" required>
                    </div>

                    <div class="mb-2">
                        <label class="form-label">Descrição</label>
                        <textarea name="objetivo" class="form-control form-control-sm" rows="2" required></textarea>
                    </div>

                    

                    <div class="mb-2">
                        <label class="form-label">Material de Apoio</label>
                        <input type="file" name="pathatividade[]" class="form-control form-control-sm" multiple>
                        <small class="text-muted">Aceita PDFs, imagens e vídeos.</small>
                    </div>

                    <div class="mb-2">
                        <label class="form-label">Link de Vídeo</label>
                        <input type="url" name="videolink" class="form-control form-control-sm">
                    </div>
					
					
                    <div class="row mb-2">
    <div class="col-md-6">
        <label class="form-label">Data prazo</label>
        <input type="date" name="dataativ" class="form-control form-control-sm" required>
    </div>

    <div class="col-md-6">
        <label class="form-label">Hora prazo</label>
        <input type="time" name="horario" class="form-control form-control-sm" required>
    </div>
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

<!--final modal atividades --------------------------------------------------------------------------------->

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

<script>
document.addEventListener("DOMContentLoaded", function () {
    var modal = document.getElementById("addatividade");

    document.querySelectorAll("[data-bs-toggle='modal']").forEach(function (button) {
        button.addEventListener("click", function () {
			
			 var idcurso = this.getAttribute("data-idcurso"); 
            var idProf = this.getAttribute("data-idprof"); 
			var Idturma = this.getAttribute("data-idturma");
			var Nometurma = this.getAttribute("data-nometurma");
            console.log("ID Prof:", idProf); // Debug

            // Define o valor no modal (caso haja um campo para receber)
            var inputIdProf = modal.querySelector("#idprof_input");
			var inputIdturma = modal.querySelector("#idturma_input");
			var inputNometurma = modal.querySelector("#nometurma_input");
			var inputCurso = modal.querySelector("#idcurso_input");
            if (inputIdProf) {
                inputIdProf.value = idProf;
            }
			if (inputIdturma) {
                inputIdturma.value = Idturma;
            }
			if (inputNometurma) {
                inputNometurma.value = Nometurma;
            }
			if (inputCurso) {
                inputCurso.value = idcurso;
            }
        });
    });
});

</script>
 

<?php mysqli_close($conn);?>



</body>

</html>