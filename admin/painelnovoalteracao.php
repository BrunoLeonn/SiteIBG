<?php
require_once 'includenuvem.php';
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

    <style>
        .carga-card .badge {
            font-size: 0.7rem;
            padding: 0.25em 0.4em;
        }
    </style>

    <!-- CSS para esconder coluna Cargas -->
    <style>
        #coluna-carga.collapsed {
            display: none !important;
        }
    </style>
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

    $sql_conversas = "
        SELECT 
            c.id,
            c.contato,
            c.nome,
            c.mensagem,
            c.criado_em AS ultima_interacao,
            c.tipo,
            c.idcarga,
            c.transportadora AS cont_transportadora,
            c.origem AS cont_origem,
            c.destino AS cont_destino,
            c.tipo_pessoa,
            c.fonetransportadora,
			c.meunumero,
            
            car.idcarga,
            car.datareg,
            car.origem AS carga_origem,
            car.destino AS carga_destino,
            car.estado,
            car.transportadora AS carga_transportadora,
            car.contato AS carga_contato,
            car.statusbusca,
            car.status AS carga_status,
            car.consultor,
            car.material,
            car.orglead,
            car.etiqueta AS carga_etiqueta,
            car.vlcomissao,
            car.peso,
            car.carroceria,
            car.nomecontato,
            car.fonecontato,
            car.vlag,
            car.idconversa,

            CASE 
                WHEN EXISTS (
                    SELECT 1 FROM conversas cx 
                    WHERE cx.contato = c.contato 
                      AND cx.etiqueta IN ('Cadastro', 'Carregando', 'Recebimento', 'Cargas')
                      AND (cx.statusconversa IS NULL OR cx.statusconversa = 'Ativa')
                ) THEN (
                    SELECT cx.etiqueta
                    FROM conversas cx 
                    WHERE cx.contato = c.contato 
                      AND cx.etiqueta IN ('Cadastro', 'Carregando', 'Recebimento', 'Cargas')
                      AND (cx.statusconversa IS NULL OR cx.statusconversa = 'Ativa')
                    ORDER BY cx.id DESC 
                    LIMIT 1
                )
                ELSE COALESCE(c.etiqueta, 'Cadastro')
            END AS etiqueta,

            (SELECT COUNT(*) FROM conversas c2 WHERE c2.contato = c.contato) AS total_mensagens
            
        FROM conversas c
        LEFT JOIN cargas car ON c.idcarga = car.idcarga
		
   WHERE c.id IN (SELECT MAX(id) FROM conversas GROUP BY contato)
  AND (c.statusconversa IS NULL OR c.statusconversa = 'Ativa')
  AND (LOWER(c.tipo) = 'caminhoneiro' OR LOWER(c.tipo) = 'transportadora')
  " . (!empty($whatsapp) ? "AND c.meunumero = '" . mysqli_real_escape_string($conn, $whatsapp) . "'" : "") . "
  AND (
     
      (
          (c.etiqueta = 'Recebimento' OR car.etiqueta = 'Recebimento')
          AND (
              DATE(c.criado_em) = CURDATE()
              OR DATE(car.datareg) = CURDATE()
          )
      )
      
      OR (
          (c.etiqueta <> 'Recebimento' AND (car.etiqueta IS NULL OR car.etiqueta <> 'Recebimento'))
      )
  )
ORDER BY c.criado_em DESC

