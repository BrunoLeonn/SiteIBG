<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recibo de Pagamento</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
            padding: 20px;
        }
        .recibo {
            max-width: 700px;
            background: #fff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin: auto;
        }
        .recibo h2 {
            color: #003366;
            text-align: center;
            margin-bottom: 20px;
        }
        .logo {
            text-align: center;
            margin-bottom: 20px;
        }
        .logo img {
            max-width: 140px;
        }
        .linha-assinatura {
            margin-top: 30px;
            border-top: 1px solid #000;
            text-align: center;
            padding-top: 5px;
            font-weight: bold;
        }
        .botoes-acoes {
            display: flex;
            gap: 10px;
            margin-top: 25px;
            justify-content: center;
            flex-wrap: wrap;
        }
        @media print {
            .botoes-acoes { display: none; }
        }
    </style>
</head>
<body>

<?php
include '../include.php';
$nomealuno = $_POST['nomealuno'] ?? '';
$datapgto = $_POST['datapgto'] ?? '';
$idcurso = $_POST['idcurso'] ?? '';
$nparcela = $_POST['nparcela'] ?? '';
$vlpago = $_POST['valorpago'] ?? '';
$formapgto = $_POST['formapgto'] ?? '';
$idfinan = $_POST['idfinan'] ?? '';

$bccurso = "SELECT nomecurso FROM cursos WHERE idcurso = '$idcurso'";
$rescurso = mysqli_query($conn, $bccurso);
$rowcurso = mysqli_fetch_assoc($rescurso);
$nomecurso = $rowcurso['nomecurso'] ?? 'Curso não encontrado';
?>

<div class="recibo">
    <div class="logo">
        <img src="logo2.png" alt="Logo">
    </div>
    <h2>Recibo de Pagamento nº <?php echo $idfinan; ?></h2>

    <p><strong>Aluno:</strong> <?php echo htmlspecialchars($nomealuno); ?></p>
    <p><strong>Curso:</strong> <?php echo htmlspecialchars($nomecurso); ?></p>
<p><strong>Valor Pago:</strong> 
    R$ <?php echo number_format((float)$vlpago, 2, ',', '.'); ?>
</p>

    <p><strong>Data do Pagamento:</strong> <?php echo date('d/m/Y', strtotime($datapgto)); ?></p>
    <p><strong>Forma de Pagamento:</strong> <?php echo htmlspecialchars($formapgto); ?></p>

    <p class="text-center mt-4">
        Recebemos do(a) aluno(a) acima o valor mencionado, referente ao pagamento da 
        <?php echo $nparcela; ?>ª parcela da mensalidade.
    </p>

    <div class="linha-assinatura">Assinatura da Instituição</div>

    <div class="botoes-acoes">
        <!-- Voltar -->



        <!-- Imprimir -->
        <button class="btn btn-primary btn-sm" onclick="window.print()">
            <i class="bi bi-printer"></i> Imprimir
        </button>

        <!-- Gerar PDF 
        <form action="gerar_pdf.php" method="post" class="d-inline">
            <input type="hidden" name="nomealuno" value="<?php echo $nomealuno; ?>">
            <input type="hidden" name="datapgto" value="<?php echo $datapgto; ?>">
            <input type="hidden" name="idcurso" value="<?php echo $idcurso; ?>">
            <input type="hidden" name="nparcela" value="<?php echo $nparcela; ?>">
            <input type="hidden" name="valorpago" value="<?php echo $vlpago; ?>">
            <input type="hidden" name="formapgto" value="<?php echo $formapgto; ?>">
            <input type="hidden" name="idfinan" value="<?php echo $idfinan; ?>">
            <button type="submit" class="btn btn-success btn-sm">
                <i class="bi bi-file-earmark-pdf"></i> Gerar PDF
            </button>
        </form>-->
		<!-- Botão Fechar -->
<form action="indivfinanceiro.php" method="post" class="d-inline">
    <input type="hidden" name="idaluno" value="<?php echo htmlspecialchars($_POST['idaluno'] ?? ''); ?>">
    <input type="hidden" name="nomealuno" value="<?php echo htmlspecialchars($_POST['nomealuno'] ?? ''); ?>">
    <button type="submit" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-x-lg"></i> Fechar
    </button>
</form>

        <!-- Enviar via WhatsApp
        <button type="button" class="btn btn-success btn-sm" onclick="enviarWhatsApp()">
            <i class="bi bi-whatsapp"></i> Enviar WhatsApp
        </button> -->
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.js"></script>
<script>
function enviarWhatsApp() {
    const nome = encodeURIComponent("<?php echo $nomealuno; ?>");
    const valor = encodeURIComponent("<?php echo $vlpago; ?>");
    const curso = encodeURIComponent("<?php echo $nomecurso; ?>");
    const parcela = encodeURIComponent("<?php echo $nparcela; ?>");
    const data = encodeURIComponent("<?php echo date('d/m/Y', strtotime($datapgto)); ?>");

    // Mensagem padrão
    const mensagem = `Olá <?php echo $nomealuno; ?>! 👋\n\nSegue o recibo de pagamento:\n\n📘 Curso: ${curso}\n💰 Valor: R$ ${valor}\n📅 Data: ${data}\n📄 Parcela: ${parcela}ª\n\nObrigado por estudar conosco! 🎓`;

    // Se já tiver um PDF gerado, você pode substituir o link abaixo
    const linkPDF = "https://seusite.com/recibos/recibo_<?php echo $idfinan; ?>.pdf";

    const textoFinal = encodeURIComponent(mensagem + "\n\n📎 Recibo: " + linkPDF);

    const numero = prompt("Digite o número do WhatsApp (apenas números com DDI, ex: 5592987654321):");
    if (numero) {
        window.open(`https://wa.me/${numero}?text=${textoFinal}`, '_blank');
    }
}
</script>

</body>
</html>
