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

<!doctype html>
<html lang="pt-br">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <title>Cronograma de aulas</title>


<!-- Bootstrap CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

<!-- Bootstrap JS (necessário para Collapse funcionar) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <style>
      .bd-placeholder-img {
        font-size: 1.125rem;
        text-anchor: middle;
        -webkit-user-select: none;
        -moz-user-select: none;
        user-select: none;
      }

      @media (min-width: 768px) {
        .bd-placeholder-img-lg {
          font-size: 3.5rem;
        }
      }
    </style>
   
    <!-- Custom styles for this template -->
    <link href="dashboard.css" rel="stylesheet">
  </head>
  <body>
  
<header class="navbar navbar-dark sticky-top bg-primary flex-md-nowrap p-0 shadow">
  <a class="navbar-brand col-md-3 col-lg-2 me-0 px-3" href="#">Adm - Cronograma de aulas </a>
  <button class="navbar-toggler position-absolute d-md-none collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#sidebarMenu" aria-controls="sidebarMenu" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>
  
  <div class="navbar-nav">
    
  </div>
</header>

<div class="container-fluid">
  <div class="row">
    <nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block bg-light sidebar collapse">
      <div class="position-sticky pt-3">
        <ul class="nav flex-column">
          
          <li class="nav-item">
            <a class="nav-link active" href="#">
              <img src = "../icones/trabalhos.png" width="20"><span data-feather="file"></span>
              Plano de aula
            </a>
          </li>
         
          <li class="nav-item">
            <a class="nav-link" href="inventario.php">
             <img src = "../icones/mens.png" width="20"> <span data-feather="bar-chart-2"></span>
              Mensagens
            </a>
          </li>
		   <li class="nav-item">
            <a class="nav-link" href="index.php">
               <img src="../icones/return.png" width="20"><span data-feather="file"><span data-feather="bar-chart-2"></span>
              Retorna
            </a>
          </li>          
        </ul>        
      </div>	  
    </nav>

    <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
      <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h6>Plano de aula por turmas</h6>
        <div class="btn-toolbar mb-2 mb-md-0">
        
          <button type="button" class="btn btn-sm btn-outline-ligth" data-bs-toggle="modal" data-bs-target="#add_planodeaula.php">  
            <img src="../icones/add.png" width="20">
          </button>
        </div>
      </div>    
 
     <div class="container">
      <!-- Campo de busca -->
   <input type="text" id="searchInput" class="form-control mb-3" placeholder="Buscar turma..." style="width: 300px;" autocomplete="off">
    <div class="table-responsive">
    <table class="table table-striped table-sm table-bordered">
        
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
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

   
  

    

       
    </div>
</div>


<!-- Modal -->
<div class="modal fade" id="addproduto" tabindex="-1" aria-labelledby="modalCadastrarProdutoLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalCadastrarProdutoLabel">Cadastrar Produto</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="formCadastrarProduto" method="POST" action="processa_prod.php">
        <div class="modal-body">
          <div class="row g-2">
            <!-- ID Interno -->
            <div class="col-md-6">
              <label for="idproduto" class="form-label">ID Produto</label>
              <input type="text" class="form-control form-control-sm" id="idproduto" name="idproduto" required>
            </div>
            <!-- Categoria -->
            <div class="col-md-6">
              <label for="categoria" class="form-label">Categoria</label>
              <select class="form-select form-select-sm" id="categoria" name="categoria" required>
                <option selected disabled>Selecione...</option>
				<option value="Pães">Paes</option>
                <option value="Pastel">Pastel</option>
                <option value="Calzone">Calzone</option>
                <option value="Doces">Doces</option>
				
                <!-- Adicione mais categorias conforme necessário -->
              </select>
            </div>
          </div>
          <div class="row g-2 mt-2">
            <!-- Descrição -->
            <div class="col-md-12">
              <label for="descricao" class="form-label">Descrição</label>
              <input type="text" class="form-control form-control-sm" id="descricao" name="descricao" required>
            </div>
          </div>
          <div class="row g-2 mt-2">
            
            <!-- Unidade de Referência -->
            <div class="col-md-4">
              <label for="undref" class="form-label">Unidade Ref.</label>
              <input type="text" class="form-control form-control-sm" id="undref" name="undref" required>
            </div>
			<!-- Unidade de Referência -->
			 <div class="col-md-4">
              <label for="emb" class="form-label">Embalagem</label>
              <input type="text" class="form-control form-control-sm" id="emb" name="emb" required>
            </div>
            
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-primary btn-sm">Salvar</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!--Editar produtos-->

