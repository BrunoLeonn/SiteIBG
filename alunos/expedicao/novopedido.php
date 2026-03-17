<?php 
// Conexão com o banco de dados
include 'include.php';
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro Itens</title>
	<link href="assets/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
      .bd-placeholder-img {
        font-size: 1.125rem;
        text-anchor: middle;
        -webkit-user-select: none;
        -moz-user-select: none;
        user-select: none;
      }

      @media (min-width: 768px) {
        .bd-placeholder-img-lg {
          font-size: 3.5rem;
        }
      }
    </style>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
	  <link href="dashboard.css" rel="stylesheet">

    <style>
        .nota-card {
            padding: 10px;
            background-color: #f8f9fa;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
        .form-row {
            display: flex;
            justify-content: space-between;
        }
        .form-group {
            flex: 1;
            margin-right: 15px;
        }
        .form-group:last-child {
            margin-right: 0;
        }
    </style>
	    <style>
        body {
            font-size: 14px;
        }
        .nota-card {
            padding: 15px;
            background-color: #f8f9fa;
            border-radius: 8px;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.1);
        }
        h2, h4 {
            font-size: 18px;
        }
        .form-label {
            font-size: 14px;
        }
        .form-control {
            font-size: 13px;
            padding: 6px;
        }
        .form-row {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }
        .form-group {
            flex: 1;
            min-width: 200px;
        }
        table {
            font-size: 13px;
        }
        table th, table td {
            padding: 8px;
            text-align: center;
        }
        .btn {
            font-size: 13px;
            padding: 6px 12px;
        }
    </style>
</head>
<body>
<?php

?>

<header class="navbar navbar-dark sticky-top bg-dark flex-md-nowrap p-0 shadow">
  <a class="navbar-brand col-md-3 col-lg-2 me-0 px-3" href="#">Controle de Pedidos</a>
  <button class="navbar-toggler position-absolute d-md-none collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#sidebarMenu" aria-controls="sidebarMenu" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>

  <div class="navbar-nav">
    
  </div>
</header>

<div class="container-fluid">
  <div class="row">
  <nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block bg-light sidebar collapse">
      <div class="position-sticky pt-3">
        <ul class="nav flex-column">
          <li class="nav-item">
            <a class="nav-link active" aria-current="page" href="#">
              <img src = "../icones/add.png" width="20"><span data-feather="home"></span>
              Novo pedido
            </a>
          </li>
         
          <li class="nav-item">
            <a class="nav-link" href="listapedidos.php">
               <img src="../icones/logout3.png" width="20"><span data-feather="file"><span data-feather="bar-chart-2"></span>
              Retorna
            </a>
          </li>      
         </ul>
         
        </ul>
      </div>
    </nav>

    <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h6>Novo Pedido</h6>
 
      </div>

       <form id="form-entrada-produtos" method="POST" action="processa_pedido.php">
    <div class="form-row mb-3">
        <div class="form-group">
            <label for="cliente" class="form-label">Cliente</label>
            <input type="text" class="form-control" id="cliente" name="cliente" required>
        </div>
        <div class="form-group">
            <label for="cnpjcliente" class="form-label">CNPJ ou CPF</label>
            <input type="text" class="form-control" id="cnpjcliente" name="cnpjcliente" required>
        </div>
    </div>
    <div class="form-row mb-3">
        <div class="form-group">
            <label for="dataentrega" class="form-label">Data de Entrega</label>
            <input type="date" class="form-control" id="dataentrega" name="dataentrega" required>
        </div>
        <div class="form-group">
            <label for="rota" class="form-label">Rota</label>
            <input type="text" class="form-control" id="rota" name="rota" required>
        </div>
        <div class="form-group">
            <label for="ncaixa" class="form-label">Nº Caixas</label>
            <input type="text" class="form-control" id="ncaixa" name="ncaixa">
        </div>
    </div>
    <table class="table table-sm table-bordered">
        <thead>
            <tr>
                <th>Código</th>
                <th>Descrição</th>
                <th>Quantidade</th>
                <th>Unidade</th>
                <th>Posição Estoque</th>
                <th>Completar</th>
            </tr>
        </thead>
        <tbody id="itensNota">
            <tr>
                <td><input type="text" class="form-control" name="cprod[]" autocomplete="off" required onchange="buscarProduto(this)" ></td>
                <td><input type="text" class="form-control" name="produtoDescricao[]" autocomplete="off" readonly style="width: 300px;" ></td>
                <td><input type="number" class="form-control" name="produtoQuantidade[]" autocomplete="off" required ></td>
                <td><input type="text" class="form-control" name="produtoUnidade[]" readonly autocomplete="off"  ></td>
                <td><input type="number" class="form-control" name="produtoqtdeconf[]" autocomplete="off"></td>
                <td><input type="number" class="form-control" name="produtocompletar[]" autocomplete="off" onblur="document.getElementById('addItem').focus();" ></td>
			     <input type="hidden" name="produtoCategoria[]">
            </tr>
        </tbody>
		
    </table>
    <nav class="nav justify-content-end">
        <button type="button" class="btn btn-primary" id="addItem" >Add Item</button>&nbsp;
        <button type="submit" class="btn btn-success">Salvar</button>
    </nav>
