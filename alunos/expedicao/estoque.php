<?php
session_start();
include '../include.php';
//mysqli_set_charset($conn, "utf8");

// Filtra e obtém os dados do formulário
$idturma = $_SESSION['idturma'];
$idprof = $_SESSION['idprof'];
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
    <title>Area Professores</title>
    <!-- Bootstrap core CSS -->
	<!-- CSS do Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- JS do Bootstrap -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<!-- Bootstrap CSS -->
<!--<link href="assets/dist/css/bootstrap.min.css" rel="stylesheet">-->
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
  
<header class="navbar navbar-dark sticky-top bg-dark flex-md-nowrap p-0 shadow">
  <a class="navbar-brand col-md-3 col-lg-2 me-0 px-3" href="#">Àrea dos Professores</a>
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

        <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-muted">
          <span>Relatorios Customizados</span>
          <a class="link-secondary" href="#" aria-label="Add a new report">
            <span data-feather="plus-circle"></span>
          </a>
        </h6>
        <ul class="nav flex-column mb-2">
          <li class="nav-item">
            <a class="nav-link" href="producao.php">
              <span data-feather="file-text"></span>
              Entradas de produtos
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#">
              <span data-feather="file-text"></span>
              Saídas de produtos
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
        <table class="table table-striped table-sm table-bordered" id="productTable" >
            <thead>
                <tr>
                    <th>Data </th>
			<th>Turma </th>
            <th>Disciplina</th>
            <th>Assunto</th>
			<th>C H</th>  
                </tr>
            </thead>
			<?php 						                    
                            $sqlplano = "SELECT * FROM plano_aula Where idprof = $idprof  ";
                            $resplano = mysqli_query($conn, $sqlplano);
							
							$sqldc= "Select iddisciplina From disciplinas Where idprof = $idprof ";
							$resdc = mysqli_query($conn,$sqldc);
							$rowdc = mysqli_fetch_assoc($resdc);
							$iddiscfreq = $rowdc['iddisciplina'];
							

                            while ($rowplano = mysqli_fetch_assoc($resplano)) {
                                $idplano = $rowplano['idplano'];
								$idturma = $rowplano['idturma'];
                                $dataplano = $rowplano['dataaula'];
                                $status = $rowplano['statusplano'];
                                $horario = $rowplano['horario'];
								$disciplina = $rowplano['disciplina'];
								$assunto = $rowplano['assunto'];
								$qtdeaulas = $rowplano['qtdeaulas'];
								$iddisciplina = $rowplano['nometurma'];
                            ?>
            <tbody>
               <td><?php echo date('d/m/Y', strtotime($dataplano)); ?></td>
		<td><?php echo utf8_encode($idturma); ?></td>	
          <td><?php echo utf8_encode($disciplina); ?></td>
          <td><?php echo $assunto; ?></td>		  
	      <td><?php echo $qtdeaulas; ?></td>   

<td class="text-center">
    <!-- Grupo de botões com texto (visível em telas maiores) -->
    <div class="btn-group d-none d-md-inline-block" role="group">
    <!-- Botão Frequência -->
    <button type="button" class="btn btn-light btn-sm w-auto" data-bs-toggle="modal" data-bs-target="#modalPresenca"
        data-idturmafreq="<?php echo $idturma ?>"
        data-iddiscfreq="<?php echo $iddiscfreq; ?>">
        <img src="../icones/presenca.png" title="Frequência" width="20">
    </button>

    <!-- Botão Atividades -->
    <button type="button" class="btn btn-light btn-sm w-auto" data-bs-toggle="modal" data-bs-target="#addatividade"
        data-idturmafreq="<?php echo $idturma ?>"
        data-idprof="<?php echo $idprof; ?>"
        data-idturma="<?php echo $idturma;?>"
        data-idcurso="<?php echo $idcurso;?>">
       <img src="../icones/trabalhos.png" title="Ativdades" width="20">
    </button>

    <?php
    // Captura dados do aluno
    $sqlal = "SELECT idaluno, nomealuno, idcurso FROM tabaluno WHERE idturma = $idturma";
    $resal = mysqli_query($conn, $sqlal);
    $rowal = mysqli_fetch_assoc($resal);
    ?>

    <!-- Formulário Avaliação -->
	<div class="btn-group d-none d-md-inline-block" role="group">
    <form method="POST" action="boletim.php" class="m-0 p-0 d-inline">
       <input type="hidden" name="idturma" value="<?php echo $idturma; ?>">
        <input type="hidden" name="idprof" value="<?php echo $idprof; ?>">
        <input type="hidden" name="idcurso" value="<?php echo $rowal['idcurso']; ?>">
		<input type="hidden" name="iddisciplina" value="<?php echo $iddisciplina; ?>">
        <button type="submit" class="btn btn-light btn-sm w-auto"><img src="../icones/boletim.png" title="Avaliações" width="20"></button>
    </form>
	</div>
</div>	

    <!-- Grupo de botões com imagens (visível em telas menores) -->
    <div class="btn-group d-inline-block d-md-none" role="group" aria-label="Ações">
        <button type="button" class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#modalPresenca"
            data-idturmafreq="<?php echo $idturma ?>">
            <img src="../icones/presenca.png" alt="Frequência" width="20">
        </button>
		
		
        <button type="button" class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#addatividade"
        data-idturmafreq="<?php echo $idturma ?>"
        data-idprof="<?php echo $idprof; ?>"
        data-idturma="<?php echo $idturma;?>"
        data-idcurso="<?php echo $idcurso;?>">		
            <img src="../icones/trabalhos.png" alt="Atividades" width="20">
        </button>
		
		
		
		 <form method="POST" action="boletim.php" class="m-0 p-0">
        <button type="submit" class="btn btn-light btn-sm">		
        <input type="hidden" name="idaluno" value="<?php echo $rowal['idaluno']; ?>">
        <input type="hidden" name="nomealuno" value="<?php echo $rowal['nomealuno']; ?>">
        <input type="hidden" name="idturma" value="<?php echo $idturma; ?>">
        <input type="hidden" name="idprof" value="<?php echo $idprof; ?>">
        <input type="hidden" name="idcurso" value="<?php echo $rowal['idcurso']; ?>">
            <img src="icones/boletim.png" alt="Avaliação" width="20">
        </button>
		</form>
    </div>
</td>
		   
		   </tr>
       	<?php } ?>   
            </tbody>
        </table>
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



<script>
  function confirmDelete() {
    return confirm("Tem certeza que deseja deletar este produto?");
  }
</script>
<script>
function loadTransf() {
    var produto = document.getElementById("produto").value;

    // Enviar o ID do produto via AJAX
    var xhr = new XMLHttpRequest();
    xhr.open("POST", "get_transf.php", true);
    xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    xhr.onreadystatechange = function () {
        if (xhr.readyState == 4 && xhr.status == 200) {
            // Atualizar o conteúdo do collapse
            document.getElementById("transfContent").innerHTML = xhr.responseText;
        }
    };
    xhr.send("idproduto=" + produto);
}

</script>
<script>
.collapseTransf {
  &:not(.show) {
    display: none;
  }
}

.collapsing {
  height: 0;
  overflow: hidden;
  @include transition($transition-collapse);

  &.collapse-horizontal {
    width: 0;
    height: auto;
    @include transition($transition-collapse-width);
  }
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







  </body>
</html>
