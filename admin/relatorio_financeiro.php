<?php
session_start();
include '../include.php'; // Ajuste se necessário
mysqli_set_charset($conn, "utf8");

if (!isset($_SESSION['usuario'])) {
    header("Location: ../login.php");
    exit;
}

$usuario = $_SESSION['usuario'];

// Filtros
$data_inicio = $_GET['data_inicio'] ?? '';
$data_fim = $_GET['data_fim'] ?? '';
$status = $_GET['status'] ?? '';
$idturma = $_GET['idturma'] ?? '';
$idcurso = $_GET['idcurso'] ?? '';

// Construção da query sem prepared statements (mais simples e segura para depurar)
$sql = "
    SELECT 
        f.idfinanceiro,
        f.idaluno,
        f.idturma,
        f.idcurso,
        f.nparcela,
        f.vlparcela,
        f.valorpago,
        f.vencimento,
        f.status,
        COALESCE(a.nomealuno, 'Aluno Desconhecido') AS nomealuno,
        COALESCE(t.nometurma, 'Sem Turma') AS nometurma,
        COALESCE(c.nomecurso, 'Sem Curso') AS nomecurso
    FROM tabfinanceiro f
    LEFT JOIN tabaluno a ON f.idaluno = a.idaluno
    LEFT JOIN turmas t ON f.idturma = t.idturma
    LEFT JOIN cursos c ON f.idcurso = c.idcurso
    WHERE 1=1
";

// Aplicar filtros com ESCAPE para evitar problemas
if ($data_inicio && $data_fim) {
    $data_inicio = mysqli_real_escape_string($conn, $data_inicio);
    $data_fim = mysqli_real_escape_string($conn, $data_fim);
    $sql .= " AND f.vencimento BETWEEN '$data_inicio' AND '$data_fim'";
}
if ($status) {
    $status = mysqli_real_escape_string($conn, $status);
    $sql .= " AND f.status = '$status'";
}
if ($idturma) {
    $idturma = mysqli_real_escape_string($conn, $idturma);
    $sql .= " AND f.idturma = '$idturma'";
}
if ($idcurso) {
    $idcurso = mysqli_real_escape_string($conn, $idcurso);
    $sql .= " AND f.idcurso = '$idcurso'";
}

$sql .= " ORDER BY t.nometurma, a.nomealuno";

// Executa a query e mostra erro se falhar
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Erro na consulta: " . mysqli_error($conn) . "<br><br><strong>SQL Executado:</strong><br><code>" . htmlspecialchars($sql) . "</code>");
}

// Dados para gráficos
$turmas = [];

while ($row = mysqli_fetch_assoc($result)) {
    $turma = $row['nometurma'];
    $valor = (float)$row['vlparcela'];
    $pago = (float)($row['valorpago'] ?? 0);

    if (!isset($turmas[$turma])) {
        $turmas[$turma] = ['pendente' => 0, 'pago' => 0, 'total' => 0, 'inadimplentes' => 0, 'total_alunos' => 0];
    }

    $turmas[$turma]['total'] += $valor;
    $turmas[$turma]['pago'] += $pago;
    $turmas[$turma]['pendente'] += ($valor - $pago);

    // Contar inadimplentes: status pendente e vencimento passado
    if (strtolower($row['status']) == 'pendente' && $row['vencimento'] < date('Y-m-d')) {
        $turmas[$turma]['inadimplentes']++;
    }
    $turmas[$turma]['total_alunos']++;
}

