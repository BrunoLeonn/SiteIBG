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
<link href="logo2.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

    <title>Alunos cadastrados</title>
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
         
          <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.php">                
                <i class="fas fa-step-backward fa-sm fa-fw mr-2 text-gray-400" title="Retorne"></i>
				<div class="sidebar-brand-text mx-3">Alunos</div>
            </a>     
			<div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>

<!-- Divider -->
            <hr class="sidebar-divider my-0">
            <!-- Nav Item - Dashboard -->  

            <!-- Divider -->
            <hr class="sidebar-divider">
            <!-- Nav Item - Pages Collapse Menu -->
            

           <!-- Nav Item relatorios -->
<li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#relatorios"
                    aria-expanded="true" aria-controls="relatorios">
                    <i class="fas fa-fw fa-cog"></i>
                    <span>Relatórios</span>
                </a>
                <div id="relatorios" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                    <a class="collapse-item" href="" >Estatística Anual</a>					
                         <a class="collapse-item" href="estatisticas_alunos.php">Estatisticas alunos</a>
						 <a class="collapse-item" href="relacao_alunos.php">Relação de alunos</a>
                         <a class="collapse-item" href="relacao_cursos_alunos.php">Relação de cursos</a>
						  <a class="collapse-item" href="">Relação de professores</a>
						   <a class="collapse-item" href="">Relação de transferências</a>
						   <a class="collapse-item" href="">Relação de faltas</a>
						    <a class="collapse-item" href="">Matrícula por Curso</a>
							 <a class="collapse-item" href="estatisticas_pagamentoaluno.php">Análise e previsão</a>
							
                    </div>
                </div>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider">

            <!-- Heading -->
            <div class="sidebar-heading">
                Buscas
            </div>           

            <!-- Nav Item - Charts -->
            <li class="nav-item">
                <a class="nav-link" href="alunos.php">
			
				<i class="fas fa-fw fa-user"></i>
      
                    <span>Alunos</span></a>
            </li>
			
			 <li class="nav-item">
                <a class="nav-link" href="cursosrapidos.php">
			
				<i class="fas fa-fw fa-bolt"></i>
      
                    <span>Cursos rápidos</span></a>
            </li>
			
			 <li class="nav-item">
                <a class="nav-link" href="prof.php">
			
				<i class="fas fa-fw fa-user-graduate"></i>
      
                    <span>Docentes</span></a>
            </li>
			<li class="nav-item">
                <a class="nav-link" href="cronograma.php">
			
				<i class="fas fa-fw fa-vote-yea"></i>
      
                    <span>Cronograma de aulas</span></a>
            </li>
			<li class="nav-item">
                <a class="nav-link" href="cursos.php">
			
				<i class="fas fa-fw fa-file-medical-alt"></i>
				
      
                    <span>Cursos</span></a>
            </li>
			<li class="nav-item">
                <a class="nav-link" href="turmas.php">
			
				<i class="fas fa-fw fa-file-medical-alt"></i>
				
      
                    <span>Turmas</span></a>
            </li>
			<li class="nav-item">
    <a class="nav-link" href="financeiro.php">
        <i class="fas fa-fw fa-money-bill-wave"></i>
        <span>Financeiro</span>
    </a>
</li>	           

            <!-- Divider -->
            <hr class="sidebar-divider d-none d-md-block">                

        </ul>

 </nav>
	
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
				<div class="d-none d-md-flex align-items-center gap-2">
						<img src="logo2.png" width="100" alt="Logo">
							<p class="text-navy fw-bold mb-0">Instituto Bruno Gaspar</p>
				</div>
				 
  <?php


mysqli_set_charset($conn, "utf8");

// Limite de registros por página
$limit = 25;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

$busca = $_GET['busca'] ?? '';
$buscacpf = $_GET['buscacpf'] ?? '';

$busca_escapado = mysqli_real_escape_string($conn, $busca);
$cpf_escapado = mysqli_real_escape_string($conn, $buscacpf);

