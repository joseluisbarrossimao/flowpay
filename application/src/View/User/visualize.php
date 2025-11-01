<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FlowPay - Visualizar Usuário</title>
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
            <h1>👁️ Visualizar Usuário</h1>
            <div>
                <a href="/users/edit/<?= $user->id ?? '' ?>" class="btn btn-warning">✏️</a>
                <a href="/users/listing" class="btn btn-secondary">⬅️</a>
            </div>
        </div>

        <form class="user-form user-form-view">
            <div class="form-row">
                <div class="inputs">
                    <label for="dadopessoal" class="label-name<?= $user->dadopessoal!=='' ? ' min-label' : '' ?>">Nome
                        Completo</label>
                    <input type="text" id="dadopessoal" name="dadopessoal" class="form-control"
                        value="<?= htmlspecialchars($user->dadopessoal ?? '') ?>" disabled placeholder=" ">
                </div>

                <div class="inputs">
                    <label for="document" class="label-name<?= $user->document!=='' ? ' min-label' : '' ?>">Documento
                        (CPF/CNPJ)</label>
                    <input type="text" id="document" name="document" class="form-control"
                        value="<?= htmlspecialchars($user->document ?? '') ?>" disabled placeholder=" ">
                </div>
            </div>

            <div class="form-row">
                <div class="inputs">
                    <label for="username"
                        class="label-name<?= $user->username!=='' ? ' min-label' : '' ?>">Username</label>
                    <input type="text" id="username" name="username" class="form-control"
                        value="<?= htmlspecialchars($user->username ?? '') ?>" disabled placeholder=" ">
                </div>

                <div class="inputs">
                    <label for="email" class="label-name<?= $user->email!=='' ? ' min-label' : '' ?>">E-mail</label>
                    <input type="email" id="email" name="email" class="form-control"
                        value="<?= htmlspecialchars($user->email ?? '') ?>" disabled placeholder=" ">
                </div>
            </div>

            <div class="form-row">
                <div class="inputs">
                    <label for="user_type" class="label-name min-label">Tipo de Usuário</label>
                    <select id="user_type" name="user_type" class="form-select" disabled>
                        <option value="admin" <?= ($user->user_type ?? '') === 'admin' ? 'selected' : '' ?>>👑
                            Administrador</option>
                        <option value="merchant" <?= ($user->user_type ?? '') === 'merchant' ? 'selected' : '' ?>>🏪
                            Comerciante</option>
                        <option value="common" <?= ($user->user_type ?? '') === 'common' ? 'selected' : '' ?>>👤 Usuário
                            Comum</option>
                    </select>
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

                <?php if (isset($user->created_by) && $user->created_by): ?>
                <div class="info-row">
                    <strong>Criado por:</strong> ID <?= htmlspecialchars($user->created_by) ?>
                </div>
                <?php endif; ?>

                <?php if (isset($user->updated_by) && $user->updated_by): ?>
                <div class="info-row">
                    <strong>Atualizado por:</strong> ID <?= htmlspecialchars($user->updated_by) ?>
                </div>
                <?php endif; ?>

                <?php if (isset($user->deleted_at) && $user->deleted_at): ?>
                <div class="info-row alert-warning">
                    <strong>⚠️ Usuário Inativado:</strong>
                    <?= date("d/m/Y H:i:s", strtotime($user->deleted_at)) ?>
                    <?= isset($user->deleted_by) ? " por ID " . htmlspecialchars($user->deleted_by) : '' ?>
                </div>
                <?php endif; ?>
            </div>

        </form>

        <div class="action-buttons">
            <a href="/users/edit/<?= $user->id ?? '' ?>" class="btn btn-warning">✏️</a>
            <a href="/users/listing" class="btn btn-secondary">📋</a>
        </div>
    </div>
    </div>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"
        integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-HwwvtgBNo3bZJJLYd8oVXjrBZt8cqVSpeBNS5n7C8IVInixGAoxmnlMuBnhbgrkm" crossorigin="anonymous">
    </script>

    <!-- Users JS -->
    <script src="/js/users.js"></script>

    <script>
    // Inicializar todas as funcionalidades quando a página carregar
    document.addEventListener('DOMContentLoaded', function() {
        initViewUserForms();
    });
    </script>
</body>

</html>