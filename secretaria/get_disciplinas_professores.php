<?php
include '../include.php';

$idturma = $_GET['idturma'] ?? '';

// Buscar o curso da turma
$sqlCurso = "SELECT idcurso FROM tabaluno WHERE idturma = '$idturma' LIMIT 1";
$resultCurso = mysqli_query($conn, $sqlCurso);

if ($resultCurso && $curso = mysqli_fetch_assoc($resultCurso)) {
    $idcurso = $curso['idcurso'];

    // Buscar disciplinas do curso
    $sqlDisciplinas = "SELECT * FROM disciplinas WHERE idcurso = '$idcurso'";
    $resultDisciplinas = mysqli_query($conn, $sqlDisciplinas);

    if ($resultDisciplinas && mysqli_num_rows($resultDisciplinas) > 0) {
        while ($disciplina = mysqli_fetch_assoc($resultDisciplinas)) {
            $iddisciplina = $disciplina['iddisciplina'];
            $nomedisciplina = utf8_encode($disciplina['nomedisciplina']);

            echo "<li class='list-group-item bg-light text-dark'><strong>$nomedisciplina</strong></li>";
            echo "<ul class='list-group mb-2'>";

            // Buscar os professores associados à disciplina e turma
            $sqlProfessores = "
                SELECT p.idprof, p.nomeprof, idassocia
                FROM associaprof_disc ad
                INNER JOIN professores p ON ad.idprof = p.idprof
                WHERE ad.iddisciplina = '$iddisciplina' AND ad.idturma = '$idturma' 
            ";

            $resultProfessores = mysqli_query($conn, $sqlProfessores);

            if ($resultProfessores && mysqli_num_rows($resultProfessores) > 0) {
                while ($professor = mysqli_fetch_assoc($resultProfessores)) {
                    $idProfessor = $professor['idprof'];
                    $nomeProfessor = utf8_encode($professor['nomeprof']);
					$idassocia = $professor['idassocia'];

                    echo "<li class='list-group-item d-flex justify-content-between align-items-center'>";
                    echo "<span>
                            <button type='button' class='btn btn-outline-primary btn-sm' data-bs-toggle='modal'
                                    data-bs-target='#modalAlterarProfessor'
                                    data-id='$idProfessor'
                                    data-disc='$iddisciplina'
                                    data-nome='$nomeProfessor'
                                    data-idturma='$idturma'>
                                <img src='icones/docentealt.png' width='20' title='Alterar professor'>
                            </button>
                            &nbsp; $nomeProfessor
                          </span>";

                    echo "<form method='POST' action='excluir_associacao.php' class='d-inline'>
                            <input type='hidden' name='iddisc' value='$iddisciplina'> 
                            <input type='hidden' name='idprof' value='$idProfessor'> 
                            <input type='hidden' name='idturma' value='$idturma'>
							<input type='hidden' name='idassocia' value='$idassocia'>
							
                            <button type='submit' class='btn btn-outline-danger btn-sm' onclick='return confirmarExclusao()'>
                                <img src='icones/excluedisc.png' width='20' title='Excluir professor'>
                            </button>
                          </form>";
                    echo "</li>";
                }
            } else {
            
				// Nenhum professor encontrado para a disciplina e turma
$idProfessor = 0; // ou outro valor que represente "nenhum"
$nomeProfessor = "Sem professor atribuído";
                echo "<li class='list-group-item'>
                        <button type='button' class='btn btn-outline-primary btn-sm' data-bs-toggle='modal'
                                    data-bs-target='#modalAlterarProfessor'
                                    data-id='$idProfessor'
                                    data-disc='$iddisciplina'
                                    data-nome='$nomeProfessor'
                                    data-idturma='$idturma'>
                            <img src='icones/question.png' width='20' title='Adicionar professor'>
                        </button>
                        
                      </li>";
            }

            echo "</ul>";
        }
    } else {
        echo "<li class='list-group-item'>Nenhuma disciplina encontrada.</li>";
    }
} else {
    echo "<li class='list-group-item'>Curso não encontrado para a turma selecionada.</li>";
}
?>
