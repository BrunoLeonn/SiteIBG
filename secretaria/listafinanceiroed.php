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

    
    <title>Financeiro</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom fonts for this template -->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

<!-- Bootstrap CSS -->
<link rel="stylesheet" href="js/bootstrap.min.css">

<!-- Bootstrap JavaScript -->
<script src="js/bootstrap.bundle.min.js"></script>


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
                <i class="fas fa-step-backward fa-sm fa-fw mr-2 text-gray-400" title="Retorne"></i>
				<div class="sidebar-brand-text mx-3">Financeiro</div>
            </a> 
			<a class="sidebar-brand d-flex align-items-center justify-content-center" href="estatistica_financeiro.php">                
         				<div class="sidebar-brand-text mx-3">Estatisticas</div>
            </a> 
                        

            <!-- Divider -->
            <hr class="sidebar-divider d-none d-md-block">

            <!-- Sidebar Toggler (Sidebar) -->
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>
			
        </ul>
	
        <!-- End of Sidebar -->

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
<?php 
// Definir charset para a conexão MySQL
mysqli_set_charset($conn, "utf8");

// Definir quantos registros exibir por página
$limite = 25;

// Obter a página atual (se não definida, começar da página 1)
$pagina_atual = isset($_GET['pagina']) ? (int) $_GET['pagina'] : 1;
$offset = ($pagina_atual - 1) * $limite;

// Consulta para buscar o total de registros
$total_registros_query = "SELECT COUNT(*) AS total FROM tabfinanceiro";
$total_result = mysqli_query($conn, $total_registros_query);
$total_row = mysqli_fetch_assoc($total_result);
$total_registros = $total_row['total'];

// Calcular o total de páginas necessárias
$total_paginas = ceil($total_registros / $limite);

// Consulta paginada para buscar os registros financeiros
$sqlfinan = "SELECT * FROM tabfinanceiro ORDER BY vencimento LIMIT $limite OFFSET $offset";
$resultfinan = mysqli_query($conn, $sqlfinan);
?>
                <!-- Begin Page Content 
                <div class="container-fluid">-->
                    <!-- DataTales Example -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Controle financeiro - Contas a receber</h6>
								<div class="d-none d-lg-block">							
									<ul class="nav justify-content-end">
									<li><nav class="navbar">
										<input type="text" id="searchInput" class="form-control mb-3" placeholder="Buscar aluno..." style="width: 300px;" autocomplete="off">
										</nav>
									</li>
									<li class="nav-item">
										<button type="button" class="btn btn-ligth" 										
										data-bs-toggle="modal" data-bs-target="#mensalidadeModal_"><img src="icones/add.png" width="30" title="Gerar financeiro"></button>
									</li>									 
									</ul>
								</div>
							
                       </div>
                        <div class="card-body">						
                            <div class="table-responsive">
                                <table class="table table-bordered table-sm table-striped" id="dateTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                                                              
                                            <th>N Parc</th>
											<th>Valor</th>
                                            <th>Vencimento</th>  
											<th>Status</th>  											
                                        </tr>
                                    </thead>                         
                               



<?php

