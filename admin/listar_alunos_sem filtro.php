<?php
session_start();
include '../include.php'; // Ajuste o caminho se necessário (ex: '../include.php')
mysqli_set_charset($conn, "utf8");

if (!$conn) {
    die("Falha na conexão com o banco de dados: " . mysqli_connect_error());
}

$mensagem_sucesso = '';
$mensagem_erro = '';

// --- Processamento da Ação de Inserir Nota ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'inserir_nota_entry') {
    $idaluno_insert = filter_input(INPUT_POST, 'idaluno_insert', FILTER_SANITIZE_NUMBER_INT);
    $iddisciplina_insert = filter_input(INPUT_POST, 'iddisciplina_insert', FILTER_SANITIZE_NUMBER_INT);
    $idcurso_insert = filter_input(INPUT_POST, 'idcurso_insert', FILTER_SANITIZE_NUMBER_INT);
    $idturma_insert = filter_input(INPUT_POST, 'idturma_insert', FILTER_SANITIZE_NUMBER_INT);

    // 1. Verificar se a entrada já existe
    $check_sql = "SELECT COUNT(*) FROM notas WHERE idaluno = ? AND iddisciplina = ? AND idturma = ?";
    $stmt_check = mysqli_prepare($conn, $check_sql);
    mysqli_stmt_bind_param($stmt_check, "iii", $idaluno_insert, $iddisciplina_insert, $idturma_insert);
    mysqli_stmt_execute($stmt_check);
    mysqli_stmt_bind_result($stmt_check, $count);
    mysqli_stmt_fetch($stmt_check);
    mysqli_stmt_close($stmt_check);

    if ($count == 0) {
        // 2. Obter idboletim e nomealuno (necessário para a tabela notas)
        $sql_boletim_info = "SELECT idboletim, nomealuno FROM boletim WHERE idaluno = ? AND idcurso = ? AND idturma = ?";
        $stmt_boletim = mysqli_prepare($conn, $sql_boletim_info);
        mysqli_stmt_bind_param($stmt_boletim, "iii", $idaluno_insert, $idcurso_insert, $idturma_insert);
        mysqli_stmt_execute($stmt_boletim);
        $result_boletim = mysqli_stmt_get_result($stmt_boletim);
        $boletim_info = mysqli_fetch_assoc($result_boletim);
        mysqli_stmt_close($stmt_boletim);

        if ($boletim_info) {
            $idboletim = $boletim_info['idboletim'];
            $nomealuno = $boletim_info['nomealuno'];

            // 3. Inserir na tabela notas
            $insert_sql = "INSERT INTO notas (idboletim, idaluno, idcurso, idturma, iddisciplina) VALUES (?, ?, ?, ?, ?)";
            $stmt_insert = mysqli_prepare($conn, $insert_sql);
            mysqli_stmt_bind_param($stmt_insert, "iiiii", $idboletim, $idaluno_insert, $idcurso_insert, $idturma_insert, $iddisciplina_insert);

            if (mysqli_stmt_execute($stmt_insert)) {
                $mensagem_sucesso = "Entrada de nota para o aluno " . htmlspecialchars($nomealuno) . " na disciplina inserida com sucesso!";
            } else {
                $mensagem_erro = "Erro ao inserir entrada de nota: " . mysqli_error($conn);
            }
            mysqli_stmt_close($stmt_insert);
        } else {
            $mensagem_erro = "Boletim não encontrado para o aluno, curso e turma. Verifique a tabela 'boletim'.";
        }
    } else {
        $mensagem_erro = "Entrada de nota para este aluno e disciplina já existe.";
    }

    // Redireciona para a mesma página com os filtros para evitar re-submissão do POST
    header("Location: listar_alunos.php?turma_id=" . ($_POST['idturma_redirect'] ?? '') . "&disciplina_id=" . ($_POST['iddisciplina_redirect'] ?? '') . "&search_nome=" . urlencode($_POST['search_nome_redirect'] ?? ''));
    exit;
}

// --- Variáveis de Filtro (GET) ---
$filter_turma_id = filter_input(INPUT_GET, 'turma_id', FILTER_SANITIZE_NUMBER_INT);
$filter_disciplina_id = filter_input(INPUT_GET, 'disciplina_id', FILTER_SANITIZE_NUMBER_INT);
$search_nome = filter_input(INPUT_GET, 'search_nome', FILTER_SANITIZE_STRING);

// --- Obter Turmas para o Filtro ---
$turmas = [];
$sql_turmas = "SELECT idturma, nometurma FROM turmas ORDER BY nometurma";
$res_turmas = mysqli_query($conn, $sql_turmas);
while ($row = mysqli_fetch_assoc($res_turmas)) {
    $turmas[] = $row;
}