</form>
<script>
// buscar o produto
function buscarProduto(element) {
    let cprod = element.value.trim();

    if (cprod === "") {
        alert("Por favor, insira um código de produto.");
        return;
    }

    $.ajax({
        url: 'buscar_produto.php',
        type: 'POST',
        data: { cprod: cprod },
        success: function(response) {
            try {
                let produto = JSON.parse(response);

                if (produto && produto.descricao) {
                    let row = $(element).closest('tr');
                    row.find('input[name="produtoDescricao[]"]').val(produto.descricao);	
					row.find('input[name="produtoCategoria[]"]').val(produto.categoria);					
                    row.find('input[name="produtoUnidade[]"]').val(produto.undref);
                    row.find('input[name="produtoqtdeconf[]"]').val(produto.qtde || 0);
                    row.find('input[name="produtocompletar[]"]').val((produto.qtde - produto.qtdeconf) || 0);
					
                } else {
                    alert("Produto não encontrado.");
                    limparCampos(element);
                }
            } catch (error) {
                alert("Erro ao processar a resposta do servidor. Verifique o formato do JSON.");
                limparCampos(element);
            }
        },
        error: function(xhr, status, error) {
            alert("Erro na requisição: " + error);
            limparCampos(element);
        }
    });
}

    // Função para limpar campos de produto
    function limparCampos(element) {
        $(element).closest('tr').find('input').val('');
    }

    // Adicionar novos itens à tabela
$('#addItem').on('click', function() {
    const novoItem = `
        <tr>
            <td><input type="text" class="form-control" name="cprod[]" required onchange="buscarProduto(this)"></td>
            <td><input type="text" class="form-control" name="produtoDescricao[]" ></td>			
            <td><input type="number" class="form-control" name="produtoQuantidade[]" ></td>			  
            <td><input type="text" class="form-control" name="produtoUnidade[]"  ></td>
            <td><input type="number" class="form-control" name="produtoqtdeconf[]"  ></td>
            <td><input type="number" class="form-control" name="produtocompletar[]"></td>
			<input type="hidden" class="form-control" name="produtoCategoria[]">
			

        </tr>
    `;

    // Adiciona o novo item na tabela
    $('#itensNota').append(novoItem);

    // Coloca o foco no campo cprod[] do novo item
    $('#itensNota tr:last-child input[name="cprod[]"]').focus();
});

</script>



<script>
// Evento delegado para atualizar campo produtocompletar[] ao sair de produtoQuantidade[]
$(document).on('blur', 'input[name="produtoQuantidade[]"]', function() {
    let row = $(this).closest('tr');
    let quantidade = parseFloat($(this).val()) || 0;
    let qtdeConf = parseFloat(row.find('input[name="produtoqtdeconf[]"]').val()) || 0;

    // Verificar se quantidade é maior que qtdeConf antes de atualizar produtocompletar[]
    if (quantidade > qtdeConf) {
        let completar = quantidade - qtdeConf;
        row.find('input[name="produtocompletar[]"]').val(completar.toFixed(2));
    } else {
        row.find('input[name="produtocompletar[]"]').val(0);  // Zerar caso a condição não seja atendida
    }

    atualizarTotalNota();  // Caso precise atualizar valores totais
});


</script>

<script>
document.addEventListener('keydown', function (e) {
    if (e.key === 'Enter') {
        e.preventDefault(); // Impede o submit padrão

        const form = e.target.form;
        const index = Array.prototype.indexOf.call(form.elements, e.target);

        // Se o foco estiver no botão "Adicionar", aciona o click e foca no novo campo
        if (e.target.type === 'submit' || e.target.id === 'addItem') {
            e.target.click();

            // Localiza o último campo adicionado
            const novosCampos = document.querySelectorAll('codprod');
            if (novosCampos.length > 0) {
                novosCampos[novosCampos.length - 1].focus();
            }
        } 
        // Caso contrário, foca no próximo campo do formulário
        else if (form.elements[index + 1]) {
            form.elements[index + 1].focus();
        }
    }
});


</script>
</body>
</html>
