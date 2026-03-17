<?php session_start(); ?>

<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <link href="logo.png" rel="icon">
    <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">
    <link rel="stylesheet" href="css/style.css">
    <title>Área do Docente - Editar Notas</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css" integrity="sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO" crossorigin="anonymous">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/owl.theme.default.min.css">
        
    <style>
        body {
            font-family: 'Roboto', sans-serif;
        }
        .table-sm th, .table-sm td {
            font-size: 0.875rem; /* Diminuir tamanho da fonte */
        }
        .thead th {
            font-weight: 700; /* Negrito */
        }
        .btn-flutuante {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 1000;
        }
    </style>
    
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const inputs = Array.from(document.querySelectorAll('input[type="text"]'));

            document.addEventListener('keydown', function (event) {
                const index = inputs.indexOf(document.activeElement);
                if (event.key === 'ArrowDown' && index !== -1) {
                    event.preventDefault();
                    const nextInput = inputs[index + 1] || inputs[0];
                    nextInput.focus();
                } else if (event.key === 'ArrowUp' && index !== -1) {
                    event.preventDefault();
                    const prevInput = inputs[index - 1] || inputs[inputs.length - 1];
                    prevInput.focus();
                } else if (event.key === 'ArrowLeft' && index !== -1) {
                    event.preventDefault();
                    const currentRow = inputs.slice(index - (index % 7), index - (index % 7) + 7);
                    const currentIndex = currentRow.indexOf(document.activeElement);
                    const prevInput = currentRow[currentIndex - 1] || currentRow[currentRow.length - 1];
                    prevInput.focus();
                } else if (event.key === 'ArrowRight' && index !== -1) {
                    event.preventDefault();
                    const currentRow = inputs.slice(index - (index % 7), index - (index % 7) + 7);
                    const currentIndex = currentRow.indexOf(document.activeElement);
                    const nextInput = currentRow[currentIndex + 1] || currentRow[0];
                    nextInput.focus();
                }
            });

            inputs.forEach(input => {
                input.addEventListener('focus', function () {
                    this.select();
                });

                input.addEventListener('blur', function () {
                    const row = this.closest('tr');
                    const tm = parseFloat(row.querySelector('input[name^="tarefamin1"]').value.replace(',', '.')) || 0;
                    const tc = parseFloat(row.querySelector('input[name^="tc"]').value.replace(',', '.')) || 0;
                    const p1 = parseFloat(row.querySelector('input[name^="p1"]').value.replace(',', '.')) || 0;
                    const aval = parseFloat(row.querySelector('input[name^="aval1"]').value.replace(',', '.')) || 0;
                    const mg = tm + tc + p1 + aval;
                    row.querySelector('.mg-value').textContent = mg.toFixed(2).replace('.', ',');
                });
            });

            $('input').keypress(function (e) {
                var code = null;
                code = (e.keyCode ? e.keyCode : e.which);
                return (code == 13) ? false : true;
            });
        });
    </script>
