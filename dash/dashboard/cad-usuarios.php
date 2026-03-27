<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Usuário</title>
    <link rel="stylesheet" href="dash.css">
</head>
<body>
    <main>
        <section class="card-form">
            <div class="form-header">
                <h2>Cadastro de usuário</h2>
                <p>Preencha os campos abaixo para criar um novo usuário no sistema.</p>
            </div>
            
            <form action="insere-usuario.php" method="POST">
                <div class="form-group">
                    <label for="nome">Nome Completo</label>
                    <input type="text" id="nome" name="name" placeholder="Nome Completo" required>
                </div>
                
                <div class="form-group">
                    <label for="email">E-mail</label>
                    <input type="email" id="email" name="email" placeholder="nome@empresa.com" required>
                </div>

                <div class="form-row">
                    <div class="form-group flex-1">
                        <label for="senha">Senha</label>
                        <input type="password" id="senha" name="senha" required>
                    </div>
                    <div class="form-group flex-1">
                        <label for="nivel">Nível</label>
                        <select id="nivel" name="nivel">
                            <option value="">Usuário</option>
                            <option value="">Administrador</option>
                        </select>
                    </div>
                </div> 
                
                <div class="form-actions">
                    <button type="submit" class="btn-save">Realizar Cadastro</button>
                    <a href="dashboard.php" class="btn-cancel">Cancelar</a>
                </div>
            </form>

        </section>
    </main>
    
</body>
</html>
