<?php
include '../include.php';
mysqli_set_charset($conn, "utf8");
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Consulta: Contagem de alunos por curso
$sqlCursos = "SELECT curso, COUNT(*) AS total FROM tabaluno GROUP BY curso ORDER BY curso";
$resultCursos = mysqli_query($conn, $sqlCursos);

// Consulta: Contagem de alunos por turma
$sqlTurmas = "SELECT turma, COUNT(*) AS total FROM tabaluno GROUP BY turma ORDER BY turma";
$resultTurmas = mysqli_query($conn, $sqlTurmas);

// Consulta: Alunos ativos e inativos
$sqlStatus = "SELECT status, COUNT(*) AS total FROM tabaluno GROUP BY status";
$resultStatus = mysqli_query($conn, $sqlStatus);

// Processa os resultados para os gráficos
$cursos = $dadosCursos = [];
while ($row = mysqli_fetch_assoc($resultCursos)) {
    $cursos[] = $row['curso'];
    $dadosCursos[] = $row['total'];
}

$turmas = $dadosTurmas = [];
while ($row = mysqli_fetch_assoc($resultTurmas)) {
    $turmas[] = $row['turma'];
    $dadosTurmas[] = $row['total'];
}

$statusAlunos = [];
while ($row = mysqli_fetch_assoc($resultStatus)) {
    $statusAlunos[$row['status']] = $row['total'];
}

// Fecha a conexão
mysqli_close($conn);
?>


<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Alunos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css">

    <style>
        body {
            background-color: #f4f6f9;
            font-family: Arial, sans-serif;
        }
        .container {
            max-width: 1100px;
        }
        .card {
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            padding: 15px;
        }
        .chart-container {
            position: relative;
            height: 250px;
        }
        .row-align {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .table-container {
            flex: 1;
            margin-right: 20px;
        }
        .chart-container-small {
            flex: 1;
            height: 300px;
        }
        table {
            font-size: 14px;
        }
    </style>
</head>
<body>

<div class="container mt-4">
    <h3 class="text-center mb-3">📊 Estatísticas - Alunos</h3>

    <div class="row">
        <!-- Alunos Ativos/Inativos -->
        <div class="col-md-6">
            <div class="card">
                <h6 class="text-center">Ativos vs Inativos</h6>
                <div class="chart-container">
                    <canvas id="graficoStatus"></canvas>
                </div>
            </div>
        </div>

        <!-- Alunos por Curso -->
        <div class="col-md-6">
            <div class="card">
                <h6 class="text-center">Total por Curso</h6>
                <div class="chart-container">
                    <canvas id="graficoCursos"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Gráfico de Alunos por Turma e Tabela Lado a Lado -->
    <div class="row mt-3">
        <div class="card p-3">
            <h6 class="text-center">Alunos por Turma</h6>
            <div class="row row-align">
                <!-- Tabela -->
                <div class="table-container">
                    <div class="table-responsive">
                        <table id="tabelaTurmas" class="table table-sm table-bordered">
                            <thead class="table-dark">
                                <tr>
                                    <th>Turma</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($turmas as $index => $turma): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($turma) ?></td>
                                        <td><?= $dadosTurmas[$index] ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Gráfico -->
                <div class="chart-container-small">
                    <canvas id="graficoTurmas"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Gráfico de Alunos Ativos/Inativos
    new Chart(document.getElementById('graficoStatus'), {
        type: 'doughnut',
        data: {
            labels: ['Ativos', 'Inativos'],
            datasets: [{
                data: [<?= $statusAlunos['Ativo'] ?? 0 ?>, <?= $statusAlunos['Inativo'] ?? 0 ?>],
                backgroundColor: ['#28a745', '#dc3545']
            }]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });

    // Gráfico de Total de Alunos por Curso (Sem Legenda)
new Chart(document.getElementById('graficoCursos'), {
    type: 'bar',
    data: {
        labels: <?= json_encode($cursos) ?>,
        datasets: [{
            label: 'Total de Alunos',
            data: <?= json_encode($dadosCursos) ?>,
            backgroundColor: '#007bff'
        }]
    },
    options: { 
        responsive: true, 
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false // Remove a legenda abaixo do indicador
            }
        }
    }
});


    // Gráfico de Total de Alunos por Turma
    new Chart(document.getElementById('graficoTurmas'), {
        type: 'bar',
        data: {
            labels: <?= json_encode($turmas) ?>,
            datasets: [{
                label: 'Total de Alunos',
                data: <?= json_encode($dadosTurmas) ?>,
                backgroundColor: '#07b0ff'
            }]
        },
        options: { responsive: true, maintainAspectRatio: false }
    });

    // Ativando DataTables
    $(document).ready(function() {
        $('#tabelaTurmas').DataTable({
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.11.5/i18n/Portuguese-Brasil.json"
            }
        });
    });
</script>

</body>
</html>
