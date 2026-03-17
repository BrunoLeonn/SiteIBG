<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Centro de Educação Infantil e Ensino Fundamental Crescer</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css" crossorigin="anonymous">
    <style>
        body {
            background-color: #FFFAFA;
        }
    </style>
</head>
<body>

<section id="busca">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="http://170.82.181.106:24602/PortalCrescer/">Àrea do Docente</a></li>
            </ol>
        </nav>

        <p>Centro de Aprendizagem Crescer - Área do Docente - Busca - Ensino Médio</p>

        <div class="row justify-content-center">
            <div class="col-lg-5 py-5">
                <div class="row">
                    <div class="col-12">
                        <div class="container">
                            <form class="needs-validation" novalidate method="POST" id="bimestreForm">
                                <div class="form-group">
                                    <label for="turno">Escolha o bimestre</label>
                                    <select class="form-control" id="bim" name="bimestre" required onChange="updateAction()">
                                        <option value=""></option>
                                        <option value="1">1º Semestre</option>
                                        <option value="2">2º Semestre</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="serie">Séries</label>
                                    <select class="form-control" id="series" name="serie" required>
                                        <option value=""></option>
                                        <option value="10">1º Série</option>
                                        <option value="12">2º Série</option>
                                        <option value="13">3º Série</option>
                                    </select>
                                </div>

                                <div class="form-row">
                                    <div class="col">
                                        <div class="form-group">
                                            <label for="turma">Turmas</label>
                                            <select class="form-control" id="turmas" name="turma" required>
                                                <option value=""></option>
                                                <option value="A">A</option>
                                                <option value="B">B</option>
                                                <option value="C">C</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <label for="turno">Turnos</label>
                                        <select class="form-control" id="turnos" name="turno" required>
                                            <option value=""></option>
                                            <option value="Matutino">Matutino</option>
                                            <option value="Vespertino">Vespertino</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="materia">Matéria</label>
                                    <select class="form-control" id="materia" name="materia" required onchange="update()">
                                        <option value=""></option>
                                        <option value="ensart">Artes</option>
										 <option value="biolb">Biologia A </option>
                                        <option value="biol">Biologia </option>										 
                                        <option value="ciencia">Ciências</option>
                                        <option value="edfis">Ed.Física</option>
                                        <option value="ensrel">Ens.Religioso</option>
                                        <option value="espan">Espanhol</option>
                                        <option value="filosofia">Filosofia</option>
                                        <option value="fisicab">Física A</option>
                                        <option value="fisica">Física B</option>
                                        <option value="geog">Geografia</option>
                                        <option value="hist">História</option>
                                        <option value="ingles">Inglês</option>
                                        <option value="portn">Língua Portuguesa</option>
                                        <option value="lit">Literatura</option>
                                        <option value="matemb">Matemática A</option>
                                        <option value="mat">Matemática B</option>
                                        <option value="penscomp">Pens.Computacional</option>
                                        <option value="quimb">Química A</option>
                                        <option value="quim">Química B</option>
                                        <option value="red">Redação</option>
                                        <option value="sociol">Sociologia</option>
                                    </select>
                                </div>

                                <div class="col">
                                    <label for="ano">Ano Letivo</label>
                                    <select class="form-control" id="ano" name="anoletivo" required>
                                        <option value=""></option>
                                        <option value="2020">2020</option>
                                        <option value="2021">2021</option>
                                        <option value="2022">2022</option>
                                        <option value="2023">2023</option>
                                        <option value="2024">2024</option>
                                    </select>
                                </div>
                                <div class="invalid-feedback">
                                    *Preencha todos os campos!!
                                </div><br>

                                <input type="text" id="text" name="txmateria">
                                <input type="text" id="value" name="materia">
                                <input type="text" id="ref" name="ref_materia">
                                <button type="submit" class="btn btn-info btn-sm">Buscar</button>
                            </form>

                            <script type="text/javascript">
                                function updateAction() {
                                    const bim = document.getElementById('bim').value;
                                    const form = document.getElementById('bimestreForm');
                                    if (bim === '1') {
                                        form.action = 'bimestre.php';
                                    } else if (bim === '2') {
                                        form.action = 'bimestre2.php';
                                    }
                                }
</script>

<script type="text/javascript">

                                function update() {
                                    const select = document.getElementById('materia');
                                    const option = select.options[select.selectedIndex];

                                    document.getElementById('value').value = option.value;
                                    document.getElementById('text').value = option.text;
                                    document.getElementById('ref').value = option.value + document.getElementById('bim').value;
                                }
                            </script>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

</body>
</html>
