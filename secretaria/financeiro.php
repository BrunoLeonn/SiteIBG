<?php
session_start();
include '../include.php';
mysqli_set_charset($conn, "utf8");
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

    <!-- Favicons -->
  <link href="logo2.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">
    <meta name="author" content="">

    <title>Controle Financeiro</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>



    <!-- Custom fonts for this template -->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">
    <!-- Custom styles for this template -->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">

    <!-- Custom styles for this page 
    <link href="vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">-->
	
	<style>
	html, body {
    background-color: white !important;
}

        .table-responsive {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }
    </style>
	
	 <style>
        /* Define a nova largura para a sidebar */
        .sidebar {
            width: 30px; /* Ajuste conforme necessário */
            min-width: 80px;
            transition: all 0.3s;
        }
        
        /* Ajuste quando recolhida */
        .sidebar.collapsed {
            width: 10px; 
            min-width: 30px;
        }

        /* Ajustar o conteúdo para evitar sobreposição */
        .content-wrapper {
            margin-left: 30px; /* Igual à largura da sidebar */
            transition: all 0.3s;
        }

        /* Quando a sidebar está recolhida */
        .content-wrapper.collapsed {
            margin-left: 10px;
        }

        /* Ícones centralizados quando sidebar estiver recolhida */
        .sidebar.collapsed .nav-item span {
            display: none;
        }
    </style>
	
	 
	



	
</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">
        <!-- Sidebar -->	
         <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion no-print" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.php">                
                <i class="fas fa-step-backward fa-sm fa-fw mr-2 text-gray-400" title="Retorne">
				</i><div class="sidebar-brand-text mx-3">Financeiro</div>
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
	
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">                 

                    <!-- Topbar Navbar -->
					 <h6 class="m-0 font-weight-bold text-primary">Controle de mensalidades</h6>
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
				
                  
 <div class="container"> <!-- Este container deve ser o mesmo usado para o restante da página -->

    <div class="row">
        <div class="col-12">

            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <div class="d-none d-lg-block">
                        <form method="GET" action="<?php echo $_SERVER["PHP_SELF"]; ?>" autocomplete="off">
                            <div class="row g-2 align-items-center">

                                <div class="col-md-4">
                                    <input type="text" id="busca" name="busca" class="form-control form-control-sm" placeholder="Buscar aluno" value="<?php echo htmlspecialchars($_GET['busca'] ?? ''); ?>">
                                </div>

                                <div class="col-md-2">
                                    <select id="statusFilter" name="buscastatus" class="form-control form-control-sm">
                                        <option value="">Todos os Status</option>
                                        <option value="Pago" <?php echo (($_GET['buscastatus'] ?? '') === 'Pago') ? 'selected' : ''; ?>>Pago</option>
                                        <option value="Pendente" <?php echo (($_GET['buscastatus'] ?? '') === 'Pendente') ? 'selected' : ''; ?>>Pendente</option>
                                    </select>
                                </div>
								<div class="col-md-2">
    <input type="date" id="data_inicio" name="data_inicio" class="form-control form-control-sm"
           value="<?php echo htmlspecialchars($_GET['data_inicio'] ?? ''); ?>">
</div>

<div class="col-md-2">
    <input type="date" id="data_fim" name="data_fim" class="form-control form-control-sm"
           value="<?php echo htmlspecialchars($_GET['data_fim'] ?? ''); ?>">
</div>


                                <div class="col-md-2 d-flex gap-2">
                                    <button type="submit" name="filtrar" class="btn btn-primary btn-sm">Buscar</button>

                                    <?php if (!empty($_GET['busca']) || !empty($_GET['buscastatus'])): ?>
                                        <a href="<?php echo $_SERVER['PHP_SELF']; ?>" class="btn btn-secondary btn-sm">Limpar</a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </form>

                        <?php if (!empty($_GET['busca']) || !empty($_GET['buscastatus'])): ?>
                            <div class="mt-2 text-muted small">
                                <strong>Filtros aplicados:</strong>
                                <?php
                                    if (!empty($_GET['busca'])) {
                                        echo 'Aluno: <em>' . htmlspecialchars($_GET['busca']) . '</em> ';
                                    }
                                    if (!empty($_GET['buscastatus'])) {
                                        echo 'Status: <em>' . htmlspecialchars($_GET['buscastatus']) . '</em>';
                                    }
                                ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

	
	    <?php