<!-- Modal -->
<?php
// Carregar informações do produto se o ID for passado
$produto = null;
if (isset($_GET['idproduto'])) {
    $idproduto = intval($_GET['idproduto']);
    $query = "SELECT * FROM tabproduto WHERE idproduto = $idproduto";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $produto = mysqli_fetch_assoc($result);
    }
}
?>
<div class="modal fade" id="edtproduto"  tabindex="-1" aria-labelledby="edtprodutoLabel" aria-hidden="true">

  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalCadastrarProdutoLabel">Editar Produto</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="formCadastrarProduto" method="POST" action="processa_prod.php">
        <div class="modal-body">
          <!-- Campo oculto para o ID do produto -->
         
          <div class="row g-2">
            <!-- ID Interno -->
            <div class="col-md-6">
              <label for="idproduto" class="form-label">ID Produto</label>
              <input type="text" class="form-control form-control-sm" id="idproduto" name="idproduto" value="<?php echo $idproduto;?>" >
            </div>
            <!-- Categoria -->
            <div class="col-md-6">
              <label for="categoria" class="form-label">Categoria</label>
              <input type="text"  class="form-control form-control-sm" name="categoria" id="categoria" value="<?php echo $categoria;?>" >
            </div>
          </div>
          <div class="row g-2 mt-2">
            <!-- Descrição -->
            <div class="col-md-12">
              <label for="descricao" class="form-label">Descrição</label>
              <input type="text" class="form-control form-control-sm" id="descricao" name="descricao" value="<?php echo $descricao;?>">
            </div>
          </div>
          <div class="row g-2 mt-2">
            <!-- Unidade de Referência -->
            <div class="col-md-4">
              <label for="undref" class="form-label">Unidade Ref.</label>
              <input type="text" class="form-control form-control-sm" id="undref" name="undref" value="<?php echo $undref;?>">
            </div>
            <div class="col-md-4">
              <label for="emb" class="form-label">Embalagem</label>
              <input type="text" class="form-control form-control-sm" id="emb" name="emb" value="<?php echo $emb;?>">
            </div>
                     
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-primary btn-sm">Salvar</button>
        </div>
      </form>
    </div>
  </div>
</div>


<?php mysqli_close($conn);?>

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

<script>
  function confirmDelete() {
    return confirm("Tem certeza que deseja deletar este produto?");
  }
</script>




<script>
document.getElementById('searchInput').addEventListener('input', function () {
    const searchValue = this.value.trim().toLowerCase(); // Remove espaços extras e converte para minúsculas
    const tableRows = document.querySelectorAll('#productTable tbody tr');

    tableRows.forEach(row => {
        // Concatena o conteúdo de todas as colunas da linha
        const rowText = Array.from(row.querySelectorAll('td'))
            .map(td => td.textContent.trim().toLowerCase())
            .join(' ');

        // Verifica se o valor da busca está no texto da linha
        if (rowText.includes(searchValue)) {
            row.style.display = ''; // Mostra a linha
        } else {
            row.style.display = 'none'; // Oculta a linha
        }
    });
});


</script>
<script>

  // Se houver um ID do produto na URL, abra o modal automaticamente
  <?php if (isset($_GET['idproduto'])): ?>
      var modal = new bootstrap.Modal(document.getElementById('edtproduto'));
      modal.show();
  <?php endif; ?>
</script>



<?php mysqli_close($conn);?>



  </body>
</html>
