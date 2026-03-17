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


// Se o idaluno vier via POST, atualiza a sessão
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['idaluno'])) {
    $_SESSION['idaluno'] = $_POST['idaluno'];
}
$idaluno = $_SESSION['idaluno'] ?? null;

$sqlaluno = "Select nomealuno,valorcurso,fone,idcurso,idturma From tabaluno Where idaluno = '$idaluno' ";
$resaluno= mysqli_query($conn,$sqlaluno);

$rowaluno = mysqli_fetch_assoc($resaluno);
$nomealuno = $rowaluno['nomealuno'];
$valorcurso = $rowaluno['valorcurso'];
$fone = $rowaluno['fone'];
$idcurso = $rowaluno['idcurso'];
$idturma = $rowaluno['idturma'];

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
	
	<?php if(isset($_SESSION['erro'])): ?>
<div class="alert alert-danger">
    <?= $_SESSION['erro']; unset($_SESSION['erro']); ?>
</div>
<?php endif; ?>

<?php if(isset($_SESSION['sucesso'])): ?>
<div class="alert alert-success">
    <?= $_SESSION['sucesso']; unset($_SESSION['sucesso']); ?>
</div>
<?php endif; ?>

</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="alunos.php">                
                <i class="fas fa-step-backward fa-sm fa-fw mr-2 text-gray-400" title="Retorne"></i>
				<div class="sidebar-brand-text mx-3">Financeiro</div>
            </a> 

                         

            <!-- Divider -->
            <hr class="sidebar-divider d-none d-md-block">

            <!-- Sidebar Toggler (Sidebar) -->
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle" ></button>
            </div>	
			
        </ul>
	
     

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
                                <a class="dropdown-item" href="index.php">
                                    <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                                   Retornar ao cadastro
                                </a>                                
                                
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="#" data-toggle="modal" data-target="../logout.php">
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
                            <h6 class="m-0 font-weight-bold text-primary">Controle de mensalidades individual</h6>
								<div class="d-none d-lg-block">							
									<ul class="nav justify-content-end">  
									<li class="nav-item">
										<button type="button" class="btn btn-ligth" 
										data-idaluno="<?php echo $idaluno;?>"
										data-idcurso = "<?php echo $idcurso;?>"
										data-idturma = "<?php echo $idturma;?>"
										data-bs-toggle="modal" data-bs-target="#mensalidadeModal"><img src="icones/add.png" width="30" title="Gerar financeiro"></button>
									</li>									 
									</ul>
								</div>
<?php echo "Aluno : " . $nomealuno; ?>  
<a href="https://wa.me/+55<?php echo $fone; ?>" target="_blank">
    <img src="icones/whatsapp.png" width="15" title="Chamar no WhatsApp">
</a>								
                       </div>
				</div>	   
					   
                        <!--<div class="card-body">-->						
                            <div class="table-responsive">
							<table class="table table-sm table-bordered  table-striped"  id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                                                              
                                            <th class="bg-light" style="font-size: 14px; padding: 8px;">N Parc</th>
											<th class="bg-light" style="font-size: 14px; padding: 8px;">Valor</th>
                                            <th class="bg-light" style="font-size: 14px; padding: 8px;">Vencimento</th>  
											<th class="bg-light" style="font-size: 14px; padding: 8px;">DT Pgto</th>  	
											<th class="bg-light" style="font-size: 14px; padding: 8px;">Status</th> 											
                                        </tr>
                                    </thead>
                                  
                                  <tbody>			  
	

								  
<?php 
// Consulta para buscar registros
$sqlfinan = "SELECT * FROM tabfinanceiro WHERE idaluno = '$idaluno' ORDER BY vencimento ";
$resultfinan = mysqli_query($conn, $sqlfinan);