$limit = 25;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

$totalPages = 1; // Valor padrão


// Filtros vindos da URL
$busca = isset($_GET['busca']) ? mysqli_real_escape_string($conn, $_GET['busca']) : '';
$buscastatus = isset($_GET['buscastatus']) ? mysqli_real_escape_string($conn, $_GET['buscastatus']) : '';
$dataInicio = isset($_GET['data_inicio']) ? mysqli_real_escape_string($conn, $_GET['data_inicio']) : '';
$dataFim = isset($_GET['data_fim']) ? mysqli_real_escape_string($conn, $_GET['data_fim']) : '';

// Monta os filtros dinamicamente
$whereClauses = [];

if ($busca !== '') {
    $whereClauses[] = "nomealuno LIKE '$busca%'";
}
if ($buscastatus !== '') {
    $whereClauses[] = "status LIKE '$buscastatus%'";
}
if ($dataInicio !== '' && $dataFim !== '') {
    $whereClauses[] = "vencimento BETWEEN '$dataInicio' AND '$dataFim'";
}

// Se houver filtros, monta WHERE
$whereSQL = '';
if (!empty($whereClauses)) {
    $whereSQL = 'WHERE ' . implode(' AND ', $whereClauses);
}

// Contagem total com ou sem filtro
$sqlCount = "SELECT COUNT(*) AS total FROM tabfinanceiro $whereSQL";
$resultCount = mysqli_query($conn, $sqlCount);
$total = mysqli_fetch_assoc($resultCount)['total'];
$totalPages = max(1, ceil($total / $limit));

// Consulta principal
$sqlfinan = "SELECT * FROM tabfinanceiro $whereSQL 
             ORDER BY nparcela 
             LIMIT $limit OFFSET $offset";

$resultfinan = mysqli_query($conn, $sqlfinan);

// Totais para cálculos
$totalValor = 0;
$totalPago = 0;
$totalPendente = 0;

?>


        
    <div class="container" id="printArea">
<div class="print-header">
   <div class="d-none d-print-block my-3">
    <h3 style="text-align: center;">Relatório Financeiro</h3>
    <p style="text-align: center;">Data da Impressão: <?php echo date('d/m/Y'); ?></p>
	
</div>

