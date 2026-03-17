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

<?php


// Filtro de data
$dataFiltro = isset($_GET['data']) ? $_GET['data'] : date('Y-m-d');

// Buscar movimentações
$sqlcaixa ="Select * caixa where $dataFiltro = CURDATE()"
$rescaixa=mysqli_query($conn,$sqlcaixa);
while($rowcaixa = mysqli_fetch_assoc($rescaixa)){
	$datacaixa = $rowcaixa['valorentrada'];
	$formapgto = $rowcaixa['formapgto'];
	$idfinan = $rowcaixa['idfinanceiro'];
	$tipo = $rowcaixa['juros'];
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Movimentação de Caixa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <h2 class="mb-4 text-center">Movimentação de Caixa</h2>

    <!-- Formulário de Cadastro -->
    <div class="card mb-4">
        <div class="card-body">
  

    <!-- Filtro de Data -->
    <form class="mb-3">
        <label class="form-label">Filtrar por Data:</label>
        <input type="date" name="data" value="<?= $dataFiltro ?>" class="form-control d-inline-block w-auto">
        <button type="submit" class="btn btn-secondary">Filtrar</button>
    </form>

    <!-- Tabela de Movimentações -->
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Movimentações do Dia (<?= date('d/m/Y', strtotime($dataFiltro)) ?>)</h5>
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>Hora</th>
                        <th>Tipo</th>
                        <th>Meio</th>
                        <th>Descrição</th>
                        <th>Valor (R$)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $totalEntrada = $totalSaida = 0;
                    foreach ($movimentacoes as $mov): 
                        if ($mov['tipo'] === 'entrada') $totalEntrada += $mov['valor'];
                        if ($mov['tipo'] === 'saida') $totalSaida += $mov['valor'];
                    ?>
                    <tr>
                        <td><?= $mov['hora_movimentacao'] ?></td>
                        <td><?= ucfirst($mov['tipo']) ?></td>
                        <td><?= ucfirst($mov['meio_pagamento']) ?></td>
                        <td><?= $mov['descricao'] ?></td>
                        <td>R$ <?= number_format($mov['valor'], 2, ',', '.') ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <h5 class="mt-3">Resumo</h5>
            <p><strong>Total de Entradas:</strong> R$ <?= number_format($totalEntrada, 2, ',', '.') ?></p>
            <p><strong>Total de Saídas:</strong> R$ <?= number_format($totalSaida, 2, ',', '.') ?></p>
            <p><strong>Saldo do Dia:</strong> R$ <?= number_format($totalEntrada - $totalSaida, 2, ',', '.') ?></p>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
