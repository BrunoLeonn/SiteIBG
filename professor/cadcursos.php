<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Curso</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Estilos baseados nas cores do site */
        body {
            background-color: #f5f5f5;
            color: #333;
        }
        .form-container {
            max-width: 600px;
            background-color: #ffffff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
        }
        .form-label {
            font-weight: bold;
            color: #005cbf; /* Azul característico do site */
        }
        .btn-primary {
            background-color: #007bff;
            border-color: #007bff;
        }
        .btn-primary:hover {
            background-color: #0056b3;
            border-color: #0056b3;
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <div class="form-container mx-auto">
        <h4 class="text-center mb-4">Cadastro de Curso</h4>
        <form action="processa_curso.php" method="POST">
            <div class="row g-3">
                <div class="col-md-4">
                    <label for="idcurso" class="form-label">ID Curso</label>
                    <input type="text" class="form-control" id="idcurso" name="idcurso" required>
                </div>
                <div class="col-md-4">
                    <label for="datainicio" class="form-label">Data Início</label>
                    <input type="date" class="form-control" id="datainicio" name="datainicio" required>
                </div>
                <div class="col-md-4">
                    <label for="datatermino" class="form-label">Data Término</label>
                    <input type="date" class="form-control" id="datatermino" name="datatermino" required>
                </div>
                <div class="col-md-6">
                    <label for="categoria" class="form-label">Categoria</label>
                    <input type="text" class="form-control" id="categoria" name="categoria" required>
                </div>
                <div class="col-md-6">
                    <label for="duracao" class="form-label">Duração (horas)</label>
                    <input type="number" class="form-control" id="duracao" name="duracao" required>
                </div>
                <div class="col-md-12">
                    <label for="nomecurso" class="form-label">Nome do Curso</label>
                    <input type="text" class="form-control" id="nomecurso" name="nomecurso" required>
                </div>
                <div class="col-md-12">
                    <label for="descricaocurso" class="form-label">Descrição do Curso</label>
                    <textarea class="form-control" id="descricaocurso" name="descricaocurso" rows="2" required></textarea>
                </div>
                <div class="col-md-12">
                    <label for="objetivocurso" class="form-label">Objetivo do Curso</label>
                    <textarea class="form-control" id="objetivocurso" name="objetivocurso" rows="2"></textarea>
                </div>
                <div class="col-md-12">
                    <label for="perfil" class="form-label">Perfil do Aluno</label>
                    <textarea class="form-control" id="perfil" name="perfil" rows="2"></textarea>
                </div>
                <div class="col-md-6">
                    <label for="valorcurso" class="form-label">Valor do Curso (R$)</label>
                    <input type="text" class="form-control" id="valorcurso" name="valorcurso" required>
                </div>
                <div class="col-md-6">
                    <label for="formapgto" class="form-label">Forma de Pagamento</label>
                    <input type="text" class="form-control" id="formapgto" name="formapgto" required>
                </div>
                <div class="col-md-12">
                    <label for="grade" class="form-label">Grade Curricular</label>
                    <textarea class="form-control" id="grade" name="grade" rows="2"></textarea>
                </div>
                <div class="col-md-12">
                    <label for="ementa" class="form-label">Ementa</label>
                    <textarea class="form-control" id="ementa" name="ementa" rows="2"></textarea>
                </div>
                <div class="col-md-12">
                    <label for="mercadotrab" class="form-label">Mercado de Trabalho</label>
                    <textarea class="form-control" id="mercadotrab" name="mercadotrab" rows="2"></textarea>
                </div>
                <div class="col-md-6">
                    <label for="status" class="form-label">Status</label>
                    <select class="form-select" id="status" name="status" required>
                        <option value="Ativo">Ativo</option>
                        <option value="Inativo">Inativo</option>
                    </select>
                </div>
            </div>
            <div class="d-flex justify-content-end mt-3">
                <button type="submit" class="btn btn-primary">Salvar Curso</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