<div class="print-separator"></div>
</div>
     <div class="table-responsive shadow-sm rounded">

        <table class="table table-sm table-bordered table-striped table-hover table-sm align-middle" width="100%" cellspacing="0" id="finanTable">
            <thead>
                <tr>
                    <th class="bg-light no-print" style="font-size: 14px; padding: 8px;">Aluno</th>
                    <th class="bg-light" style="font-size: 14px; padding: 8px;">N Parc</th>
                    <th class="bg-light" style="font-size: 14px; padding: 8px;">Valor</th>
                    <th class="bg-light" style="font-size: 14px; padding: 8px;">Vencimento</th>
                    <th class="bg-light" style="font-size: 14px; padding: 8px;">DT Pgto</th>
                    <th class="bg-light" style="font-size: 14px; padding: 8px;">Status</th>
                    
                    
                </tr>
            </thead>
            <tbody>
                <?php
                    while ($rowfinan = mysqli_fetch_assoc($resultfinan)) {
                    $idfinanceiro = $rowfinan['idfinanceiro'];
                    $vencimento = $rowfinan['vencimento'];
                    $status = $rowfinan['status'];
                    $nparcela = $rowfinan['nparcela'];
                    $vlparcela = $rowfinan['vlparcela'];
                    $idcurso = $rowfinan['idcurso'];
                    $idturma = $rowfinan['idturma'];
                    $datapgto = $rowfinan['datapgto'];
                    $tipobaixa = $rowfinan['tipobaixa'];
                    $data_brasil = date("d/m/Y", strtotime($vencimento));
                    $nomealuno = $rowfinan['nomealuno'];
					$vlpago = $rowfinan['valorpago'];
					$formapgto = $rowfinan['formapgto'];
					
					// Garantir que são numéricos
                    if (is_numeric($vlparcela)) {
                        $totalValor += $vlparcela;
                    }
                    if (!empty($vlpago) && is_numeric($vlpago)) {
                        $totalPago += $vlpago;
						
                    }
					 
                ?>
				
                    <tr>
				        <td class="finan-description text-black small no-print" style="color: navy; font-size: 9pt;"><?php echo $nomealuno; ?></td>
                        <td class="turma-description text-black small" style="color: navy; font-size: 9pt;"><?php echo $nparcela; ?></td>
                        <td class="text-black small" style="color: navy; font-size: 9pt;"><?php echo "R$ " . number_format($vlparcela, 2, ',', '.'); ?></td>
                        <td class="text-black small" style="color: navy; font-size: 9pt;"><?php echo $data_brasil; ?></td>
                        <td class="text-black small" style="color: navy; font-size: 9pt;">
                            <?php
                            if (!empty($datapgto)) {
                                echo date("d/m/Y", strtotime($datapgto)) . "<br>";
                            }
                            ?>
                            <span class="badge bg-primary no-print" style="font-size: 12px;"><?php echo $tipobaixa; ?></span>
                        </td>
                        <td class="text-primary small" style="color: navy; font-size: 9pt;">
                            <?php
                            // Conversão de datas para timestamps Unix
                            $hoje = date("Y-m-d");

                            // Exibe o status com base nas condições
                            if (strtolower($status) === "pago") {
                            ?>
                                <span class="badge bg-success" style="font-size: 12px;"><?php echo $status; ?></span>
                            <?php
                            } elseif (($status) === "Pendente" && ($vencimento) < ($hoje)) {
                                echo $status;
								
                            ?>
                                <span class="badge bg-danger" style="font-size: 12px;">Atrasado</span>
								<?php
                            } elseif (($status) === "Pendente" && ($vencimento) >= ($hoje)) {
                              echo $status;
								
                            ?>
                                
                            <?php
                            } else {
                                echo $status;
                            }
                            ?>
                        </td> 
						
</div>
						<!-- Início dos botões de ação -->
<td>
    <div class="d-flex flex-wrap gap-1 no-print"> <!-- Flex container com espaçamento -->

        <!-- Botão Baixar -->
       <!-- <button type="submit" class="btn btn-light btn-sm"
            data-bs-toggle="modal" data-bs-target="#receber" 
            data-idfinanceiro="<?= $idfinanceiro; ?>"
            data-valorcurso="<?= $vlparcela; ?>" 
            data-vencimento="<?= $vencimento; ?>" 
            data-status="<?= $status; ?>">
            <img src="icones/baixa.png" width="15" id="btnbaixar" title="Baixar parcela">
        </button>

        <!-- Script para desabilitar botão se estiver pago 
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                document.querySelectorAll("#btnbaixar").forEach(button => {
                    const status = button.closest('button').dataset.status;
                    if (status === "Pago") {
                        button.closest('button').disabled = true;
                        button.closest('button').style.opacity = 0.5;
                    }
                });
            });
        </script>-->

        <!-- Botão Excluir 
        <form method="post" action="excluir_mensalidade.php" onsubmit="return confirm('Tem certeza que deseja excluir esta mensalidade?');">
            <input type="hidden" name="idfinanceiro" value="<?= $idfinanceiro; ?>">
            <button type="submit" class="btn btn-light btn-sm">
                <img src="icones/delete.png" width="15" title="Excluir">
            </button>
        </form>-->

        <!-- Botão Editar 
        <button type="button" class="btn btn-light btn-sm">
            <img src="icones/editar.png" width="15" title="Descontos e edições">
        </button>-->

        <!-- Botão Recibo 
        <form method="POST" action="recibo.php">
            <input type="hidden" name="nomealuno" value="<?= $nomealuno; ?>">
            <input type="hidden" name="datapgto" value="<?= $datapgto; ?>">
            <input type="hidden" name="idcurso" value="<?= $idcurso; ?>">
            <input type="hidden" name="nparcela" value="<?= $nparcela; ?>">
            <input type="hidden" name="valorpago" value="<?= $vlpago; ?>">
            <input type="hidden" name="formapgto" value="<?= $formapgto; ?>">
            <input type="hidden" name="idfinan" value="<?= $idfinanceiro; ?>">
            <button type="submit" class="btn btn-light btn-sm">
                <img src="icones/declaracao.png" width="15" title="Recibo">
            </button>-->
        </form>

        <!-- Botão Estornar 
        <form method="post" action="estornar_pagamentogeral.php">
            <input type="hidden" name="idfinanceiro" value="<?= $idfinanceiro; ?>">
            <input type="hidden" name="filtro_aluno" value="<?= htmlspecialchars($_GET['busca'] ?? '') ?>">
            <input type="hidden" name="filtro_status" value="<?= htmlspecialchars($_GET['buscastatus'] ?? '') ?>">
            <button type="submit" class="btn btn-light btn-sm"
                onclick="return confirm('Tem certeza que deseja estornar este pagamento?');">
                <img src="icones/reverse.png" width="15" title="Estornar">
            </button>-->
        </form>

    </div>
