<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: login_consultor.php");
    exit; // ← Evita execução adicional
}
$usuario = $_SESSION['usuario'];
$whatsapp = $_SESSION['whatsapp'];
$funcao = $_SESSION['funcao'];

include 'includeibg.php';

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Customização CustOffice</title>
    <meta content="width=device-width, initial-scale=1.0, shrink-to-fit=no" name="viewport" />
    <link rel="icon" href="../assets/img/kaiadmin/favicon.ico" type="image/x-icon" />

    <!-- Fonts and icons -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/webfont/1.6.28/webfontloader.js"></script>

    <script>
        WebFont.load({
            google: { families: ["Public Sans:300,400,500,600,700"] },
            custom: {
                families: [
                    "Font Awesome 5 Solid",
                    "Font Awesome 5 Regular",
                    "Font Awesome 5 Brands",
                    "simple-line-icons"
                ],
                urls: ["assets/css/fonts.min.css"]
            },
            active: function () {
                sessionStorage.fonts = true;
            }
        });
    </script>


    <!-- CSS Files -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css" />
    <link rel="stylesheet" href="assets/css/plugins.min.css" />
    <link rel="stylesheet" href="assets/css/kaiadmin.min.css" />
    <link rel="stylesheet" href="assets/css/demo.css" />
    <link href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css" rel="stylesheet">

    <!-- Estilos Personalizados -->
	
    <style>
	
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', sans-serif;
        }
				

        .card {
            border-radius: 15px;
            border: none;
			
        }

        .avatar {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            background-color: #25d366;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 16px;
        }

        .message-received {
            background-color: #ffffff;
            border-radius: 15px;
            padding: 10px 15px;
            max-width: 75%;
            margin-bottom: 15px;
            box-shadow: 0 1px 2px rgba(0,0,0,0.1);
            word-wrap: break-word;
        }

        .message-sent {
            background-color: #dcf8c6;
            border-radius: 15px;
            padding: 10px 15px;
            max-width: 75%;
            margin-bottom: 15px;
            margin-left: auto;
            box-shadow: 0 1px 2px rgba(0,0,0,0.1);
            word-wrap: break-word;
        }

        .message-time {
            font-size: 0.7rem;
            color: #667781;
            margin-top: 5px;
        }

        .input-area {
            background-color: #f0f0f0;
            border-radius: 20px;
            padding: 8px 15px;
            margin-top: 15px;
        }

        .btn-send {
            color: #25d366;
            font-size: 1.2rem;
            background: none;
            border: none;
        }

        .btn-send:hover {
            color: #128C7E;
        }

        .contact-name {
            font-weight: 500;
        }

        .contact-status {
            font-size: 0.8rem;
            color: #25d366;
        }

        .back-button {
            color: #25d366;
            font-size: 1.2rem;
            text-decoration: none;
        }

        /* Hover nos cards */
        .conversation-item:hover {
            background-color: #f5f5f5;
        }

        .last-message {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* Responsividade */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease-in-out;
            }
            .sidebar.show {
                transform: translateX(0);
            }
            .main-panel {
                width: 100%;
            }
            .navbar-header .navbar-nav {
                flex-direction: row;
                overflow-x: auto;
                white-space: nowrap;
            }
        }

        @media (max-width: 991.98px) {
            .offcanvas-end {
                width: 100% !important;
                max-width: 100%;
            }
        }

        @media (min-width: 992px) {
            .offcanvas-end {
                width: 50% !important;
            }
        }

        .table-responsive {
            overflow-x: auto;
        }

        /* Grid para 6 cards por linha em telas grandes */
        .grid-cards > .row > .col {
            flex: 0 0 16.666%;
            max-width: 16.666%;
        }

        @media (max-width: 1200px) {
            .grid-cards > .row > .col { flex: 0 0 25%; max-width: 25%; } /* 4 por linha */
        }
        @media (max-width: 992px) {
            .grid-cards > .row > .col { flex: 0 0 33.333%; max-width: 33.333%; } /* 3 por linha */
        }
        @media (max-width: 768px) {
            .grid-cards > .row > .col { flex: 0 0 50%; max-width: 50%; } /* 2 por linha */
        }
        @media (max-width: 576px) {
            .grid-cards > .row > .col { flex: 0 0 100%; max-width: 100%; } /* 1 por linha */
        }

        .avatar-sm img {
            width: 40px;
            height: 40px;
            object-fit: cover;
        }
		
		.action-dropdown {
    position: absolute;
    right: 5px;
    top: 5px;
    z-index: 1000; /* Garante que fique acima de tudo */
    opacity: 0;
    visibility: hidden;
    transition: opacity 0.2s ease;
}

.contact-item:hover .action-dropdown {
    opacity: 1;
    visibility: visible;
}

.action-dropdown {
    position: absolute;
    right: 5px;
    top: 5px;
    z-index: 1000;
    opacity: 0;
    visibility: hidden;
    transition: opacity 0.2s ease;
    pointer-events: none; /* Não recebe cliques enquanto oculto */
}

.contact-item:hover .action-dropdown,
.action-dropdown:hover {
    opacity: 1;
    visibility: visible;
    pointer-events: auto; /* Permite cliques quando visível */
}

.dropdown-menu {
    min-width: 200px;
    border-radius: 8px;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    z-index: 1001;
    background-color: white;
    border: 1px solid #ddd;
}
</style>
    
