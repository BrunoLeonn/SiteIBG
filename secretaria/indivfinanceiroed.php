<?php
session_start();
include '../include.php';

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
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['nomealuno'])) {
    $_SESSION['nomealuno'] = $_POST['nomealuno'];
}

$idcurso = $_POST['idcurso'];
$idturma = $_POST['idturma'];

// Recupera idaluno da sessão
$idaluno = $_SESSION['idaluno'] ?? null;
$nomealuno = $_SESSION['nomealuno'] ?? null;

$valorcurso = $_POST['valorcurso'];
$fone = $_POST['fone'];
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Informações Financeiro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Custom fonts for this template -->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <!-- Custom styles for this template -->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <!-- Custom styles for this page -->
    <link href="vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">
    
    <style>
        @media print {
            .no-print {
                display: none;
            }
        }
    </style>

    
</head>

<body id="page-top">
    <!-- Page Wrapper -->
    <div id="wrapper">
        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="alunos.php">                
                <i class="fas fa-step-backward fa-sm fa-fw mr-2 text-gray-400" title="Retorne"></i>
                <div class="sidebar-brand-text mx-3">Financeiro</div>
            </a>               
            <hr class="sidebar-divider d-none d-md-block">
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>				
        </ul>

        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
                    <?php
                        if (!$conn) {
                            die("Conexão falhou: " . mysqli_connect_error());
                        }
                        mysqli_set_charset($conn, "utf8");
                    ?>                       
                    <ul class="navbar-nav ml-auto">                        
                        <div class="topbar-divider d-none d-sm-block"></div>
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small"><?php echo $usuario; ?></span>
                                <img class="img-profile rounded-circle" src="img/undraw_profile.svg">
                            </a>
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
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

                <div class="container-fluid">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Controle de mensalidades individual</h6>
                            <div class="d-none d-lg-block">							
                                <ul class="nav justify-content-end">  
                                </ul>
                            </div>
                            <?php echo "Contato : " . $fone; ?>  
                            <a href="https://wa.me/+55<?php echo $fone; ?>" target="_blank">
                                <img src="icones/whatsapp.png" width="15" title="Chamar no WhatsApp"></a>								
                       </div>	   
					   
                        <div class="card-body">	
                            <div id="relatorio-financeiro">		
                                <div class="table-responsive">
                                    <table class="table table-sm table-bordered table-striped" id="dataTable" width="100%" cellspacing="0">
                                        <thead>
                                            <tr>                                                                              
                                                <th>Aluno:</th> <td><?php echo $nomealuno; ?></td>
                                                <th>Ano</th><td>2025</td>                                              
                                            </tr>
                                        </thead>		
                                    </table>

                                    <div class="table-responsive">
                                        <table class="table table-sm table-bordered table-striped" id="dataTable" width="100%" cellspacing="0">
                                            <thead>
                                                <tr>                                                                              
                                                    <th>N Parc</th>
                                                    <th>Valor</th>
                                                    <th>Vencimento</th>  
                                                    <th>Status</th>  											
                                                </tr>
                                            </thead>
                                            <tbody>
<?php 
// Consulta para buscar registros
$sqlfinan = "SELECT * FROM tabfinanceiro WHERE idaluno = '$idaluno' ORDER BY vencimento ";
$resultfinan = mysqli_query($conn, $sqlfinan);

while ($rowfinan = mysqli_fetch_assoc($resultfinan)) {
    $idfinanceiro = $rowfinan['idfinanceiro'];
    $vencimento = date('d/m/Y', strtotime($rowfinan['vencimento']));
    $status = $rowfinan['status'];
    $nparcela = $rowfinan['nparcela'];
    $vlparcela = $rowfinan['vlparcela'];

    echo "<tr class='parcela'>";
    echo "<td>$nparcela</td>";
    echo "<td class='valor-original'>" . number_format($vlparcela, 2, ',', '.') . "</td>";
    echo "<td class='vencimento'>$vencimento</td>";

    // Exibe o status da parcela (paga ou não)
    if ($status == "pago") {
        echo "<td class='status'>Pago</td>";
    } else {
        echo "<td class='status'>Pendente</td>";
    }
    
    echo "</tr>";
}
?>
                                            </tbody>
                                        </table>    

                                        <div class="row">
                                            <div class="col-6"><b>Total Pendente:</b></div>
                                            <div class="col-6" id="totalPendente" style="text-align: right;">R$ 0,00</div>
                                        </div> 
                                    </div> 
                                </div>   
                            </div>  
                        </div>
                    </div>
                </div>
            </div>        
        </div>
    </div>
	
	<script>
    // Função para calcular o total pendente em JavaScript com juros e multa
    function calcularTotalPendentes() {
        let totalPendente = 0;

        // Percorre cada linha da tabela e soma o valor da parcela se o status for "pendente"
        const linhas = document.querySelectorAll('.parcela');
        linhas.forEach(function(linha) {
            const status = linha.querySelector('.status').textContent.trim().toLowerCase();
            const valorOriginal = parseFloat(linha.querySelector('.valor-original').textContent.replace('R$', '').replace('.', '').replace(',', '.').trim());
            const valor = parseFloat(linha.querySelector('.valor').textContent.replace('R$', '').replace('.', '').replace(',', '.').trim());
            const vencimento = linha.querySelector('.vencimento').textContent.trim();
            
            if (status !== "pago") {
                // Calcula a multa de 2%
                let multa = valorOriginal * 0.02;

                // Calcula os juros de 0,033% por dia, caso a parcela esteja atrasada
                let hoje = new Date();
                let dataVencimento = new Date(vencimento.split('/').reverse().join('-')); // Converter para formato yyyy-mm-dd
                let diasAtraso = Math.max(Math.floor((hoje - dataVencimento) / (1000 * 60 * 60 * 24)), 0); // Verifica se está atrasado e calcula os dias

                let juros = valorOriginal * 0.00033 * diasAtraso;

                // Aplica a multa e os juros sobre o valor original
                valor += multa + juros;
            }

            totalPendente += valor;
        });

        // Atualiza o valor total pendente na página
        document.getElementById('totalPendente').textContent = "R$ " + totalPendente.toLocaleString('pt-BR', { minimumFractionDigits: 2 });
    }

    // Chama a função para calcular o total assim que a página carregar
    window.onload = function() {
        calcularTotalPendentes();
    };
</script>

</body>

</html>
