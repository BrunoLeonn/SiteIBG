<?php
include '../include.php';
mysqli_set_charset($conn, "utf8");
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Consulta: Contagem de alunos por curso
$sql = "SELECT curso, COUNT(*) AS total_alunos FROM tabaluno GROUP BY curso ORDER BY curso";
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Erro ao buscar dados: " . mysqli_error($conn));
}

// Fecha a conexão após carregar os dados
mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatório - Alunos por Curso</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
   <style>
        body {
            font-family: Arial, sans-serif;
			
            background-color: #ffff;
        }
        .table {
            margin-top: 20px;
            border-radius: 10px;
            overflow: hidden;
			
        }
        .table th {
            background-color: #e6e9ed;
            color: white;
        }
        .table-info {
            background-color: #a6a8ab;
            font-weight: bold;
			
			
        }
		/* Estiliza o cabeçalho da tabela */
.table thead th {
    color: #343a40; /* Cinza escuro */
    background-color: #e9ecef; /* Cinza claro para contraste */
    font-weight: bold;
}

    </style>
</head>
<body>

<div class="container">
    <h4 class="text-center mb-3"> Alunos por Curso</h4>
    
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Curso</th>
                <th>Total de Alunos</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?= htmlspecialchars($row['curso']) ?></td>
                    <td class="text-center"><?= $row['total_alunos'] ?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

</body>
</html>