</head>
<body>
<div class="wrapper sidebar_minimize">
    <!-- Sidebar -->
    <div class="sidebar" data-background-color="dark">
        <div class="sidebar-logo">
            <div class="logo-header" data-background-color="dark">
                <a href="index.php" class="logo">CustOffice</a>
                <div class="nav-toggle">
                    <button class="btn btn-toggle toggle-sidebar"><i class="gg-menu-right"></i></button>
                    <button class="btn btn-toggle sidenav-toggler"><i class="gg-menu-left"></i></button>
                </div>
                <button class="topbar-toggler more"><i class="gg-more-vertical-alt"></i></button>
            </div>
        </div>
		
		
        <div class="sidebar-wrapper scrollbar scrollbar-inner">
		
           <div class="sidebar-content">
    <ul class="nav nav-secondary">

        <?php if ($_SESSION['funcao'] === 'Adm'): ?>
            <!-- Itens exclusivos para Administrador -->
            <li class="nav-item">
                <a href="dashinicial.php">
                    <i class="fas fa-address-book"></i>
                    <p>Administrador</p>
                </a>
            </li>         

            <li class="nav-item">
                <a href="viaportgraficos.php">
                    <i class="fas fa-chart-area"></i>
                    <p>Dash Board</p>
                </a>
            </li>
			
			<li class="nav-item">
        <a data-bs-toggle="collapse" href="#menuUsuarios">
            <i class="fas fa-user"></i>
            <p>Usuários</p>
            <span class="caret"></span>
        </a>
        <div class="collapse" id="menuUsuarios">
            <ul class="nav nav-collapse">
                <!-- Botão: Cadastrar Novo -->
                <li>
                    <a href="#" onclick="abrirModalCadastro(); return false;">
                        <i class="fas fa-plus"></i>
                        <span>Novo Usuário</span>
                    </a>
                </li>
                <!-- Botão: Gerenciar Usuários (abre modal) -->
                <li>
                    <a href="#" data-bs-toggle="modal" data-bs-target="#modalListaUsuarios">
                        <i class="fas fa-list"></i>
                        <span>Gerenciar Usuários</span>
                    </a>
                </li>
            </ul>
        </div>
    </li>

        <?php else: ?>
            <!-- Itens para usuários que não são Admin -->
            <li class="nav-item">
                <a href="">
                    <i class="fas fa-tasks"></i>
                    <p>Kanban</p>
                </a>
            </li>

            <li class="nav-item">
                <a href="">
                    <i class="fas fa-user"></i>
                    <p>Histórico</p>
                </a>
            </li>
        <?php endif; ?>

        <!-- Item comum a todos -->
        <li class="nav-item">
            <a href="logout.php">
                <i class="fas fa-users-cog"></i>
                <p>Logout</p>
            </a>
        </li>

    </ul>
</div>

        </div>
    </div>
    <!-- End Sidebar -->
        <div class="container">
            <div class="page-inner">
                <div class="row">
				
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-3 py-3">
  <!-- Botões à esquerda -->
  <div class="d-flex align-items-center gap-2">
    <!-- Botão Etiquetas -->
    <button class="btn btn-outline-primary btn-sm" data-bs-toggle="offcanvas" data-bs-target="#offcanvasEtiquetas">
      <i class="fas fa-tags"></i> Etiquetas
    </button>
	

    <!-- Dropdown Consultor (Filtro) -->
    <?php if (isset($_SESSION['funcao']) && in_array($_SESSION['funcao'], ['Adm', 'adm'])): ?>
  <!-- Dropdown Consultor (Filtro) - Visível apenas para Admin -->
  <div class="dropdown">
    <button class="btn btn-outline-primary btn-sm dropdown-toggle" 
            type="button" 
            id="dropdownConsultor"
            data-bs-toggle="dropdown"
            aria-expanded="false">
      <i class="fas fa-user"></i> Usuários
    </button>
    <ul class="dropdown-menu" aria-labelledby="dropdownConsultor">
      <li>
        <a class="dropdown-item filtro-consultor" href="#" data-whatsapp="" data-nome="">
          Todos 
        </a>
      </li>
      <?php
      // Busca consultores do sistema
     $sql_consultores = "
    SELECT usuario, whatsapp 
    FROM tabusuario 
    WHERE funcao <> 'adm' 
      AND funcao <> 'Adm' 
      AND funcao IS NOT NULL 
      AND funcao <> ''
    ORDER BY usuario
";

      $res_consultores = mysqli_query($conn, $sql_consultores);
      if ($res_consultores && mysqli_num_rows($res_consultores) > 0):
        while ($row = mysqli_fetch_assoc($res_consultores)):
          $whatsapp_limpo = preg_replace('/\D/', '', $row['whatsapp']);
if (substr($whatsapp_limpo, 0, 2) !== '55') {
    $whatsapp_limpo = '55' . $whatsapp_limpo;
}
      ?>
        <li>
          <a class="dropdown-item filtro-consultor" href="#"
             data-whatsapp="<?= htmlspecialchars($whatsapp_limpo) ?>"
             data-nome="<?= htmlspecialchars($row['usuario']) ?>">
            <?= htmlspecialchars($row['usuario']) ?>
          </a>
        </li>
      <?php endwhile; endif; ?>
    </ul>
  </div>
<?php endif; ?>
  </div>

  <!-- Mensagem de boas-vindas à direita -->
 <div class="ms-auto text-end">
    <span class="op-7">Olá,</span>
    <span class="fw-bold"><?php echo htmlspecialchars($usuario); ?></span>,
    Acompanhe as conversas com etiquetas no kanban!!!
  </div>
</div>
                            <div class="card-body">
							 <!-- Campo de busca com menos espaço vertical -->
    <div class="d-flex justify-content-end mb-1">
        <div class="input-group input-group-sm" style="max-width: 300px;">
            <span class="input-group-text bg-white border-end-0">
                <i class="fas fa-search text-muted"></i>
            </span>
            <input 
                type="text"
                id="filtroDescricao" 
                class="form-control border-start-0 shadow-none" 
                placeholder="Filtrar por nome, contato, mensagem..." 
                aria-label="Filtrar conversas">
        </div>
    </div>
                                <ul class="nav nav-tabs mb-4" id="tabInscricao" role="tablist">
								
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link active" id="dados-motoristas-tab" data-bs-toggle="tab" data-bs-target="#dados-motoristas" type="button" role="tab" aria-controls="dados-motoristas" aria-selected="true">
                                            Atendimento
                                        </button>
										
                                    </li>
                                    
                                    
									
                                </ul>
								
 <div class="tab-content">

    <!-- Aba de Motoristas -->
   <div class="tab-pane fade show active grid-cards" id="dados-motoristas" role="tabpanel">
        <!-- Conteúdo do painel -->
    <?php include 'painelnovo.php'; ?>      
</div>  
</div>
								</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
		
		<!-- Modal de Cadastro/Edição de Usuário -->
