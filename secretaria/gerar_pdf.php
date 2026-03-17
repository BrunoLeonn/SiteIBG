<?php
require_once 'dompdf/autoload.inc.php';

use Dompdf\Dompdf;
use Dompdf\Options;

include '../include.php';

$nomealuno = $_POST['nomealuno'];
$datapgto = $_POST['datapgto'];
$idcurso = $_POST['idcurso'];
$nparcela = $_POST['nparcela'];
$vlpago = $_POST['valorpago'];
$formapgto = $_POST['formapgto'];
$idfinan = $_POST['idfinan'];

$bccurso = "SELECT nomecurso FROM cursos WHERE idcurso = '$idcurso'";
$rescurso = mysqli_query($conn, $bccurso);
$rowcurso = mysqli_fetch_assoc($rescurso);
$nomecurso = $rowcurso['nomecurso'];

// Caminho da logo
$logoPath = 'https://www.institutobrunogaspar.com.br/admin/logo2.png';

// Monta o HTML do recibo
$html = "
<style>
    body { font-family: Arial, sans-serif; font-size: 14px; }
    .recibo { max-width: 700px; padding: 20px; border: 1px solid #ccc; margin: auto; }
    .titulo { text-align: center; font-size: 18px; font-weight: bold; margin-bottom: 20px; }
    .linha-assinatura { margin-top: 30px; border-top: 1px solid #000; text-align: center; padding-top: 5px; font-weight: bold; }
    .logo { text-align: center; margin-bottom: 20px; }
</style>
<div class='recibo'>
    <div class='logo'>
        <img src='$logoPath' width='150'>
    </div>
    <div class='titulo'>Recibo de Pagamento</div>
    <p><strong>Aluno:</strong> $nomealuno</p>
    <p><strong>Curso:</strong> $nomecurso</p>
    <p><strong>Valor Pago:</strong> R$ $vlpago</p>
    <p><strong>Data do Pagamento:</strong> " . date('d/m/Y', strtotime($datapgto)) . "</p>
    <p><strong>Forma de Pagamento:</strong> $formapgto</p>
    <p style='text-align:center; margin-top: 20px;'>Recebemos do(a) aluno(a) acima o valor mencionado, referente ao pagamento de mensalidade, $nparcela.ª parcela.</p>
    <div class='linha-assinatura'>Assinatura da Instituição</div>
</div>
";

// Habilita imagens externas no DomPDF
$options = new Options();
$options->set('isRemoteEnabled', true);

$dompdf = new Dompdf($options);
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

// Define nome do arquivo
$nomeArquivo = 'recibo_' . preg_replace('/\s+/', '_', strtolower($idfinan)). '.pdf';
$caminhoSalvar = __DIR__ . '/recibos/' . $nomeArquivo;

// Cria a pasta se não existir
if (!file_exists(__DIR__ . '/recibos')) {
    mkdir(__DIR__ . '/recibos', 0777, true);
}

// Salva o PDF
file_put_contents($caminhoSalvar, $dompdf->output());

// Redireciona após gerar
header('Location:financeiro.php');
exit;
?>