// --- Obter Disciplinas para o Filtro (baseado na turma selecionada) ---
$disciplinas = [];
$idcurso_da_turma_selecionada = null;
if ($filter_turma_id) {
    $sql_curso_da_turma = "SELECT idcurso FROM turmas WHERE idturma = ?";
    $stmt_curso = mysqli_prepare($conn, $sql_curso_da_turma);
    mysqli_stmt_bind_param($stmt_curso, "i", $filter_turma_id);
    mysqli_stmt_execute($stmt_curso);
    mysqli_stmt_bind_result($stmt_curso, $idcurso_da_turma_selecionada);
    mysqli_stmt_fetch($stmt_curso);
    mysqli_stmt_close($stmt_curso);

    if ($idcurso_da_turma_selecionada) {
        $sql_disciplinas = "SELECT iddisciplina, nomedisc FROM disciplinas WHERE idcurso = ? ORDER BY nomedisc";
        $stmt_disciplinas = mysqli_prepare($conn, $sql_disciplinas);
        mysqli_stmt_bind_param($stmt_disciplinas, "i", $idcurso_da_turma_selecionada);
        mysqli_stmt_execute($stmt_disciplinas);
        $result_disciplinas = mysqli_stmt_get_result($stmt_disciplinas);
        while ($row = mysqli_fetch_assoc($result_disciplinas)) {
            $disciplinas[] = $row;
        }
        mysqli_stmt_close($stmt_disciplinas);
    }
}

// --- Obter Alunos com Base nos Filtros e Status da Entrada de Nota ---
$alunos_info = [];
$sql_alunos = "
    SELECT
        ta.idaluno,
        ta.nomealuno,
        ta.cpf,
        ta.idcurso,
        t.nometurma,
        c.nomecurso,
        CASE WHEN n.idaluno IS NOT NULL THEN 'Sim' ELSE 'Não' END AS tem_entrada_nota
    FROM
        tabaluno AS ta
    LEFT JOIN
        turmas AS t ON ta.idturma = t.idturma
    LEFT JOIN
        cursos AS c ON ta.idcurso = c.idcurso
    LEFT JOIN
        notas AS n ON ta.idaluno = n.idaluno
                   AND n.iddisciplina = ? -- Usamos o ID da disciplina selecionada aqui
                   AND n.idturma = ta.idturma
    WHERE 1=1";

$types = '';
$params = [];

// O primeiro parâmetro é sempre o ID da disciplina para o LEFT JOIN, mesmo que seja nulo
$types .= 'i';
$params[] = $filter_disciplina_id; // Este pode ser nulo se nenhuma disciplina for selecionada

if ($filter_turma_id) {
    $sql_alunos .= " AND ta.idturma = ?";
    $types .= 'i';
    $params[] = $filter_turma_id;
}

if ($search_nome) {
    $sql_alunos .= " AND ta.nomealuno LIKE ?";
    $types .= 's';
    $params[] = '%' . $search_nome . '%';
}

$sql_alunos .= " ORDER BY ta.nomealuno";

$stmt_alunos = mysqli_prepare($conn, $sql_alunos);

// --- CORREÇÃO DA LIGAÇÃO DE PARÂMETROS ---
// Crie um array de referências para os parâmetros.
// O primeiro elemento deste array será a string de tipos.
$bind_refs = [];
$bind_refs[] = $types; // Adiciona a string de tipos como o primeiro elemento

// Adiciona os valores dos parâmetros por referência
for ($i = 0; $i < count($params); $i++) {
    $bind_refs[] = &$params[$i]; // Passa por referência
}

// Chame mysqli_stmt_bind_param usando call_user_func_array
// O primeiro argumento de call_user_func_array é um array [object, 'methodName']
// O segundo argumento é o array de parâmetros para o método
if (!empty($params) || $types === 'i') { // Sempre haverá pelo menos o iddisciplina
    call_user_func_array([$stmt_alunos, 'bind_param'], $bind_refs);
}
// --- FIM DA CORREÇÃO ---


mysqli_stmt_execute($stmt_alunos);
$result_alunos = mysqli_stmt_get_result($stmt_alunos);

while ($row = mysqli_fetch_assoc($result_alunos)) {
    $alunos_info[] = $row;
}
mysqli_stmt_close($stmt_alunos);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Alunos e Manutenção de Notas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Roboto', sans-serif; font-size: 10pt; }
        .container { max-width: 1000px; margin-top: 20px; }
    </style>