<div class="modal fade" id="modalUsuario" tabindex="-1" aria-labelledby="modalUsuarioLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalUsuarioLabel">Cadastrar Usuário</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="formUsuario">
          <input type="hidden" name="idusuario" id="idusuario" value="">

          <div class="mb-3">
            <label for="usuario" class="form-label">Nome do Usuário *</label>
            <input type="text" class="form-control" id="usuario" name="usuario" required>
          </div>

          <div class="mb-3">
            <label for="senha" class="form-label">Senha</label>
            <input type="password" class="form-control" id="senha" name="senha">
            <small class="text-muted">Deixe em branco para manter a senha atual.</small>
          </div>

          <div class="mb-3">
            <label for="funcao" class="form-label">Função *</label>
            <select class="form-select" id="funcao" name="funcao" required>
              <option value="">Selecione...</option>
              <option value="consultor">Consultor</option>
              <option value="Adm">Administrador</option>
            </select>
          </div>

          <div class="mb-3">
            <label for="status" class="form-label">Status *</label>
            <select class="form-select" id="status" name="status" required>
              <option value="">Selecione...</option>
              <option value="Ativo">Ativo</option>
              <option value="Inativo">Inativo</option>
            </select>
          </div>

          <div class="mb-3">
            <label for="whatsapp" class="form-label">WhatsApp (somente números)</label>
            <input type="text" class="form-control" id="whatsapp" name="whatsapp" placeholder="Ex: 4891522434">
            <small class="text-muted">O sistema adicionará automaticamente o 55.</small>
          </div>

          <div class="alert alert-danger d-none" id="erroModal">
            Por favor, preencha todos os campos obrigatórios.
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancelar</button>
        <button type="button" class="btn btn-primary btn-sm" id="salvarUsuario">Salvar</button>
      </div>
    </div>
  </div>
</div>
		
		<!-- Modal: Lista de Usuários para Edição -->
<div class="modal fade" id="modalListaUsuarios" tabindex="-1" aria-labelledby="modalListaUsuariosLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalListaUsuariosLabel">Gerenciar Usuários</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="table-responsive">
          <table class="table table-hover align-middle">
            <thead class="table-light">
              <tr>
                <th>Nome</th>
                <th>Função</th>
                <th>Status</th>
                <th>WhatsApp</th>
                <th>Ação</th>
              </tr>
            </thead>
            <tbody id="lista-usuarios-corpo">
              <tr><td colspan="5" class="text-center">Carregando...</td></tr>
            </tbody>
          </table>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
      </div>
    </div>
  </div>
</div>

    <!-- Offcanvas: Etiquetas -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasEtiquetas">
  <div class="offcanvas-header bg-light border-bottom">
    <h5 class="offcanvas-title">
      <i class="fas fa-tags me-2 text-success"></i>Etiquetas do Kanban
    </h5>
    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"></button>
  </div>

  <div class="offcanvas-body">
    <!-- Formulário de criação -->
    <form id="form-add-etiqueta" class="mb-4">
      <div class="input-group mb-3">
        <input type="text" id="nome-etiqueta" name="nome" class="form-control" placeholder="Nova etiqueta" required>
        <button class="btn btn-success" type="submit" title="Adicionar etiqueta">
          <i class="fas fa-plus"></i>
        </button>
      </div>

      <!-- Paleta de cores -->
      <div class="mb-3">
        <label class="form-label fw-semibold">Escolha uma cor:</label>
        <div id="paleta-cores" class="d-flex flex-wrap gap-2">
          <!-- cores padrão -->
          <div class="color-circle" data-color="#198754" style="background-color:#198754;"></div>
          <div class="color-circle" data-color="#0d6efd" style="background-color:#0d6efd;"></div>
          <div class="color-circle" data-color="#ffc107" style="background-color:#ffc107;"></div>
          <div class="color-circle" data-color="#dc3545" style="background-color:#dc3545;"></div>
          <div class="color-circle" data-color="#20c997" style="background-color:#20c997;"></div>
          <div class="color-circle" data-color="#6f42c1" style="background-color:#6f42c1;"></div>
          <div class="color-circle" data-color="#fd7e14" style="background-color:#fd7e14;"></div>
          <div class="color-circle" data-color="#0dcaf0" style="background-color:#0dcaf0;"></div>
        </div>
        <input type="hidden" id="cor-etiqueta" name="cor" required>
      </div>
    </form>

    <!-- Lista de etiquetas -->
    <ul class="list-group" id="lista-etiquetas">
      <li class="list-group-item text-center text-muted">Carregando etiquetas...</li>
    </ul>
  </div>
</div>

<style>
  .color-circle {
    width: 28px;
    height: 28px;
    border-radius: 50%;
    cursor: pointer;
    border: 2px solid transparent;
    transition: transform 0.2s, border-color 0.2s;
  }
  .color-circle:hover {
    transform: scale(1.1);
  }
  .color-circle.selected {
    border-color: #000;
  }
</style>

<script>
// =====================
// SELEÇÃO DE COR (OFFCANVAS)
// =====================

document.querySelectorAll('.color-circle').forEach(circle => {
  circle.addEventListener('click', function () {
    // remove seleção anterior
    document.querySelectorAll('.color-circle').forEach(c => c.classList.remove('selected'));
    // adiciona destaque na cor clicada
    this.classList.add('selected');
    // grava no input hidden
    document.getElementById('cor-etiqueta').value = this.dataset.color;
  });
});
</script>


	

    <!-- Offcanvas: Cadastrar Motorista -->
    <div class="offcanvas offcanvas-end w-50" tabindex="-1" id="offcanvasMotorista">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title">Cadastrar Novo Motorista</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body">
            <form id="formMotorista" method="post" action="salvar_motorista.php" enctype="multipart/form-data">
                <!-- Campos do formulário -->
				<input type="hidden" id="idconversa" name="idconversa" value=""> 
            
                <div class="row">
                    <div class="col-md-6">
                        <h6>Dados Pessoais</h6>
                        <div class="mb-3"><label class="form-label">Nome</label>
						<input type="text" id="nome" name="nome" class="form-control" required></div>
						
						  <div class="mb-3"><label class="form-label">Tipo Contato</label>
						  <input type="text" id="tipo_pessoa" name="tipo_pessoa" class="form-control">
						  </div>
						  
						  <div class="mb-3">
						  <label class="form-label">Conversar por:</label>
						  <input type="text" id="contato" name="contato" class="form-control">
						  </div>
                        <div class="mb-3">
						<label class="form-label">CPF</label>
						<input type="text" id="cpf" name="cpf" class="form-control" >
						</div>
                        <div class="mb-3">
						<label class="form-label">RG</label>
						<input type="text" id="rg" name="rg" class="form-control">
						</div>
                        
                    <!-- Adicione os outros campos conforme necessário -->
                </div>
                <button type="submit" class="btn btn-primary btn-sm">Salvar</button>
            </form>
        </div>
    </div>