while ($rowfinan = mysqli_fetch_assoc($resultfinan)) {
    $idfinanceiro = $rowfinan['idfinanceiro'];
    $vencimento = date('Y-m-d', strtotime($rowfinan['vencimento']));
    $status = $rowfinan['status'];
    $nparcela = $rowfinan['nparcela'];
    $vlparcela = $rowfinan['vlparcela'];
	$idcurso = $rowfinan['idcurso'];
	$idturma = $rowfinan['idturma'];
	$datapgto = $rowfinan['datapgto'];
	$tipobaixa = $rowfinan['tipobaixa'];
	$data_brasil = date("d/m/Y", strtotime($vencimento));
	$valorpago = $rowfinan['valorpago'];
	$formapgto = $rowfinan['formapgto'];
?>
<tr>
     <td class="finan-description text-black small" style="color: navy; font-size: 9pt;"><?php echo $nparcela; ?></td>
    <td class="finan-description text-black small" style="color: navy; font-size: 9pt;"><?php echo "R$ " . number_format($vlparcela, 2, ',', '.'); ?></td>
    <td class="finan-description text-black small" style="color: navy; font-size: 9pt;"><?php echo $data_brasil; ?></td>
    <td class="finan-description text-black small" style="color: navy; font-size: 10pt;">
                            <?php
                            if (!empty($datapgto)) {
                                echo date("d/m/Y", strtotime($datapgto)) . "<br>";
                            }
                            ?>
                            <span class="badge bg-primary" style="font-size: 10px;"><?php echo $tipobaixa; ?></span>
                        </td>


	
				<td class="finan-description text-black small" style="color: navy; font-size: 9pt;">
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
    
	<!--botao do financeiro-->
<td>
<div class="btn-toolbar mb-3" role="toolbar" aria-label="Toolbar with button groups">
  <div class="btn-group me-2" role="group" aria-label="First group">
  
  
  <form method="POST" id="formPagamento" action="">
            <button type="button" class="btn btn-light btn-sm" 
                data-bs-toggle="modal" 
                data-bs-target="#receber"
                data-idfinanceiro="<?php echo $idfinanceiro; ?>"
                data-valorcurso="<?php echo $vlparcela; ?>"
                data-vencimento="<?php echo $vencimento; ?>"
				data-status="<?php echo $status; ?>"
				data-idaluno ="<?php echo $idaluno; ?>"
				data-nomealuno="<?php echo $nomealuno; ?>"
				>
                <img src="icones/baixa.png" width="15" id="btnbaixar"  title="Baixar parcela" >
            </button>
  </form>
		</td>
		<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Seleciona todos os botões que possuem o id 'btnbaixar'
        document.querySelectorAll("#btnbaixar").forEach(button => {
            var status = button.closest('button').getAttribute("data-status"); // Pega o status do atributo data-status

            // Se o status for "Pago", desabilita o botão
            if (status === "Pago") {
                button.closest('button').disabled = true; // Desabilita o botão inteiro
                button.closest('button').style.opacity = 0.5; // Torna o botão visualmente mais claro para indicar que está desabilitado
            }
        });
    });
</script>



	<td>
   <form method="post" action="excluir_mensalidadeind.php" onsubmit="return confirm('Tem certeza que deseja excluir esta mensalidade?');">
    <input type="hidden" value="<?php echo $idfinanceiro; ?>" name="idfinanceiro">
    <button type="submit" class="btn btn-light btn-sm">
        <img src="icones/delete.png" width="15" title="Excluir">
    </button>
</form>

		</td>	
			<td>
   
<!-- Botão Editar Pagamento -->
<button type="button" 
        class="btn btn-light btn-sm"
        data-bs-toggle="modal"
        data-bs-target="#editarPagamentoModal"
        data-idfinanceiro="<?= $idfinanceiro ?>"
        data-idaluno="<?= $idaluno ?>"
        data-nomealuno="<?= $nomealuno ?>"
        data-valorparcela="<?= $vlparcela ?>"
        data-vencimento="<?= $vencimento ?>"
        data-datapgto="<?= $datapgto ?>"
        data-formapgto="<?= $formapgto ?>"
        title="Editar pagamento">
  <img src="icones/editar.png" width="15">
</button>


			</td>
				<td>
       <!-- Botão Recibo -->
        <form method="POST" action="reciboind.php">
			 <input type="hidden" name="idaluno" value="<?= $idaluno ?>">
            <input type="hidden" name="nomealuno" value="<?= $nomealuno; ?>">
            <input type="hidden" name="datapgto" value="<?= $datapgto; ?>">
            <input type="hidden" name="idcurso" value="<?= $idcurso; ?>">
            <input type="hidden" name="nparcela" value="<?= $nparcela; ?>">
            <input type="hidden" name="valorpago" value="<?= $valorpago; ?>">
            <input type="hidden" name="formapgto" value="<?= $formapgto; ?>">
            <input type="hidden" name="idfinan" value="<?= $idfinanceiro; ?>">
            <button type="submit" class="btn btn-light btn-sm">
                <img src="icones/declaracao.png" width="15" title="Recibo">
            </button>
        </form>
			</td>
			
			<td>