</td>

                    </tr>
                <?php } ?>
								
            
        		
		</tbody>
</table>

<div class="print-footer">


  <div class="text-start my-2 d-none">
    <span id="aluno" class="fw-semibold"><?php echo $nomealuno; ?></span>
  </div>
<!-- Wrapper para alinhar à direita -->
<div class="d-flex justify-content-end w-100 no-print">

  <!-- Cards de Totais como grupo único -->
  <div class="input-group mb-3 mt-4 shadow-sm rounded overflow-auto w-auto">

    <!-- Total Parcelas -->
    <span class="input-group-text bg-light bg-opacity-10 text-primary fw-semibold" style="min-width: 160px;">
      Total Parcelas: <span class="ms-2">R$ <?php echo number_format($totalValor, 2, ',', '.'); ?></span>
    </span>

    <!-- Total Pago -->
    <span class="input-group-text bg-light bg-opacity-10 text-success fw-semibold" style="min-width: 160px;">
      Total Pago: <span class="ms-2">R$ <?php echo number_format($totalPago, 2, ',', '.'); ?></span>
    </span>

    <!-- Total Pendente -->
    <span class="input-group-text bg-light bg-opacity-10 text-danger fw-semibold" style="min-width: 180px;">
      Total Pendente: 
      <span class="ms-2">
        R$ <?php 
          $totalPendente = $totalValor - $totalPago;
          echo number_format($totalPendente, 2, ',', '.'); 
        ?>
      </span>
    </span>


  </div>
  </div><!--termino dos totais visual-->
  
  <div class="d-none d-print-block" style="margin-top: 20px; font-size: 12pt;">
  <strong>Total Parcelas:</strong> R$ <?php echo number_format($totalValor, 2, ',', '.'); ?> &nbsp;&nbsp;
  <strong>Total Pago:</strong> R$ <?php echo number_format($totalPago, 2, ',', '.'); ?> &nbsp;&nbsp;
  <strong>Total Pendente:</strong> R$ <?php echo number_format($totalValor - $totalPago, 2, ',', '.'); ?>
</div>
</div>