</div>
<div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasBuscarCargas">
    <div class="offcanvas-body">
        <div id="filtro-rota" class="mb-3">...</div>
        <div id="tabela-cargas-container">
            <table class="table table-sm table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Origem</th>
                        <th>Destino</th>
                        <th>Transportadora</th>
                        <th>Valor</th>
                        <th>Ação</th>
                    </tr>
                </thead>
                <tbody id="tabela-cargas-corpo">
                    <!-- As linhas serão inseridas aqui -->
                </tbody>
            </table>
        </div>
    </div>
</div>


<div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasCargas" aria-labelledby="offcanvasCargasLabel">
  <div class="offcanvas-header">
    <h5 class="offcanvas-title" id="offcanvasCargasLabel">Editar Informações</h5>
    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Fechar"></button>
  </div>
  <div class="offcanvas-body">
    <form id="formCargasNovas" method="POST" action="salvar_novacarga.php">
      <input type="hidden" name="id" id="idcarga">
	  


      <div class="row g-3">
        <div class="col-md-6 col-lg-4">
          <div class="mb-3">
            <label for="datareg" class="form-label">Data Mov</label>
            <input type="date" class="form-control" id="datareg" name="datareg" required>
          </div>
        </div>
		
		<div class="col-md-6 col-lg-4">
          <div class="mb-3">
            <label for="origem" class="form-label">Origem</label>
            <input type="text" class="form-control" id="origem" name="origem">
          </div>
        </div>
		
		<div class="col-md-6 col-lg-4">
          <div class="mb-3">
            <label for="destino" class="form-label">Destino</label>
            <input type="text" class="form-control" id="destino" name="destino">
          </div>
        </div>
        
        <div class="col-md-6 col-lg-4">
          <div class="mb-3">
            <label for="estado" class="form-label">Estado (UF)</label>
            <input type="text" class="form-control" id="estado" name="estado" list="listaEstados" maxlength="2" required>
            <datalist id="listaEstados">
              <?php foreach ($opcoesEstados as $estado): ?>
                  <option value="<?= $estado ?>">
              <?php endforeach; ?>
            </datalist>
          </div>
        </div>

        <div class="col-md-6 col-lg-4">
          <div class="mb-3">
            <label for="transportadora" class="form-label">Transportadora</label>
            <input type="text" class="form-control" id="transportadora" name="transportadora">
          </div>
        </div>
		 <div class="col-md-6 col-lg-4">
          <div class="mb-3">
            <label for="nomecontato" class="form-label">Nome Contato</label>
            <input type="text" class="form-control" id="nomecontato" name="nomecontato">
          </div>
        </div>

        <div class="col-md-6 col-lg-4">
          <div class="mb-3">
            <label for="contato" class="form-label">Contato</label>
            <input type="text" class="form-control" id="contatotransp" name="contato">
          </div>
        </div>

        <div class="col-md-6 col-lg-4">
          <div class="mb-3">
            <label for="vlcomissao" class="form-label">Comissão (R$)</label>
            <input type="text"  class="form-control" id="vlcomissao" name="vlcomissao" >
          </div>
        </div>

        <div class="col-md-6 col-lg-4">
          <div class="mb-3">
            <label for="consultor" class="form-label">Consultor</label>
            <input type="text" class="form-control" id="consultor" name="consultor" readonly>
          </div>
        </div>

        <div class="col-md-6 col-lg-4">
          <div class="mb-3">
            <label for="material" class="form-label">Material</label>
            <input type="text" class="form-control" id="material" name="material">
          </div>
        </div>

        <div class="col-md-6 col-lg-4">
          <div class="mb-3">
            <label for="orglead" class="form-label">Origem do Lead</label>
            <input type="text" class="form-control" id="orglead" name="orglead" list="listaOrglead">
            <datalist id="listaOrglead">
              <?php foreach ($opcoesOrglead as $orglead): ?>
                  <option value="<?= $orglead ?>">
              <?php endforeach; ?>
            </datalist>
          </div>
        </div>
      </div>

      <div class="card-footer">
  <div class="d-flex justify-content-end gap-2">
        <button type="submit" class="btn btn-success" id="btnSalvar">
          <i class="fa fa-save"></i> <span id="btnSalvarTexto">Salvar</span>
        </button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="offcanvas">Cancelar</button>
      </div>
    </form>
  </div>
</div>

<!-- Offcanvas Histórico -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasHistorico" aria-labelledby="offcanvasHistoricoLabel">
  <div class="offcanvas-header bg-success text-white">
    <h5 class="offcanvas-title" id="offcanvasHistoricoLabel">Histórico de Carregamentos</h5>
    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Fechar"></button>
  </div>
  <div class="offcanvas-body">
    <div id="listaHistorico">
      <p class="text-muted">Selecione um motorista para ver o histórico...</p>
    </div>
  </div>
</div>

<!-- Scripts -->

<!-- Funções Globais para Dropdowns e Ações -->
<!-- Scripts -->
<script src="assets/js/core/jquery-3.7.1.min.js"></script>
<script src="assets/js/core/popper.min.js"></script>
<script src="assets/js/core/bootstrap.min.js"></script>
<script src="assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js"></script>
<script src="assets/js/plugin/datatables/datatables.min.js"></script>
<script src="assets/js/kaiadmin.min.js"></script>


<script>
// ==========================================================
// VARIÁVEIS GLOBAIS
// ==========================================================
let ultimoCheck = new Date().toISOString().slice(0, 19).replace('T',' ');
let etiquetasAtuais = {};
let colunaAtiva = null;

// ==========================================================
// FUNÇÃO: Atualizar etiqueta de um contato
// ==========================================================
async function mudarEtiqueta(contato, novaEtiqueta) {
  if (!novaEtiqueta) return;

  try {
    // Atualiza no Kanban
    await fetch('atualizar_etiqueta.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: `contato=${encodeURIComponent(contato)}&etiqueta=${encodeURIComponent(novaEtiqueta)}`
    });

    // Atualiza no módulo de cargas
    await fetch('atualizar_etiqueta_carga.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: `contato=${encodeURIComponent(contato)}&etiqueta=${encodeURIComponent(novaEtiqueta)}`
    });

    // Atualiza o card visualmente (sem recarregar)
    atualizarCard(contato, novaEtiqueta);
    alert('Etiqueta atualizada com sucesso!');
  } catch (err) {
    console.error('Erro ao atualizar etiqueta:', err);
    alert('Falha ao atualizar etiqueta.');
  }
}

