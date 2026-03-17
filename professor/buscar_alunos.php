<?php
require 'include.php'; 
mysqli_set_charset($conn, "utf8");

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["idturma"])) {
    $idturma = intval($_POST["idturma"]);
	$iddisc = intval($_POST["iddisc"]);
	$idplano=intval($_POST["idplano"]);
	$tempo=intval($_POST["tempo"]);
	    
$sql = "SELECT a.idaluno, a.nomealuno
        FROM tabaluno a 
        WHERE a.idturma = $idturma ORDER BY nomealuno";

$res = mysqli_query($conn, $sql);

if ($res && mysqli_num_rows($res) > 0) {
    while ($row = mysqli_fetch_assoc($res)) {
        $idaluno = intval($row['idaluno']);
        $nomealuno = htmlspecialchars($row['nomealuno']);

        // Buscar frequência específica do aluno
        $sqlfreq = "SELECT * FROM frequencia 
                    WHERE idplano = $idplano AND idaluno = $idaluno";
        $resfreq = mysqli_query($conn, $sqlfreq);
        $presenca = $tempo;
        $falta = $tempo;
        $justificativa = '';

        if ($rowfreq = mysqli_fetch_assoc($resfreq)) {
            $presenca = intval($rowfreq['presenca']);
            $falta = intval($rowfreq['falta']);
            $justificativa = htmlspecialchars($rowfreq['justificativa']);
        }

        // Define checked no switch
        $checked = $presenca > 0 ? "checked" : "";
        $presManual = $rowfreq['qtdemanual'] ?? 0;
		
		
			
        echo "<tr>
    <td style='font-size: 0.875rem; width:20px;' class='text-truncate'>{$nomealuno}</td>


    <td>
        <div class='d-flex align-items-center gap-3'>
	<label class='form-check-label estado-label ms-1' for='switch_{$idaluno}'>Falta</label>
            <!-- Presença/Falta Switch -->
            <div class='form-check form-switch m-0'>
		
                <input class='form-check-input switch-frequencia' 
                       type='checkbox' 
                       role='switch'
                       id='switch_{$idaluno}'
                       data-idaluno='{$idaluno}'
                       $checked>
                <label class='form-check-label estado-label ms-1' for='switch_{$idaluno}'>Presença</label>
            </div>

            <!-- Quantidade de Faltas -->
            <div class='d-flex align-items-center gap-1'>
                <label class='mb-0' for='presmanuais_{$idaluno}'>Qtde:</label>
                <input type='number' 
                       name='presmanuais[{$idaluno}]' 
                       id='presmanuais_{$idaluno}' 
                       class='form-control form-control-sm' 
                       style='width: 60px;' 
                       min='0' 
                       value='{$presManual}'>
            </div>

            <!-- Inputs hidden -->
            <input type='hidden' name='presenca[{$idaluno}]' class='presenca_{$idaluno}' value='{$presenca}'>
            <input type='hidden' name='falta[{$idaluno}]' class='falta_{$idaluno}' value='{$falta}'>
            <input type='hidden' name='idaluno[]' value='{$idaluno}'>
        </div>
    </td>

    <td class='text-center'>
    <div class='form-check m-0'>
        <input class='form-check-input switch-justificada' 
               type='checkbox' 
               id='justificada_{$idaluno}' 
               name='justificada[{$idaluno}]' 
               data-idaluno='{$idaluno}'
               value='1'
               " . (!empty($justificativa) ? "checked" : "") . ">
        <label class='form-check-label ms-1' for='justificada_{$idaluno}'>F.Just.</label>    
    </div>

    <div id='descricao_justificativa_{$idaluno}' style='" . (!empty($justificativa) ? "display:block;" : "display:none;") . " margin-top:5px;'>
        <textarea name='justificativa[{$idaluno}]' 
                  class='form-control form-control-sm' 
                  rows='2' 
                  placeholder='Descreva a justificativa'>{$justificativa}</textarea>
    </div>
</td>
</tr>";
    }
}

}



        
    
?>
