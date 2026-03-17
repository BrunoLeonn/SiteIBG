


<?php
include("../include.php");

if (isset($_POST['idplano'])) {
    $idplano = intval($_POST['idplano']);
	$idturma = $_POST['idturma'] ?? '';
	$idprof  = $_POST['idprof'] ?? '';
	$idcurso = $_POST['idcurso'] ?? '';
	$dataprazo = $_POST['dataprazo'] ?? '';
	$assunto = $_POST['assunto'] ?? '';
	$iddisc = $_POST['iddisc'] ?? '';
	$nomedisc = $_POST['nomedisc'] ?? '';

    $sql = "SELECT * FROM atividades WHERE idplano = $idplano";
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
                   
					<td class="text-dark small" style="color: navy; font-size: 10pt;">' . htmlspecialchars($row['prazoentrega']) . '</td>
                    <td class="text-dark small" style="color: navy; font-size: 10pt;">' . htmlspecialchars($row['status']) . '</td>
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

