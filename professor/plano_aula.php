<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$idprof = $_POST['idprof'];
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Plano de Aula</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
    <div class="container mt-5">
        <h2 class="text-center">Registro de Plano de Aula</h2>
        <form action="upload.php" method="post" enctype="multipart/form-data" class="p-4 shadow rounded bg-light">
            <input type="hidden" name="idprof" value="<?php $idprof;?>" >
            <div class="mb-3">
                <label class="form-label">Data da Aula</label>
                <input type="date" name="dataaula" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Disciplina</label>
                <input type="text" name="disciplina" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Assunto</label>
                <input type="text" name="assunto" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Objetivo</label>
                <textarea name="objetivo" class="form-control" rows="3" required></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Bibliografia</label>
                <textarea name="bibliog" class="form-control" rows="2" required></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Material de Apoio</label>
                <input type="file" name="pathmaterial[]" class="form-control" multiple>
                <small class="text-muted">Aceita PDFs, imagens e vídeos.</small>
            </div>
            <div class="mb-3">
                <label class="form-label">Link de Vídeo (YouTube, Vimeo)</label>
                <input type="url" name="videolink" class="form-control">
            </div>
            <button type="submit" class="btn btn-primary w-100">Registrar Plano de Aula</button>
        </form>
    </div>
</body>
</html>