// Voltar ao início do resultado para usar na tabela
mysqli_data_seek($result, 0);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatório Financeiro - Análise por Turma</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', sans-serif;
        }

        .card {
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }

        .filter-section {
            background-color: #f1f3f5;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .chart-container {
            position: relative;
            height: 400px;
            margin-bottom: 30px;
        }

        .table-responsive {
            border-radius: 10px;
            overflow: hidden;
        }

        .table thead th {
            background-color: #e9ecef;
            font-weight: 600;
        }

        .badge-pendente {
            background-color: #dc3545;
            color: white;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.8em;
        }

        .badge-pago {
            background-color: #28a745;
            color: white;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.8em;
        }

        .summary-box {
            text-align: center;
            padding: 15px;
            border-radius: 8px;
            color: white;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container-fluid mt-4">
        <h3 class="text-center mb-4"><i class="fas fa-chart-bar text-primary"></i> Relatório Financeiro por Turma</h3>

        <!-- Filtros -->
        <div class="card">
            <div class="card-body filter-section">
                <form method="GET" class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label"><i class="fas fa-calendar"></i> Data Início</label>
                        <input type="date" name="data_inicio" class="form-control" value="<?= htmlspecialchars($data_inicio) ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label"><i class="fas fa-calendar"></i> Data Fim</label>
                        <input type="date" name="data_fim" class="form-control" value="<?= htmlspecialchars($data_fim) ?>">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label"><i class="fas fa-check-circle"></i> Status</label>
                        <select name="status" class="form-control">
                            <option value="">Todos</option>
                            <option value="Pendente" <?= $status == 'Pendente' ? 'selected' : '' ?>>Pendente</option>
                            <option value="Pago" <?= $status == 'Pago' ? 'selected' : '' ?>>Pago</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label"><i class="fas fa-users"></i> Turma</label>
                        <select name="idturma" class="form-control">
                            <option value="">Todas</option>
                            <?php
                            $turmas_query = mysqli_query($conn, "SELECT idturma, nometurma FROM turmas ORDER BY nometurma");
                            while ($t = mysqli_fetch_assoc($turmas_query)) {
                                $selected = ($t['idturma'] == $idturma) ? 'selected' : '';
                                echo "<option value='{$t['idturma']}' $selected>{$t['nometurma']}</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label"><i class="fas fa-book"></i> Curso</label>
                        <select name="idcurso" class="form-control">
                            <option value="">Todos</option>
                            <?php
                            $cursos_query = mysqli_query($conn, "SELECT idcurso, nomecurso FROM cursos ORDER BY nomecurso");
                            while ($c = mysqli_fetch_assoc($cursos_query)) {
                                $selected = ($c['idcurso'] == $idcurso) ? 'selected' : '';
                                echo "<option value='{$c['idcurso']}' $selected>{$c['nomecurso']}</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="col-12 text-end">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-filter"></i> Filtrar</button>
                        <a href="relatorio_financeiro.php" class="btn btn-secondary"><i class="fas fa-undo"></i> Limpar</a>
                        <button type="button" class="btn btn-success" onclick="window.print()"><i class="fas fa-print"></i> Imprimir</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Resumo Geral -->
        <div class="row mb-4">
            <?php
            $total_geral = 0;
            $total_pago = 0;
            $total_pendente = 0;
            $total_inadimplentes = 0;

            foreach ($turmas as $dados) {
                $total_geral += $dados['total'];
                $total_pago += $dados['pago'];
                $total_pendente += $dados['pendente'];
                $total_inadimplentes += $dados['inadimplentes'];
            }
            ?>
            <div class="col-md-3">
                <div class="summary-box" style="background-color: #007bff;">
                    <div>Total Geral</div>
                    <div>R$ <?= number_format($total_geral, 2, ',', '.') ?></div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="summary-box" style="background-color: #28a745;">
                    <div>Pago</div>
                    <div>R$ <?= number_format($total_pago, 2, ',', '.') ?></div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="summary-box" style="background-color: #dc3545;">
                    <div>Pendente</div>
                    <div>R$ <?= number_format($total_pendente, 2, ',', '.') ?></div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="summary-box" style="background-color: #ffc107; color: #212529;">
                    <div>Inadimplentes</div>
                    <div><?= $total_inadimplentes ?> alunos</div>
                </div>
            </div>
        </div>

        <!-- Gráficos -->
        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h5><i class="fas fa-chart-pie"></i> Valores por Turma</h5>
                        <div class="chart-container">
                            <canvas id="chartValores"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h5><i class="fas fa-chart-bar"></i> Inadimplência por Turma</h5>
                        <div class="chart-container">
                            <canvas id="chartInadimplencia"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabela de Dados -->
        <div class="card">
            <div class="card-body">
                <h5><i class="fas fa-file-invoice"></i> Detalhamento de Parcelas</h5>
                <div class="table-responsive">
                    <table class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>Aluno</th>
                                <th>Turma</th>
                                <th>Curso</th>
                                <th>Parcela</th>
                                <th>Vencimento</th>
                                <th>Valor</th>
                                <th>Pago</th>
                                <th>Pendente</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                <?php
                                $pendente = $row['vlparcela'] - ($row['valorpago'] ?? 0);
                                $status_class = $row['status'] === 'Pago' ? 'badge-pago' : 'badge-pendente';
                                ?>
                                <tr>
                                    <td><?= htmlspecialchars($row['nomealuno']) ?></td>
                                    <td><?= htmlspecialchars($row['nometurma']) ?></td>
                                    <td><?= htmlspecialchars($row['nomecurso']) ?></td>
                                    <td><?= $row['nparcela'] ?></td>
                                    <td><?= date('d/m/Y', strtotime($row['vencimento'])) ?></td>
                                    <td>R$ <?= number_format($row['vlparcela'], 2, ',', '.') ?></td>
                                    <td>R$ <?= number_format($row['valorpago'] ?? 0, 2, ',', '.') ?></td>
                                    <td>R$ <?= number_format($pendente, 2, ',', '.') ?></td>
                                    <td><span class="<?= $status_class ?>"><?= $row['status'] ?></span></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Gráfico de Valores por Turma
        const ctx1 = document.getElementById('chartValores').getContext('2d');
        new Chart(ctx1, {
            type: 'bar',
            data: {
                labels: <?= json_encode(array_keys($turmas)) ?>,
                datasets: [
                    {
                        label: 'Pendente',
                        data: <?= json_encode(array_column($turmas, 'pendente')) ?>,
                        backgroundColor: '#dc3545'
                    },
                    {
                        label: 'Pago',
                        data: <?= json_encode(array_column($turmas, 'pago')) ?>,
                        backgroundColor: '#28a745'
                    }
                ]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'R$ ' + value.toLocaleString('pt-BR', { minimumFractionDigits: 2 });
                            }
                        }
                    }
                }
            }
        });

        // Gráfico de Inadimplência
        const ctx2 = document.getElementById('chartInadimplencia').getContext('2d');
        new Chart(ctx2, {
            type: 'doughnut',
            data: {
                labels: <?= json_encode(array_keys($turmas)) ?>,
                datasets: [{
                    data: <?= json_encode(array_column($turmas, 'inadimplentes')) ?>,
                    backgroundColor: [
                        '#ff6384', '#36a2eb', '#cc65fe', '#ffce56', '#4bc0c0', '#9966ff', '#ff9f40'
                    ]
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return context.label + ': ' + context.raw + ' aluno(s)';
                            }
                        }
                    }
                }
            }
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php mysqli_close($conn); ?>