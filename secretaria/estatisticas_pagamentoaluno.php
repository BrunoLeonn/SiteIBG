<?php
include '../include.php'; // Arquivo de conexão com o banco

// Consultando totais
$sql = "SELECT
    SUM(vlparcela) AS total_previsto,
    SUM(CASE WHEN status = 'pago' THEN vlparcela ELSE 0 END) AS total_recebido,
    SUM(CASE WHEN status = 'pendente' AND vencimento < CURDATE() THEN vlparcela ELSE 0 END) AS total_atrasado,
    COUNT(CASE WHEN status = 'pendente' AND vencimento < CURDATE() THEN 1 ELSE NULL END) AS qtd_inadimplentes
FROM tabfinanceiro";
$result = $conn->query($sql);
$dados = $result->fetch_assoc();

// Consultando receita mensal
$sql_mensal = "SELECT MONTH(vencimento) AS mes, SUM(vlparcela) AS valor FROM tabfinanceiro GROUP BY mes ORDER BY mes";
$result_mensal = $conn->query($sql_mensal);
$mensal = [];
while ($row = $result_mensal->fetch_assoc()) {
    $mensal[] = $row;
}

// Lista de inadimplentes
$sql_inadimplentes = "SELECT idaluno, idcurso, idturma, curso, nparcela, vlparcela, vencimento FROM tabfinanceiro WHERE status='pendente' AND vencimento < CURDATE() ORDER BY vencimento ASC";
$inadimplentes = $conn->query($sql_inadimplentes);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Financeiro</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div class="container mt-4">
        <h2>Dashboard Financeiro</h2>
        <div class="row">
            <div class="col-md-3"><div class="alert alert-primary">Receita Prevista: R$ <?php echo number_format($dados['total_previsto'], 2, ',', '.'); ?></div></div>
            <div class="col-md-3"><div class="alert alert-success">Recebido: R$ <?php echo number_format($dados['total_recebido'], 2, ',', '.'); ?></div></div>
            <div class="col-md-3"><div class="alert alert-danger">Em Atraso: R$ <?php echo number_format($dados['total_atrasado'], 2, ',', '.'); ?></div></div>
            <div class="col-md-3"><div class="alert alert-warning">Inadimplentes: <?php echo $dados['qtd_inadimplentes']; ?> alunos</div></div>
        </div>

        <canvas id="graficoReceita"></canvas>
        <script>
            const ctx = document.getElementById('graficoReceita');
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: [<?php foreach ($mensal as $m) echo "'M" . $m['mes'] . "',"; ?>],
                    datasets: [{
                        label: 'Receita por Mês',
                        data: [<?php foreach ($mensal as $m) echo $m['valor'] . ','; ?>],
                        backgroundColor: 'rgba(75, 192, 192, 0.5)'
                    }]
                }
            });
        </script>

        <h3 class="mt-4">Alunos Inadimplentes</h3>
        <table class="table">
            <thead>
                <tr><th>Aluno</th><th>Curso</th><th>Turma</th><th>Parcela</th><th>Valor</th><th>Vencimento</th></tr>
            </thead>
            <tbody>
                <?php while ($row = $inadimplentes->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo $row['idaluno']; ?></td>
                        <td><?php echo $row['curso']; ?></td>
                        <td><?php echo $row['idturma']; ?></td>
                        <td><?php echo $row['nparcela']; ?></td>
                        <td>R$ <?php echo number_format($row['vlparcela'], 2, ',', '.'); ?></td>
                        <td><?php echo date('d/m/Y', strtotime($row['vencimento'])); ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</body>
</html>
