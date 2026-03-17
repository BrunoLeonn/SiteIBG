<?php
require_once 'includenuvem.php';
mysqli_set_charset($conn, "utf8mb4");

$sql = "
    SELECT *
    FROM cargas
    WHERE status = 'Aberto'
    ORDER BY datareg DESC";

$res = mysqli_query($conn, $sql);

while ($carga = mysqli_fetch_assoc($res)):
    $idcarga = (int)$carga['idcarga'];
    $origem = htmlspecialchars($carga['origem'] ?? '??');
    $destino = htmlspecialchars($carga['destino'] ?? '??');
    $material = htmlspecialchars($carga['material'] ?? 'Não informado');
    $peso = number_format($carga['peso'] ?? 0, 3, ',', '.') . ' kg';
    $valor = 'R$ ' . number_format($carga['vlcomissao'] ?? 0, 2, ',', '.');
    $transportadora = htmlspecialchars($carga['transportadora'] ?? '---');
    $nomecontato = htmlspecialchars($carga['nomecontato'] ?? '---');
    $fonecontato = preg_replace('/^55/', '', $carga['fonecontato'] ?? '');
?>
    <!-- Card de Carga Independente -->
    <div class="contact-item mb-2 bg-light border rounded p-2" style="cursor: default;" draggable="true"
     ondragstart="dragCarga(event, <?= $idcarga ?>)">
        <div class="d-flex align-items-start gap-2">
            <div class="avatar bg-danger text-white" style="font-size: 0.8rem;">C#<?= $idcarga ?></div>
            <div class="flex-grow-1 small">
                <strong>Carga #<?= $idcarga ?></strong><br>
                
                <i class="fas fa-map-marker-alt"></i> 
                <span><?= $origem ?></span>
                <i class="fas fa-arrow-right mx-1"></i>
                <span><?= $destino ?></span><br>

                <i class="fas fa-cube"></i> <?= $material ?><br>
                <i class="fas fa-weight"></i> <?= $peso ?><br>
                <i class="fas fa-dollar-sign"></i> <strong><?= $valor ?></strong><br>

                <?php if (!empty($transportadora)): ?>
                    <i class="fas fa-building"></i> <?= $transportadora ?><br>
                <?php endif; ?>

                <?php if (!empty($nomecontato) || !empty($fonecontato)): ?>
                    <i class="fas fa-user-tie"></i> <?= $nomecontato ?><br>
                    <?php if (!empty($fonecontato)): ?>
                        <i class="fas fa-phone"></i> <?= $fonecontato ?><br>
                    <?php endif; ?>
                <?php endif; ?>

                <div class="mt-2">
                    <button class="btn btn-sm btn-primary w-100"
                            onclick="iniciarContatoComCarga(<?= $idcarga ?>)">
                        Iniciar Contato
                    </button>
                </div>
            </div>
        </div>
    </div>
<?php endwhile; ?>

