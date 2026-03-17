<?php
include '../include.php';
mysqli_set_charset($conn, "utf8");

// Consulta SQL para buscar alunos ativos agrupados por curso e turma
$sql = "SELECT curso, turma, COUNT(*) AS total_alunos 
        FROM tabaluno
        WHERE status = 'Ativo'
        GROUP BY curso, turma
        ORDER BY curso, turma";


$result = mysqli_query($conn, $sql);
$contagemaluno= mysqli_num_rows($result);

if (!$result) {
    die("Erro ao buscar dados: " . mysqli_error($conn));
}

// Inicializando variáveis de controle
$curso_atual = "";
$turma_atual = "";
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatório de Alunos Ativos</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>

<div class="container mt-4">
    <h2 class="text-center">Relatório de Alunos Ativos</h2>
    
    <?php if (mysqli_num_rows($result) > 0) { ?>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>Curso</th>
                        <th>Turma</th>
                        <th>Nome do Aluno</th>
                        <th>Total de Alunos na Turma</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)) { 
                        if ($curso_atual !== $row['curso']) {
                            // Exibir o nome do curso quando mudar
                            echo "<tr class='table-primary'><td colspan='4'><strong>Curso: " . $row['curso'] . "</strong></td></tr>";
                            $curso_atual = $row['curso'];
                            $turma_atual = ""; // Resetar turma para novo curso
                        }
                        
                        if ($turma_atual !== $row['turma']) {
                            // Exibir o nome da turma quando mudar
                            echo "<tr class='table-info'><td colspan='4'><strong>Turma: " . $row['turma'] . "</strong></td></tr>";
                            $turma_atual = $row['turma'];
                        }
                    ?>
                        <tr>
                            <td><?php echo $row['curso']; ?></td>
                            <td><?php echo $row['turma']; ?></td>
                            <td><?php echo $row['nomealuno']; ?></td>
                            <td><?php echo $contagemaluno; ?></td>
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
