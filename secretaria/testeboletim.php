<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <title>Controle de Notas</title>
    <style>
        body {
            font-family: 'Roboto', sans-serif;
        }
        .table-sm th, .table-sm td {
            font-size: 0.875rem;
        }
        .thead th {
            font-weight: 700;
        }
        .btn-flutuante {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 1000;
        }
        @media print {
            .btn-flutuante, .breadcrumb, .pagination {
                display: none !important;
            }
            @page {
                size: landscape;
            }
        }
        .transparent-text {
            color: rgba(0, 0, 0, 0.5);
            text-align: center;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="alert alert-primary text-center">
        <img src="logo2.png" width="80">
        <h6 class="transparent-text">Instituto Bruno Gaspar</h6>
        <p class="transparent-text">AVENIDA MAJOR WILSON, 2155 – FONTE BOA - CASTANHAL - PARÁ</p>
        <p class="transparent-text">brunogaspar@gmail.com</p>
    </div>

    <!-- Boletim Tabela -->
    <table class="table table-bordered table-sm">
        <thead>
            <tr>
                <th>Disciplinas</th>
                <th>Nota</th>
                <th>Rec.</th>
                <th>Faltas</th>
                <th>Média</th>
                <th>Total Faltas</th>
            </tr>
        </thead>
        <tbody>
              <?php
			  
			  include '../include.php';
        // Consulta as disciplinas
        $sqldisc = "SELECT * FROM disciplinas WHERE idcurso = '1'";
        $resdisc = mysqli_query($conn, $sqldisc);

        while ($rowdisc = mysqli_fetch_assoc($resdisc)) {
            $nomedisc = $rowdisc['nomedisciplina'];

            // Aqui é necessário buscar as notas, faltas, e média de acordo com a disciplina e o aluno
            // Supondo que você tenha os dados organizados em uma tabela chamada 'notas':
            $disciplina_id = $rowdisc['iddisciplina'];
            $sqlnotas = "SELECT * FROM notas WHERE iddisciplina = '$disciplina_id' AND idaluno = '$idaluno'";
            $resnotas = mysqli_query($conn, $sqlnotas);
            $notas = mysqli_fetch_assoc($resnotas);

            // Exibe as informações de notas e faltas
            echo "<tr>";
            echo "<th scope='row'>" . htmlspecialchars($nomedisc) . "</th>";
            echo "<td>" . round($notas['nota'], 1) . "</td>";
            echo "<td>" . round($notas['rec'], 1) . "</td>";
            echo "<td>" . round($notas['faltas'], 1) . "</td>";
            echo "<td>" . round($notas['media'], 1) . "</td>";
            echo "<td align='center'>" . $notas['total_faltas'] . "</td>";
            echo "</tr>";
        }
        ?>
        </tbody>
		<?php 
 
    mysqli_close($conn);
?>
        <tfoot>
            <tr>
                <th colspan="6" class="text-center">Situação Atual:</th>
            </tr>
            <tr>
                <td colspan="6" class="text-center">
                    Porcentagem de faltas em relação à carga horária: 1,2% (Máximo permitido: 25%)
                </td>
            </tr>
            <tr>
                <td colspan="6" class="text-center">RF: Recuperação Final | TF: Total:</td>
            </tr>
        </tfoot>
    </table>

    <!-- Botão de impressão -->
    <div class="text-center my-4">
        <button class="btn btn-primary" onclick="window.print()">Imprimir</button>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
