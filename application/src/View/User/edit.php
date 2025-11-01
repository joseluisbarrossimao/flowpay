<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FlowPay - Editar Usuário</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="/css/users.css">
</head>

<body>
    <div class="sidebar">
        <a href="/" class="sidebar-link">
            <span class="sidebar-icon">🏠</span>
            <span class="sidebar-text">Dashboard</span>
        </a>
        <a href="/users/listing" class="sidebar-link">
            <span class="sidebar-icon">👥</span>
            <span class="sidebar-text">Usuários</span>
        </a>
        <a href="/main/logout" class="sidebar-link logout-link">
            <span class="sidebar-icon">🚪</span>
            <span class="sidebar-text">Logout</span>
        </a>
    </div>

    <div class="container">
        <div class="header-actions">
            <h1>✏️ Editar Usuário</h1>
            <div>
                <a href="/users/visualize/<?= $user->id ?? '' ?>" class="btn btn-info">👁️</a>
                <a href="/users/listing" class="btn btn-secondary">⬅️</a>
            </div>
        </div>

        <form method="POST" action="/users/update/<?= $user->id ?? '' ?>" class="user-form user-form-edit">
            <input type="hidden" name="_method" value="PUT">

            <div class="form-row">
                <div class="inputs">
                    <label for="dadopessoal" class="label-name<?= $user->dadopessoal!=='' ? ' min-label' : '' ?>">Nome
                        Completo *</label>
                    <input type="text" id="dadopessoal" name="dadopessoal" class="form-control"
                        value="<?= htmlspecialchars($user->dadopessoal ?? '') ?>" required maxlength="255"
                        placeholder=" ">
                </div>

                <div class="inputs">
                    <label for="document" class="label-name<?= $user->document!=='' ? ' min-label' : '' ?>">Documento
                        (CPF/CNPJ) *</label>
                    <input type="text" id="document" name="document" class="form-control"
                        value="<?= htmlspecialchars($user->document ?? '') ?>" required maxlength="20" placeholder=" ">
                </div>
            </div>

            <div class="form-row">
                <div class="inputs">
                    <label for="username" class="label-name<?= $user->username!=='' ? ' min-label' : '' ?>">Username
                        *</label>
                    <input type="text" id="username" name="username" class="form-control"
                        value="<?= htmlspecialchars($user->username ?? '') ?>" required maxlength="100" placeholder=" ">
                </div>

                <div class="inputs">
                    <label for="email" class="label-name<?= $user->email!=='' ? ' min-label' : '' ?>">E-mail *</label>
                    <input type="email" id="email" name="email" class="form-control"
                        value="<?= htmlspecialchars($user->email ?? '') ?>" required maxlength="255" placeholder=" ">
                </div>
            </div>

            <div class="form-row">
                <div class="inputs">
                    <label for="user_type" class="label-name min-label">Tipo de Usuário *</label>
                    <select id="user_type" name="user_type" class="form-select" required>
                        <option value="">Selecione o tipo</option>
                        <option value="admin" <?= ($user->user_type ?? '') === 'admin' ? 'selected' : '' ?>>👑
                            Administrador</option>
                        <option value="merchant" <?= ($user->user_type ?? '') === 'merchant' ? 'selected' : '' ?>>🏪
                            Comerciante</option>
                        <option value="common" <?= ($user->user_type ?? '') === 'common' ? 'selected' : '' ?>>👤 Usuário
                            Comum</option>
                    </select>
                </div>
            </div>

            <div class="password-section">
                <h3>🔒 Alterar Senha (opcional)</h3>
                <p class="form-help">Deixe em branco para manter a senha atual</p>

                <div class="form-row">
                    <div class="inputs">
                        <label for="password" class="label-name">Nova Senha</label>
                        <input type="password" id="password" name="password" class="form-control" minlength="6"
                            placeholder=" ">
                    </div>

                    <div class="inputs">
                        <label for="password_confirm" class="label-name">Confirmar Nova Senha</label>
                        <input type="password" id="password_confirm" name="password_confirm" class="form-control"
                            minlength="6" placeholder=" ">
                    </div>
                </div>
            </div>

            <div class="user-info">
                <div class="info-row">
                    <strong>ID:</strong> <?= htmlspecialchars($user->id ?? 'N/A') ?>
                </div>
                <div class="info-row">
                    <strong>Criado em:</strong>
                    <?= isset($user->created_at) ? date("d/m/Y H:i:s", strtotime($user->created_at)) : 'N/A' ?>
                </div>
                <?php if (isset($user->updated_at) && $user->updated_at): ?>
                <div class="info-row">
                    <strong>Última atualização:</strong>
                    <?= date("d/m/Y H:i:s", strtotime($user->updated_at)) ?>
                </div>
                <?php endif; ?>
            </div>

            <?php if (isset($errors) && !empty($errors)): ?>
            <div class="alert alert-danger">
                <h4>❌ Erros encontrados:</h4>
                <ul>
                    <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>

            <?php if (isset($success) && $success): ?>
            <div class="alert alert-success">
                <h4>✅ Sucesso!</h4>
                <p>Usuário atualizado com sucesso.</p>
            </div>
            <?php endif; ?>

            <div class="form-actions">
                <button type="submit" class="btn btn-success">💾</button>
                <a href="/users/listing" class="btn btn-secondary">❌</a>
            </div>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>
    <script src="/js/users.js"></script>
    <script>
    // Inicializar formulário quando a página carregar
    document.addEventListener('DOMContentLoaded', function() {
        initEditUserForms();
    });
    </script>
</body>

</html>