// ==========================================================
// FUNÇÃO: Atualizar visualmente o card
// ==========================================================
function atualizarCard(contato, novaEtiqueta) {
  const card = document.querySelector(`.contact-item[data-contato="${contato}"]`);
  if (!card) return;

  const etiquetaAntiga = card.dataset.etiqueta;
  if (etiquetaAntiga === novaEtiqueta) return;

  card.dataset.etiqueta = novaEtiqueta;
  const safeEtiqueta = novaEtiqueta.replace(/\s+/g, '-').replace(/[^a-zA-Z0-9-]/g, '').toLowerCase();
  card.classList.forEach(c => { if (c.startsWith('etiqueta-')) card.classList.remove(c); });
  if (safeEtiqueta) card.classList.add('etiqueta-' + safeEtiqueta);

  const colunaDestino = document.querySelector(`.kanban-column[data-etiqueta="${novaEtiqueta}"]`);
  if (colunaDestino && card.parentElement !== colunaDestino) {
    colunaDestino.appendChild(card);
    card.style.transition = 'transform 0.3s, background-color 0.5s';
    card.style.transform = 'scale(1.03)';
    card.style.backgroundColor = '#e6ffe6';
    setTimeout(() => { card.style.transform = ''; card.style.backgroundColor = ''; }, 800);
  }
}

// ==========================================================
// FUNÇÃO: Buscar e aplicar atualizações de etiquetas
// ==========================================================
async function buscarAtualizacoes() {
  try {
    const res = await fetch('buscar_etiquetas.php');
    if (!res.ok) throw new Error(`HTTP ${res.status}`);
    const data = await res.json();

    if (!data || !Array.isArray(data.conversas)) return;
    data.conversas.forEach(c => {
      const contato = c.contato;
      const novaEtiqueta = c.etiqueta;
      if (etiquetasAtuais[contato] !== novaEtiqueta) {
        atualizarCard(contato, novaEtiqueta);
        etiquetasAtuais[contato] = novaEtiqueta;
      }
    });
  } catch (err) {
    console.error('Erro ao buscar/atualizar etiquetas:', err);
  }
}

// ==========================================================
// FUNÇÃO: Buscar novas mensagens
// ==========================================================
async function buscarNovas() {
  try {
    const res = await fetch(`buscar_novas.php?ultimoCheck=${encodeURIComponent(ultimoCheck)}`);
    if (!res.ok) throw new Error(`HTTP ${res.status}`);
    const data = await res.json();

    if (!data || !Array.isArray(data.novas)) return;
    if (data.novas.length === 0) return;

    data.novas.forEach(msg => {
      const card = document.querySelector(`[data-contato="${msg.contato}"]`);
      if (!card) return;

      const ultimaMsg = card.querySelector('.ultima-mensagem');
      if (ultimaMsg && msg.mensagem) ultimaMsg.textContent = msg.mensagem;

      const badge = card.querySelector('.alerta-nova');
      if (badge) badge.style.display = 'inline-block';

      card.style.transform = 'scale(1.03)';
      setTimeout(() => { card.style.transform = ''; }, 500);
    });

    ultimoCheck = data.agora || new Date().toISOString().slice(0, 19).replace('T',' ');
  } catch (err) {
    console.error('Erro ao buscar novas mensagens:', err);
  }
}

// ==========================================================
// FUNÇÃO: Verificar novas conversas
// ==========================================================
async function verificarNovasConversas() {
  try {
    const res = await fetch(`check_novas.php?ultimoCheck=${encodeURIComponent(ultimoCheck)}`);
    if (!res.ok) throw new Error(`HTTP ${res.status}`);
    const data = await res.json();

    if (data.status === 'ok' && Array.isArray(data.novas_conversas) && data.total > 0) {
      console.log(`🟢 ${data.total} novas conversas detectadas`);
      // Exemplo: você pode chamar buscarAtualizacoes() para atualizar o painel
      buscarAtualizacoes();
    }

    ultimoCheck = new Date().toISOString().slice(0, 19).replace('T', ' ');
  } catch (err) {
    console.error('Erro ao verificar novas conversas:', err);
  }
}

// ==========================================================
// LOOP GLOBAL DE ATUALIZAÇÕES (sincronizado)
// ==========================================================
setInterval(() => {
  buscarAtualizacoes();             // Atualiza etiquetas
  setTimeout(buscarNovas, 2500);    // Verifica novas mensagens
  setTimeout(verificarNovasConversas, 5000); // Verifica novas conversas
}, 15000);
</script>


<!--<script>

let colunaAtiva = null;

function abrirChatCompleto(contato, nome, etiquetaAtual) {
    // Salva a etiqueta ativa (para possível uso futuro)
    colunaAtiva = etiquetaAtual;

    // Esconde todas as colunas do Kanban
    document.querySelectorAll('.kanban-column').forEach(col => {
        col.style.display = 'none';
    });

    // Mostra apenas a coluna da etiqueta atual (mantém consistência visual)
    const coluna = document.querySelector(`[data-etiqueta="${etiquetaAtual}"]`);
    if (coluna) {
        coluna.style.display = 'block';
    }

    // Exibe o painel de chat
    const chatPanel = document.getElementById('chat-panel');
    if (chatPanel) {
        chatPanel.style.display = 'block'; // Garante visibilidade
        setTimeout(() => {
            chatPanel.style.transform = 'translateX(0)';
        }, 10);
    }

    // Carrega o chat com filtro de etiqueta
    const areaChat = document.getElementById('area-chat');
    areaChat.innerHTML = '<div class="text-center p-4"><i class="fas fa-spinner fa-spin"></i> Carregando chat...</div>';

    // Faz requisição para chat.php com contato e etiqueta
    fetch(`chat.php?contato=${encodeURIComponent(contato)}&etiqueta=${encodeURIComponent(etiquetaAtual)}`)
        .then(r => {
            if (!r.ok) throw new Error('Falha ao carregar chat');
            return r.text();
        })
        .then(html => {
            const tempDiv = document.createElement('div');
            tempDiv.innerHTML = html;

            // Extrai apenas o conteúdo interno do chat (dentro de .card-body)
            const chatContent = tempDiv.querySelector('.card-body')?.innerHTML;

            if (chatContent) {
                areaChat.innerHTML = chatContent;
            } else {
                console.warn('Conteúdo do chat não encontrado.');
                areaChat.innerHTML = '<div class="alert alert-danger p-3">Erro ao carregar chat.</div>';
            }

            // Rola para o final
            const messages = areaChat.querySelector('.chat-messages');
            if (messages) messages.scrollTop = messages.scrollHeight;

            // Foca no input de mensagem
            const input = areaChat.querySelector('.mensagem-input');
            if (input) input.focus();

            // Remove o badge de nova mensagem
            const card = document.querySelector(`[data-contato="${contato}"]`);
            if (card) {
                const badge = card.querySelector('.alerta-nova');
                if (badge) {
                    badge.style.display = 'none';
                }
            }
        })
        .catch(err => {
            console.error('Erro ao carregar chat:', err);
            areaChat.innerHTML = `
                <div class="alert alert-danger p-3">
                    <i class="fas fa-exclamation-triangle"></i>
                    Falha ao carregar conversa.
                </div>`;
        });
}