</div><!--final do printarea--->
<div class="d-flex justify-content-end  no-print p-1">
<div>
  <button class="btn btn-primary btn-sm" onclick="printFinanceiro()">Imprimir</button>
 
</div>
</div>
</div>

		<?php if ($totalPages > 1): ?>
    <nav aria-label="Page navigation">
        <ul class="pagination justify-content-center mt-3 no-print">
            <?php
            $queryString = http_build_query([
                'busca' => $busca,
                'buscastatus' => $buscastatus
            ]);

            for ($i = 1; $i <= $totalPages; $i++):
                $active = ($i == $page) ? 'active' : '';
                echo "<li class='page-item $active'>
                        <a class='page-link' href='?page=$i&$queryString'>$i</a>
                      </li>";
            endfor;
            ?>
        </ul>
    </nav>
<?php endif; ?>		
    </div>
	
</div>             
	
                    </div>	<!--final container fluid-->
				</div><!--final id content-->
				
				<footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy;  2025</span>
                    </div>
                </div>
            </footer>
            <!-- End of Footer -->
            </div><!--final content-wrapper-->      

            <!-- Footer -->
            

        </div><!--final wraper-->
    

 
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>    
	
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.10.25/js/jquery.dataTables.min.js"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.25/css/jquery.dataTables.min.css">


<!-- MODAL DE PAGAMENTO -->
<div class="modal fade" id="receber" tabindex="-1" aria-labelledby="modalPagamentoLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalPagamentoLabel">Registrar Pagamento</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="formPagamento" method="post" action="atualizar_pagamento.php">
                    <input type="hidden" id="idfinanceiro" name="idfinanceiro">
                    <input type="hidden" id="dataVencimento" name="vencimento">
                     <input type="hidden" id="idaluno" name="idaluno">
					 <input type="hidden" id="nomealuno" name="nomealuno">
					 
                    <div class="row gy-4">
                        <div class="col-md-6">
                            <label class="form-label">Data do Pagamento</label>
                            <input type="date" id="dataPagamento" name="dataPagamento" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Valor Parcela</label>
                            <input type="text" id="valorOriginal" name="valorparcela" class="form-control" readonly>
                        </div>
						
                    </div>

                    <div class="row gy-5">
                        <div class="col-md-4">
                            <label class="form-label">Atraso</label>
                            <input type="number" id="diasAtraso"  name="diasAtraso" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Juros</label>
                            <input type="text" id="valorJuros" name="juros" class="form-control" readonly>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Multa</label>
                            <input type="text" id="valorMulta" class="form-control" readonly>
                        </div>
                    </div>

                    <div class="row gy-5">
                        <div class="col-md-4">
                            <label class="form-label">Valor Total Devido</label>
                            <input type="text" id="valorDevido" class="form-control" name="valordevido" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Forma de Pagamento</label>
                            <select id="formaPagamento" name="formaPagamento" class="form-control" required>
                                <option value="Dinheiro">Dinheiro</option>
                                <option value="Pix">Pix</option>
                                <option value="Cartão">Cartão</option>
                                <option value="Boleto">Boleto</option>
                            </select>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-md-12 text-end">
                            <button type="submit" class="btn btn-success">Confirmar</button>
                        </div>
                    </div>
					<input type="hidden" name="busca" value="<?= $_GET['busca'] ?? '' ?>">
					<input type="hidden" name="buscastatus" value="<?= $_GET['buscastatus'] ?? '' ?>">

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


<script>

