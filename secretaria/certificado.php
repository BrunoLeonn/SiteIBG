<?php
require_once '../include.php';
mysqli_set_charset($conn, "utf8mb4");

// ————————————————
// RECEBE ID DO ALUNO VIA POST
// ————————————————
$id = intval($_POST['idaluno'] ?? 0);
if ($id <= 0) {
    die("ID inválido.");
}

// ————————————————
// BUSCA DADOS DO ALUNO
// ————————————————
$sql = "
    SELECT 
        a.nomealuno AS nome,
        a.rg,
        a.cpf,
        c.nomecurso AS curso,
        c.cargahor AS cargahoraria
    FROM tabaluno a
    LEFT JOIN cursos c ON c.idcurso = a.idcurso
    WHERE a.idaluno = ?
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Aluno não encontrado.");
}

$aluno = $result->fetch_assoc();
$dataHoje = date("d/m/Y");
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Certificado</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body {
        margin: 0;
        padding: 0;
        background: #fff;
        font-family: 'Montserrat', sans-serif;
    }

    .cert-container {
        width: 1120px;
        height: 770px;
        margin: 0 auto;
        position: relative;
        padding: 60px 80px;
        background-image: url('fundocertificado.jpeg');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
    }

    .titulo {
        font-size: 58px;
        font-weight: 800;
        color: #0d2b57;
        text-align: center;
        margin-top: 40px;
    }

    .subtitulo {
        text-align: center;
        margin-top:150px;
        font-size: 16px;
        color: #444;
    }

    .nome {
        font-size: 40px;
        font-family: "Brush Script MT", cursive;
        text-align: center;
        margin-top: 40px;
        color: #003366;
    }

    .texto {
        margin: 40px auto;
        font-size: 18px;
        line-height: 30px;
        width: 80%;
        text-align: left;
    }

    .assinatura {
        margin-top: 80px;
        text-align: center;
        font-size: 16px;
        font-weight: 600;
        position: relative;
    }

    .assinatura hr {
        width: 300px;
        margin: 0 auto 10px auto;
        border: 1px solid #000;
        opacity: 1;
    }

    .rodape {
        position: absolute;
        bottom: 40px;
        right: 50px;
        font-size: 14px;
        color: #444;
    }

    @media print {
        body {
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        .cert-container {
            background-image: url('fundocertificado.jpeg') !important;
            background-size: cover !important;
            background-repeat: no-repeat !important;
            background-position: center !important;
        }
        .botao-retornar, .botao-imprimir {
            display: none !important;
        }
    }

    .botao-imprimir {
        position: fixed;
        bottom: 20px;
        right: 20px;
        z-index: 9999;
        padding: 8px 14px;
        font-size: 14px;
        border-radius: 6px;
        box-shadow: 0px 3px 8px rgba(0,0,0,0.25);
    }

    .botao-retornar {
        position: fixed;
        top: 20px;
        left: 20px;
        z-index: 9999;
        padding: 6px 12px;
        font-size: 13px;
        border-radius: 50px;
        box-shadow: 0px 3px 8px rgba(0,0,0,0.25);
    }
</style>
</head>
<body>

<a href="javascript:history.back()" class="btn btn-secondary botao-retornar d-print-none">
    Voltar
</a>

<div class="cert-container">
    <div class="subtitulo"><b>CERTIFICAMOS QUE O SENHOR (A)</b></div>
    <div class="nome"><?= htmlspecialchars($aluno['nome']) ?></div>
    <div class="texto">
        Portador(a) do RG: <b><?= htmlspecialchars($aluno['rg']) ?></b>  
        e CPF: <b><?= htmlspecialchars($aluno['cpf']) ?></b>,<br>
        Concluiu com excelência o curso livre de  
        <b><?= htmlspecialchars($aluno['curso']) ?></b> no Instituto Bruno Gaspar, inscrita no CNPJ <b>44.387.534/0001-98</b>,
        com carga horária total de <b><?= htmlspecialchars($aluno['cargahoraria']) ?> horas</b> na data
        <b><?= $dataHoje ?></b>.<br>
    </div>

    <div class="assinatura">
        <hr>
        BRUNO JOSÉ GASPAR DA SILVA<br>
        Diretor do Instituto
    </div>

    <button class="btn btn-primary botao-imprimir d-print-none" onclick="window.print();">
        Imprimir Certificado
    </button>
</div>

</body>
</html>