</script>
<script>
// Função para buscar mensagens novas
let ultimoCheck = new Date().toISOString().slice(0, 19).replace('T',' ');

function buscarNovas() {
    fetch('buscar_novas.php?ultimoCheck=' + encodeURIComponent(ultimoCheck))
        .then(res => res.json())
        .then(data => {
            if (data.novas.length > 0) {
                data.novas.forEach(msg => {
                    let card = document.querySelector(`[data-contato="${msg.contato}"]`);
                    
                    if (card) {
                        // Atualiza a última mensagem visível no card
                        const ultimaMsgEl = card.querySelector('.ultima-mensagem');
                        if (ultimaMsgEl && msg.mensagem) {
                            ultimaMsgEl.textContent = msg.mensagem;
                        }

                        // Mostra o alerta visual
                        const badge = card.querySelector(".alerta-nova");
                        if (badge) badge.style.display = "inline-block";

                        // Efeito visual
                        card.style.transform = "scale(1.03)";
                        setTimeout(() => { card.style.transform = ""; }, 500);
                    }

                    // 👉 SE o chat desse contato estiver aberto, também insere a nova mensagem
                    const chatPanel = document.getElementById('chat-panel');
                    const areaChat = document.getElementById('area-chat');
                    if (chatPanel && chatPanel.style.display === 'block') {
                        const chatContato = areaChat.getAttribute('data-contato');
                        if (chatContato === msg.contato) {
                            const chatMessages = areaChat.querySelector('.chat-messages');
                            if (chatMessages) {
                                // Cria elemento da nova mensagem
                                const divMsg = document.createElement('div');
                                divMsg.className = msg.origem === 'usuario' ? 'msg-enviada' : 'msg-recebida';
                                divMsg.textContent = msg.mensagem;

                                chatMessages.appendChild(divMsg);
                                chatMessages.scrollTop = chatMessages.scrollHeight; // rola para baixo
                            }
                        }
                    }
                });
            }

            // Atualiza timestamp para próxima verificação
            ultimoCheck = data.agora;
        })
        .catch(err => {
            console.error("Erro ao buscar novas:", err);
        });
}

// Executa a cada 10 segundos
setInterval(buscarNovas, 10000);

</script>



<script>
// Cache local das etiquetas atuais (contato -> etiqueta)
let etiquetasAtuais = {};

// Seletores comuns — ajuste conforme sua estrutura HTML
const SELECTOR_CARD = '.contact-item'; // Todos os cards
const DATA_CONTATO = 'data-contato';
const DATA_ETIQUETA = 'data-etiqueta';
const CLASS_PREFIX = 'etiqueta-';

// Função para aplicar estilo e mover card
function atualizarCard(contato, novaEtiqueta) {
    const card = document.querySelector(`${SELECTOR_CARD}[${DATA_CONTATO}="${contato}"]`);
    if (!card) return;

    const etiquetaAntiga = card.dataset.etiqueta;
    if (etiquetaAntiga === novaEtiqueta) return; // Sem mudança

    // Atualiza atributo
    card.dataset.etiqueta = novaEtiqueta;

    // Remove classes antigas
    const classesAtuais = Array.from(card.classList).filter(c => c.startsWith(CLASS_PREFIX));
    card.classList.remove(...classesAtuais);

    // Adiciona nova classe
    // Gera nome seguro para classe CSS
const safeEtiqueta = novaEtiqueta
    .replace(/\s+/g, '-')       // Espaços → hífen
    .replace(/[^a-zA-Z0-9-]/g, '') // Remove caracteres especiais
    .toLowerCase();

if (safeEtiqueta) {
    card.classList.add(CLASS_PREFIX + safeEtiqueta);
}

    // Move para coluna correta
    const colunaDestino = document.querySelector(`.kanban-column[${DATA_ETIQUETA}="${novaEtiqueta}"]`);
    if (colunaDestino && card.parentElement !== colunaDestino) {
        colunaDestino.appendChild(card);

        // Efeito visual
        card.style.transition = 'transform 0.3s, background-color 0.5s';
        card.style.transform = 'scale(1.03)';
        card.style.backgroundColor = '#e6ffe6';
        setTimeout(() => {
            card.style.transform = '';
            card.style.backgroundColor = '';
        }, 1000);
    }
}

// Busca atualizações do servidor
async function buscarAtualizacoes() {
    try {
        const res = await fetch('buscar_etiquetas.php'); // Use apenas UM endpoint

        if (!res.ok) {
            throw new Error(`Erro HTTP: ${res.status}`);
        }

        const data = await res.json();

        if (!data || !Array.isArray(data.conversas)) {
            console.warn("Resposta inválida ou sem conversas:", data);
            return;
        }

        // Atualiza cada contato
        data.conversas.forEach(c => {
            const contato = c.contato;
            const novaEtiqueta = c.etiqueta;

            // Verifica se houve mudança
            if (etiquetasAtuais[contato] !== novaEtiqueta) {
                atualizarCard(contato, novaEtiqueta);
                etiquetasAtuais[contato] = novaEtiqueta;
            }
        });

    } catch (err) {
        console.error('Erro ao buscar/atualizar etiquetas:', err);
    }
}

// Primeira carga + cache inicial
buscarAtualizacoes();

// Atualiza a cada 5 segundos
setInterval(buscarAtualizacoes, 5000);
</script>-->