";

    $res_conversas = mysqli_query($conn, $sql_conversas);
    if (!$res_conversas) {
        die("Erro na consulta: " . mysqli_error($conn));
    }

    // === PASSO 1: Carregar etiquetas do banco ===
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

    // === PASSO 2: Inicializar o $kanban com essas colunas ===
    $kanban = [];
    foreach ($colunas as $etiqueta => $info) {
        $kanban[$etiqueta] = [];
    }

    // === PASSO 3: POPULAR o $kanban com os dados da consulta ===
    while ($row = mysqli_fetch_assoc($res_conversas)) {
        $tag = $row['etiqueta'] ?? 'Cadastro';
        if (in_array(strtolower($tag), ['transportadoras'])) {
            continue;
        }
        if (array_key_exists($tag, $kanban)) {
            $kanban[$tag][] = $row;
        }
    }
    ?>

    <?php foreach ($colunas as $etiqueta => $info):
        if (strtolower($etiqueta) === 'contato') {
            continue;
        }
		
		// ⚠️ OCULTA A COLUNA "Cargas" SE O USUÁRIO FOR ADM
    if ($funcao === 'Adm' && strtolower($etiqueta) === 'cargas') {
        continue;
    }

    // ID de referência para a coluna
    $id_coluna = ($etiqueta === 'Cargas') ? 'carga' : strtolower($etiqueta);

    ?>
        <div class="col-md-3" id="coluna-<?php echo $id_coluna; ?>">

            <div class="kanban-header <?= $info['cor'] ?> text-white p-2 rounded text-center">
                <?= $info['titulo'] ?> (<?= count($kanban[$etiqueta]) ?>)
            </div>

            <div class="kanban-column bg-white"
                 data-etiqueta="<?= htmlspecialchars($etiqueta) ?>"
                 <?php if ($etiqueta === 'Cadastro'): ?>
                     ondragover="event.preventDefault(); document.getElementById('drop-hint').style.display = 'block';"
                     ondragleave="document.getElementById('drop-hint').style.display = 'none';"
                     ondrop="onDropCarga(event);"
                 <?php endif; ?>>
                 
                 <!-- Mensagem de drop hint (visível apenas em Cadastro) -->
                 <?php if ($etiqueta === 'Cadastro'): ?>
                     <div id="drop-hint" class="text-center text-muted fst-italic mt-2" style="display:none;">
                         Solte aqui para associar
                     </div>
                 <?php endif; ?>

                <!-- Exibe contatos normais (com conversa) -->
                <?php foreach ($kanban[$etiqueta] as $c): ?>
                    <?php
                    $initials = strtoupper(substr($c['nome'] ?: $c['contato'], 0, 2));
                    $nome_exibir = htmlspecialchars($c['nome'] ?: $c['contato']);
                    $last_message = htmlspecialchars(mb_strimwidth($c['mensagem'], 0, 20, '...'));
                    $time_ago = date('d/m H:i', strtotime($c['ultima_interacao']));
                    $contato_attr = htmlspecialchars($c['contato'], ENT_QUOTES);
                    $etiqueta_c = $c['etiqueta'];
                    $total_mensagens = (int)$c['total_mensagens'];
                    $idconversa = (int)$c['id'];
					$meunumero = $c['meunumero'];
                    ?>
                    
                    <!-- Card principal -->
                    <div class="contact-item mb-2 etiqueta-<?= htmlspecialchars($etiqueta_c) ?>"
                         draggable="true"
                         data-contato="<?= $contato_attr ?>"
                         data-etiqueta="<?= $etiqueta_c ?>"
						 data-origem="<?= htmlspecialchars($c['carga_origem'] ?? $c['cont_origem'] ?? '') ?>"
     data-destino="<?= htmlspecialchars($c['carga_destino'] ?? $c['cont_destino'] ?? '') ?>"
     data-transportadora="<?= htmlspecialchars($c['carga_transportadora'] ?? $c['cont_transportadora'] ?? '') ?>"
	 data-meunumero="<?=$c['meunumero']?>">
						 

                        <!-- Área clicável -->
                        <div class="clickable-area d-flex align-items-center gap-2 w-100">
                              <!--onclick="window.location.href='?contato=<?= urlencode($c['contato']) ?>&etiqueta=<?= urlencode($etiqueta_c) ?>'">-->
                            <div class="flex-grow-1">
                                <div class="contact-name">
                                    <i class="fas fa-user-tag"></i><?= $nome_exibir ?>
                                    <small>(<?= htmlspecialchars($c['tipo_pessoa'] ?? 'Motorista') ?>)</small>
                                </div>
                                <div class="info-topo">
                                    <?= preg_replace('/^55/', '', $c['contato']); ?>
                                    <small class="text-muted timestamp"><?= $time_ago ?></small><br>
                                </div>
                                
                                <!-- Última mensagem REAL -->
                                <div class="last-message ultima-mensagem"><?= $last_message ?></div>

                                <!-- Sempre mostra dados do contato -->
                                <?php if (!empty($c['cont_transportadora']) || !empty($c['cont_origem']) || !empty($c['cont_destino']) || !empty($c['fonetransportadora'])): ?>
                                    <div class="border-top pt-1 mt-1" style="font-size: 0.95rem;">
                                        <?php if (!empty($c['cont_transportadora'])): ?>
                                            <i class="fas fa-truck"></i>
                                            <span style="display: inline-block; max-width: 150px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="<?= htmlspecialchars($c['cont_transportadora']) ?>">
                                                <?= htmlspecialchars($c['cont_transportadora'] ?? 'Não informada') ?>
                                            </span>
                                        <?php endif; ?>

                                        <?php if (!empty($c['fonetransportadora'])): ?>
                                            <div class="mt-1">
                                                <i class="fas fa-comment-dots"></i>
                                                <span><?= preg_replace('/^55/', '', $c['fonetransportadora']) ?></span>
                                            </div>
                                        <?php endif; ?>

                                        <?php if (!empty($c['cont_origem']) || !empty($c['cont_destino'])): ?>
                                            <div>
                                                <i class="fas fa-map"></i>
                                                <span><?= htmlspecialchars($c['cont_origem'] ?? '??') ?></span>
                                                <i class="fas fa-arrow-right mx-1"></i>
                                                <span><?= htmlspecialchars($c['cont_destino'] ?? '??') ?></span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>

                                <!-- Mostra associação se não for Contato -->
                                <?php if ($etiqueta_c !== 'Contato'): ?>
                                    <?php if (!empty($c['idcarga'])): ?>
                                        <div class="border-top pt-1 mt-1" style="font-size: 0.75rem;">
                                            <div><i class="fas fa-box"></i> <strong>Carga #<?= (int)$c['idcarga'] ?></strong></div>
                                            
                                            <?php if (!empty($c['carga_transportadora'])): ?>
                                                <div><i class="fas fa-truck"></i> <?= htmlspecialchars($c['carga_transportadora']) ?></div>
                                            <?php endif; ?>
                                            <?php if (!empty($c['carga_contato'])): ?>
    <?php 
        $numero = preg_replace('/[^0-9]/', '', $c['carga_contato']); // Garante só números
        $linkWhatsapp = 'https://web.whatsapp.com/send?phone=55' . $numero;
    ?>
    <div>
        <i class="fas fa-comment-dots"></i>
        <a href="<?= $linkWhatsapp ?>" target="whatsapp" style="text-decoration: none; color: inherit;">
            <?= preg_replace('/^55/', '', $numero) ?>
        </a>
    </div>