<form method="post" action="estornar_pagamento.php" style="display:inline;">
    <input type="hidden" name="idfinanceiro" value="<?= $idfinanceiro; ?>">
    <button type="submit" class="btn btn-light btn-sm"
        onclick="return confirm('Tem certeza que deseja estornar este pagamento?');">
        <img src="icones/reverse.png" width="15" title="Estornar">
    </button>
</form>


			</td>
    

  </div>

</tr>  
<?php } ?>										
</tbody>

                                </table>
								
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
	


<!-- Modal -->
<div class="modal fade" id="mensalidadeModal" tabindex="-1" aria-labelledby="mensalidadeModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="mensalidadeModalLabel">Gerar Mensalidades</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>
            <div class="modal-body">
			
                <form id="mensalidadeForm" method="post" action="gerar_financeiro.php">
				<input type="hidden" name="idaluno" value="<?php echo $idaluno; ?>"  >
				<input type="hidden" name="idcurso" value="<?php echo $idcurso; ?>"  >
				<input type="hidden" name="idturma" value="<?php echo $idturma; ?>"  >
				
				
                    <div class="mb-2">
                        <label for="nomealuno" class="form-label">Nome do Aluno</label>
                        <input type="text" class="form-control" id="nomealuno" name="nomealuno"value="<?php echo $nomealuno;?>" required>
                  
                    <div class="mb-2">
                        <label for="valorcurso" class="form-label">Valor do Curso (R$)</label>
                        <input type="number" class="form-control" id="valorcurso" name="valorcurso" value="<?php echo $valorcurso;?>" step="0.01" required>
                    </div>
                    <div class="mb-2">
                        <label for="qtdeparcelas" class="form-label">Quantidade de Parcelas</label>
                        <input type="data" class="form-control" id="qtdeparcelas" name="qtdeparcelas" min="1" required>
                    </div>
					<div class="mb-2">
                        <label for="vencimento" class="form-label">Vencimento</label>
                        <input type="date" class="form-control" id="vencimento" name="vencimento" min="1" required>
                    </div>
                    <button type="submit" class="btn btn-success w-50 mt-2" >Gerar Parcelas</button>
					
                </form>

                <!-- Tabela de Parcelas -->
                
            </div>
            <div class="modal-footer">
               <!-- <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                <button type="submit" class="btn btn-primary">Salvar</button>-->
            </div>
        </div>
    </div>
</div>
</div>

<!-- MODAL DE PAGAMENTO -->
<div class="modal fade" id="receber" tabindex="-1" aria-labelledby="modalPagamentoLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalPagamentoLabel">Registrar Pagamento</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="formPagamento" method="post" action="atualizar_pagamentoind.php">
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
					<div class="col-md-3">
						<label class="form-label">Desconto</label>
							<input type="number" id="valorDesconto" name="desconto" class="form-control"  >
					</div>
                        <div class="col-md-3">
                            <label class="form-label">Total</label>
                            <input type="text" id="valorDevido" class="form-control" name="valordevido" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Forma de Pagamento</label>
                            <select id="formaPagamento" name="formaPagamento" class="form-control" required>
                                <option value="Dinheiro">Dinheiro</option>
                                <option value="Pix">Pix</option>
                                <option value="Cartão">Cartão</option>
                                <option value="Boleto">Boleto</option>
								<option value="Abonado">Abonado</option>
                            </select>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-md-12 text-end">
                            <button type="submit" class="btn btn-success">Confirmar</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