while ($rowfinan = mysqli_fetch_assoc($resultfinan)) {
    $idfinanceiro = $rowfinan['idfinanceiro'];
    $vencimento = date('d/m/Y', strtotime($rowfinan['vencimento']));
    $status = $rowfinan['status'];
    $nparcela = $rowfinan['nparcela'];
    $vlparcela = $rowfinan['vlparcela'];
	$nomealuno = $rowfinan['nomealuno'];
?>

   <tbody>
<tr>
<td class="finan-description"><?php echo  $nomealuno; ?></td>
    <td><?php echo $nparcela; ?></td>
    <td><?php echo "R$ " . number_format($vlparcela, 2, ',', '.'); ?></td>
    <td><?php echo $vencimento; ?></td>

    <td>
        <?php if (strtolower($status) === "pago") { 
		
		echo $status;?>
            <img src="icones/Check.png" width="20" title="Pago"> <!-- Ícone de check -->
        <?php } else { ?>
            <?php echo $status; ?>
        <?php } ?>
    </td>

    <td>
        <button type="button" class="btn btn-outline-light"><form method="POST" id="formPagamento" action="">
            <button type="button" class="btn btn-light" 
                data-bs-toggle="modal" 
                data-bs-target="#receber"
                data-idfinanceiro="<?php echo $idfinanceiro; ?>"
                data-valorcurso="<?php echo $vlparcela; ?>"
                data-vencimento="<?php echo $vencimento; ?>"
				data-status="<?php echo $status; ?>" >
                <img src="icones/baixa.png" width="20" id="btnbaixar"  title="Baixar parcela" >
            </button>
        </form>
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
    </td>

    <td>
        <button type="submit" class="btn btn-light">
            <img src="icones/editar.png" width="20" title="Visualizar / Editar cadastro">
        </button>
    </td>

    <td>
        <form method="post" action="excluir_mensalidade.php">
            <input type="hidden" value="<?php echo $idfinanceiro; ?>" name="idaluno">
            <button type="submit" class="btn btn-light" onclick="confirmDelete(event);">
                <img src="icones/delete.png" width="20" title="Excluir">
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
        <ul class="pagination">
            <li class="page-item <?= ($pagina_atual <= 1) ? 'disabled' : '' ?>">
                <a class="page-link" href="?pagina=<?= $pagina_atual - 1 ?>">Anterior</a>
            </li>
            <?php for ($i = 1; $i <= $total_paginas; $i++) { ?>
                <li class="page-item <?= ($pagina_atual == $i) ? 'active' : '' ?>">
                    <a class="page-link" href="?pagina=<?= $i ?>"><?= $i ?></a>
                </li>
            <?php } ?>
            <li class="page-item <?= ($pagina_atual >= $total_paginas) ? 'disabled' : '' ?>">
                <a class="page-link" href="?pagina=<?= $pagina_atual + 1 ?>">Próximo</a>
            </li>
        </ul>
    </nav>
	</div>
                    </div>	
				<!--</div>-->
				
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
				
                    <div class="mb-2">
					 <Select name="nomealuno" id="nomealuno" class="form-control" onchange="update()">
                        <label for="nomealuno" class="form-label">Nome do Aluno</label>
						<?php $sqlbcaluno = "Select idaluno,nomealuno From tabaluno ORDER BY nomealuno " ;
				      $resbcaluno = mysqli_query($conn,$sqlbcaluno);
					  while ($rowbcaluno = mysqli_fetch_assoc($resbcaluno)){
						  $idaluno = $rowbcaluno['idaluno'];
						  $nomealuno = $rowbcaluno['nomealuno'];
						  ?>
                       
						<option value="<?php echo $idaluno;?>"><?php echo $nomealuno;?></option>
					  <?php } ?>
					 
						</select>
						 <input type="hidden" name="nomealuno" id="text">
						<script type="text/javascript">

    function update() {
    const select = document.getElementById('nomealuno');
    const option = select.options[select.selectedIndex];
        document.getElementById('text').value = option.text;
	}	 
</script>
                  
                    <div class="mb-2">
                        <Select name="curso" id="curso" class="form-control" onchange="update()">
                        <label for="curso" class="form-label">Curso</label>
						<?php $sqlbcaluno = "Select idcurso,nomecurso From cursos ORDER BY nomecurso " ;
				      $resbccurso = mysqli_query($conn,$sqlbccurso);
					  while ($rowbcaluno = mysqli_fetch_assoc($resbccurso)){
						  $idcurso = $rowbccurso['idaluno'];
						  $nomecurso = $rowbccurso['nomecurso'];
						  ?>
                       
						<option value="<?php echo $idcurso;?>"><?php echo $nomecurso;?></option>
					  <?php } ?>
					 
						</select>
						 <input type="hidden" name="curso" id="text">
						<script type="text/javascript">

    function update() {
    const select = document.getElementById('curso');
    const option = select.options[select.selectedIndex];
        document.getElementById('text').value = option.text;
	}	 
</script>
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
                <form id="formPagamento" method="post" action="atualizar_pagamento.php">
                    <input type="hidden" id="idfinanceiro" name="idfinanceiro">
                    <input type="hidden" id="dataVencimento" name="vencimento">
                     <input type="hidden" id="idaluno" name="idaluno">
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
                            <input type="text" id="valorDevido" class="form-control" readonly>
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
                </form>
            </div>
        </div>
    </div>
</div>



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

        // Definir a data de pagamento como hoje
        let hoje = new Date();
        let dataHoje = hoje.toISOString().split("T")[0]; // Formato YYYY-MM-DD
        dataPagamento.value = dataHoje;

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

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.getElementById('searchInput').addEventListener('input', function () {
        const searchValue = this.value.toLowerCase();
        const tableRows = document.querySelectorAll('#dateTable tbody tr');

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