<?php endif; ?>
                                            
                                            <?php if (!empty($c['carga_origem']) || !empty($c['carga_destino'])): ?>
                                                <div>
                                                    <i class="fas fa-map-marker-alt"></i>
                                                    <span><?= htmlspecialchars($c['carga_origem'] ?? '??') ?></span>
                                                    <i class="fas fa-arrow-right mx-1"></i>
                                                    <span><?= htmlspecialchars($c['carga_destino'] ?? '??') ?></span>
                                                </div>
                                            <?php endif; ?>

                                            <?php if (!empty($c['material'])): ?>
                                                <div><i class="fas fa-cube"></i> <?= htmlspecialchars($c['material']) ?></div>
                                            <?php endif; ?>

                                            <?php if (!empty($c['peso'])): ?>
                                                <div><i class="fas fa-weight"></i> <?= number_format($c['peso'], 3, ',', '.') ?> kg</div>
                                            <?php endif; ?>

                                            <?php if (!empty($c['carroceria'])): ?>
                                                <div><i class="fas fa-truck"></i> <?= htmlspecialchars($c['carroceria']) ?></div>
                                            <?php endif; ?>

                                            <?php if (!empty($c['vlcomissao'])): ?>
                                                <div><i class="fas fa-dollar-sign"></i> R$ <?= number_format($c['vlcomissao'], 2, ',', '.') ?></div>
                                            <?php endif; ?>       

                                            <?php if (!empty($c['nomecontato']) || !empty($c['fonecontato'])): ?>
                                                <div>
                                                    <i class="fas fa-user-tie"></i> 
                                                    <span><?= htmlspecialchars($c['nomecontato'] ?? '---') ?></span>
                                                    <?php if (!empty($c['fonecontato'])): ?>
                                                        <br><i class="fas fa-phone ms-3"></i> <span><?= preg_replace('/^55/', '', $c['fonecontato']) ?></span>
                                                    <?php endif; ?>
                                                </div>
                                            <?php endif; ?>

                                            <?php 
                                            $carga_contato = $c['carga_contato'];
                                            $sqlhist = "SELECT idcarga FROM cargas WHERE status = 'Finalizada' AND contato = '$carga_contato'";
                                            $reshist = mysqli_query($conn, $sqlhist);
                                            $hist = mysqli_num_rows($reshist);
                                            $texto = ($hist == 1) ? "1 Carregamento" : "$hist Carregamentos";
                                            ?>
                                            <div>
                                                <i class="fas fa-handshake text-success" style="font-size:12px;"></i>
                                                <span class="text-success fw-bold" style="font-size:12px;">
                                                    <?php echo $texto; ?>
                                                </span>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </div>
                            <span class="alerta-nova badge bg-danger" style="display:none;">!</span>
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
                                            <a class="dropdown-item d-flex align-items-center"
                                               href="#"
                                               onclick="atualizarTipo('<?= $contato_attr ?>', 'transportadora'); event.stopPropagation(); return false;">
                                                <i class="fas fa-truck me-2"></i>Definir como Transportadora
                                            </a>
                                        </li>
                                    <?php endif; ?>	
                                    
                                    <?php if ($etiqueta_c !== 'Contato'): ?>	
                                        <li>
  <a class="dropdown-item d-flex align-items-center"
     href="#"
     onclick='abrirOffcanvasCargaMotorista(
       <?= json_encode([
         "nome" => $c["nome"] ?: $c["contato"],
         "contato" => $c["contato"]
       ], JSON_UNESCAPED_UNICODE) ?>,
       <?= json_encode([
"idcarga" => $c['idcarga'] ?? '',
                                                       "datareg" => $c['datareg'] ?? '',
                                                       "origem" => $c['carga_origem'] ?? $c['cont_origem'] ?? '',
                                                       "destino" => $c['carga_destino'] ?? $c['cont_destino'] ?? '',
                                                       "estado" => $c['estado'] ?? '',
                                                       "transportadora" => $c['carga_transportadora'] ?? $c['cont_transportadora'] ?? '',
                                                       "contato" => $c['carga_contato'] ?? $c['contato'] ?? '',
                                                       "vlcomissao" => number_format($c['vlcomissao'] ?? 0, 2, ',', '.'),
                                                       "consultor" => $c['consultor'] ?? '',
                                                       "material" => $c['material'] ?? '',
                                                       "orglead" => $c['orglead'] ?? '',
       ], JSON_UNESCAPED_UNICODE) ?>,
       <?= json_encode($c["mensagem"] ?? '', JSON_UNESCAPED_UNICODE) ?>
     ); return false;'>
     <i class="fas fa-code-branch me-2"></i> Motorista/Cargas
  </a>
