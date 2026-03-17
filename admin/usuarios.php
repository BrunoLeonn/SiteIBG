<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Usuários</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row">
            <div class="col-12">
                <h3 class="text-center">Lista de Usuários</h3>
                <div class="mb-3">
                    <label for="search" class="form-label">Filtrar por Nome</label>
                    <input type="text" id="search" class="form-control" placeholder="Digite o nome do usuário">
                </div>
                <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addUserModal">Novo Usuário</button>
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nome</th>
                            <th>Email</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody id="userTable">
                        <!-- Os usuários serão inseridos aqui dinamicamente -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal para Cadastro/Edição de Usuário -->
    <div class="modal fade" id="addUserModal" tabindex="-1" aria-labelledby="addUserModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addUserModalLabel">Cadastrar Usuário</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="userForm">
                        <input type="hidden" id="userId" name="id">
                        <div class="mb-3">
                            <label for="userName" class="form-label">Nome</label>
                            <input type="text" class="form-control" id="userName" name="nome" placeholder="Digite o nome" required>
                        </div>
                        <div class="mb-3">
                            <label for="userEmail" class="form-label">Email</label>
                            <input type="email" class="form-control" id="userEmail" name="email" placeholder="Digite o email" required>
                        </div>
                        <div class="mb-3">
                            <label for="userPassword" class="form-label">Senha</label>
                            <input type="password" class="form-control" id="userPassword" name="senha" placeholder="Digite a senha" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Salvar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const userTable = document.getElementById('userTable');
            const searchInput = document.getElementById('search');

            // Função para buscar usuários
            const fetchUsers = (filter = '') => {
                fetch(`/fetch_users.php?filter=${filter}`)
                    .then(response => response.json())
                    .then(data => {
                        userTable.innerHTML = '';
                        data.forEach(user => {
                            const row = document.createElement('tr');
                            row.innerHTML = `
                                <td>${user.id}</td>
                                <td>${user.nome}</td>
                                <td>${user.email}</td>
                                <td>
                                    <button class="btn btn-warning btn-sm" onclick="editUser(${user.id}, '${user.nome}', '${user.email}')">Editar</button>
                                    <button class="btn btn-danger btn-sm" onclick="deleteUser(${user.id})">Excluir</button>
                                </td>
                            `;
                            userTable.appendChild(row);
                        });
                    });
            };

            // Filtrar usuários
            searchInput.addEventListener('input', (e) => {
                fetchUsers(e.target.value);
            });

            // Inicializar busca
            fetchUsers();

            // Submeter formulário
            const userForm = document.getElementById('userForm');
            userForm.addEventListener('submit', (e) => {
                e.preventDefault();
                const formData = new FormData(userForm);

                fetch('/save_user.php', {
                    method: 'POST',
                    body: formData
                }).then(response => response.json())
                  .then(data => {
                      if (data.success) {
                          alert('Usuário salvo com sucesso!');
                          fetchUsers();
                          userForm.reset();
                          const modal = bootstrap.Modal.getInstance(document.getElementById('addUserModal'));
                          modal.hide();
                      } else {
                          alert('Erro ao salvar usuário.');
                      }
                  });
            });

            // Editar usuário
            window.editUser = (id, nome, email) => {
                document.getElementById('userId').value = id;
                document.getElementById('userName').value = nome;
                document.getElementById('userEmail').value = email;
                document.getElementById('userPassword').required = false; // Senha opcional na edição

                const modal = new bootstrap.Modal(document.getElementById('addUserModal'));
                modal.show();
            };

            // Excluir usuário
            window.deleteUser = (id) => {
                if (confirm('Deseja realmente excluir este usuário?')) {
                    fetch(`/delete_user.php?id=${id}`, { method: 'DELETE' })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                alert('Usuário excluído com sucesso!');
                                fetchUsers();
                            } else {
                                alert('Erro ao excluir usuário.');
                            }
                        });
                }
            };
        });
    </script>
</body>
</html>
