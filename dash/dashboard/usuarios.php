<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuarios</title>
    <link rel="stylesheet" href="dash.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<div class="dashboard-container">
    <nav>
        <ul>
            <li><a href="dashboard.php">Início</a></li>
            <li><a href="usuarios.php">Usuários</a></li>
            <li><a href="#">Categorias</a></li>
            <li><a href="#">Postagens</a></li>
        </ul>
        <div class="perfil-usuario">
            <img src="https://ui-avatars.com/api/?name=Luan+Stipp&background=008080&color=fff" alt="Avatar">
            <span>Luan Stipp</span>
        </div>
    </nav>
<main>
    <div class="header-content">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <div>
                <h2>Gestão de Usuários</h2>
                <p>Visualize e gerencie as permissões dos usuarios do sistema</p>
            </div>
            <a href="cad-usuarios.php" class="btn-add"><i class="fa-solid fa-plus"></i> Adicionar Usuário</a>
        </div>
    </div>
    
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>E-mail</th>
                    <th>Acesso</th>
                    <th>Satus</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>01</td>
                    <td>Luan Stipp</td>
                    <td>luan@unifev.edu.br</td>
                    <td>Administrador</td>
                    <td><span class="badge ativo">Ativo</span></td>
                    <td>
                        <button class="btn-icon"><i class="fa-solid fa-pen-to-square"></i></button>
                        <button class="btn-icon btn-delete"><i class="fa-solid fa-trash"></i></button>
                    </td>
                </tr>
                <tr>
                    <td>02</td>
                    <td>Ana SOuza</td>
                    <td>ana.souza@unifev.edu.br</td>
                    <td>Editor</td>
                    <td><span class="badge ativo">Ativo</span></td>
                    <td>
                        <button class="btn-icon"><i class="fa-solid fa-pen-to-square"></i></button>
                        <button class="btn-icon btn-delete"><i class="fa-solid fa-trash"></i></button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</main>
</div>
<footer>
    <p>&copy; <?php echo date('Y'); ?> - Desenvolvido na aula de Web I</p>
</footer>