</li>


                                        <li>
                                          <a class="dropdown-item d-flex align-items-center btn-historico"
                                             href="#"
                                             data-idconversa="<?= $contato ?>"
                                             data-bs-toggle="offcanvas" 
                                             data-bs-target="#offcanvasHistorico"
                                             title="Histórico de carregamentos">
                                            <i class="fas fa-history me-2"></i> Histórico
                                          </a>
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

                                    
                                    <?php if ($etiqueta_c === 'Recebimento' && !empty($c['idcarga'])): ?>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <a class="dropdown-item d-flex align-items-center text-success"
                                               href="#"
                                               onclick="finalizarConversa('<?= $contato_attr ?>', <?= (int)$c['idcarga'] ?>); event.stopPropagation(); return false;">
                                                <i class="fas fa-check me-2"></i> <strong>Finalizar Conversa</strong>
                                            </a>
                                        </li>
                                    <?php endif; ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>

                <!-- ==================== CARGAS INDEPENDENTES (SÓ NA COLUNA CARGAS) ==================== -->
			   
                <?php if ($etiqueta === 'Cargas'): ?>
                    <form id="formCargas">
                        <?php
$sql_cargas_indep = "
    SELECT *
    FROM cargas
    WHERE status = 'Aberto'
      AND DATE(datareg) = CURDATE()
    ORDER BY datareg DESC
";

$res_cargas = mysqli_query($conn, $sql_cargas_indep);

