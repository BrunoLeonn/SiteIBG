<?php
session_start();
include '../include.php';
mysqli_set_charset($conn, "utf8");

// Filtra e obtém os dados do formulário
$idturma = $_SESSION['idturma'];
$idprof = $_SESSION['idprof'];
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
</head>

<body id="page-top">
    <!-- Page Wrapper -->
    <div id="wrapper">
        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="logout.php">                
                <i class="fas fa-step-backward fa-sm fa-fw mr-2 text-gray-400" title="Retorne"></i>
				<div class="sidebar-brand-text mx-3">Àrea do professor</div>
            </a>   
            <!-- Divider -->
            <hr class="sidebar-divider my-0">
            <!-- Nav Item - Dashboard -->  

            <!-- Nav Item - Pages Collapse Menu -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTwo"
                    aria-expanded="true" aria-controls="collapseTwo">
                    <i class="fas fa-fw fa-cog"></i>
                    <span>Rotinas</span>
                </a>
                <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
						 <button type="button" class="btn btn-light" 
    data-bs-toggle="modal" 
    data-bs-target="#addplano_aula" 
    data-idprof="<?php echo $idprof; ?>">
    <img src="icones/cursos.png" width="20" title="Associar ao curso"> Plano de Aula
</button>

                         <a class="collapse-item" href="">Avaliações</a>
						  <a class="collapse-item" href="cursos.php">Material</a>
                    </div>
                </div>
            </li>
     
            <hr class="sidebar-divider d-none d-md-block">
            <!-- Sidebar Toggler (Sidebar) -->
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>          
        </ul>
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

                <!-- Begin Page Content -->
                <div class="container-fluid">
					
                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <p class=" mb-0 text-gray-800">Minhas Turmas</p>
                       <?php echo utf8_encode("Professor : " . $_SESSION['nomeprof']);	?>
                    </div>	                   
	<div class="row">	
    <?php 
    $buscaturma= "SELECT * FROM turmas WHERE idturma IN ($idturma)";
    $resbuscaturma = mysqli_query($conn, $buscaturma);
    while ($rowbuscaturma = mysqli_fetch_assoc($resbuscaturma)) {
        $idturma = $rowbuscaturma['idturma'];
        $nometurma = $rowbuscaturma['nometurma'];
        $turno = $rowbuscaturma['turno'];
		$idcurso = $rowbuscaturma['idcurso'];  ?>
	
        <div class="col-xl-3 col-md-6 mb-4">			
            <form action="listaturmaprof.php" method="POST">
                <input type="hidden" name="idprof" value="<?php echo $idprof; ?>">
                <button type="submit" class="btn btn-link" style="text-decoration: none; border: none; background: none; width: 100%;">				
                    <div class="shadow h-100 py-2 px-3 rounded border border-ligth">
                        <div class="row no-gutters align-items-center">						
						<?php $sqlcs = "Select nomecurso From cursos Where idcurso = '$idcurso' ";
							  $rescs = mysqli_query($conn,$sqlcs);
							   $rowcs = mysqli_fetch_assoc($rescs);
							   $nomecurso = $rowcs['nomecurso'];?>					   
							  								 
                            <div class="col mr-4">						
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1 text-center">								
                                    <?php echo $nometurma; ?>									
                                </div>	
								<?php echo  $nomecurso;?>
							</div>				                                 
                          														 								
                                <input type="hidden" value="<?php echo $idturma; ?>" name="turmasel">                        
                            
                                <?php 
                                // Consulta para pegar os alunos da turma atual
                                $sqlalunos = "SELECT idaluno FROM tabaluno WHERE idturma = '$idturma'";
                                $resalunos = mysqli_query($conn, $sqlalunos);
                                $contaluno = mysqli_num_rows($resalunos); ?>
								
							
								 <div class="col-auto">
							<div class="col-auto text-end">
                                <span class="badge badge-danger badge-counter"><?php echo $contaluno; ?></span>
                                <i class="fas fa-user fa-2x text-gray-300"></i>
                            </div>
							   </div>	
                            
                        </div>
                    </div>
                </button>  
				<input type="hidden" name="nomecurso" value="<?php echo $curso;?>" >
            </form>								
        </div>	
    <?php } ?>	
</div>

<!--inicio ações --->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
     <p class=" mb-0 text-gray-800">Planos de aulas </p> 												
</div>	
<div class="row g-1">
    <?php 
    $sqlplano = "SELECT * FROM plano_aula WHERE idprof = '$idprof'";
    $resplano = mysqli_query($conn, $sqlplano); 

    while ($rowplano = mysqli_fetch_assoc($resplano)) {
		$idplano = $rowplano['idplano'];
        $dataplano = $rowplano['dataaula'];
        $status = $rowplano['statusplano'];
    ?>  
        <div class="col-auto px-1"> <!-- Reduz ainda mais o espaço lateral -->
            <div class="card shadow-sm rounded-2 p-1" style="font-size: 0.75rem; min-height: 40px; width: 110px;">
                <div class="card-body text-center p-1">
				
				 <button type="submit" class="btn btn-link" 
				 data-bs-toggle="modal" 
    data-bs-target="#addplano_aula" 
    data-idprof="<?php echo $idprof; ?>"				 
				 style="text-decoration: none; border: none; background: none; width: 100%;">	
                    <h6 class="card-title mb-0" style="font-size: 0.8rem;"><?php echo date("d/m/Y", strtotime($dataplano)); ?></h6></button>
                    <small class="card-text d-block"><?php echo $status; ?></small>
                </div>
            </div>
        </div>
    <?php } ?>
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
<div class="modal fade" id="addplano_aula" tabindex="-1" aria-labelledby="meuModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header"> 
<h6>Criar plano de aulas</h6>			
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
               <div class="container mt-5">
               <form action="upload.php" method="post" enctype="multipart/form-data" class="p-4 shadow rounded bg-light">
            <div class="mb-3">
                <input type="hidden" name="idprof" id="idprof_input">
               
            </div>
            <div class="mb-3">
                <label class="form-label">Data da Aula</label>
                <input type="date" name="dataaula" class="form-control" required>
            </div>
            <div class="mb-3">
    <label class="form-label">Disciplina</label>
    <select name="disciplina" id="disc" class="form-control">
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

            <div class="mb-3">
                <label class="form-label">Assunto</label>
                <input type="text" name="assunto" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Objetivo</label>
                <textarea name="objetivo" class="form-control" rows="3" required></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Bibliografia</label>
                <textarea name="bibliog" class="form-control" rows="2" required></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Material de Apoio</label>
                <input type="file" name="pathmaterial[]" class="form-control" multiple>
                <small class="text-muted">Aceita PDFs, imagens e vídeos.</small>
            </div>
            <div class="mb-3">
                <label class="form-label">Link de Vídeo (YouTube, Vimeo)</label>
                <input type="url" name="videolink" class="form-control">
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
document.addEventListener("DOMContentLoaded", function () {
    var modal = document.getElementById("addplano_aula");

    document.querySelectorAll("[data-bs-toggle='modal']").forEach(function (button) {
        button.addEventListener("click", function () {
            var idProf = this.getAttribute("data-idprof"); // Obtém o valor de data-idprof
            console.log("ID Prof:", idProf); // Debug

            // Define o valor no modal (caso haja um campo para receber)
            var inputIdProf = modal.querySelector("#idprof_input");
            if (inputIdProf) {
                inputIdProf.value = idProf;
            }
        });
    });
});

</script>

</body>

</html>