<script>
// Função principal de filtragem
function initFiltroKanban() {
    const inputFiltro = document.getElementById('filtroDescricao');

    if (!inputFiltro) {
        // Tenta novamente após 100ms se o elemento ainda não existir
        setTimeout(initFiltroKanban, 100);
        return;
    }

    function filtrarKanban() {
        const termo = inputFiltro.value.trim().toLowerCase();

        // Se estiver vazio, mostra todos
        if (termo === '') {
            document.querySelectorAll('.contact-item').forEach(card => {
                card.style.display = '';
            });
            return;
        }

        // Percorre cada coluna do Kanban
        document.querySelectorAll('.kanban-column').forEach(coluna => {
            coluna.querySelectorAll('.contact-item').forEach(card => {
    // Extrai textos dos campos relevantes
    const nomeElement = card.querySelector('.contact-name');
    const contato = card.getAttribute('data-contato')?.toLowerCase() || '';
    const mensagem = card.querySelector('.last-message')?.textContent.toLowerCase() || '';
    const origem = card.getAttribute('data-origem')?.toLowerCase() || '';
const destino = card.getAttribute('data-destino')?.toLowerCase() || '';
const transportadora = card.getAttribute('data-transportadora')?.toLowerCase() || '';

    const nome = nomeElement ? nomeElement.textContent.toLowerCase() : '';

    // Função auxiliar: verifica se ALGUMA palavra no campo começa com o termo
    function startsWithTerm(texto) {
        if (!texto) return false;
        return texto.split(' ').some(palavra => palavra.startsWith(termo));
    }

    // Verifica se o termo corresponde ao início de alguma palavra em QUALQUER campo
    const match = [
        nome,
        contato.replace(/^55/, ''), // Remove 55 para buscar só no número
        mensagem,
        origem,
        destino,
        transportadora
    ].some(startsWithTerm);

    card.style.display = match ? '' : 'none';
});

        });
    }

    // Debounce: evita execução excessiva durante digitação
    let timeoutBusca;
    inputFiltro.addEventListener('input', function () {
        clearTimeout(timeoutBusca);
        timeoutBusca = setTimeout(filtrarKanban, 300);
    });

    // Executa uma vez ao carregar (para aplicar filtro inicial)
    filtrarKanban();
}

// Inicializa quando o DOM estiver pronto (funciona mesmo em carregamento dinâmico)
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initFiltroKanban);
} else {
    initFiltroKanban();
}
</script>