</head>
<body>
<div class="container">
  
    <?php
    include ('../include.php');
     
    if (!$conn) {
        die("Falha na conexão com o banco de dados: " . mysqli_connect_error());
    }

    // Definições para paginação
    $rows_per_page = 12;
    $page = isset($_GET['page']) && is_numeric($_GET['page']) ? $_GET['page'] : 1;
    $offset = ($page - 1) * $rows_per_page;

	
    $sql_count = "SELECT COUNT(*) AS total FROM tabboletim ";
    $result_count = mysqli_query($conn, $sql_count);
    $row_count = mysqli_fetch_assoc($result_count);
    $total_rows = $row_count['total'];
    $total_pages = ceil($total_rows / $rows_per_page);

    $sql = "SELECT * FROM tabboletim ";
    $result = mysqli_query($conn, $sql);
    ?>

    <div class="mx-auto">
        <nav aria-label="breadcrumb">        
            <ol class="breadcrumb">                
                <li class="breadcrumb-item"><a href="">Área do docente</a></li>
                <li class="breadcrumb-item"><a href="Busca.php">Busca</a></li>
                <li class="breadcrumb-item active" aria-current="page">
                    Listagem de alunos (Anos Finais) -
                    <span style="color:red"> <?php echo $bimestre; ?>º Bimestre - Disciplina: <?php echo $mattx; ?></span>
                </li>    
                <li class="breadcrumb-item">
                    <button type="button" class="btn btn-primary" data-container="body" data-toggle="popover" data-placement="left" 
                    data-content="*Use a tecla Tab para navegar entre os campos / *A soma das notas serão efetuadas após a atualização"><i class="bi bi-info-square-fill"></i>
                    </button>
                </li>                
            </ol>            
        </nav>
    </div>

    <div class="mx-auto">
        <form method="POST" action="" autocomplete="off">
            <table class="table table-striped text-start align-middle table-bordered table-hover mb-0 table-sm">
                <thead class="thead">
                <tr>
                    <th>Sel.</th>
                    <th>Código</th>
                    <th>Nome</th>
                    <th>Tar.Min.</th>
                    <th>Pres.</th>
				     <th>SIM Anglo</th>
                    <th>Partic.</th>
                    <th>Avaliação</th>
                    <th>Faltas</th>
                    <th>M.G</th>
                </tr>
                </thead>
                <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><input type="checkbox" name="select[]" value="<?php echo $row["idaluno"]; ?>" title= "Selcione para alterar apenas este(a) aluno(a)"></td>
                        <td><?php echo $row["codaluno"]; ?></td>
                        <td><?php echo utf8_encode($row["nome"]); ?></td>
                        <td><input type="text" size="2" maxLength="3" value="<?php echo $row["tm" . $materia]; ?>" name="tarefamin1[<?php echo $row["codaluno"]; ?>]"></td>
                        <td><input type="text" size="2" maxLength="3" value="<?php echo $row["tc" . $materia]; ?>" name="tc[<?php echo $row["codaluno"]; ?>]"></td>
						 <td><input type="text" size="2" maxLength="3" value="<?php echo $row["p1p2" . $materia]; ?>" name="p1p2[<?php echo $row["codaluno"]; ?>]"></td>
                        <td><input type="text" size="2" maxLength="3" value="<?php echo $row["p1" . $materia]; ?>" name="p1[<?php echo $row["codaluno"]; ?>]"></td>
                        <td><input type="text" size="2" maxLength="3" value="<?php echo $row["aval" . $materia]; ?>" name="aval1[<?php echo $row["codaluno"]; ?>]"></td>
                        <td><input type="text" size="3" value="<?php echo $row["faltas" . $bimestre]; ?>" name="faltas[<?php echo $row["codaluno"]; ?>]"></td>
                        <td class="mg-value"><?php echo number_format($row[$materia], 2, ',', ''); ?></td>
                        <input type="hidden" name="codaluno[]" value="<?php echo $row["codaluno"]; ?>">
                        <input type="hidden" name="materiaesp[]" value="<?php echo $materia; ?>">
                        <input type="hidden" name="relbimestre[]" value="<?php echo $bimestre; ?>">
					
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        
              <button type="submit" id="enviar" name="enviar" class="btn btn-info btn-flutuante btn-sm">Atualizar</button></br>
         
        </form>
     <p class="text-danger">*Caixa de seleção para alterar apenas o aluno selecionado.</p>
        <nav aria-label="Page navigation example" class="mt-3">
            <ul class="pagination justify-content-center">
                <li class="page-item <?php if ($page <= 1) echo 'disabled'; ?>">
                    <a class="page-link" href="?page=<?php echo $page - 1; ?>">Anterior</a>
                </li>
                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                    <li class="page-item <?php if ($i == $page) echo 'active'; ?>">
                        <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                    </li>
                <?php endfor; ?>
                <li class="page-item <?php if ($page >= $total_pages) echo 'disabled'; ?>">
                    <a class="page-link" href="?page=<?php echo $page + 1; ?>">Próximo</a>
                </li>
            </ul>
        </nav>
    </div>
</div>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['enviar'])) {
    if (!$conn) {
        die("Falha na conexão com o banco de dados: " . mysqli_connect_error());
    }

    $tarefamin1 = $_POST['tarefamin1'];
    $tc = $_POST['tc'];
    $p1 = $_POST['p1'];
    $aval1 = $_POST['aval1'];
	  $p1p2= $_POST['p1p2'];
    $faltas = $_POST['faltas'];
    $codaluno = $_POST['codaluno'];
    $materiaesp = $_POST['materiaesp'];
    $relbimestre = $_POST['relbimestre'];
    $materiadp = $_SESSION['materiadp'];
    $selected_ids = $_POST['select'] ?? $codaluno;

    $updated_ids = array();

    foreach ($codaluno as $index => $id) {
        if (!in_array($id, $selected_ids)) {
            continue;
        }

        $tarmin1 = floatval($tarefamin1[$id]);
        $tc_value = floatval($tc[$id]);
        $p1_value = floatval($p1[$id]);
		 $p1p2_value = floatval($p1p2[$id]);
        $aval1_value = floatval($aval1[$id]);
        $faltas_value = intval($faltas[$id]);
        $materia = $materiaesp[$index];
        $bimestre = $relbimestre[$index];
        
		$mg_value = $tarmin1 + $tc_value + $p1_value + $aval1_value;
        $tmres = "tm" . $materia;
        $p1res = "p1" . $materia;
        $avalres = "aval" . $materia;
		 $p1p2res = "p1p2" . $materia;
        $faltares = "faltas" . $bimestre;
        $tcres = "tc" . $materia;
        $sql2 = "UPDATE TabBoletim SET $materia = '$mg_value', $tmres = '$tarmin1', $p1p2res = '$p1p2_value',$p1res = '$p1_value', $avalres = '$aval1_value', $tcres = '$tc_value', 
        $faltares = '$faltas_value' WHERE codaluno = '$id' AND Anoletivo = '$anoletivo'";
        $result2 = mysqli_query($conn, $sql2);

        if (!$result2) {
            die("Erro ao atualizar os dados: " . mysqli_error($conn));
        } else {
            $updated_ids[] = $id;
        }
		}

    
    echo "<script>alert('Dados atualizados com sucesso!'); window.location.href = 'bimestre.php';</script>";
  exit;
	
   }
    mysqli_close($conn);


?>
<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo"
crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.10.2/dist/umd/popper.min.js" integrity="sha384-S3poIHnkD6llO8d5aBQ6jDCT9FefHFLw4HgIogjZgmiQXPAPF2vJStXyxDYe5PzN"
crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.min.js" integrity="sha384-QJHtvGhmr9G9K5K2ID0YPSFYrvqIKdYkawFh5YY0M3S2tK9z8i2VJEt0hP0fPbSu"
crossorigin="anonymous"></script>
</body>
</html>
