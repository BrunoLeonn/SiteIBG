<?php
require_once '../include.php';
mysqli_set_charset($conn, "utf8mb4");

// Verificar se temos um contato selecionado
$contato = '';
$etiqueta_filtro = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['contato'])) {
    $contato = mysqli_real_escape_string($conn, $_POST['contato']);
} elseif ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['contato'])) {
    $contato = mysqli_real_escape_string($conn, $_GET['contato']);
}

// Verificar se temos uma etiqueta para filtrar
if (isset($_GET['etiqueta'])) {
    $etiqueta_filtro = mysqli_real_escape_string($conn, $_GET['etiqueta']);
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?php echo empty($contato) ? 'Chats - Kanban' : 'Chat com ' . htmlspecialchars($contato); ?>
    </title>

   

    
</head>
<body>

<?php if (empty($contato)): ?>

<!-- ==================== TELA KANBAN ==================== -->

<div class="row g-4" id="kanban-board">

   <?php
    // Número do usuário logado (vem da sessão ou login)
    $whatsapp = isset($_SESSION['whatsapp']) && !empty($_SESSION['whatsapp']) 
        ? '55' . preg_replace('/\D/', '', $_SESSION['whatsapp']) 
        : null;


// === Consulta das conversas ===
 $sql_conversas = "
    SELECT 
        c.id,
        c.contato,
        c.nome,
        c.mensagem,
        c.criado_em AS ultima_interacao,
        c.meunumero,
        COALESCE(c.etiqueta, 'Cadastro') AS etiqueta,
        (SELECT COUNT(*) 
         FROM conversas c2 
         WHERE c2.contato = c.contato) AS total_mensagens
    FROM conversas c
    " . (!empty($whatsapp) ? "WHERE c.meunumero = '" . mysqli_real_escape_string($conn, $whatsapp) . "'" : "") . "
    ORDER BY c.criado_em DESC";


$res_conversas = mysqli_query($conn, $sql_conversas);
if (!$res_conversas) {
    die("Erro na consulta: " . mysqli_error($conn));
}

// === PASSO 1: Carregar etiquetas do banco (sem fixas no código) ===
$sql_etiquetas = "SELECT nome, cor FROM kanban_etiquetas ORDER BY ordem";
$res_etiquetas = mysqli_query($conn, $sql_etiquetas);
if (!$res_etiquetas) {
    die("Erro ao buscar etiquetas: " . mysqli_error($conn));
}

$colunas = [];
while ($row = mysqli_fetch_assoc($res_etiquetas)) {
    $nome = $row['nome'];
    $cor = $row['cor'] ?: 'bg-secondary';
    $colunas[$nome] = [
        'titulo' => htmlspecialchars($nome),
        'cor' => htmlspecialchars($cor)
    ];
}

// === PASSO 2: Inicializar Kanban com as colunas ===
$kanban = [];
foreach ($colunas as $etiqueta => $info) {
    $kanban[$etiqueta] = [];
}

// === PASSO 3: Preencher as colunas com conversas ===
while ($row = mysqli_fetch_assoc($res_conversas)) {
    $tag = $row['etiqueta'] ?? 'Contato';
    if (!array_key_exists($tag, $kanban)) {
        // Se etiqueta não existe no banco, joga em "Cadastro"
        $tag = 'Contato';
    }
    $kanban[$tag][] = $row;
}
?>

<!-- Renderização das colunas -->
<div class="row g-4" id="kanban-board">
<?php foreach ($colunas as $etiqueta => $info): ?>
    <div class="col-md-3" id="coluna-<?= strtolower(preg_replace('/\s+/', '-', $etiqueta)) ?>">
        <div class="kanban-header text-white p-2 rounded text-center"
             style="background-color: <?= htmlspecialchars($info['cor']) ?>;">
            <?= $info['titulo'] ?> 
           (<?= count($kanban[$etiqueta]) ?>)
        </div>

        <div class="kanban-column bg-light p-2 rounded" 
             data-etiqueta="<?= htmlspecialchars($etiqueta) ?>">
            <?php if (empty($kanban[$etiqueta])): ?>
                <div class="text-center text-muted py-3">Nenhum card</div>
            <?php else: ?>
                <?php foreach ($kanban[$etiqueta] as $c): ?>
                    <div class="card mb-2 shadow-sm border-0">
                        <div class="card-body p-2">
                            <div class="fw-bold"><?= htmlspecialchars($c['nome'] ?: $c['contato']) ?></div>
                            <small class="text-muted"><?= htmlspecialchars($c['mensagem']) ?></small>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
<?php endforeach; ?>
</div>

        

                        <!-- Dropdown de Ações -->   
                        <div class="action-dropdown" onclick="event.stopPropagation();">
                            <div class="dropup">
                                <button class="btn btn-sm text-muted" type="button" data-bs-toggle="dropdown">
                                    <i class="fas fa-ellipsis-v"></i>
                                </button>
                                <ul class="dropdown-menu">							
                                    <?php if ($etiqueta_c === 'Contato'): ?>					
                                        <li>
                                            
                                        </li>
                                    <?php endif; ?>	
                                    
                                    
                                    
                                   <li>
    <a class="dropdown-item d-flex align-items-center text-danger"
       href="#"
       onclick="desassociarCarga(<?= (int)$c['id'] ?>); return false;"
       title="Cancelar associação desta carga">
        <i class="fas fa-times-circle me-2"></i> 
        <strong>Cancelar</strong>
    </a>
</li>

                                    
                                 
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <a class="dropdown-item d-flex align-items-center text-success"
                                               href="#"
                                               onclick="finalizarConversa('<?= $contato_attr ?>', <?= (int)$c['idcarga'] ?>); event.stopPropagation(); return false;">
                                                <i class="fas fa-check me-2"></i> <strong>Finalizar Conversa</strong>
                                            </a>
                                        </li>
                                   
                                </ul>
                            </div>
                        </div>
                    </div>
					<?php endif; ?>

</body>
</html>