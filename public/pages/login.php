<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/style-unico.css">
    <title>Login - Sistema de Controle de Estoque</title>
</head>
<body>

    <section>

        <div>
            <h1> Controle de Estoque </h1>
        </div>

        <div>

            <form id="formCadastro" action="../action/login.php" method="POST">
                <div>
                    <label for="emailcpf">E-mail/CPF</label>
                    <input type="text" id="emailcpf" name="emailcpf" placeholder="Digite seu Email ou CPF" autocomplete="username" maxlength="100" required>
                </div>
                <div>
                    <label for="senha">Senha</label>
                    <input type="password" id="senha" name="senha" placeholder="Digite sua Senha" autocomplete="current-password" required>
                </div>

                <div>
                    <a href="recuperacao-senha.php">Esqueceu sua Senha?</a>
                </div>

                <div>
                    <button name="REQUEST_METHOD" type="submit">Entrar</button>
                </div>

            </form>

        </div>

    </section>
    
    <script defer src="../js/login.js"></script>
</body>
</html>