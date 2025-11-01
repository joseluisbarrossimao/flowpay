<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Nova Senha</title>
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

    .user-info {
        background: #e7f3ff;
        padding: 12px;
        border-radius: 4px;
        margin-bottom: 20px;
        border-left: 4px solid #007bff;
    }

    .user-info strong {
        color: #333;
    }

    input[type="password"] {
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
        background: #28a745;
        color: #fff;
        border: none;
        border-radius: 4px;
        font-size: 16px;
        cursor: pointer;
    }

    button:hover {
        background: #218838;
    }

    .alert {
        padding: 12px;
        margin-bottom: 16px;
        border-radius: 4px;
        font-size: 14px;
    }

    .alert-error {
        background: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }

    .password-requirements {
        font-size: 12px;
        color: #666;
        margin-bottom: 16px;
        line-height: 1.3;
    }
    </style>
</head>

<body>
    <div class="recovery-container">
        <h2>🔒 Definir Nova Senha</h2>
        <div class="description">
            Digite sua nova senha para completar a recuperação.
        </div>

        <?php if (isset($user)): ?>
        <div class="user-info">
            <strong>👤 Usuário:</strong> <?= htmlspecialchars($user->username) ?><br>
            <strong>📧 E-mail:</strong> <?= htmlspecialchars($user->email) ?>
        </div>
        <?php endif; ?>

        <?php if (isset($error)): ?>
        <div class="alert alert-error">
            ❌ <?= htmlspecialchars($error) ?>
        </div>
        <?php endif; ?>

        <form method="post" action="/main/recovered">
            <input type="hidden" name="token" value="<?= htmlspecialchars($token ?? '') ?>">

            <input type="password" name="password" placeholder="Nova senha" required minlength="6">
            <input type="password" name="confirm_password" placeholder="Confirmar nova senha" required minlength="6">

            <div class="password-requirements">
                ℹ️ A senha deve ter pelo menos 6 caracteres
            </div>

            <button type="submit">🔐 Alterar Senha</button>
        </form>
    </div>
</body>

</html>