<script>
document.addEventListener('DOMContentLoaded', function () {
  const dropdownBtn = document.querySelector('#dropdownConsultor');
  const cards = document.querySelectorAll('.contact-item:not(.carga-card)');

  // Delegação de eventos para os itens do dropdown
  document.addEventListener('click', function(e) {
    const item = e.target.closest('.filtro-consultor');
    if (!item) return;

    e.preventDefault();

    const whatsappFiltro = item.dataset.whatsapp?.trim(); // Ex: "554891522434"
    const nomeFiltro = item.dataset.nome?.trim() || '';

    console.log('Filtrando por:', { whatsappFiltro, nomeFiltro });

    // Atualiza texto do botão
    dropdownBtn.innerHTML = `
      <i class="fas fa-user"></i> ${nomeFiltro || 'Consultor'}
    `;

    // Aplica o filtro nos cards
    cards.forEach(card => {
      const cardMeuNumero = card.dataset.meunumero?.replace(/\D/g, '').trim(); // Limpa e pega número do consultor da conversa

      // Mostra todos se for "Todos os consultores"
      if (!whatsappFiltro) {
        card.style.display = '';
        return;
      }

      // Compara os números (formato 55...)
      if (cardMeuNumero === whatsappFiltro) {
        card.style.display = '';
      } else {
        card.style.display = 'none';
      }
    });

    // Fecha o dropdown manualmente
    const dropdownEl = dropdownBtn.closest('.dropdown');
    const bsDropdown = bootstrap.Dropdown.getInstance(dropdownEl);
    if (bsDropdown) {
      bsDropdown.hide();
    }
  });
});
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
  const modal = new bootstrap.Modal(document.getElementById('modalUsuario'));
  const form = document.getElementById('formUsuario');
  const salvarBtn = document.getElementById('salvarUsuario');
  const tituloModal = document.getElementById('modalUsuarioLabel');
  const erroModal = document.getElementById('erroModal');

  // Função para abrir modal em modo CADASTRO
  window.abrirModalCadastro = function() {
    tituloModal.textContent = 'Cadastrar Usuário';
    form.reset();
    document.getElementById('idusuario').value = '';
    erroModal.classList.add('d-none');
    modal.show();
  };

  // Função para abrir modal em modo EDIÇÃO
  window.abrirModalEdicao = function(id, usuario, funcao, status, whatsapp) {
    tituloModal.textContent = 'Editar Usuário';
    document.getElementById('idusuario').value = id;
    document.getElementById('usuario').value = usuario;
    document.getElementById('funcao').value = funcao;
    document.getElementById('status').value = status;
    document.getElementById('whatsapp').value = whatsapp || '';
    erroModal.classList.add('d-none');
    modal.show();
  };

  // Salvar usuário (AJAX ou POST — exemplo com POST simples)
  salvarBtn.addEventListener('click', function() {
    const formData = new FormData(form);
    const id = formData.get('idusuario');
    const url = id ? 'atualizar_usuario.php' : 'cadastrar_usuario.php';

    // Validação básica
    if (!formData.get('usuario') || !formData.get('funcao') || !formData.get('status')) {
      erroModal.classList.remove('d-none');
      return;
    }

    // Envia formulário
    fetch(url, {
      method: 'POST',
      body: formData
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        alert(data.message || 'Usuário salvo com sucesso!');
        modal.hide();
        location.reload(); // Atualiza a página para mostrar alterações
      } else {
        alert('Erro: ' + (data.error || 'Não foi possível salvar.'));
      }
    })
    .catch(err => {
      alert('Erro de conexão. Tente novamente.');
      console.error(err);
    });
  });
});
</script>
<script>
// Função para carregar usuários no modal
function carregarUsuarios() {
    const tbody = document.getElementById('lista-usuarios-corpo');
    tbody.innerHTML = '<tr><td colspan="5" class="text-center">Carregando...</td></tr>';

    fetch('buscar_usuarios.php')
        .then(response => {
            if (!response.ok) throw new Error('Erro na rede');
            return response.json();
        })
        .then(usuarios => {
            tbody.innerHTML = '';
            if (usuarios.length === 0) {
                tbody.innerHTML = '<tr><td colspan="5" class="text-center text-muted">Nenhum usuário encontrado.</td></tr>';
                return;
            }

            usuarios.forEach(user => {
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td>${user.usuario}</td>
                    <td>${user.funcao}</td>
                    <td><span class="badge bg-${user.status === 'Ativo' ? 'success' : 'secondary'}">${user.status}</span></td>
                    <td>${user.whatsapp || '-'}</td>
                    <td>
                        <button class="btn btn-sm btn-outline-primary"
                                onclick="abrirModalEdicao(${user.idusuario}, '${addslashes(user.usuario)}', '${user.funcao}', '${user.status}', '${user.whatsapp || ''}')">
                            <i class="fas fa-edit"></i> Editar
                        </button>
                    </td>
                `;
                tbody.appendChild(tr);
            });
        })
        .catch(err => {
            console.error('Erro ao carregar usuários:', err);
            tbody.innerHTML = '<tr><td colspan="5" class="text-center text-danger">Falha ao carregar dados.</td></tr>';
        });
}

// Abre o modal e carrega os usuários
document.getElementById('modalListaUsuarios')?.addEventListener('shown.bs.modal', function () {
    carregarUsuarios();
});
</script>

<script>
document.getElementById('form-add-etiqueta').addEventListener('submit', function(e) {
    e.preventDefault();

    const nome = document.getElementById('nome-etiqueta').value;

    fetch('inserir_etiqueta.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'nome=' + encodeURIComponent(nome)
    })
    .then(res => res.json())
    .then(data => {
        if (data.status === 'success') {
            // Atualiza lista no offcanvas
            const lista = document.getElementById('lista-etiquetas');
            const item = document.createElement('li');
            item.className = `list-group-item ${data.cor}`;
            item.textContent = data.nome;
            lista.appendChild(item);

            document.getElementById('nome-etiqueta').value = '';
        } else {
            alert('Erro: ' + data.msg);
        }
    });
});
</script>


<script>
// =====================
// ETIQUETAS CRUD
// =====================

// Carregar lista de etiquetas
function carregarEtiquetas() {
  const lista = document.getElementById('lista-etiquetas');
  lista.innerHTML = '<li class="list-group-item text-center text-muted">Carregando...</li>';

  fetch('buscar_etiquetas_cadastradas.php')
    .then(res => res.json())
    .then(dados => {
      lista.innerHTML = '';
      if (!dados.length) {
        lista.innerHTML = '<li class="list-group-item text-center text-muted">Nenhuma etiqueta encontrada.</li>';
        return;
      }

      dados.forEach(etq => {
        const li = document.createElement('li');
        li.className = 'list-group-item d-flex justify-content-between align-items-center';
        li.innerHTML = `
          <div class="d-flex align-items-center gap-2">
            <div class="color-circle-mini" style="background-color: ${etq.cor || '#6c757d'}"></div>
            <input type="text" class="form-control form-control-sm border-0 bg-light"
                   value="${etq.nome}" data-id="${etq.id}">
          </div>
          <div class="btn-group">
            <button class="btn btn-sm btn-outline-success btn-editar" data-id="${etq.id}">
              <i class="fas fa-save"></i>
            </button>
            <button class="btn btn-sm btn-outline-danger btn-excluir" data-id="${etq.id}">
              <i class="fas fa-trash"></i>
            </button>
          </div>
        `;
        lista.appendChild(li);
      });
    });
}

// Adicionar nova etiqueta
document.getElementById('form-add-etiqueta').addEventListener('submit', e => {
  e.preventDefault();
  const nome = document.getElementById('nome-etiqueta').value.trim();
  const cor = document.getElementById('cor-etiqueta').value; // capturar cor da paleta

  if (!nome) return alert('Digite o nome da etiqueta.');
  if (!cor) return alert('Escolha uma cor para a etiqueta.');

  const formData = new FormData();
  formData.append('nome', nome);
  formData.append('cor', cor);

  fetch('inserir_etiqueta.php', { method: 'POST', body: formData })
    .then(res => res.json())
    .then(resp => {
      if (resp.status === 'success') {
        document.getElementById('nome-etiqueta').value = '';
        document.getElementById('cor-etiqueta').value = '';
        document.querySelectorAll('.color-circle').forEach(c => c.classList.remove('selected'));
        carregarEtiquetas();
      } else {
        alert('Erro ao adicionar etiqueta: ' + (resp.msg || ''));
      }
    });
});

// Delegação: Editar ou excluir
document.getElementById('lista-etiquetas').addEventListener('click', e => {
  const btnEditar = e.target.closest('.btn-editar');
  const btnExcluir = e.target.closest('.btn-excluir');

  // Editar nome
  if (btnEditar) {
    const id = btnEditar.dataset.id;
    const input = document.querySelector(`input[data-id="${id}"]`);
    const novoNome = input.value.trim();
    if (!novoNome) return alert('Informe um nome válido.');

    fetch('editar_etiqueta.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: `id=${id}&nome=${encodeURIComponent(novoNome)}`
    })
    .then(res => res.json())
    .then(resp => {
      if (resp.status === 'success') {
        input.classList.add('border-success');
        setTimeout(() => input.classList.remove('border-success'), 800);
      } else {
        alert('Erro ao atualizar etiqueta.');
      }
    });
  }

  // Excluir
  if (btnExcluir) {
    const id = btnExcluir.dataset.id;
    if (!confirm('Deseja excluir esta etiqueta?')) return;

    fetch('excluir_etiqueta.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: `id=${id}`
    })
    .then(res => res.json())
    .then(resp => {
      if (resp.status === 'success') carregarEtiquetas();
      else alert('Erro ao excluir etiqueta.');
    });
  }
});

// Recarrega etiquetas quando o offcanvas é aberto
document.getElementById('offcanvasEtiquetas').addEventListener('shown.bs.offcanvas', carregarEtiquetas);

// Mini círculo visual na lista
const style = document.createElement('style');
style.textContent = `
  .color-circle-mini {
    width: 16px;
    height: 16px;
    border-radius: 50%;
    border: 1px solid #ccc;
  }
`;
document.head.appendChild(style);
</script>



</body>
</html>