</head>
<body>
<div class="container bg-white shadow p-4 rounded">
    <h3 class="mb-4">Lista de Alunos e Manutenção de Notas</h3>

    <?php if ($mensagem_sucesso): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php echo $mensagem_sucesso; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    <?php if ($mensagem_erro): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?php echo $mensagem_erro; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <form method="GET" action="">
        <div class="row mb-3 align-items-end">
            <div class="col-md-4">
                <label for="turma_id" class="form-label">Filtrar por Turma:</label>
                <select name="turma_id" id="turma_id" class="form-select" onchange="this.form.submit()">
                    <option value="">Todas as Turmas</option>
                    <?php foreach ($turmas as $turma): ?>
                        <option value="<?php echo $turma['idturma']; ?>" <?php echo ($filter_turma_id == $turma['idturma']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($turma['nometurma']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label for="disciplina_id" class="form-label">Filtrar por Disciplina:</label>
                <select name="disciplina_id" id="disciplina_id" class="form-select" onchange="this.form.submit()" <?php echo empty($disciplinas) ? 'disabled' : ''; ?>>
                    <option value="">-- Selecione uma Disciplina --</option>
                    <?php foreach ($disciplinas as $disciplina): ?>
                        <option value="<?php echo $disciplina['iddisciplina']; ?>" <?php echo ($filter_disciplina_id == $disciplina['iddisciplina']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($disciplina['nomedisc']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label for="search_nome" class="form-label">Buscar por Nome:</label>
                <input type="text" name="search_nome" id="search_nome" class="form-control" value="<?php echo htmlspecialchars($search_nome); ?>" placeholder="Digite o nome do aluno">
            </div>
            <div class="col-md-1">
                <button type="submit" class="btn btn-primary w-100">Filtrar</button>
            </div>
        </div>
    </form>

    <?php if ($filter_turma_id && !$filter_disciplina_id): ?>
        <div class="alert alert-info mt-3">
            Por favor, selecione uma **disciplina** para verificar o status das entradas de notas.
        </div>
    <?php elseif (empty($alunos_info)): ?>
        <div class="alert alert-info mt-3">Nenhum aluno encontrado com os filtros aplicados.</div>
    <?php else: ?>
        <table class="table table-striped table-bordered table-hover small mt-3">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome do Aluno</th>
                    <th>CPF</th>
                    <th>Turma</th>
                    <th>Curso</th>
                    <th>Entrada de Nota (Disciplina Selecionada)</th>
                    <th>Ação</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($alunos_info as $aluno): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($aluno['idaluno']); ?></td>
                        <td><?php echo htmlspecialchars($aluno['nomealuno']); ?></td>
                        <td><?php echo htmlspecialchars($aluno['cpf']); ?></td>
                        <td><?php echo htmlspecialchars($aluno['nometurma']); ?></td>
                        <td><?php echo htmlspecialchars($aluno['nomecurso']); ?></td>
                        <td>
                            <?php if ($filter_disciplina_id): ?>
                                <?php if ($aluno['tem_entrada_nota'] == 'Sim'): ?>
                                    <span class="badge bg-success">✅ Sim</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">❌ Não</span>
                                <?php endif; ?>
                            <?php else: ?>
                                <span class="badge bg-secondary">N/A</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($filter_disciplina_id && $aluno['tem_entrada_nota'] == 'Não'): ?>
                                <form method="POST" action="">
                                    <input type="hidden" name="action" value="inserir_nota_entry">
                                    <input type="hidden" name="idaluno_insert" value="<?php echo $aluno['idaluno']; ?>">
                                    <input type="hidden" name="iddisciplina_insert" value="<?php echo $filter_disciplina_id; ?>">
                                    <input type="hidden" name="idcurso_insert" value="<?php echo $aluno['idcurso']; ?>">
                                    <input type="hidden" name="idturma_insert" value="<?php echo $aluno['idturma'] ?? $filter_turma_id; ?>">
                                    <input type="hidden" name="idturma_redirect" value="<?php echo htmlspecialchars($filter_turma_id); ?>">
                                    <input type="hidden" name="iddisciplina_redirect" value="<?php echo htmlspecialchars($filter_disciplina_id); ?>">
                                    <input type="hidden" name="search_nome_redirect" value="<?php echo htmlspecialchars($search_nome); ?>">
                                    <button type="submit" class="btn btn-sm btn-success">Criar Entrada</button>
                                </form>
                            <?php else: ?>
                                <button class="btn btn-sm btn-light" disabled>Não Aplicável</button>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php mysqli_close($conn); ?>