document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("formPagamento");
    const dataPagamento = document.getElementById("dataPagamento");
    const valorOriginalInput = document.getElementById("valorOriginal");
    const diasAtraso = document.getElementById("diasAtraso");
    const valorJuros = document.getElementById("valorJuros");
    const valorMulta = document.getElementById("valorMulta");
    const valorDevido = document.getElementById("valorDevido");
    const vencimentoInput = document.getElementById("dataVencimento");
    const idFinanceiroInput = document.getElementById("idfinanceiro");
	 
	 
    const MULTA = 0.02; // 2% de multa fixa
    const JUROS_DIARIO = 0.00033; // 0.033% ao dia

    let dataVencimento = null;

    document.getElementById("receber").addEventListener("show.bs.modal", function (event) {
        let button = event.relatedTarget;
        let idFinanceiro = button.getAttribute("data-idfinanceiro");
        let valorBase = parseFloat(button.getAttribute("data-valorcurso")) || 0;
        let dataVencimentoStr = button.getAttribute("data-vencimento"); // Capturando string da data

        if (!dataVencimentoStr || dataVencimentoStr.trim() === "") {
            console.error("Erro: Data de vencimento não encontrada!");
            return;
        }

        // 🔹 Convertendo `dataVencimentoStr` para formato `YYYY-MM-DD`
        let partesData = dataVencimentoStr.split("/"); // Se vier no formato DD/MM/YYYY
        if (partesData.length === 3) {
            dataVencimentoStr = `${partesData[2]}-${partesData[1]}-${partesData[0]}`; // Convertendo para YYYY-MM-DD
        }

        // Criando um objeto Date no formato correto
        dataVencimento = new Date(dataVencimentoStr + "T00:00:00");

        console.log("Data de Vencimento Original:", button.getAttribute("data-vencimento"));
        console.log("Data de Vencimento Convertida:", dataVencimento.toISOString());

        // Preenchendo os campos do modal
        idFinanceiroInput.value = idFinanceiro;
        vencimentoInput.value = dataVencimentoStr; // Mantendo no formato YYYY-MM-DD
        valorOriginalInput.value = valorBase.toFixed(2);

        // Atualizar valores ao mudar a data de pagamento
        dataPagamento.addEventListener("change", function () {
            let dataPagStr = this.value;
            let valorBase = parseFloat(valorOriginalInput.value) || 0;
            let dataPag = new Date(dataPagStr + "T00:00:00");
            calcularValores(valorBase, dataVencimento, dataPag);
        });

        // 🔹 **Executa o cálculo imediatamente ao abrir o modal**
        calcularValores(valorBase, dataVencimento, hoje);
    });

    // Recalcula sempre que a data de pagamento for alterada
    dataPagamento.addEventListener("change", function () {
        let dataPagStr = this.value; // Captura a string no formato YYYY-MM-DD
        let valorBase = parseFloat(valorOriginalInput.value) || 0;

        if (!dataVencimento) {
            console.error("Erro: Data de vencimento não carregada!");
            return;
        }

        // Criando um objeto Date corretamente
        let dataPag = new Date(dataPagStr + "T00:00:00");

        console.log("Data de Pagamento Convertida:", dataPag.toISOString());

        calcularValores(valorBase, dataVencimento, dataPag);
    });

    function calcularValores(valorBase, dataVencimento, dataPag) {
        // 🔹 Normalizando as datas para evitar problemas de fuso horário
        let vencimentoSemHora = new Date(dataVencimento.getFullYear(), dataVencimento.getMonth(), dataVencimento.getDate());
        let pagamentoSemHora = new Date(dataPag.getFullYear(), dataPag.getMonth(), dataPag.getDate());

        // 🔹 Calculando a diferença de dias corretamente
        let diferencaDias = Math.max(0, Math.floor((pagamentoSemHora - vencimentoSemHora) / (1000 * 60 * 60 * 24)));

        console.log("Data Vencimento Formatada:", vencimentoSemHora);
        console.log("Data Pagamento Formatada:", pagamentoSemHora);
        console.log("Dias de Atraso Calculado:", diferencaDias);

        // Preenchendo os campos com os cálculos
        diasAtraso.value = diferencaDias;
        let multaCalculada = diferencaDias > 0 ? valorBase * MULTA : 0;
        let jurosCalculado = diferencaDias > 0 ? valorBase * JUROS_DIARIO * diferencaDias : 0;
        let totalDevido = valorBase + multaCalculada + jurosCalculado;

        valorJuros.value = jurosCalculado.toFixed(2);
        valorMulta.value = multaCalculada.toFixed(2);
        valorDevido.value = totalDevido.toFixed(2);
    }
});