// Consulta de contagem para paginação
$sqlCount = "SELECT COUNT(*) as total FROM tabaluno WHERE 1=1";
if (!empty($busca)) {
    $sqlCount .= " AND nomealuno LIKE '$busca%'";
}
if (!empty($buscacpf)) {
    $sqlCount .= " AND cpf LIKE '$buscacpf%'";
}
$resultCount = mysqli_query($conn, $sqlCount);
$rowCount = mysqli_fetch_assoc($resultCount);
$totalRegistros = $rowCount['total'];
$totalPages = ceil($totalRegistros / $limit);

// Consulta principal com limite e offset
$sql = "SELECT * FROM tabaluno WHERE 1=1";
if (!empty($busca)) {
    $sql .= " AND nomealuno LIKE '$busca%'";
}
if (!empty($buscacpf)) {
    $sql .= " AND cpf LIKE '$buscacpf%'";
}
$sql .= " ORDER BY nomealuno ASC LIMIT $limit OFFSET $offset";

$resultbusca = mysqli_query($conn, $sql);
if (!$resultbusca) {
    die("Erro na consulta: " . mysqli_error($conn));
}
?>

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
                    <!-- DataTales Example -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Painel de alunos cadastrados</h6>
								<div class="d-none d-lg-block">							
									<ul class="nav justify-content-end">  
									<div class="d-flex gap-3 align-items-center">
                <!-- Formulário de busca -->
                <form method="GET" action="<?php echo $_SERVER["PHP_SELF"]; ?>" class="d-flex gap-2" autocomplete="off">
                    <input type="text" name="busca" class="form-control form-control-sm" placeholder="Buscar pelo nome"
                           value="<?php echo htmlspecialchars($_GET['busca'] ?? ''); ?>" style="width: 200px;">
                    <input type="text" name="buscacpf" class="form-control form-control-sm" placeholder="Buscar pelo CPF"
                           value="<?php echo htmlspecialchars($_GET['buscacpf'] ?? ''); ?>" style="width: 150px;">
                    <button type="submit" name="filtrar" class="btn btn-primary btn-sm">Buscar</button>

                    <?php if (!empty($_GET['busca']) || !empty($_GET['buscacpf'])): ?>
                        <a href="<?php echo $_SERVER['PHP_SELF']; ?>" class="btn btn-secondary btn-sm">Limpar</a>
                    <?php endif; ?>
                </form>
									<li class="nav-item">
										<button type="button" class="btn btn-ligth" data-bs-toggle="modal" data-bs-target="#cadaluno"><img src="icones/add.png" width="30" title="Cadastrar aluno"></button>
									</li>									 
									</ul>
								</div> 
                       </div>
                        <div class="card-body">						
                            <div class="table-responsive">
                                <table class="table table-bordered table-sm table-striped" id="dataTable" width="100%" cellspacing="0" >
                                    <thead>
                                        <tr>
										<th class="bg-light" style="font-size: 12px; padding: 4px;">Matricula</th>
                                           <th class="bg-light" style="font-size: 12px; padding: 4px;">Name</th>
                                           <th class="bg-light" style="font-size: 12px; padding: 4px;">Curso</th>
										       <th class="bg-light" style="font-size: 12px; padding: 4px;">Turma</th> 
                                           <th class="bg-light" style="font-size: 12px; padding: 4px;">Email</th>
                                       
										    <th class="bg-light" style="font-size: 12px; padding: 4px;">Situação</th> 
										
                                        </tr>
                                    </thead>
                                  
                                    <tbody>
                                
			<?php while ($row = mysqli_fetch_assoc($resultbusca)) {
					$idaluno = $row['idaluno'];
					$nomealuno = $row['nomealuno'];
					$idcurso = $row['idcurso'];
					$curso = $row['curso'];
					$turno = $row['turno'];
					$turma = $row['turma'];
					$cpf = $row['cpf'];
					$rg = $row['rg'];
					$end = $row['endereco'];
					$bairro = $row['bairro'];
					$cidade = $row['cidade'];
					$cep = $row['cep'];
					$estado = $row['estado'];
					$nasc = $row['nasc'];
					$sexo = $row['sexo'];
					$fone = $row['fone'];
					$email = $row['email'];
					$cep = $row['cep'];
					$profissao = $row['profissao'];
					$estcivil = $row['estcivil'];
					$nat = $row['naturalidade'];
					$valorcurso = $row['valorcurso'];
					$filiacao = $row['filiacao'];
					$idturma = $row['idturma'];
					$turma = $row['turma'];
					$nasc_formatado = !empty($nasc) ? date('Y-m-d', strtotime($nasc)) : '';
					
				?>
            <tr>
				
                <?php
$fone = preg_replace('/\D/', '', $row['fone']); // remove tudo que não é número
$telefone_formatado = "55$fone"; // adiciona o DDI do Brasil
?>
<td class="text-small" style="color: navy; font-size: 10pt;mb-1"><?php echo ($row["idaluno"]); ?></td> 
<td class="text-small aluno-description" style="color: navy; font-size: 9pt;">
    <?php echo ($row["nomealuno"]); ?>
    <a href="https://wa.me/<?php echo $telefone_formatado; ?>" target="_blank"  
   rel="noopener noreferrer">
        <img src="icones/whatsapp.png" width="15" title="Chamar no WhatsApp">
    </a>
</td>

               
				<td class="text-small" style="color: navy; font-size: 10pt;mb-1">
					<?php echo htmlspecialchars($row["curso"]); ?>
				</td>
					<td class="text-small" style="color: navy; font-size: 10pt;mb-1"><?php echo ($row["turma"]); ?></td> 
             
                <td class="text-small" style="color: navy; font-size: 10pt;mb-1"><?php echo ($row["email"]); ?></td>
			
				<td class="text-small" style="color: navy; font-size: 10pt;mb-1"><?php echo ($row["status"]); ?></td> 
				<td>
				<button type="button" class="btn-sm border border-primary" data-bs-toggle="modal" 
				data-bs-target="#editaaluno"
				data-idaluno ="<?php echo $idaluno ; ?>" 
				data-nomealuno="<?php echo $nomealuno ; ?>"
				data-curso="<?php echo $curso ; ?>"
				data-turno="<?php echo $turno ; ?>"
				data-cpf="<?php echo $cpf ; ?>"
				data-rg="<?php echo $rg ; ?>"
				data-endereco="<?php echo $end ; ?>"
				data-bairro="<?php echo $bairro ; ?>"
				data-cidade="<?php echo $cidade ; ?>"
				data-estado="<?php echo $estado ; ?>"
				data-nascimento="<?php echo $nasc_formatado ; ?>"
				data-cep="<?php echo $cep ; ?>"
				data-estcivil="<?php echo $estcivil ; ?>"
				data-email="<?php echo $email ; ?>"
				data-fone="<?php echo $fone ; ?>"
				data-naturalidade="<?php echo $nat ; ?>"
				data-turma="<?php echo $turma ; ?>"
				data-idcurso="<?php echo $idcurso ; ?>"
				data-valor="<?php echo $valorcurso ; ?>"
				data-filiacao="<?php echo $filiacao ; ?>"
				data-sexo="<?php echo $sexo; ?>"
				data-idturma="<?php echo $idturma; ?>"
				data-turma="<?php echo $turma; ?>"
				data-profissao="<?php echo $profissao ; ?>">
				<img src="icones/editar.png" width="15" title="Editar aluno"></button>
							
	
</td>

				
				<!--Inicio financeiro-->
				<td><form method="post" action="indivfinanceiro.php">
				<input type="hidden" value="<?php echo $idaluno; ?>" name="idaluno">
				<input type="hidden" value="<?php echo $nomealuno; ?>" name="nomealuno">
				<input type="hidden" value="<?php echo $idcurso; ?>" name="idcurso">
				<input type="hidden" value="<?php echo $valorcurso; ?>" name="valorcurso">
				<input type="hidden" value="<?php echo $fone; ?>" name="fone">
				<input type="hidden" value="<?php echo $idturma; ?>" name="idturma">
				<button type="submit" class="btn btn-ligth btn-sm border border-primary"><img src="icones/finan.png" width="15" title="Financeiro"></button>
				</form>
				</td>	
				<!--final financeiro-->
				
				<td><form method="post" action="boletim.php">
				<input type="hidden" value="<?php echo $idaluno; ?>" name="idaluno">
				<input type="hidden" value="<?php echo $nomealuno; ?>" name="nomealuno">
				<input type="hidden" value="<?php echo $idcurso; ?>" name="idcurso">
				<input type="hidden" value="<?php echo $idturma; ?>" name="idturma">
					<input type="hidden" value="<?php echo $nasc; ?>" name="nasc">
				<button type="submit" class="btn btn-ligth btn-sm border border-primary">
				<img src="icones/boletim.png" width="15" title="avaliação">
				</button>
				</form>
				</td>				
							
				<td>
				<form method="post" action="excluir_aluno.php">
				<input type="hidden" value="<?php echo $idaluno; ?>" name="idaluno">
				<input type="hidden" value="<?php echo $nomealuno; ?>" name="nomealuno">
				<button type="submit" class="btn btn-ligth btn-sm border border-primary" onclick="confirmDelete(event);" ><img src="icones/delete.png" width="15" title="Excluir"></button>
				
				</form>
				</td>
				
				<!--botao status do aluno-->
				<td>				
				<button type="button" class="btn btn-ligth btn-sm border border-primary" data-bs-toggle="modal" data-bs-target="#situacaoalunos"
				data-idalunosit="<?php echo $idaluno;?>"
				>	
				
				<img src="icones/status.png" width="15" title="Situação do aluno"></button>				
				</td>
				
				
				<!--botao atestado matricula-->
			
				<td>				
				<button type="button" class="btn btn-ligth btn-sm border border-primary" data-bs-toggle="modal" data-bs-target="#declaracoes"
				data-idalunodec="<?php echo $idaluno;?>"
				data-idcursodec="<?php echo $idcurso;?>"
				data-nomealunodec="<?php echo $nomealuno;?>"
				data-cursodec="<?php echo $curso;?>"
				data-turnodec="<?php echo $turno;?>" >					
				<img src="icones/declaracao.png" width="15" title="declarações"></button>				
				</td>							
				<td><form method="post" action="historico.php">
				<input type="hidden" value="<?php echo $idaluno; ?>" name="idaluno">
				<input type="hidden" value="<?php echo $nomealuno; ?>" name="nomealuno">
				<input type="hidden" value="<?php echo $idcurso; ?>" name="idcurso">
				<input type="hidden" value="<?php echo $idturma; ?>" name="idturma">
					<input type="hidden" value="<?php echo $nasc; ?>" name="nasc">
				<button type="submit" class="btn btn-ligth btn-sm border border-primary">
				<img src="icones/boletim.png" width="15" title="histórico">
				</button>
				</form>
				</td>		
										
				</tr>		
				
			<?php } ?>										
                                    </tbody>
                                </table>							
                            </div>
                        </div>
						<!-- Paginação -->
						<div class="d-flex justify-content-center mt-3">
 <nav>
  <ul class="pagination justify-content-center">
    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
        <li class="page-item <?php echo $i === $page ? 'active' : ''; ?>">
            <a class="page-link" href="?page=<?php echo $i; ?>&busca=<?php echo urlencode($busca); ?>&buscacpf=<?php echo urlencode($buscacpf); ?>">
                <?php echo $i; ?>
            </a>
        </li>
    <?php endfor; ?>
  </ul>
