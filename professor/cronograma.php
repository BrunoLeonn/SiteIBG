<?php
session_start();

// Filtra e obtém os dados do formulário
$idturma = $_SESSION['idturma'];
$idprof = (int) $_SESSION['idprof'];

$usuario = $_SESSION['usuario'];
// Verifica se os dados foram recebidos
if (!$usuario) {   
	header('Location:login.php');
}
include 'include.php';
?>
<!DOCTYPE html>
<html lang="pt-br"> 
	<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">  
    <title>Planejamento</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Custom fonts for this template -->
       <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">
  
    <!-- Custom styles for this page -->
    <link href="vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">
	
	
	
</head>
<body>
				
				<ul class="nav justify-content-end">
  <a class="nav-link active" href="#"> Usuário : <?php echo $usuario;;?></a>
</ul>
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
					<a class="sidebar-brand d-flex align-items-center justify-content-center" href="logout.php">                
                <i class="fas fa-step-backward fa-sm fa-fw mr-2 text-gray-400" title="Retorne"></i></a>					
					</div>					
					 <input type="text" id="searchInput" class="form-control mb-3" placeholder="Buscar turma..." style="width: 300px;" autocomplete="off">
						<p class="mb-0 text-gray-800">Cronograma de aulas</p>
<table class="table table-bordered">
    <thead class="table-light">    
            <th>Data </th>
            <th>Disciplina</th>
            <th>Assunto</th>
			<th>C H</th>                   
    </thead>	
						<?php 						                    
                            $sqlplano = "SELECT * FROM plano_aula Where idprof = $idprof  ";
                            $resplano = mysqli_query($conn, $sqlplano);

                            while ($rowplano = mysqli_fetch_assoc($resplano)) {
                                $idplano = $rowplano['idplano'];
								$idturma = $rowplano['idturma'];
                                $dataplano = $rowplano['dataaula'];
                                $status = $rowplano['statusplano'];
                                $horario = $rowplano['horario'];
								$disciplina = $rowplano['disciplina'];
								$assunto = $rowplano['assunto'];
								$qtdeaulas = $rowplano['qtdeaulas'];
                            ?>
    <tbody>	
		<tr>
		<td><?php echo date('d/m/Y', strtotime($dataplano)); ?></td>
          <td><?php echo utf8_encode($disciplina); ?></td>
          <td><?php echo $assunto; ?></td>		  
	       <td><?php echo $qtdeaulas; ?></td>                   		
<td class="text-center">   
         <button type="button" class="btn btn-light btn-sm position-relative" data-bs-toggle="modal" data-bs-target="#modalPresenca"
		 data-idturmafreq="<?php echo $idturma ?>" >
           Frequência            
        </button>
</td>
<td><button type="submit" class="btn btn-light btn-sm position-relative" title="<?php echo $contaluno .  'Aluno(s)'; ?>" >
          Atividades            
        </button></td>
<td><button type="submit" class="btn btn-light btn-sm position-relative" title="<?php echo $contaluno .  'Aluno(s)'; ?>" >
           Avaliação            
        </button></td>

		   
		   </tr>
       	<?php } ?>   
    </tbody>
</table>
	


         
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
    <!-- End of Page Wrapper -->
    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>
	
	
	<!-- Modal Frequência -->
