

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
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            margin: auto;
        }
        .recibo h2 {
            color: #003366;
            text-align: center;
        }
        .logo {
            text-align: center;
            margin-bottom: 20px;
        }
        .logo img {
            max-width: 150px;
        }
        .linha-assinatura {
            margin-top: 30px;
            border-top: 1px solid #000;
            text-align: center;
            padding-top: 5px;
            font-weight: bold;
        }
        .btn-imprimir {
            display: block;
            width: 100%;
            margin-top: 20px;
        }
    </style>
</head>
<body>

<?php include '../include.php';
$nomealuno = $_POST['nomealuno'];
$datapgto = $_POST['datapgto'];
$nomealuno = $_POST['nomealuno'];
$idcurso = $_POST['idcurso'];
$nparcela = $_POST['nparcela'];
$vlpago = $_POST['valorpago'];
$formapgto = $_POST['formapgto'];
$idfinan = $_POST['idfinan'];

$bccurso = "Select nomecurso From cursos Where idcurso = '$idcurso' ";
$rescurso = mysqli_query($conn,$bccurso);
$rowcurso = mysqli_fetch_assoc($rescurso);
$nomecurso = $rowcurso['nomecurso'];



?>
    <div class="recibo">
        <div class="logo">
            <img src="logo2.png" >
        </div>
        <h2>Recibo de Pagamento . <?php echo $idfinan;?></h2>
        <p><strong>Aluno:</strong> <span id="nomeAluno"><?php echo $nomealuno;?></span></p>
        <p><strong>Curso:</strong> <span id="curso"><?php echo $nomecurso;?></span></p>
        <p><strong>Valor Pago:</strong> R$ <span id="valorPago"><?php echo $vlpago;?></span></p>
        <p><strong>Data do Pagamento:</strong> <span id="dataPagamento"><?php echo date('d/m/Y', strtotime($datapgto)); ?></span></p>
        <p><strong>Forma de Pagamento:</strong> <span id="formaPagamento"><?php echo $formapgto;?></span></p>
        <p class="text-center mt-4">Recebemos do(a) aluno(a) acima o valor mencionado, referente ao pagamento de mensalidade ,
		<?php echo $nparcela;?>.º parcela .</p>
        <div class="linha-assinatura">Assinatura da Instituição</div>
        <button class="btn btn-primary btn-sm btn-imprimir" onclick="window.print()">Imprimir Recibo</button>
		<form action="gerar_pdf.php" method="post">
    <input type="hidden" name="nomealuno" value="<?php echo $nomealuno; ?>">
    <input type="hidden" name="datapgto" value="<?php echo $datapgto; ?>">
    <input type="hidden" name="idcurso" value="<?php echo $idcurso; ?>">
    <input type="hidden" name="nparcela" value="<?php echo $nparcela; ?>">
    <input type="hidden" name="valorpago" value="<?php echo $vlpago; ?>">
    <input type="hidden" name="formapgto" value="<?php echo $formapgto; ?>">
	<input type="hidden" name="idfinan" value="<?php echo $idfinan; ?>">
    <button type="submit" class="btn btn-success btn-sm btn-imprimir">Gerar PDF</button>
</form>


    </div>
	

</body>
</html>