</nav>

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
        $idcurso = $row['idcurso'];
        $valorcurso = $row['valorcurso'];		?>
    
    <option value="<?php echo $idcurso  ; ?>" data-valor="<?php echo $valorcurso; ?>"><?php echo $curso; ?></option>
    <?php } ?>

</select>
<input type="hidden" id="text" name="nomecurso">
<input type="hidden" id="vlcurso" name="valorcurso">
<script type="text/javascript">

    function update() {
    const select = document.getElementById('materia');
    const option = select.options[select.selectedIndex];
        document.getElementById('text').value = option.text;
		 // Atualiza o valor do curso
            const valorCurso = option.getAttribute('data-valor') || "";
            document.getElementById('vlcurso').value = valorCurso;
           }
</script>

</div>
 <!--select da turma-->
		 <div class="col-md-4">
    <label for="turma" class="form-label">Turma</label>
    <select id="turmaedt" name="turma" class="form-control" onchange="updateturma()">
        <option selected>Selecione...</option>
        <?php 
        $sqlturma = "SELECT * FROM turmas ORDER BY nometurma";
        $resturma = mysqli_query($conn, $sqlturma);
        while ($rowturma = mysqli_fetch_assoc($resturma)) {
            $turma = $rowturma['nometurma'];
            $idturma = $rowturma['idturma'];  
        ?>
            <option value="<?php echo $idturma; ?>"><?php echo $turma; ?></option>
        <?php } ?>
    </select>
    
    <input type="hidden" id="turmas" name="nometurma" >

    <script type="text/javascript">
        function updateturma() {
            const select = document.getElementById('turmaedt');
            const option = select.options[select.selectedIndex];
            document.getElementById('turmas').value = option.text;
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
            <label for="sexo" class="form-label">Sexo</label>
            <input type="text" class="form-control" id="sexo" name="sexo">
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
		   <div class="col-md-4">
            <label for="filiacao" class="form-label">Filiação</label>
            <input type="text" class="form-control" id="filiacao" value="" name="filiacao" >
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
       
        <button type="submit" class="btn btn-primary">Salvar</button>
		 <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
      </div>
	      </form>
    </div>
  </div>
</div>

<!--final do cadastro de alunos-->


<!--Inicio edição do cadastro de alunos-->
<div class="modal fade" id="editaaluno" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title fs-5" id="exampleModalLabel">Edição do cadastro</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form class="row g-3" method="POST" action ="processa_edicaoaluno.php">
		<input type="hidden" id="idaluno" name="idaluno" value="" >
          <div class="col-md-8">
            <label for="nome" class="form-label">Nome</label>
            <input type="text" class="form-control" id="nome" name="nomealuno" placeholder="Nome completo">
          </div>
		  
		  <!--select do curso-->
		 <div class="col-md-4">
            <label for="curso" class="form-label">Curso escolhido</label>
		<select id="cursoedt" name="curso" class="form-control" onchange="updateedicao()">
		 <option selected>Selecione...</option>
		<?php 
    $sql = "SELECT idcurso,valorcurso,nomecurso FROM cursos ORDER BY nomecurso";
    $res = mysqli_query($conn, $sql);
    while ($row = mysqli_fetch_assoc($res)) {
        $cursoedt = $row['nomecurso'];
        $idcursoedt = $row['idcurso'];
        $valorcursoedt = $row['valorcurso'];		?>
    
    <option value="<?php echo $idcursoedt  ; ?>" data-valoredt="<?php echo $valorcursoedt; ?>"><?php echo $cursoedt; ?></option>
    <?php } ?>

</select>
<input type="hidden" id="textedt" name="nomecurso">
<input type="hidden" id="vlcursoedt" name="valorcurso">
<script type="text/javascript">

    function updateedicao() {
    const select = document.getElementById('cursoedt');
    const option = select.options[select.selectedIndex];
        document.getElementById('textedt').value = option.text;
		 // Atualiza o valor do curso
            const valorCurso = option.getAttribute('data-valoredt') || "";
            document.getElementById('vlcursoedt').value = valorCurso;
           }
</script>

</div>

<!--select da turma-->
		 <div class="col-md-4">
    <label for="turmaaltera" class="form-label">Turma</label>
    <select id="turmaaltera" name="idturmaaltera" class="form-control" onchange="updateturma()">
        <option value="" selected></option>
        <?php 
        $sqlturmaaltera = "SELECT idturma,nometurma FROM turmas ORDER BY nometurma";
        $resturmaaltera = mysqli_query($conn, $sqlturmaaltera);
        while ($rowturmaaltera = mysqli_fetch_assoc($resturmaaltera)) {
            $turmaaltera = $rowturmaaltera['nometurma'];
            $idturmaaltera = $rowturmaaltera['idturma'];  
        ?>
            <option value="<?php echo $idturmaaltera; ?>"><?php echo $turmaaltera; ?></option>
        <?php } ?>
    </select>
    
    <input type="hidden" id="turmasaltera" name="nometurma" >

    <script type="text/javascript">
        function updateturma() {
            const select = document.getElementById('turmaaltera');
            const option = select.options[select.selectedIndex];
            document.getElementById('turmasaltera').value = option.text;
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
            <label for="sexo" class="form-label">Sexo</label>
			<select id="sexo" name="sexo" class="form-control" >
			<option value="Masculino">Masculino</option>
			<option value="Feminino">Feminino</option>
			<option value="Masculino">Outros</option>
			</select>
           
			
			
          </div>
          <div class="col-md-4">
            <label for="nascimento" class="form-label">Nascimento</label>
            <input type="date" class="form-control" id="nascimento" name="nascimento">
          </div>
		   <div class="col-md-4">
            <label for="naturalidade" class="form-label">Naturalidade</label>
            <input type="text" class="form-control" id="naturalidade" name="naturalidade" value="">
          </div>
		  <div class="col-md-4">
            <label for="estcivil" class="form-label">Est.Cívil</label>
            <input type="text" class="form-control" id="estcivil" name="estcivil" >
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
       
        <button type="submit" class="btn btn-primary">Salvar</button>
		 <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
      </div>
	      </form>
    </div>
  </div>
</div><!--Final edição dos alunos--->
			
    

    

   
  
  <!--Lista de status para o aluno--->
	
 <!-- Modal situação -->
<style>
  .modal-content {
    border-radius: 1rem;
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    border: none;
    animation: fadeInUp 0.3s ease-in-out;
  }

  @keyframes fadeInUp {
    from { transform: translateY(20px); opacity: 0; }
    to { transform: translateY(0); opacity: 1; }
  }

  .modal-header {
    border-bottom: none;
    padding-top: 1rem;
    padding-bottom: 0.5rem;
    justify-content: flex-end;
  }

  .modal-body {
    padding: 1.5rem;
    background-color: #f8f9fa;
    border-radius: 0 0 1rem 1rem;
  }

  .situacao-btn {
    transition: all 0.2s ease;
    font-weight: 500;
    border-radius: 10px;
  }

  .situacao-btn:hover {
    transform: scale(1.02);
    box-shadow: 0 0 0 0.15rem rgba(13, 110, 253, 0.25);
  }

  .modal-footer {
    border-top: none;
    padding: 1rem 1.5rem;
    background-color: #f8f9fa;
    border-radius: 0 0 1rem 1rem;
  }

  #selecionadoTexto {
    font-size: 0.9rem;
    margin-top: 0.75rem;
    text-align: center;
  }
</style>

<div class="modal fade" id="situacaoalunos" tabindex="-1" aria-labelledby="meuModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-sm">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
      </div>
      <form method="POST" action="situacaoalunos_atualiza.php">
        <input type="hidden" name="idaluno" id="idalunosit_input">
        <input type="hidden" name="situacao" id="situacaoSelecionada">

        <div class="modal-body">
          <h5 class="text-center mb-4 fw-bold text-primary">Selecione a Situação</h5>

          <div class="d-grid gap-2">
            <button type="button" class="btn btn-outline-info situacao-btn" data-value="Ativo">Ativo</button>
            <button type="button" class="btn btn-outline-warning situacao-btn" data-value="Trancado">Trancado</button>
            <button type="button" class="btn btn-outline-secondary situacao-btn" data-value="Tranferido">Transferido</button>
            <button type="button" class="btn btn-outline-danger situacao-btn" data-value="Cancelada">Cancelado</button>
			<button type="button" class="btn btn-outline-primary situacao-btn" data-value="Abandono">Abandono</button>
			<button type="button" class="btn btn-outline-warning situacao-btn" data-value="Desistente">Desistente</button>
          </div>

         
        </div>

        <div class="modal-footer">
          <button type="submit" class="btn btn-primary w-100">Salvar Situação</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!--<div class="modal fade" id="declaracoes" tabindex="-1" aria-labelledby="meuModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-sm">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
      </div>

      <div class="modal-body">
        <h5 class="text-center mb-4 fw-bold text-primary">Selecione a declaração</h5>
        <div class="d-grid gap-2">
          <form method="POST" action="atestadomatricula.php">
            <input type="hidden" name="idaluno" id="idalunodec_input">
            <input type="hidden" name="nomealuno" id="nomealunodec_input">
            <input type="hidden" name="curso" id="cursodec_input">
            <input type="hidden" name="turno" id="turnodec_input">

            <button type="submit" class="btn btn-ligth btn-sm border border-primary w-100">Atestado matrícula</button>
          </form>

          <form method="POST" action="cancelamento.php">
            <input type="hidden" name="idaluno" id="idalunodec_input2">
            <input type="hidden" name="nomealuno" id="nomealunodec_input2">
            <input type="hidden" name="curso" id="cursodec_input2">
            <input type="hidden" name="turno" id="turnodec_input2">

            <button type="submit" class="btn btn-ligth btn-sm border border-primary w-100">Cancelamento</button>
          </form>
		  
		  
          
      
        </div>
      </div>
    </div>
  </div>
</div>-->
<div class="modal fade" id="declaracoes" tabindex="-1" aria-labelledby="meuModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-sm">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
      </div>

      <form method="POST" id="formDeclaracao">
        <input type="hidden" name="idaluno" id="idalunodec_input">
        <input type="hidden" name="nomealuno" id="nomealunodec_input">
        <input type="hidden" name="curso" id="cursodec_input">
        <input type="hidden" name="turno" id="turnodec_input">

        <div class="modal-body">
          <h5 class="text-center mb-4 fw-bold text-primary">Selecione a declaração</h5>
          <div class="d-grid gap-2">
            <button type="button" class="btn btn-light btn-sm border border-primary w-100" data-action="atestadomatricula.php">Atestado matrícula</button>
            <button type="button" class="btn btn-light btn-sm border border-primary w-100" data-action="cancelamento.php">Cancelamento</button>
            <button type="button" class="btn btn-light btn-sm border border-primary w-100" data-action="estagio.php">Estágio técnico</button>
            <button type="button" class="btn btn-light btn-sm border border-primary w-100" data-action="transferencia.php">Transferência</button>
			 <button type="button" class="btn btn-light btn-sm border border-primary w-100" data-action="certificado.php">Certificado</button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>

<!--<script>
document.addEventListener('DOMContentLoaded', function () {
    // Preenche os inputs do modal ao abrir
    var declaracaoModal = document.getElementById('declaracoes');
    declaracaoModal.addEventListener('show.bs.modal', function (event) {
        var button = event.relatedTarget;
        var idAlunodec = button.getAttribute('data-idalunodec');
        var nomeAlunodec = button.getAttribute('data-nomealunodec');
        var cursoDec = button.getAttribute('data-cursodec');
        var turnoDec = button.getAttribute('data-turnodec');

        document.getElementById('idalunodec_input').value = idAlunodec;
        document.getElementById('nomealunodec_input').value = nomeAlunodec;
        document.getElementById('cursodec_input').value = cursoDec;
        document.getElementById('turnodec_input').value = turnoDec;
    });

    // Define ação do formulário dinamicamente
    document.querySelectorAll('#declaracoes [data-action]').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var form = document.getElementById('formDeclaracao');
            form.action = this.getAttribute('data-action');
            form.submit();
        });
    });
});
</script>-->
<script>
document.addEventListener('DOMContentLoaded', function () {

    // ================================
    // 1. Preenche os inputs ao abrir o modal
    // ================================
    var declaracaoModal = document.getElementById('declaracoes');
    declaracaoModal.addEventListener('show.bs.modal', function (event) {
        var button = event.relatedTarget;

        document.getElementById('idalunodec_input').value = button.getAttribute('data-idalunodec');
        document.getElementById('nomealunodec_input').value = button.getAttribute('data-nomealunodec');
        document.getElementById('cursodec_input').value = button.getAttribute('data-cursodec');
        document.getElementById('turnodec_input').value = button.getAttribute('data-turnodec');
    });

    // ================================
    // 2. Todos os botões enviam POST para o arquivo selecionado
    // ================================
    document.querySelectorAll('#declaracoes [data-action]').forEach(function(btn) {

        btn.addEventListener('click', function () {

            var acao = this.getAttribute('data-action');
            var form = document.getElementById('formDeclaracao');

            form.action = acao;    // define a página que vai receber
            form.method = "POST";  // força POST sempre
            form.submit();         // envia o formulário
        });

    });

});
</script>

