<?php
include '../include.php';
mysqli_set_charset($conn, "utf8");
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Consulta SQL corrigida: contar alunos por turma e curso
$sql = "SELECT curso, turma, COUNT(*) AS total_alunos, GROUP_CONCAT(nomealuno ORDER BY nomealuno SEPARATOR ', ') AS alunos
        FROM tabaluno
        WHERE status = 'Ativo'
        GROUP BY curso, turma
        ORDER BY curso, turma";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Erro ao buscar dados: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatório de Alunos</title>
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

<div class="container mt-4">
    <h5 class="text-center">Relatório de Alunos</h5>

    <?php if (mysqli_num_rows($result) > 0) { ?>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Curso</th>
                        <th>Turma</th>
                        <th>Alunos</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                        <tr>
                            <td><?= htmlspecialchars($row['curso']) ?></td>
                            <td><?= htmlspecialchars($row['turma']) ?></td>
                            <td><?= htmlspecialchars($row['alunos']) ?></td>
                            <td class="text-center"><?= $row['total_alunos'] ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    <?php } else { ?>
        <div class="alert alert-warning text-center">Nenhum aluno ativo encontrado.</div>
    <?php } ?>
</div>

</body>
</html>

<?php
mysqli_close($conn);
?>
