<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FlowPay - Lista de Usuários</title>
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
            <h1>📋 Gerenciar Usuários</h1>
            <a href="/users/new" class="btn btn-success">➕</a>
        </div>
        <?php if (isset($users) && !empty($users)): ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome Completo</th>
                    <th>Documento</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Tipo</th>
                    <th>Criado em</th>
                    <?php if (isset($userType) && $userType === 'admin'): ?>
                    <th>Status</th>
                    <th>Deletado em</th>
                    <?php endif; ?>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user):
                    switch ($user->user_type) {
                        case 'admin':
                            $user_type = 'administrador';
                            break;
                        case 'common':
                            $user_type = 'cliente';
                            break;
                        case 'merchant':
                            $user_type = 'comerciante';
                            break;
                    }
                    ?>
                <tr>
                    <td><?= htmlspecialchars($user->id) ?></td>
                    <td><?= htmlspecialchars($user->dadopessoal) ?></td>
                    <td><?= htmlspecialchars($user->document) ?></td>
                    <td><?= htmlspecialchars($user->username) ?></td>
                    <td><?= htmlspecialchars($user->email) ?></td>
                    <td><span
                            class="user-type type-<?= htmlspecialchars($user->user_type) ?>"><?= strtoupper($user_type) ?></span>
                    </td>
                    <td><?= date("d/m/Y H:i", strtotime($user->created_at)) ?></td>
                    <?php if (isset($userType) && $userType === 'admin'): ?>
                    <td>
                        <?php if ($user->deleted_at): ?>
                        <span class="badge bg-danger">DELETADO</span>
                        <?php else: ?>
                        <span class="badge bg-success">ATIVO</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($user->deleted_at): ?>
                        <?= date("d/m/Y H:i", strtotime($user->deleted_at)) ?>
                        <?php else: ?>
                        -
                        <?php endif; ?>
                    </td>
                    <?php endif; ?>
                    <td class="actions">
                        <?php if (!$user->deleted_at): ?>
                        <a href="/users/visualize/<?= $user->id ?>" class="btn btn-info">👁️</a>
                        <a href="/users/edit/<?= $user->id ?>" class="btn btn-warning">✏️</a>
                        <?php endif; ?>

                        <?php if (isset($userType) && $userType === 'admin'): ?>
                        <?php if ($user->deleted_at): ?>
                        <button type="button" class="btn btn-danger" data-user-id="<?= $user->id ?>"
                            onclick="openDeleteModal(this)" title="Deletar permanentemente">💀</button>
                        <?php else: ?>
                        <button type="button" class="btn btn-warning" data-user-id="<?= $user->id ?>"
                            onclick="openDeleteModal(this)" title="Soft delete">🗑️</button>
                        <?php endif; ?>
                        <?php else: ?>
                        <?php if (!$user->deleted_at): ?>
                        <button type="button" class="btn btn-warning" data-user-id="<?= $user->id ?>"
                            onclick="openDeleteModal(this)">🗑️</button>
                        <?php endif; ?>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php else: ?>
        <div style="text-align: center; padding: 40px; color: #7f8c8d;">
            <h3>📄 Nenhum usuário encontrado</h3>
            <p>Clique no botão "Novo Usuário" para criar o primeiro usuário do sistema.</p>
        </div>
        <?php endif; ?>
        <div id="deleteModal"
            style="display:none; position:fixed; top:0; left:0; width:100vw; height:100vh; background:rgba(0,0,0,0.5); z-index:9999; align-items:center; justify-content:center;">
            <div
                style="background:white; padding:30px; border-radius:8px; max-width:400px; margin:auto; text-align:center; box-shadow:0 2px 10px rgba(0,0,0,0.2);">
                <h2>Confirmar exclusão</h2>
                <p>Tem certeza que deseja excluir este usuário?</p>
                <input type="hidden" id="deleteUserId">
                <button type="button" onclick="closeDeleteModal()" class="btn btn-secondary"
                    style="margin-right:10px;">Cancelar</button>
                <button type="button" onclick="submitDelete()" class="btn btn-danger">Excluir</button>
            </div>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>
    <script src="/js/users.js"></script>
</body>

</html>