if (!$res_cargas) {
    error_log('Erro na consulta de cargas independentes: ' . mysqli_error($conn));
}
?>


                        <?php while ($carga = mysqli_fetch_assoc($res_cargas)):
                            $idcarga = (int)$carga['idcarga'];
                            $origem = htmlspecialchars($carga['origem'] ?? '??');
                            $destino = htmlspecialchars($carga['destino'] ?? '??');
                            $material = htmlspecialchars($carga['material'] ?? 'Não informado');
                            $peso = number_format($carga['peso'] ?? 0, 3, ',', '.') . ' kg';
                            $valorcomissao = 'R$ ' . number_format($carga['vlcomissao'] ?? 0, 2, ',', '.');
                            $valorfrete = 'R$ ' . number_format($carga['vlag'] ?? 0, 2, ',', '.');
                            $transportadora = htmlspecialchars($carga['transportadora'] ?? '---');
                            $nomecontato = htmlspecialchars($carga['nomecontato'] ?? '---');
                            $fonecontato = preg_replace('/^55/', '', $carga['fonecontato'] ?? '');

                            $textoWhats = !empty($carga['textomens']) ? $carga['textomens'] : 
                                "📍 Origem: {$carga['origem']}\n" .
                                "📍 Destino: {$carga['destino']}\n" .
                                "📦 Material: {$carga['material']}\n" .
                                "⚖️ Peso: {$peso}\n" .
                                "💲 Frete: {$valorfrete}\n" .
                                "🤝 Comissão: {$valorcomissao}";
                        ?>
                            <div class="contact-item mb-2 bg-light border rounded p-2 carga-card"
                                 
								 data-idcargascoluna="<?= $idcarga ?>"
								 data-statuscolunas="<?= htmlspecialchars($carga['status']) ?>"
								 data-bs-toggle="offcanvas"
								 data-bs-target="#offcanvasEdicao"
								 
								 >
								 
                                <div class="d-flex align-items-start gap-2">
                                    <input class="form-check-input carga-check" 
                                           type="checkbox" 
                                           data-texto="<?= htmlspecialchars($textoWhats, ENT_QUOTES, 'UTF-8') ?>" 
                                           id="carga<?= $idcarga ?>">
                                    <div class="flex-grow-1 small">
                                        <strong>🚛 Carga #<?= $idcarga ?></strong>
                                        <span class="badge bg-<?= 
                                            $carga['status'] === 'Aberto' ? 'success' : 
                                            ($carga['status'] === 'Aguardando' ? 'warning' : 'secondary') 
                                        ?> ms-2"><?= $carga['status'] ?></span><br>
                                        <i class="fas fa-map-marker-alt"></i> <span><?= $origem ?></span>
                                        <i class="fas fa-arrow-right mx-1"></i><span><?= $destino ?></span><br>
                                        <i class="fas fa-cube"></i> <?= $material ?><br>
                                        <i class="fas fa-weight"></i> <?= $peso ?><br>
                                        <i class="fas fa-truck-loading"></i> Frete: <strong><?= $valorfrete ?></strong><br>
                                        <i class="fas fa-handshake"></i> Comissão: <strong><?= $valorcomissao ?></strong><br>
                                        <?php if (!empty($transportadora) && $transportadora !== '---'): ?>
                                            <i class="fas fa-building"></i> <?= $transportadora ?><br>
                                        <?php endif; ?>
                                        <?php if (!empty($nomecontato) || !empty($fonecontato)): ?>
                                            <i class="fas fa-user-tie"></i> <?= $nomecontato ?><br>
                                            <?php if (!empty($fonecontato)): ?>
                                                <i class="fas fa-phone"></i> <?= $fonecontato ?><br>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>

                        <!-- Botão Flutuante Fixo
                        <div class="position-sticky bottom-0 bg-white p-3 shadow-sm border-top" style="z-index: 99;">
                            <button type="button" class="btn btn-success w-100 d-flex align-items-center justify-content-center gap-2"
                                    onclick="enviarWhatsApp()">
                                <i class="fab fa-whatsapp"></i> 
                                <span>Enviar Selecionados</span>
                            </button>
                        </div> -->
                    </form>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>
	   
</div>

<!-- Envio de cargas aglomeradas 
<script>
function enviarWhatsApp() {
    let selecionados = [];
    document.querySelectorAll('.carga-check:checked').forEach(el => {
        let texto = el.dataset.texto.replace(/\n/g, '%0A');
        selecionados.push(texto);
    });

    if (selecionados.length === 0) {
        alert("⚠️ Selecione pelo menos uma carga!");
        return;
    }

    let mensagemFinal = selecionados.join('%0A%0A');
    let url = "https://wa.me/?text=" + mensagemFinal;
    window.open(url, '_blank');
}
</script>-->




<?php else: ?>
    <!-- Tela de Chat Completo (mantida inalterada) -->
    <?php include 'chat_completo.php'; ?>
<?php endif; ?>

</body>
</html>