<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <style>
    body {
        font-family: Arial, sans-serif;
        background: #f5f5f5;
    }

    .login-container {
        max-width: 400px;
        margin: 60px auto;
        background: #fff;
        padding: 32px;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    h2 {
        text-align: center;
        margin-bottom: 24px;
    }

    input[type="text"],
    input[type="password"] {
        width: 100%;
        padding: 10px;
        margin-bottom: 16px;
        border: 1px solid #ccc;
        border-radius: 4px;
    }

    button {
        width: 100%;
        padding: 10px;
        background: #007bff;
        color: #fff;
        border: none;
        border-radius: 4px;
        font-size: 16px;
    }

    button:hover {
        background: #0056b3;
    }

    .login-container input,
    .login-container button {
        box-sizing: border-box;
    }

    .recovery-link {
        text-align: center;
        margin-top: 16px;
    }

    .recovery-link a {
        color: #007bff;
        text-decoration: none;
        font-size: 14px;
    }

    .recovery-link a:hover {
        text-decoration: underline;
    }
    </style>
</head>

<body>
    <div class="login-container">
        <h2>Login</h2>
        <form method="post" action="/main/logging">
            <input type="text" name="username" placeholder="Usuário" required>
            <input type="password" name="password" placeholder="Senha" required>
            <button type="submit">Entrar</button>
        </form>
        <div class="recovery-link">
            <a href="/main/recovery">Esqueceu sua senha ou usuário?</a>
        </div>
    </div>
</body>

</html>