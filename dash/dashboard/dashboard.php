<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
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
                <h2>Painel de Controle</h2>
                <p>Gerenciar areas do sistema</p>
            </div>
            <section class="container-cards">
                <article>
                    <h2>Painel de Usuários</h2>
                    <p>Gerencie os acessos e permissões do sistema nessa área.</p>
                    <a href="usuarios.php" class="btn">Acessar</a>
                </article>
                <article>
                    <h2>Gerenciar senha de Usuarios</h2>
                    <p>Gerencie e troque a senha do usuário</p>
                    <a href="#" class="btn">Acessar</a>
                </article>
                <article>
                    <h2>Fazer backup do sistema</h2>
                    <p>Gerenciar backup do sistema</p>
                    <a href="#" class="btn">Acessar</a>
                </article>
            </section>
        </main>
    </div>
    <footer>
        <p>&copy; <?php echo date('Y'); ?> - Desenvolvido na aula de Web I</p>
    </footer>
</body>
</html>