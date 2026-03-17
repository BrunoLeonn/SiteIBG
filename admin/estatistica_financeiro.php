<?php
include '../include.php'; // Arquivo de conexão com o banco de dados

// Filtros dinâmicos
$dataInicio = isset($_GET['data_inicio']) ? $_GET['data_inicio'] : '';
$dataFim = isset($_GET['data_fim']) ? $_GET['data_fim'] : '';
$cursoFiltro = isset($_GET['curso']) ? $_GET['curso'] : '';
$turmaFiltro = isset($_GET['turma']) ? $_GET['turma'] : '';

$condicaoData = ($dataInicio && $dataFim) ? "AND vencimento BETWEEN '$dataInicio' AND '$dataFim'" : '';
$condicaoCurso = ($cursoFiltro) ? "AND curso = '$cursoFiltro'" : '';
$condicaoTurma = ($turmaFiltro) ? "AND turma = '$turmaFiltro'" : '';

// Consulta para obter o resumo financeiro
$sqlResumo = "SELECT 
                SUM(vlparcela) AS total_receitas,
                SUM(CASE WHEN status = 'pendente' THEN vlparcela ELSE 0 END) AS total_pendentes,
                SUM(juros) AS total_juros,
                COUNT(CASE WHEN atraso > 0 THEN idfinanceiro END) AS total_atraso
              FROM tabfinanceiro WHERE 1=1 $condicaoData $condicaoCurso $condicaoTurma";
$resultResumo = $conn->query($sqlResumo);
$rowResumo = $resultResumo->fetch_assoc();

// Consulta para receitas por curso e turma
$sqlReceitas = "SELECT curso, turma, SUM(vlparcela) AS total_valor FROM tabfinanceiro WHERE 1=1 $condicaoData $condicaoCurso $condicaoTurma GROUP BY curso, turma";
$resultReceitas = $conn->query($sqlReceitas);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Financeiro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div class="container mt-3">
        <h4 class="text-center">Dashboard Financeiro</h4>

        <form method="GET" class="row mb-3">
            <div class="col-md-3">
                <label>Data Início</label>
                <input type="date" name="data_inicio" class="form-control" value="<?= $dataInicio ?>">
            </div>
            <div class="col-md-3">
                <label>Data Fim</label>
                <input type="date" name="data_fim" class="form-control" value="<?= $dataFim ?>">
            </div>
            <div class="col-md-3">
                <label>Curso</label>
                <input type="text" name="curso" class="form-control" value="<?= $cursoFiltro ?>">
            </div>
            <div class="col-md-3">
                <label>Turma</label>
                <input type="text" name="turma" class="form-control" value="<?= $turmaFiltro ?>">
            </div>
            <div class="col-md-2 mt-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary">Filtrar</button>
            </div>
        </form>

        <div class="row text-center">
            <div class="col-6 col-md-3 p-1">
                <div class="card p-2 bg-success text-white">
                    <h6>Total Receitas</h6>
                    <h5>R$ <?= number_format($rowResumo['total_receitas'], 2, ',', '.') ?></h5>
                </div>
            </div>
            <div class="col-6 col-md-3 p-1">
                <div class="card p-2 bg-warning text-dark">
                    <h6>Pendentes</h6>
                    <h5>R$ <?= number_format($rowResumo['total_pendentes'], 2, ',', '.') ?></h5>
                </div>
            </div>
            <div class="col-6 col-md-3 p-1">
                <div class="card p-2 bg-danger text-white">
                    <h6>Juros Acumulados</h6>
                    <h5>R$ <?= number_format($rowResumo['total_juros'], 2, ',', '.') ?></h5>
                </div>
            </div>
            <div class="col-6 col-md-3 p-1">
                <div class="card p-2 bg-primary text-white">
                    <h6>Parcelas em Atraso</h6>
                    <h5><?= $rowResumo['total_atraso'] ?></h5>
                </div>
            </div>
        </div>

        <h5 class="mt-3">Receitas por Curso e Turma</h5>
        <canvas id="graficoReceitas"></canvas>
        
        <script>
            const ctx = document.getElementById('graficoReceitas');
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: [<?php while ($row = $resultReceitas->fetch_assoc()) { echo "'" . $row['curso'] . " - " . $row['turma'] . "',"; } ?>],
                    datasets: [{
                        label: 'Receita',
                        data: [<?php $resultReceitas->data_seek(0); while ($row = $resultReceitas->fetch_assoc()) { echo $row['total_valor'] . ","; } ?>],
                        backgroundColor: 'rgba(54, 162, 235, 0.5)',
                        borderColor: 'rgba(54, 162, 235, 1)',
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: { beginAtZero: true }
                    }
                }
            });
        </script>
    </div>
</body>
</html>
