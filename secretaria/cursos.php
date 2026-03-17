<?php
session_start();
include '../include.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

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

   
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Cursos </title>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">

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
                <i class="fas fa-step-backward fa-sm fa-fw mr-2 text-gray-400" title="Retorne"></i><div class="sidebar-brand-text mx-3">Cursos</div>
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

// Consulta para contagem de registros
$sqlCount = "SELECT COUNT(*) AS total FROM cursos ";
$resultCount = mysqli_query($conn, $sqlCount);
$total = $resultCount ? mysqli_fetch_assoc($resultCount)['total'] : 0;

// Consulta para buscar registros
$sqlbusca = "SELECT * FROM cursos ";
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
                          <h6 class="m-0 font-weight-bold text-primary">Gerenciar Cursos</h6>

<ul class="nav nav-tabs mt-3" id="myTab" role="tablist">
    
    <!-- Aba Cursos Regulares -->
    <li class="nav-item" role="presentation">
        <button class="nav-link active" id="cursos-tab" data-bs-toggle="tab"
            data-bs-target="#cursos" type="button" role="tab">Cursos</button>
    </li>

    <!-- Aba Cursos Rápidos -->
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="rapidos-tab" data-bs-toggle="tab"
            data-bs-target="#cursosrapidos" type="button" role="tab">Cursos Rápidos</button>
    </li>

</ul>

