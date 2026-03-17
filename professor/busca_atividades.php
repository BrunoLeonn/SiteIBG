


<?php
include("include.php");

if (isset($_POST['iddisc'])) {

	$idturma = $_POST['idturma'] ?? '';
	$idprof  = $_POST['idprof'] ?? '';
	$idcurso = $_POST['idcurso'] ?? '';
	$dataprazo = $_POST['dataprazo'] ?? '';
	$assunto = $_POST['assunto'] ?? '';
	$iddisc = $_POST['iddisc'] ?? '';
	$nomedisc = $_POST['nomedisc'] ?? '';
	$idatividade = $_POST['idatividade'];

    $sql = "SELECT * FROM atividades WHERE iddisc = '$iddisc' And idturma = '$idturma' ";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        echo '<table class="table table-sm table-bordered mb-0">
                <thead class="table-light">
                    <tr>
					   <th style="width: 15%; font-size: 12px; padding: 10px;">Data</th>
                       <th style="width: 35%; font-size: 12px; padding: 10px;">Descricao</th>                                    
						<th style="width: 15%; font-size: 12px; padding: 10px;">Prazo entrega</th>
                       <th style="width: 15%; font-size: 12px; padding: 10px;">Status</th>
                    </tr>
                </thead>
                <tbody>';

        while ($row = mysqli_fetch_assoc($result)) {
            echo '<tr>
					<td class="text-dark small" style="color: navy; font-size: 10pt;">' . date('d/m/Y', strtotime($row['dataativ']))  . '</td>
                 <td class="text-dark small" style="color: navy; font-size: 10pt;">' . ($row['descricao']) . '</td>   
                   
					<td class="text-dark small" style="color: navy; font-size: 10pt;">' . htmlspecialchars($row['dataprazo']) . '</td>
                    <td class="text-dark small" style="color: navy; font-size: 10pt;">' . htmlspecialchars($row['status']) . '</td>
					<td>
        <div class="d-flex gap-2">
		
            <form action="editar_avaliacao.php" method="post">
                <input type="hidden" name="idatividade" value="' . $row['idatividade'] . '">
                <input type="hidden" name="dataprazo" value="' . $row['dataprazo'] . '">
                <input type="hidden" name="horprazo" value="' . $row['horaprazo'] . '">
                <button type="submit" class="btn btn-sm btn-warning">Editar</button>
            </form>

            <form action="excluir_avaliacao.php" method="post" onsubmit="return confirm(\'Tem certeza que deseja excluir esta avaliação?\');">
                <input type="hidden" name="idatividade" value="' . $row['idatividade'] . '">
                <button type="submit" class="btn btn-sm btn-danger">Excluir</button>
            </form>
        </div>
    </td>
                  </tr>';
        }

        echo '</tbody></table>';
    } else {
        echo '<div class="text-muted">Nenhuma atividade encontrada.</div>';
    }
} else {
    echo '<div class="text-danger">ID do plano não recebido.</div>';
}
?>