<!-- MODAL EDITAR PAGAMENTO -->
<div class="modal fade" id="editarPagamentoModal" tabindex="-1" aria-labelledby="editarPagamentoModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="editarPagamentoModalLabel">Editar Pagamento</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
      </div>

      <div class="modal-body">
        <form id="formEditarPagamento" method="post" action="atualizar_pagamento_edit.php">
          <input type="hidden" id="edit_idfinanceiro" name="idfinanceiro">
          <input type="hidden" id="edit_dataVencimento" name="vencimento">
          <input type="hidden" id="edit_idaluno" name="idaluno">
          <input type="hidden" id="edit_nomealuno" name="nomealuno">

          <!-- Data e Valor -->
          <div class="row gy-4">
            <div class="col-md-6">
              <label class="form-label">Data do Pagamento</label>
              <input type="date" id="edit_dataPagamento" name="dataPagamento" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Valor Parcela</label>
              <input type="text" id="edit_valorOriginal" name="valorparcela" class="form-control" readonly>
            </div>
          </div>

          <!-- Atraso / Juros / Multa -->
          <div class="row gy-5">
            <div class="col-md-4">
              <label class="form-label">Atraso</label>
              <input type="number" id="edit_diasAtraso" name="diasAtraso" class="form-control">
            </div>
            <div class="col-md-4">
              <label class="form-label">Juros</label>
              <input type="text" id="edit_valorJuros" name="juros" class="form-control" readonly>
            </div>
            <div class="col-md-4">
              <label class="form-label">Multa</label>
              <input type="text" id="edit_valorMulta" name="multa" class="form-control" readonly>
            </div>
          </div>

          <!-- Desconto / Total / Forma de Pagamento -->
          <div class="row gy-5">
            <div class="col-md-3">
              <label class="form-label">Desconto</label>
              <input type="number" id="edit_valorDesconto" name="desconto" class="form-control">
            </div>
            <div class="col-md-3">
              <label class="form-label">Total</label>
              <input type="text" id="edit_valorDevido" name="valordevido" class="form-control" readonly>
            </div>
            <div class="col-md-6">
              <label class="form-label">Forma de Pagamento</label>
              <select id="edit_formaPagamento" name="formaPagamento" class="form-control" required>
                <option value="Dinheiro">Dinheiro</option>
                <option value="Pix">Pix</option>
                <option value="Cartão">Cartão</option>
                <option value="Boleto">Boleto</option>
                <option value="Abonado">Abonado</option>
              </select>
            </div>
          </div>

          <div class="row mt-4">
            <div class="col-md-12 text-end">
              <button type="submit" class="btn btn-success">Salvar</button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>


<script>
document.addEventListener("DOMContentLoaded", function () {
  const MULTA = 0.02;
  const JUROS_DIARIO = 0.00033;

  const modal = document.getElementById("editarPagamentoModal");

  modal.addEventListener("show.bs.modal", function (event) {
    const button = event.relatedTarget;

    // Dados do botão
    const idfinanceiro = button.getAttribute("data-idfinanceiro");
    const idaluno = button.getAttribute("data-idaluno");
    const nomealuno = button.getAttribute("data-nomealuno");
    const valorparcela = parseFloat(button.getAttribute("data-valorparcela")) || 0;
    const datapgto = button.getAttribute("data-datapgto");
    const vencimento = button.getAttribute("data-vencimento");
    const formapgto = button.getAttribute("data-formapgto");

    // Campos do modal
    const idInput = document.getElementById("edit_idfinanceiro");
    const alunoInput = document.getElementById("edit_idaluno");
    const nomeInput = document.getElementById("edit_nomealuno");
    const vencInput = document.getElementById("edit_dataVencimento");
    const dataInput = document.getElementById("edit_dataPagamento");
    const valorInput = document.getElementById("edit_valorOriginal");
    const atrasoInput = document.getElementById("edit_diasAtraso");
    const jurosInput = document.getElementById("edit_valorJuros");
    const multaInput = document.getElementById("edit_valorMulta");
    const descInput = document.getElementById("edit_valorDesconto");
    const totalInput = document.getElementById("edit_valorDevido");
    const formaSelect = document.getElementById("edit_formaPagamento");

    // Preenche campos
    idInput.value = idfinanceiro;
    alunoInput.value = idaluno;
    nomeInput.value = nomealuno;
    vencInput.value = vencimento;
    dataInput.value = datapgto;
    valorInput.value = valorparcela.toFixed(2);
    formaSelect.value = formapgto || "Dinheiro";

    // Inicializa cálculo
    calcular();

    // Eventos de recalcular
    dataInput.addEventListener("change", calcular);
    descInput.addEventListener("input", calcular);

    function calcular() {
      if (!dataInput.value || !vencimento) return;
      const dataVenc = new Date(vencimento);
      const dataPag = new Date(dataInput.value);
      const diff = Math.floor((dataPag - dataVenc) / (1000 * 60 * 60 * 24));
      const dias = Math.max(0, diff);
      atrasoInput.value = dias;

      const multa = dias > 0 ? valorparcela * MULTA : 0;
      const juros = dias > 0 ? valorparcela * JUROS_DIARIO * dias : 0;
      const desconto = parseFloat(descInput.value) || 0;

      let total = valorparcela + multa + juros - desconto;
      if (total < 0) total = 0;

      multaInput.value = multa.toFixed(2);
      jurosInput.value = juros.toFixed(2);
      totalInput.value = total.toFixed(2);
    }
  });
});
</script>