<div class="modal fade" id="modalPresenca" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Registro de frequência</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <table class="table table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th>Aluno</th>
                            <th>Presença/Falta</th>
                                                      
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $sql = "SELECT a.idaluno, a.nomealuno, f.presenca, f.falta FROM tabaluno a 
                                LEFT JOIN frequencia f ON a.idaluno = f.idaluno AND f.idturma = $idturma
                                WHERE a.idturma = $idturma";
                        $res = mysqli_query($conn, $sql);
                        while ($row = mysqli_fetch_assoc($res)) { ?>
                            <tr>
                                <td><?= htmlspecialchars($row['nomealuno']) ?></td>
                                <td>
                                    <button class="btn btn-success btn-sm presenca-btn" 
                                            data-id="<?= $row['idaluno'] ?>" 
                                            style="<?= $row['falta'] ? 'display:none;' : '' ?>">
                                        <img src="icones/presenca.png" width="20">
                                    </button>
                             
                             
                                    <button class="btn btn-danger btn-sm falta-btn" 
                                            data-id="<?= $row['idaluno'] ?>" 
                                            style="<?= $row['presenca'] ? 'display:none;' : '' ?>">
                                        <img src="icones/delete.png" width="20">
                                    </button>
                                </td>
                              
								<Form method="POST" action="processa_frequencia.php">
                                    <input type="hidden" class="presenca" name="presenca[<?= $row['idaluno'] ?>]" data-id="<?= $row['idaluno'] ?>" value="<?= $row['presenca'] ?>">
                                    <input type="hidden" class="falta" name="falta[<?= $row['idaluno'] ?>]" data-id="<?= $row['idaluno'] ?>" value="<?= $row['falta'] ?>">
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                <button type="button" class="btn btn-success">Salvar</button>
            </div>
			</Form>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    document.querySelectorAll(".presenca-btn, .falta-btn").forEach(button => {
        button.addEventListener("click", function() {
            let id = this.getAttribute("data-id");

            let presencaBtn = document.querySelector(`.presenca-btn[data-id='${id}']`);
            let faltaBtn = document.querySelector(`.falta-btn[data-id='${id}']`);

            let presencaInput = document.querySelector(`.presenca[data-id='${id}']`);
            let faltaInput = document.querySelector(`.falta[data-id='${id}']`);

            if (this.classList.contains("falta-btn")) {
                faltaInput.value = "1";
                presencaInput.value = "";
                presencaBtn.style.display = "none";
                faltaBtn.style.display = "block";
            } else if (this.classList.contains("presenca-btn")) {
                presencaInput.value = "1";
                faltaInput.value = "";
                faltaBtn.style.display = "none";
                presencaBtn.style.display = "block";
            }
        });
    });
});
</script>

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
							
                            $sqldisc = "SELECT nomedisciplina FROM disciplinas WHERE idcurso = '$idcurso' " ;
                            $resdisc = mysqli_query($conn, $sqldisc);	?>								
                        <label class="form-label">Disciplina</label>
						
                        <select name="disciplina" id="disc" class="form-control form-control-sm" required>
						<option value="">Selecione a disciplina</option> 
                            <?php
                             while ($rowdisc = mysqli_fetch_assoc($resdisc)) {
								
                                $nomedisciplina = $rowdisc['nomedisciplina'];?>
                              <option value="<?php echo $nomedisciplina;?>"><?php echo $nomedisciplina;?></option>
                           <?php }?>
                        </select>	
                    </div>
					
					<div class="mb-2">						
						<?php
						   
                            $sqlprof = "SELECT * FROM professores WHERE idturma = '$idturma' " ;
                            $resprof = mysqli_query($conn, $sqlprof);	?>								
                        <label class="form-label">Professor</label>
						
                        <select name="idprof" id="prof" class="form-control form-control-sm" onchange="updateturma()" required>
						<option value="">Selecione o professor</option> 
                            <?php
                             while ($rowprof = mysqli_fetch_assoc($resprof)) {
								$idprof = rowprof['idprof'];
                                $nomeprof = $rowprof['nomeprof'];?>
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
<div class="modal fade" id="edicaoplano_aula" tabindex="-1" aria-labelledby="meuModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <!-- Cabeçalho menor -->
            <div class="modal-header py-2">
                <small class="fw-bold">Editar Plano de Aulas</small>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="atualiza_planoaula.php" method="post" enctype="multipart/form-data" class="p-3 shadow-sm rounded bg-light">
                   <input type="hidden" name="idplano" id="idplano_input" value="">
						<input type="hidden" name="idturma" id="idturmaed_input" value=""> 
						<input type="hidden" name="idprof" id="idprofed_input">
						<?php $sqlplano = "Select * From plano_aula Where idplano = '$idplano' ";
						      $resplano = mysqli_query($conn,$sqlplano);
							  while ($rowplano = mysqli_fetch_assoc($resplano)){
								  $dataaula = $rowplano['dataaula'];
								  $disc = $rowplano['disciplina'];
								  $assunto = $rowplano['assunto'];
								  $objetivo = $rowplano['objetivo'];
								  $bibliog = $rowplano['bibliog'];
								  $assunto = $rowplano['assunto'];
								  $path = $rowplano['pathmaterial'];
								  $horario = $rowplano['horario'];
							  }
								  ?>
					<div class="row mb-2">
    <div class="col-md-6">
        <label class="form-label">Data da Aula</label>
        <input type="date" name="dataaula" class="form-control form-control-sm" value="<?php echo $dataaula;?>" >
    </div>

    <div class="col-md-6">
        <label class="form-label">Horário</label>
        <input type="time" name="horario" class="form-control form-control-sm" value="<?php echo $horario;?>" >
    </div>
</div>

                    <div class="mb-2">
    <label class="form-label">Disciplina</label>
    <select name="disciplina" id="disc" class="form-control form-control-sm">
        <option >Selecione</option>
        <?php
        $sqldisc = "SELECT nomedisciplina FROM disciplinas WHERE idprof = '$idprof'";
        $resdisc = mysqli_query($conn, $sqldisc);
        
        while ($rowdisc = mysqli_fetch_assoc($resdisc)) {
            $nomedisciplina = $rowdisc['nomedisciplina'];?>
          <option value="<?php  echo $nomedisciplna;?>" ><?php echo $nomedisciplina;?></option>
       <?php }
        ?>
    </select>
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
                        <label class="form-label">Conteudo programático</label>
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
<script>

document.addEventListener('DOMContentLoaded', function() {
    var addPlanoAulaModal = document.getElementById('addplano_aula');
    if (addPlanoAulaModal) {
        addPlanoAulaModal.addEventListener('show.bs.modal', function (event) {
            var button = event.relatedTarget; // Botão que acionou o modal
            var idcurso = button.getAttribute('data-idcurso');
            var idturma = button.getAttribute('data-idturma');
			 
            // Preenche os campos hidden do formulário
            document.getElementById('idcurso_input').value = idcurso;
            document.getElementById('idturma_input').value = idturma;
			
            // Recarrega as opções de disciplina e professor com os novos valores
            carregarDisciplinas(idcurso);
            carregarProfessores(idturma);
			
        });
    }
});

function carregarDisciplinas(idcurso) {
    // Implemente a lógica para recarregar as disciplinas com base no idcurso
    // Pode ser via AJAX para evitar recarregar a página inteira
    // Exemplo básico (substitua com sua lógica real):
    var selectDisciplina = document.getElementById('disc');
    selectDisciplina.innerHTML = '<option value="">Carregando...</option>'; // Limpa e mostra carregando
    
    // Substitua com sua lógica PHP/AJAX para buscar as disciplinas
    // (Exemplo: fetch ou XMLHttpRequest)
    fetch('buscar_disciplinas.php?idcurso=' + idcurso)
        .then(response => response.text())
        .then(data => {
            selectDisciplina.innerHTML = data; // Insere as opções retornadas
        })
        .catch(error => {
            console.error('Erro ao carregar disciplinas:', error);
            selectDisciplina.innerHTML = '<option value="">Erro ao carregar</option>';
        });
}

function carregarProfessores(idturma) {
    // Implemente a lógica para recarregar os professores com base no idturma
    // Pode ser via AJAX para evitar recarregar a página inteira
    // Exemplo básico (substitua com sua lógica real):
    var selectProfessor = document.getElementById('prof');
    selectProfessor.innerHTML = '<option value="">Carregando...</option>'; // Limpa e mostra carregando

    // Substitua com sua lógica PHP/AJAX para buscar os professores
    // (Exemplo: fetch ou XMLHttpRequest)
    fetch('buscar_professores.php?idturma=' + idturma)
        .then(response => response.text())
        .then(data => {
            selectProfessor.innerHTML = data; // Insere as opções retornadas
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

<?php mysqli_close($conn);?>
</body>

</html>