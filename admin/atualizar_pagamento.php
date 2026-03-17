<?php
session_start();
include '../include.php'; // Conexão com o banco
mysqli_set_charset($conn, "utf8");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
     //Verifica se os campos necessários foram enviados
    if (!isset($_POST["idfinanceiro"], $_POST["valorparcela"], $_POST["formaPagamento"])) {
    echo "<script>
            alert('Erro: Campos obrigatórios não enviados!');
            window.history.back(); // Retorna para a página anterior
          </script>";
    exit(); // Encerra a execução do PHP para evitar que o código continue
}
    // Escapar strings para evitar SQL Injection
    $idFinanceiro = mysqli_real_escape_string($conn, $_POST["idfinanceiro"]);
    $dataPagamento = mysqli_real_escape_string($conn, $_POST["dataPagamento"]);
    $valorPago = mysqli_real_escape_string($conn, $_POST["valordevido"]);
    $formaPagamento = mysqli_real_escape_string($conn, $_POST["formaPagamento"]);	
    $desconto= mysqli_real_escape_string($conn, $_POST["desconto"]);
    // Verifica se os campos opcionais foram enviados
    $atraso = isset($_POST["diasAtraso"]) ? mysqli_real_escape_string($conn, $_POST["diasAtraso"]) : 0;
    $juros = isset($_POST["juros"]) ? mysqli_real_escape_string($conn, $_POST["juros"]) : 0;

    // Atualiza o status da mensalidade para "Pago"
    $sqlUpdate = "UPDATE tabfinanceiro SET status = 'Pago', datapgto = '$dataPagamento', valorpago = '$valorPago' ,tipobaixa = 'Recebimento manual',formapgto = '$formaPagamento',
desconto = '$desconto'	WHERE idfinanceiro = '$idFinanceiro'";

    if (!mysqli_query($conn, $sqlUpdate)) {
        die("Erro ao atualizar tabfinanceiro: " . mysqli_error($conn));
    }

    // Inserir os dados no caixa
    $sqlCaixa = "INSERT INTO caixa (idfinanceiro, datacaixa, valorentrada, formapgto, tipo, diasatraso, juros,tipobaixa) 
                 VALUES ('$idFinanceiro', '$dataPagamento', '$valorPago', '$formaPagamento', 'Receita', '$atraso', '$juros','Recebimento manual')";

    if (!mysqli_query($conn, $sqlCaixa)) {
        die("Erro ao inserir no caixa: " . mysqli_error($conn));
    }

    // Atualiza a sessão e redireciona
    $_SESSION['idaluno'] = $idaluno;
	$_SESSION['nomealuno'] = $nomealuno;
    mysqli_close($conn);



// Recupera os filtros
$busca = isset($_POST['busca']) ? urlencode($_POST['busca']) : '';
$buscastatus = isset($_POST['buscastatus']) ? urlencode($_POST['buscastatus']) : '';

// Redireciona de volta com os filtros
header("Location: financeiro.php?busca={$busca}&buscastatus={$buscastatus}");
exit;

}
?>