<script>
document.addEventListener("DOMContentLoaded", function () {
    // === Constantes ===
    const MULTA = 0.02;          // 2% de multa fixa
    const JUROS_DIARIO = 0.00033; // 0.033% ao dia

    // === Elementos do formulário ===
    const form = document.getElementById("formPagamento");
    const dataPagamento = document.getElementById("dataPagamento");
    const valorOriginalInput = document.getElementById("valorOriginal");
    const diasAtraso = document.getElementById("diasAtraso");
    const valorJuros = document.getElementById("valorJuros");
    const valorMulta = document.getElementById("valorMulta");
    const valorDevido = document.getElementById("valorDevido");
    const vencimentoInput = document.getElementById("dataVencimento");
    const idFinanceiroInput = document.getElementById("idfinanceiro");
    const idAlunoInput = document.getElementById("idaluno");
    const nomeAlunoInput = document.getElementById("nomealuno");
    const valorDescontoInput = document.getElementById("valorDesconto");

    let dataVencimento = null;

    // === Abre o modal e carrega os dados ===
    document.getElementById("receber").addEventListener("show.bs.modal", function (event) {
        const button = event.relatedTarget;

        // Captura atributos
        const idFinanceiro = button.getAttribute("data-idfinanceiro");
        const valorBase = parseFloat(button.getAttribute("data-valorcurso")) || 0;
        let dataVencimentoStr = button.getAttribute("data-vencimento");
        const idAluno = button.getAttribute("data-idaluno") || "";
        const nomeAluno = button.getAttribute("data-nomealuno") || "";

        // Converte data (DD/MM/AAAA → YYYY-MM-DD)
        let partesData = dataVencimentoStr.split("/");
        if (partesData.length === 3) {
            dataVencimentoStr = `${partesData[2]}-${partesData[1]}-${partesData[0]}`;
        }

        // Define data de vencimento
        dataVencimento = new Date(dataVencimentoStr + "T00:00:00");

        // Preenche os campos do modal
        idFinanceiroInput.value = idFinanceiro;
        vencimentoInput.value = dataVencimentoStr;
        valorOriginalInput.value = valorBase.toFixed(2);

        if (idAlunoInput) idAlunoInput.value = idAluno;
        if (nomeAlunoInput) nomeAlunoInput.value = nomeAluno;
        if (valorDescontoInput) valorDescontoInput.value = 0;

        // Cálculo inicial
        const hoje = new Date();
        calcularValores(valorBase, dataVencimento, hoje);
    });

    // === Recalcula ao alterar a data de pagamento ===
    dataPagamento.addEventListener("change", function () {
        const valorBase = parseFloat(valorOriginalInput.value) || 0;
        const dataPag = new Date(this.value + "T00:00:00");
        calcularValores(valorBase, dataVencimento, dataPag);
    });

    // === Recalcula ao alterar o desconto ===
    if (valorDescontoInput) {
        valorDescontoInput.addEventListener("input", function () {
            const valorBase = parseFloat(valorOriginalInput.value) || 0;
            const dataPagStr = dataPagamento.value;
            if (!dataPagStr || !dataVencimento) return;

            const dataPag = new Date(dataPagStr + "T00:00:00");
            calcularValores(valorBase, dataVencimento, dataPag);
        });
    }

    // === Função de cálculo de valores ===
    function calcularValores(valorBase, dataVencimento, dataPag) {
        const venc = new Date(dataVencimento.getFullYear(), dataVencimento.getMonth(), dataVencimento.getDate());
        const pag = new Date(dataPag.getFullYear(), dataPag.getMonth(), dataPag.getDate());

        const dias = Math.max(0, Math.floor((pag - venc) / (1000 * 60 * 60 * 24)));
        diasAtraso.value = dias;

        const multa = dias > 0 ? valorBase * MULTA : 0;
        const juros = dias > 0 ? valorBase * JUROS_DIARIO * dias : 0;
        const desconto = parseFloat(valorDescontoInput.value) || 0;

        let total = valorBase + multa + juros - desconto;
        if (total < 0) total = 0;

        valorMulta.value = multa.toFixed(2);
        valorJuros.value = juros.toFixed(2);
        valorDevido.value = total.toFixed(2);
    }
});
</script>

<script>
document.addEventListener("DOMContentLoaded", function() {
    // força a sidebar iniciar recolhida
    const wrapper = document.getElementById("accordionSidebar");
    const body = document.body;
    
    // o tema usa .toggled no body ou no wrapper pai
    // dependendo da versão do SB Admin
    if (!body.classList.contains('sidebar-toggled')) {
        body.classList.add('sidebar-toggled');
    }
    if (!wrapper.classList.contains('toggled')) {
        wrapper.classList.add('toggled');
    }
});
</script>





<?php mysqli_close($conn);?>
</body>

</html>