<div class="tab-content" id="myTabContent">

    <!-- ⭐⭐⭐ ABA 1 — CURSOS NORMAIS ⭐⭐⭐ -->
    <div class="tab-pane fade show active p-3" id="cursos" role="tabpanel">

        <!-- Busca + Botão -->
        <div class="d-flex justify-content-between mb-3">
            <input type="text" id="buscaCursos" class="form-control"
                placeholder="Buscar cursos..." style="max-width: 300px">

            <button type="button" class="btn btn-primary"
                data-bs-toggle="modal" data-bs-target="#cadcurso"><img src="icones/add.png" width="30" title="Cadastrar curso">
              
            </button>
        </div>

        <!-- Tabela de cursos -->
        <table class="table table-bordered table-sm">
            <thead>
                <tr>
                    <th>Curso</th>
                    <th colspan="4" class="text-center">Ações</th>
                </tr>
            </thead>
            <tbody id="listaCursos">
                <?php while ($row = mysqli_fetch_assoc($resultbusca)) {
                    $idcurso = $row['idcurso'];
                    $nomecurso = $row['nomecurso'];
                    $valorcurso = $row['valorcurso'];
                ?>
                <tr>
                    <td class="curso-item"><?= $nomecurso ?></td>

                    <!-- Collapse -->
                    <td>
                        <button class="btn btn-light" type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#collapse-<?= $idcurso ?>">
                            +
                        </button>
                    </td>

                    <!-- Disciplinas -->
                    <td>
                        <button class="btn btn-light"
                                data-idcurso="<?= $idcurso ?>"
                                onclick="abrirModal(this)"
                                data-bs-toggle="modal" data-bs-target="#disciplinas">
                            <img src="icones/boletim.png" width="20">
                        </button>
                    </td>

                    <!-- Turmas -->
                    <td>
                        <button class="btn btn-light" data-bs-toggle="modal"
                            data-idprof="<?= $idcurso ?>" data-bs-target="#addturma">
                            <img src="icones/class.png" width="20">
                        </button>
                    </td>

                    <!-- Editar -->
                    <td>
                        <button class="btn btn-light edit-curso"
                            data-idcursoedt="<?=$idcurso;?>"
                            data-nomecurso="<?=$nomecurso;?>"
                            data-valorcurso="<?=$valorcurso;?>"
                            data-bs-toggle="modal" data-bs-target="#edicao">
                            <img src="icones/editar.png" width="20">
                        </button>
                    </td>

                    <!-- Excluir -->
                    <td>
                        <form method="post" action="excluir_curso.php"
                              onsubmit="return confirm('Excluir este curso?');">
                            <input type="hidden" name="idcurso" value="<?=$idcurso?>">
                            <button class="btn btn-light">
                                <img src="icones/delete.png" width="20">
                            </button>
                        </form>
                    </td>
                </tr>

                <!-- Collapse Disciplinas -->
                <tr class="collapse" id="collapse-<?= $idcurso ?>">
                    <td colspan="6">
                        <div class="card card-body">
                            <ul class="list-group">
                                <?php
                                $q = mysqli_query($conn, "SELECT * FROM disciplinas WHERE idcurso='$idcurso'");
                                if (mysqli_num_rows($q) == 0) {
                                    echo "<li class='list-group-item'>Nenhuma disciplina cadastrada.</li>";
                                } else {
                                    while ($d = mysqli_fetch_assoc($q)) {
                                ?>
                                <li class="list-group-item d-flex justify-content-between">
                                    <?= $d['nomedisciplina'] ?>

                                    <form method="post" action="excluir_disciplina.php">
                                        <input type="hidden" name="iddisc" value="<?= $d['iddisciplina'] ?>">
                                        <button class="btn btn-outline-light btn-sm">
                                            <img src="icones/excluedisc.png" width="20">
                                        </button>
                                    </form>
                                </li>
                                <?php }} ?>
                            </ul>
                        </div>
                    </td>
                </tr>

                <?php } ?>
            </tbody>
        </table>

    </div> <!-- fim da aba cursos -->


    <!-- ⭐⭐⭐ ABA 2 — CURSOS RÁPIDOS ⭐⭐⭐ -->
    <div class="tab-pane fade p-3" id="cursosrapidos" role="tabpanel">

        <!-- Busca + botão -->
        <div class="d-flex justify-content-between mb-3">
            <input type="text" id="buscaRapidos" class="form-control"
                placeholder="Buscar cursos rápidos..." style="max-width: 300px">

            <button class="btn btn-success" data-bs-toggle="modal"
                data-bs-target="#cadCursoRapido">
                + Adicionar Curso Rápido
            </button>
        </div>

        <?php
        $sqlRap = "SELECT * FROM cursos WHERE tipocurso='rapido' ORDER BY nomecurso";
        $resRap = mysqli_query($conn, $sqlRap);
        ?>

        <table class="table table-bordered table-sm">
            <thead>
                <tr>
                    <th>Curso</th>
                    <th width="120px">Ações</th>
                </tr>
            </thead>

            <tbody id="listaRapidos">
                <?php while ($r = mysqli_fetch_assoc($resRap)) { ?>
                <tr>
                    <td class="rapido-item"><?= $r['nomecurso']; ?></td>

                    <td>
                        <button class="btn btn-light btn-sm"
                            data-bs-toggle="modal"
                            data-id="<?= $r['idcurso']; ?>"
                            data-nome="<?= $r['nomecurso']; ?>"
                            data-bs-target="#editCursoRapido">
                            <img src="icones/editar.png" width="20">
                        </button>

                        <form method="post" action="excluir_curso_rapido.php"
                              style="display:inline"
                              onsubmit="return confirm('Excluir curso rápido?');">
                            <input type="hidden" name="idcurso" value="<?= $r['idcurso']; ?>">
                            <button class="btn btn-light btn-sm">
                                <img src="icones/delete.png" width="20">
                            </button>
                        </form>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>

    </div> <!-- fim aba cursos rápidos -->

</div> <!-- tab-content -->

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

   
	
<!-- Cadastro de Cursos -->
<div class="modal fade" id="cadcurso" tabindex="-1" aria-labelledby="cadCursoLabel" aria-hidden="true">
  <div class="modal-dialog modal-md">
    <div class="modal-content shadow-lg border-0">

      <!-- Cabeçalho -->
      <div class="modal-header bg-primary text-white">
        <h4 class="modal-title" id="cadCursoLabel">Cadastro de Curso</h4>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <!-- Corpo -->
      <div class="modal-body">

        <form class="row g-3" method="POST" action="processa_curso.php">

          <!-- Nome do curso -->
          <div class="col-12">
            <label class="form-label fw-semibold">Nome do Curso</label>
            <input type="text" class="form-control" name="nomecurso" placeholder="Ex: Técnico em Enfermagem" required>
          </div>

          <!-- Valor -->
          <div class="col-md-6">
            <label class="form-label fw-semibold">Valor</label>
            <input type="text" class="form-control" name="valorcurso" placeholder="Ex: 1500,00">
          </div>

          <!-- Carga horária -->
          <div class="col-md-6">
            <label class="form-label fw-semibold">Carga Horária (horas)</label>
            <input type="number" class="form-control" name="cargahor" placeholder="Ex: 40" min="1" required>
          </div>
		<input type="hidden" name="tipo" value="Normal" >
      </div>

      <!-- Rodapé -->
      <div class="modal-footer">
        <button type="submit" class="btn btn-success px-4">Salvar</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
      </div>

        </form>

    </div>
  </div>
</div>

<!--Final do cadastro de cursos--->

<!-- MODAL: CADASTRAR CURSO RÁPIDO -->
<div class="modal fade" id="cadCursoRapido" tabindex="-1" aria-labelledby="cadCursoRapidoLabel" aria-hidden="true">
  <div class="modal-dialog modal-md">
    <div class="modal-content shadow-lg border-0">

      <!-- Cabeçalho -->
      <div class="modal-header bg-success text-white">
        <h4 class="modal-title" id="cadCursoRapidoLabel">Cadastrar Curso Rápido</h4>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <!-- Corpo -->
      <div class="modal-body">

        <form class="row g-3" method="POST" action="processa_curso.php">

          <!-- Tipo do Curso (oculto, usado no PHP) -->
          <input type="hidden" name="tipocurso" value="rapido">

          <!-- Nome do curso -->
          <div class="col-12">
            <label class="form-label fw-semibold">Nome do Curso</label>
            <input type="text" class="form-control" name="nomecurso" placeholder="Ex: Primeiros Socorros" required>
          </div>

          <!-- Valor -->
          <div class="col-md-6">
            <label class="form-label fw-semibold">Valor</label>
            <input type="text" class="form-control" name="valorcurso" placeholder="Ex: 120,00">
          </div>

          <!-- Carga horária -->
          <div class="col-md-6">
            <label class="form-label fw-semibold">Carga Horária (horas)</label>
            <input type="number" class="form-control" name="cargahor" placeholder="Ex: 8" min="1" required>
          </div>
<input type="hidden" name="tipo" value="rapido" >
      </div>

      <!-- Rodapé -->
      <div class="modal-footer">
        <button type="submit" class="btn btn-success px-4">Salvar</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
      </div>

        </form>

    </div>
  </div>
</div>


<!--Inicio cadastro de turmas -->

<div class="modal fade" id="addturma" tabindex="-1" aria-labelledby="meuModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="meuModalLabel">Associar turmas ao Curso</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="formCurso" action="processa_turmas_cursos.php" method="post">
                    <input type="hidden" id="idprof" name="idprof" value="">

                    <div id="cursoContainer">
                        <div class="curso-item">
                            <label for="curso" class="form-label">Turmas</label>
                            <select name="curso[]" class="form-control" onchange="atualizarNomeCurso(this)">
                                <option selected>Selecione...</option>
                                <?php 
                                include '../include.php'; 
                                $sql = "SELECT * FROM turmas ORDER BY nometurma";
                                $res = mysqli_query($conn, $sql);
                                while ($row = mysqli_fetch_assoc($res)) {
                                    echo utf8_encode ('<option value="' . $row['idturma'] . '" data-nometurma="' . $row['nometurma'] . '">' . $row['nometurma'] . '</option>' );
                                }
                                ?>
                            </select>
                            <input type="hidden" name="nometurma[]" value="">
                        </div>
                    </div>

                    <button type="button" class="btn btn-primary mt-3" id="adicionarTurma">Adicionar Turma</button>

                    <div class="modal-footer">
                        <button type="submit" class="btn btn-sm btn-success">Salvar</button>
                        <button type="button" class="btn btn-sm btn-danger" data-bs-dismiss="modal">Fechar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function atualizarNomeCurso(selectElement) {
        let selectedOption = selectElement.options[selectElement.selectedIndex];
        let nomeTurma = selectedOption.getAttribute("data-nometurma");
        let hiddenInput = selectElement.parentElement.querySelector('input[type="hidden"]');
        hiddenInput.value = nomeTurma || '';
    }

    document.getElementById('adicionarTurma').addEventListener('click', function() {
        let container = document.getElementById('turmaContainer');
        let newField = document.createElement('div');
        newField.classList.add('turma-item', 'mt-2');
        newField.innerHTML = `
            <label for="turma" class="form-label">Turma</label>
            <select name="turma[]" class="form-control" onchange="atualizarNomeCurso(this)">
                <option selected>Selecione...</option>
                <?php 
                $res = mysqli_query($conn, "SELECT * FROM turmas ORDER BY nometurma");
                while ($row = mysqli_fetch_assoc($res)) {
                    echo '<option value="' . $row['idturma'] . '" data-nometurma="' . $row['nometurma'] . '">' . $row['nometurma'] . '</option>';
                }
                ?>
            </select>
            <input type="hidden" name="nometurma[]" value="">
        `;
        container.appendChild(newField);
    });
</script>

<!--final do cadastro de turmas --->

<!-- Modal -->

<div class="modal fade" id="disciplinas" tabindex="-1" aria-labelledby="meuModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="meuModalLabel">Componente curricular</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="formCurso" action="processa_disciplina.php" method="post">
                    <input type="hidden" id="idcurso" name="idcurso" value="">
                    <div id="disciplinasContainer">
                        <div class="mb-3 disciplina-item">
                            <div class="col-md-12">
                                <label for="nome" class="form-label">Nome da disciplina</label>
                                <input type="text" class="form-control" name="nomedisciplina[]" required>
                            </div>
                        </div>
                    </div>
                   
                    <div class="modal-footer">
					 <button type="button" class="btn btn-primary" id="adicionarDisciplina">Adicionar</button>
                        <button type="submit" class="btn btn-success">Salvar</button>
                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Fechar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>



<!-- Modal de Edição de Cursos -->

<div class="modal fade" id="edicao" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h3 class="modal-title fs-5">Editar Curso</h3>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
		

      </div>
      <div class="modal-body">
        <form class="row g-3" method="post" action="processa_edicaocurso.php">
          <input type="hidden" id="idcursoedt" name="idcurso" value="">

          <div class="col-md-8">
            <label for="nomecurso" class="form-label">Nome do Curso</label>
            <input type="text" class="form-control" id="nomecurso" name="nomecurso" value="">
          </div>

          <div class="col-md-4">
            <label for="valorcurso" class="form-label">Valor</label>
            <input type="text" class="form-control" id="valorcurso" name="valorcurso" value="">
          </div>

          <div class="col-12">
            <label class="form-label">Disciplinas do Curso</label>
            <div class="card p-3">
              <ul class="list-group" id="listaDisciplinas">
                <?php 
                $sqldisc = "SELECT * FROM disciplinas WHERE idcurso = '$idcurso'";
                $resdisc = mysqli_query($conn, $sqldisc);

                while ($rowdisc = mysqli_fetch_assoc($resdisc)) {
                    $nomedisc = utf8_encode($rowdisc['nomedisciplina']);
                    $iddisciplina = $rowdisc['iddisciplina'];
                ?>
                <li class="list-group-item d-flex align-items-center justify-content-between">
                  <input type="text" name="nomedisc[]" value="<?= $nomedisc; ?>" class="form-control border-0 flex-grow-1">
                  <input type="hidden" name="iddisciplina[]" value="<?= $iddisciplina; ?>">
                  <button type="button" class="btn btn-outline-ligth btn-sm  ms-2 remove-disciplina" data-id="<?= $iddisciplina; ?>">
                    <i class="bi bi-x"></i>
                  </button>
                </li>
                <?php } ?>
              </ul>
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
    <script src="js/demo/datatables-demo.js"></script>



<!-- Script para adicionar novos campos -->
<script>
    document.getElementById('adicionarDisciplina').addEventListener('click', function() {
        let container = document.getElementById('disciplinasContainer');
        let newField = document.createElement('div');
        newField.classList.add('mb-3', 'disciplina-item');
        newField.innerHTML = `
            <div class="col-md-12">
                <label for="nome" class="form-label">Nome da disciplina</label>
                <input type="text" class="form-control" name="nomedisciplina[]" required>
            </div>
        `;
        container.appendChild(newField);
    });
</script>




    <style>
        .modal-header {
            /* background-color: #003366; Azul-marinho */
            color: #003366;
        }
        .modal-body {
            background-color: #f5f5f5; /* Cinza-claro */
        }
        
        .form-label {
            color: #003366; /* Azul-marinho */
        }
        .form-control {
            border-radius: 8px;
        }
    </style>
    

	
<script>
function abrirModal(button) {
    // Obter o ID do curso do atributo data-idcurso
    const idCurso = button.getAttribute('data-idcurso');

    // Definir o valor do campo oculto no modal
    document.getElementById('idcurso').value = idCurso;

    // Opcional: Exibir o ID no console para debug
    console.log("ID do Curso:", idCurso);
}

</script>
<script>
// Ajustar rolagem ao abrir ou fechar o colapso
document.querySelectorAll('[data-bs-toggle="collapse"]').forEach(button => {
    button.addEventListener('click', function () {
        const targetId = this.getAttribute('data-bs-target');
        const targetElement = document.querySelector(targetId);

        if (targetElement) {
            // Adiciona evento para quando o colapso termina de abrir
            targetElement.addEventListener('shown.bs.collapse', () => {
                this.scrollIntoView({ behavior: 'smooth', block: 'center' });
            });

            // Adiciona evento para quando o colapso termina de fechar
            targetElement.addEventListener('hidden.bs.collapse', () => {
                this.scrollIntoView({ behavior: 'smooth', block: 'center' });
            });
        }
    });
});
</script>
<script>

document.addEventListener('DOMContentLoaded', function () {
    document.getElementById('searchInput').addEventListener('input', function () {
        const searchValue = this.value.toLowerCase();
        const tableRows = document.querySelectorAll('#dataTable tbody tr');

        tableRows.forEach(row => {
            const descriptionElement = row.querySelector('.curso-description');
            if (descriptionElement) {
                const description = descriptionElement.textContent.toLowerCase();
                row.style.display = description.includes(searchValue) ? '' : 'none';
            }
        });
    });
});
</script>

<script>

document.addEventListener("DOMContentLoaded", function() {
    var modalEdicao = document.getElementById("edicao");
    modalEdicao.addEventListener("show.bs.modal", function(event) {
        var button = event.relatedTarget; // Botão que acionou o modal
        var idcurso = button.getAttribute("data-idcursoedt");
        var nomecurso = button.getAttribute("data-nomecurso");
		 var valorcurso = button.getAttribute("data-valorcurso");

        // Preenchendo os campos do modal
        document.getElementById("idcursoedt").value = idcurso;
        document.getElementById("nomecurso").value = nomecurso;
		 document.getElementById("valorcurso").value = valorcurso;
		 
		 console.log(idcurso);
    });
});
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
  const toggleBtn = document.getElementById('sidebarToggle');
  if (toggleBtn) {
    toggleBtn.click(); // simula clique para retrair
  }
});
</script>

<script>
document.getElementById('buscaCursos').addEventListener('input', function () {
    const termo = this.value.toLowerCase();
    document.querySelectorAll('#listaCursos .curso-item').forEach(el => {
        const linha = el.closest('tr');
        linha.style.display = el.textContent.toLowerCase().includes(termo) ? '' : 'none';
    });
});

document.getElementById('buscaRapidos').addEventListener('input', function () {
    const termo = this.value.toLowerCase();
    document.querySelectorAll('#listaRapidos .rapido-item').forEach(el => {
        const linha = el.closest('tr');
        linha.style.display = el.textContent.toLowerCase().includes(termo) ? '' : 'none';
    });
});
</script>

</body>

</html>