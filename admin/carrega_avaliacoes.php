<?php
include("../include.php");

if (isset($_POST['idplano'])) {
    $idplano = intval($_POST['idplano']);

    $sql = "SELECT * FROM tabavaliacao WHERE idplano = $idplano";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        echo '<table class="table table-sm table-bordered mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="bg-light" style="font-size: 14px; padding: 10px;">Disciplina</th>
                        <th class="bg-light" style="font-size: 14px; padding: 10px;">Assunto</th>
                        <th class="bg-light" style="font-size: 14px; padding: 10px;">Data</th>
                        <th class="bg-light" style="font-size: 14px; padding: 10px;">Status</th>
                    </tr>
                </thead>
                <tbody>';

        while ($row = mysqli_fetch_assoc($result)) {
            echo '<tr>
                    <td class="text-dark small" style="color: navy; font-size: 10pt;">' . htmlspecialchars($row['disciplina']) . '</td>
                    <td class="text-dark small" style="color: navy; font-size: 10pt;">' . htmlspecialchars($row['assunto']) . '</td>
                    <td class="text-dark small" style="color: navy; font-size: 10pt;">' . htmlspecialchars($row['dataaval']) . '</td>
                    <td class="text-dark small" style="color: navy; font-size: 10pt;">' . htmlspecialchars($row['statusavaliacao']) . '</td>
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