<!-- Script para capturar clique nos botões -->

<script>
  document.querySelectorAll('.situacao-btn').forEach(function(btn) {
    btn.addEventListener('click', function() {
      // Marca o valor no input hidden
      document.getElementById('situacaoSelecionada').value = this.getAttribute('data-value');

      // Feedback visual: remove classe ativa dos outros botões
      document.querySelectorAll('.situacao-btn').forEach(b => b.classList.remove('active'));
      this.classList.add('active');

    });
  });
</script>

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



<!--edicao dos cadastros dos alunos--->
<script>
document.addEventListener("DOMContentLoaded", function () {
    var modalAluno = document.getElementById("editaaluno");

    modalAluno.addEventListener("show.bs.modal", function (event) {
        var button = event.relatedTarget;

        // Campos que têm o mesmo nome no data-* e no name
        var campos = [
            "idaluno", "nomealuno", "curso", "turno", "cpf", "rg", "endereco",
            "bairro", "cidade", "estado", "naturalidade", "nascimento", "cep",
            "estcivil", "email", "fone", "turma", "idcurso", "idturma",
            "valor", "filiacao", "sexo", "profissao"
        ];

        // Preenche todos os inputs do modal
        campos.forEach(function (campo) {
            var valor = button.getAttribute("data-" + campo);
            var input = modalAluno.querySelector("[name='" + campo + "']");
            if (input && valor !== null) {
                input.value = valor;
            }
        });

        // --- Seleção do Curso ---
        var nomeCurso = button.getAttribute("data-curso");
        var selectCurso = modalAluno.querySelector("#cursoedt");

        if (selectCurso && nomeCurso) {
            for (let option of selectCurso.options) {
                if (option.text.trim().toLowerCase() === nomeCurso.trim().toLowerCase()) {
                    option.selected = true;
                    break;
                }
            }

            const selectedOption = selectCurso.options[selectCurso.selectedIndex];
            if (document.getElementById('textedt')) {
                document.getElementById('textedt').value = selectedOption.text;
            }
            if (document.getElementById('vlcursoedt')) {
                document.getElementById('vlcursoedt').value = selectedOption.getAttribute('data-valoredt') || "";
            }
        }

        // --- Seleção da Turma ---
        var idTurma = button.getAttribute("data-idturma");
        var selectTurma = modalAluno.querySelector("#turmaaltera");

        if (selectTurma && idTurma) {
            for (let option of selectTurma.options) {
                if (option.value == idTurma) {
                    option.selected = true;
                    break;
                }
            }

            const selectedTurma = selectTurma.options[selectTurma.selectedIndex];
            if (document.getElementById('turmasaltera')) {
                document.getElementById('turmasaltera').value = selectedTurma.text;
            }
        }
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

<!--busca na página--------->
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
  // Capturar o evento de tecla pressionada
  document.addEventListener("keydown", function(event) {
    if (event.key === "Enter") {
      event.preventDefault(); // Impede a ação padrão (envio do formulário)
    }
  });
</script>

<!--Situacao do aluno--->
<script>
	document.addEventListener("DOMContentLoaded", function () {
    var addCursoModal = document.getElementById("situacaoalunos");

    addCursoModal.addEventListener("show.bs.modal", function (event) {
        var button = event.relatedTarget; // Botão que acionou o modal
        var idAlunosit = button.getAttribute("data-idalunosit"); // Obtém o idprof do botão

        // Define o valor do campo no modal
        document.getElementById("idalunosit_input").value = idAlunosit;
    });
});
</script>

<!--recolher o sider lateral esquerdo--->

<script>
document.addEventListener('DOMContentLoaded', function () {
  const toggleBtn = document.getElementById('sidebarToggle');
  if (toggleBtn) {
    toggleBtn.click(); // simula clique para retrair
  }
});
</script>
<script>
table td, table th {
  border: 1px solid #ccc;
}
table tr {
  border: none; /* evita borda duplicada */
}
</script>


<?php mysqli_close($conn);?>

</body>

</html>