</script>

<!--recibo-->

<script>
document.getElementById("formPagamento").addEventListener("submit", function (event) {
    event.preventDefault(); // Impede o envio imediato do formulário

    let form = this;
    let data = new FormData(form);

    let params = new URLSearchParams();
    for (let pair of data) {
        params.append(pair[0], pair[1]);
    }

    let confirmacao = confirm("Deseja imprimir o recibo agora?");
    
    if (confirmacao) {
        // 🔹 Redireciona para a página de impressão com os valores do formulário
        window.open("recibo.php?" + params.toString(), "_blank");
    }

    // 🔹 Continua o envio do formulário normalmente após a confirmação
    form.submit();
});
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
   
    const turmaFilter = document.getElementById('turmaFilter');
    
    function filterTable() {
        const alunoValue = alunoFilter.value.toLowerCase();
        const turmaValue = turmaFilter.value.toLowerCase();
        const tableRows = document.querySelectorAll('#finanTable tbody tr');

        tableRows.forEach(row => {
        
            const turmaDescriptionElement = row.querySelector('.turma-description');

          
            const turmaText = turmaDescriptionElement ? turmaDescriptionElement.textContent.toLowerCase() : '';

            // Exibe a linha se ambas as condições forem atendidas
            if (alunoText.includes(alunoValue) && turmaText.includes(turmaValue)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }

   
    turmaFilter.addEventListener('input', filterTable);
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

<!--area de impressão-->

<script>
function printFinanceiro() {
    var printContent = document.getElementById("printArea").innerHTML;
    var printWindow = window.open('', '_blank', 'width=800,height=600');
   
	// Captura o nome do primeiro aluno
    const alunoNome = document.getElementById('aluno');

    printWindow.document.write(`
        <html>
            <head>
                <title>Impressão - Relatório Financeiro</title>
				                  

                <style>
  @media print {
    body {
      font-family: 'Segoe UI', 'Arial', sans-serif;
      font-size: 11pt;
      color: #333;
      background: #fff;
    }

    .no-print {
      display: none !important;
    }

    .print-header {
      text-align: center;
      margin-bottom: 30px;
    }

    .print-header h2 {
      margin: 0;
      font-size: 22pt;
      font-weight: bold;
      color: #222;
    }

    .print-header p {
      margin: 4px 0 0 0;
      font-size: 11pt;
      color: #666;
    }

    .print-separator {
      height: 4px;
      background: linear-gradient(to right, #007bff, #28a745, #dc3545);
      border-radius: 5px;
      margin: 10px auto 30px;
      width: 90%;
    }

    table {
      width: 95%;
      border-collapse: collapse;
      margin: 0 auto 25px;
      font-size: 10.5pt;
    }

    th, td {
      border: 1px solid #999;
      padding: 10px 8px;
      text-align: left;
    }

    th {
      background-color: #f0f0f0;
      color: #222;
      font-weight: bold;
      font-size: 11pt;
    }

    tr:nth-child(even) td {
      background-color: #f9f9f9;
    }

    tr:hover td {
      background-color: #e6f7ff;
    }

    .print-footer {
      text-align: center;
      font-size: 10pt;
      margin-top: 30px;
      color: #777;
    }

    @page {
      size: A4;
      margin: 15mm 20mm 20mm 20mm;
    }
  }
</style>


            </head>
            <body onload="window.print(); window.close();">
			
                ${printContent}
            </body>
        </html>
    `);

    printWindow.document.close();
  printWindow.focus();
  printWindow.print();
}
</script>

<?php mysqli_close($conn);?>

</body>

</html>