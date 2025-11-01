<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Recuperação de Senha</title>
    <style>
    body {
        font-family: Arial, sans-serif;
        background: #f5f5f5;
    }

    .recovery-container {
        max-width: 400px;
        margin: 60px auto;
        background: #fff;
        padding: 32px;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    h2 {
        text-align: center;
        margin-bottom: 16px;
        color: #333;
    }

    .description {
        text-align: center;
        margin-bottom: 24px;
        color: #666;
        font-size: 14px;
        line-height: 1.4;
    }

    input[type="email"] {
        width: 100%;
        padding: 12px;
        margin-bottom: 16px;
        border: 1px solid #ddd;
        border-radius: 4px;
        font-size: 16px;
        box-sizing: border-box;
    }

    button {
        width: 100%;
        padding: 12px;
        background: #007bff;
        color: #fff;
        border: none;
        border-radius: 4px;
        font-size: 16px;
        cursor: pointer;
    }

    button:hover {
        background: #0056b3;
    }

    .back-link {
        text-align: center;
        margin-top: 16px;
    }

    .back-link a {
        color: #007bff;
        text-decoration: none;
        font-size: 14px;
    }

    .back-link a:hover {
        text-decoration: underline;
    }

    .alert {
        padding: 12px;
        margin-bottom: 16px;
        border-radius: 4px;
        font-size: 14px;
    }

    .alert-success {
        background: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }

    .alert-error {
        background: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }
    </style>
</head>

<body>
    <div class="recovery-container">
        <h2>🔐 Recuperação de Senha</h2>
        <div class="description">
            Digite seu e-mail para receber instruções de recuperação de senha e usuário.
        </div>

        <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">
            ✅ E-mail de recuperação enviado com sucesso! Verifique sua caixa de entrada.
        </div>
        <?php endif; ?>

        <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-error">
            ❌ <?= htmlspecialchars($_GET['error']) ?>
        </div>
        <?php endif; ?>

        <form method="post" action="/main/recoverymail">
            <input type="email" name="email" placeholder="Digite seu e-mail" required
                value="<?= htmlspecialchars($_GET['email'] ?? '') ?>">
            <button type="submit">🚀 Enviar Link de Recuperação</button>
        </form>

        <div class="back-link">
            <a href="/main/login">⬅️ Voltar ao Login</a>
        </div>
    </div>
</body>

</html>