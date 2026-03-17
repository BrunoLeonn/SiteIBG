<?php
include("include.php");
mysqli_set_charset($conn, "utf8");
if (isset($_POST['iddisciplina'])) {
    $idplano = intval($_POST['idplano']);
	$idturma = intval($_POST['idturma']);
    $iddisciplina = intval($_POST['iddisciplina']);


    $sql = "SELECT * FROM tabavaliacao WHERE iddisciplina = $iddisciplina And idturma = $idturma ";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
		
        echo '<table class="table table-sm table-bordered mb-0" id="tabela-avaliacoes">
                <thead class="table-light">
                    <tr>
                        <th style="font-size: 14px; padding: 10px;">Disciplina</th>
                        <th style="font-size: 14px; padding: 10px;">Assunto</th>
                        <th style="font-size: 14px; padding: 10px;">Data</th>
                        <th style="font-size: 14px; padding: 10px;">Horário</th>
                        <th style="font-size: 14px; padding: 10px;">Status</th>
                        <th style="font-size: 14px; padding: 10px;">Ações</th>
                    </tr>
                </thead>
                <tbody>';

        while ($row = mysqli_fetch_assoc($result)) {
			
            echo '<tr>
    <td class="text-dark small" style="padding: 8px; min-width: 150px;">' . htmlspecialchars($row['disciplina']) . '</td>
    <td class="text-dark small">' . htmlspecialchars($row['assunto']) . '</td>
    
    <td class="text-dark small">
        <input type="date" name="dataaval" class="form-control form-control-sm"  
            value="' . date('Y-m-d', strtotime($row['dataaval'])) . '" 
            data-id="' . $row['idavaliacao'] . '" />
    </td>
    
    <td class="text-dark small">
        <input type="time" name="horario" class="form-control form-control-sm" 
            value="' . htmlspecialchars($row['horario']) . '" 
            data-id="' . $row['idavaliacao'] . '" />
    </td>
    
    <td class="text-dark small">' . htmlspecialchars($row['statusavaliacao']) . '</td>

    <td>
        <div class="d-flex gap-2">
		
            <form action="editar_avaliacao.php" method="post">
                <input type="hidden" name="idavaliacao" value="' . $row['idavaliacao'] . '">
                <input type="hidden" name="dataaval" value="' . $row['dataaval'] . '">
                <input type="hidden" name="horario" value="' . $row['horario'] . '">
                <button type="submit" class="btn btn-sm btn-warning">Editar</button>
            </form>

            <form action="excluir_avaliacao.php" method="post" onsubmit="return confirm(\'Tem certeza que deseja excluir esta avaliação?\');">
                <input type="hidden" name="idavaliacao" value="' . $row['idavaliacao'] . '">
                <button type="submit" class="btn btn-sm btn-danger">Excluir</button>
            </form>
        </div>
    </td>
</tr>';

        }

        echo '</tbody></table>';
    } else {
        echo '<div class="text-muted">Nenhuma avaliação encontrada.</div>';
    }
} else {
    echo '<div class="text-danger">ID do plano não recebido.</div>';
}
?>