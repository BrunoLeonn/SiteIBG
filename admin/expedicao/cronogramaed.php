<?php
session_start();
include '../include.php';
mysqli_set_charset($conn, "utf8");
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
</head>

<body id="page-top">
    <!-- Page Wrapper -->
    <div id="wrapper">
        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.php">                
                <i class="fas fa-step-backward fa-sm fa-fw mr-2 text-gray-400" title="Retorne"></i>
				<div class="sidebar-brand-text mx-3">Cronograma de aulas</div>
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
				<nav class="navbar">
     <input type="text" id="searchInput" class="form-control mb-3" placeholder="Buscar turma..." style="width: 300px;" autocomplete="off">
  </nav>
                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
    <p class="mb-0 text-gray-800">Cronograma de aulas</p>
</div>

 <table class="table table-bordered table-sm .table-striped" id="turmaTable" width="100%" cellspacing="0" id="productTable">
    <thead class="table-light">
        <tr>
            <th>Curso</th>
            <th>Turma</th>
            <th>Turno</th>
            <th>Alunos</th>
            <th>Ações</th>
        </tr>
    </thead>
    <tbody>
        <?php 
            $buscaturma = "SELECT * FROM turmas";
            $resbuscaturma = mysqli_query($conn, $buscaturma);
            
            while ($rowbuscaturma = mysqli_fetch_assoc($resbuscaturma)) {
                $idturma = $rowbuscaturma['idturma'];
                $nometurma = $rowbuscaturma['nometurma'];
                $turno = $rowbuscaturma['turno'];
                $idcurso = $rowbuscaturma['idcurso'];
            
                // Buscar nome do curso
                $sqlcs = "SELECT nomecurso FROM cursos WHERE idcurso = '$idcurso'";
                $rescs = mysqli_query($conn, $sqlcs);
                $rowcs = mysqli_fetch_assoc($rescs);
                $nomecurso = $rowcs['nomecurso'];	
                
                // Buscar informações da disciplina
                $sqldisc = "SELECT iddisciplina, idprof FROM disciplinas WHERE idcurso = '$idcurso'";
                $resdisc = mysqli_query($conn, $sqldisc);
                $rowdisc = mysqli_fetch_assoc($resdisc);
                $iddisc = $rowdisc['iddisciplina'];	
                $idprofdisc = $rowdisc['idprof'];			
                  
                // Contar alunos da turma
                $sqlalunos = "SELECT idaluno FROM tabaluno WHERE idturma = '$idturma'";
                $resalunos = mysqli_query($conn, $sqlalunos);
                $contaluno = mysqli_num_rows($resalunos);  
            ?>
            <tr>
 <td colspan="6">
    <button class="btn  " type="button" data-bs-toggle="collapse" data-bs-target="#collapse_<?php echo $idturma; ?>" aria-expanded="false" aria-controls="collapse_<?php echo $idturma; ?>">
        Turma: <?php echo $nometurma; ?> -  <?php echo $nomecurso; ?>
    </button>
</td>

            </tr>
            <tr>
                <td colspan="6">
                    <div class="collapse" id="collapse_<?php echo $idturma; ?>">
                        <table class="table table-bordered mt-3">
                            <thead class="table-ligth">
                                <tr>
                                    <th>Data Aula</th>
                                    <th>Disciplina</th>
                                    <th>Horário</th>
									<th>Carga Hor.</th>
									<th>Ano Letivo.</th>
									<th>Diário.</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                // Buscar planos de aula da turma
                                $sqlplano = "SELECT * FROM plano_aula WHERE idturma = '$idturma'";
                                $resplano = mysqli_query($conn, $sqlplano);
                                if (mysqli_num_rows($resplano) > 0) {
                                    while ($rowplano = mysqli_fetch_assoc($resplano)) {
                                        echo "<tr>
                                                <td>{$rowplano['dataaula']}</td>
                                                <td>{$rowplano['disciplina']}</td>
                                                <td>{$rowplano['horario']}</td>
                                                <td>{$rowplano['statusplano']}</td>
                                            </tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='4' class='text-center'>Nenhum plano de aula encontrado</td></tr>";
                                }
                                ?>
		
					</tbody>
				</table>
	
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
				 <input type="hidden" name="iddisc" id="iddisc_input" value=""> 
							 
				     
                    <div class="row mb-2">
						<div class="col-md-6">
						<label class="form-label">Data da Aula</label>
							<input type="date" name="dataaula" id="dataaula" class="form-control form-control-sm" required>
					</div>  
					<div class="col-md-6">
						<label class="form-label">Horário</label>
							<input type="time" name="horario" class="form-control form-control-sm" required>
					</div>
					</div>

                    <div class="mb-2">						
						<?php					
							
                            $sqldisc = "SELECT * FROM disciplinas WHERE idcurso = '$idcurso' " ;
                            $resdisc = mysqli_query($conn, $sqldisc);	?>								
                        <label class="form-label">Disciplina</label>
						
                        <select name="disciplina" id="disc" class="form-control form-control-sm" onchange="updatedisc()" required>
						<option value="">Selecione a disciplina</option> 
                            <?php
                             while ($rowdisc = mysqli_fetch_assoc($resdisc)) {
								
                                $nomedisciplina = $rowdisc['nomedisciplina'];
								$iddisc = $rowdisc['iddisciplins'];?>
                              <option value="<?php echo $iddisc;?>"><?php echo $nomedisciplina;?></option>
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
						<?php
						   
                            $sqlprof = "SELECT * FROM professores WHERE idcurso = '$idcurso' " ;
                            $resprof = mysqli_query($conn, $sqlprof);	?>								
                        <label class="form-label">Professor</label>
						
                        <select name="idprof" id="prof" class="form-control form-control-sm" onchange="updateturma()" >
						<option value="">Selecione o professor</option> 
                            <?php
                             while ($rowprof = mysqli_fetch_assoc($resprof)) {
								$idprof = rowprof['idprof'];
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
                        <label class="form-label">Bibliografia</label>
                        <textarea name="bibliog" class="form-control form-control-sm" rows="2" ></textarea>
                    </div>

                    <div class="mb-2">
                        <label class="form-label">Material de Apoio</label>
                        <input type="file" name="pathmaterial[]" class="form-control form-control-sm" >
                        <small class="text-muted">Aceita PDFs, imagens e vídeos.</small>
                    </div>

                    <div class="mb-2">
                        <label class="form-label">Link de Vídeo</label>
                        <input type="url" name="videolink" class="form-control form-control-sm">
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
					<div class="mb-2">	                          					
                        <label class="form-label">Disciplina</label>						                      
						 <input type="text" name="discedit" id="discedit_input" class="form-control form-control-sm" value="" >
                                   
					</div>						
						
					
					<div class="mb-2">						
						<label class="form-label">Professor</label>						                      
						 <input type="text" name="profedit" id="profedit_input" class="form-control form-control-sm" value="" >
                    </div>

                    <div class="mb-2">
                        <label class="form-label">Assunto</label>
                        <input type="text" name="assunto" class="form-control form-control-sm" value="<?php echo $assunto;?>">
                    </div>

                    <div class="mb-2">
                        <label class="form-label">Objetivo</label>
                        <Input type="text"  name="objetivo" class="form-control form-control-sm" rows="2" value="<?php echo $objetivo; ?>">
                    </div>

                    <div class="mb-2">
                        <label class="form-label">Bibliografia</label>
                        <textarea  name="bibliog" class="form-control form-control-sm" rows="2" value=<?php echo $bibliog; ?> ></textarea>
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
                    <div class="mb-2">
                        <label class="form-label">Link de Vídeo</label>
                        <input type="url" name="videolink" class="form-control form-control-sm">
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
            var iddisc = button.getAttribute('data-iddisc');
            //var idprofdisc = button.getAttribute('data-idprofdisc');

            // Verifica se os inputs existem antes de definir valores
            if (document.getElementById('idcurso_input')) {
                document.getElementById('idcurso_input').value = idcurso || "";
            }
            if (document.getElementById('idturma_input')) {
                document.getElementById('idturma_input').value = idturma || "";
            }
            if (document.getElementById('iddisc_input')) {
                document.getElementById('iddisc_input').value = iddisc || "";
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
		
        console.log("ID Plano:", idPlano);
        console.log("Data Aula:", dataAula);
        console.log("Horário:", Horario);

        document.getElementById('idplanoedit_input').value = idPlano;
        document.getElementById('dataaulaedit_input').value = dataAula;
        document.getElementById('horario_input').value = Horario;
		document.getElementById('discedit_input').value = Disc;
    });
});

</script>






<?php mysqli_close($conn);?>
</body>

</html>