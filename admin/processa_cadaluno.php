<?php
session_start(); // Inicia a sessão
include '../include.php'; // Inclui a conexão com o banco
mysqli_set_charset($conn, "utf8");



// Verifica se os dados foram enviados via POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Obtém os dados do formulário e sanitiza
    $nomealuno = mysqli_real_escape_string($conn, $_POST['nomealuno']);
    $curso = mysqli_real_escape_string($conn, $_POST['nomecurso']);
    $idcurso = mysqli_real_escape_string($conn, $_POST['curso']);
    $cpf = mysqli_real_escape_string($conn, $_POST['cpf']);
    $rg = mysqli_real_escape_string($conn, $_POST['rg']);
    $nascimento = mysqli_real_escape_string($conn, $_POST['nascimento']);
    $naturalidade = mysqli_real_escape_string($conn, $_POST['naturalidade']);
    $estcivil = mysqli_real_escape_string($conn, $_POST['estcivil']);
    $profissao = mysqli_real_escape_string($conn, $_POST['profissao']);
    $endereco = mysqli_real_escape_string($conn, $_POST['endereco']);
    $bairro = mysqli_real_escape_string($conn, $_POST['bairro']);
    $cidade = mysqli_real_escape_string($conn, $_POST['cidade']);
    $estado = mysqli_real_escape_string($conn, $_POST['estado']);
    $cep = mysqli_real_escape_string($conn, $_POST['cep']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $fone = mysqli_real_escape_string($conn, $_POST['fone']);
    $turma = mysqli_real_escape_string($conn, $_POST['turma']);
    $turno = mysqli_real_escape_string($conn, $_POST['turno']);
    $nometurma = mysqli_real_escape_string($conn, $_POST['nometurma']);
	 $valorcurso = mysqli_real_escape_string($conn, $_POST['valorcurso']);
   $filiacao = mysqli_real_escape_string($conn, $_POST['filiacao']);
// Limpar o CPF e pegar os 4 primeiros números
$cpf_limpo = preg_replace('/\D/', '', $cpf);
$senha = substr(preg_replace('/\D/', '', $cpf), 0, 4); 
    // Query para inserir na tabela tabaluno
    $sql = "INSERT INTO tabaluno (
                nomealuno, curso, idcurso, cpf, rg, nasc, naturalidade, estcivil, profissao,turma,idturma,valorcurso,
                endereco, bairro, cidade, estado, cep, email, fone, turno, status,filiacao,login,senha,statusaluno
            ) VALUES (
                '$nomealuno', '$curso', '$idcurso', '$cpf', '$rg', '$nascimento', '$naturalidade', 
                '$estcivil', '$profissao', '$nometurma','$turma','$valorcurso', '$endereco', '$bairro', '$cidade', '$estado', 
                '$cep', '$email', '$fone', '$turno', 'Ativo','$filiacao','$email','$senha','Cursando'
            )";

    if (mysqli_query($conn, $sql)) {
        $idaluno = mysqli_insert_id($conn); // Obtém o ID do aluno recém-inserido
        
        // Inserção na tabela boletim
        $sqlboletim = "INSERT INTO boletim (idaluno,nomealuno, idcurso, curso,idturma,turma, turno, anoletivo) 
                       VALUES              ('$idaluno','$nomealuno', '$idcurso', '$curso', '$turma','$nometurma' ,'$turno', YEAR(CURDATE()))";

        if (mysqli_query($conn, $sqlboletim)) {
            $idboletim = mysqli_insert_id($conn); // Obtém o ID do boletim recém-inserido

            // Buscar todas as disciplinas associadas ao curso
            $sqlDisciplinas = "SELECT iddisciplina FROM disciplinas WHERE idcurso = '$idcurso'";
            $resultDisciplinas = mysqli_query($conn, $sqlDisciplinas);

            if ($resultDisciplinas) {
                while ($row = mysqli_fetch_assoc($resultDisciplinas)) {
                    $iddisciplina = $row['iddisciplina'];

                    // Inserir na tabela notas para cada disciplina do curso
                    $sqlnotas = "INSERT INTO notas (idboletim, idaluno, idcurso, idturma, iddisciplina) 
                                 VALUES ('$idboletim', '$idaluno', '$idcurso', '$turma', '$iddisciplina')";

                    mysqli_query($conn, $sqlnotas);
                }
            } else {
                echo "Erro ao buscar disciplinas: " . mysqli_error($conn);
            }

            // Salva os dados necessários na sessão
            $_SESSION['idaluno'] = $idaluno;
            $_SESSION['idcurso'] = $idcurso;

           
        } else {
            echo "Erro ao inserir no boletim: " . mysqli_error($conn);
        }
    } else {
        echo "Erro ao inserir no tabaluno: " . mysqli_error($conn);
    }
	header('Location:alunos.php');
exit;
    // Fecha a conexão com o banco de dados
    mysqli_close($conn);
}
?>
