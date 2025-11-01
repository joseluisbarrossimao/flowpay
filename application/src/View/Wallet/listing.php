<?php
// Função para formatar valor monetário
function formatCurrency($value) {
    return 'R$ ' . number_format($value, 2, ',', '.');
}
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FlowPay - Lista de Carteiras</title>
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
        <a href="/wallets/listing" class="sidebar-link active">
            <span class="sidebar-icon">💰</span>
            <span class="sidebar-text">Carteiras</span>
        </a>
        <a href="/transactions/listing" class="sidebar-link">
            <span class="sidebar-icon">💸</span>
            <span class="sidebar-text">Transações</span>
        </a>
        <a href="/notifications/listing" class="sidebar-link">
            <span class="sidebar-icon">🔔</span>
            <span class="sidebar-text">Notificações</span>
        </a>
        <a href="/recovery/listing" class="sidebar-link">
            <span class="sidebar-icon">🔑</span>
            <span class="sidebar-text">Recovery</span>
        </a>
        <a href="/main/logout" class="sidebar-link logout-link">
            <span class="sidebar-icon">🚪</span>
            <span class="sidebar-text">Logout</span>
        </a>
    </div>
    <div class="container">
        <div class="header-actions">
            <h1>💰 Gerenciar Carteiras</h1>
            <a href="/wallets/new" class="btn-new">
                ➕ Nova Carteira
            </a>
        </div>
        
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Usuário ID</th>
                        <th>Saldo</th>
                        <th>Criado em</th>
                        <th>Atualizado em</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (isset($wallets) && !empty((array)$wallets)): ?>
                        <?php foreach ($wallets as $wallet): ?>
                            <tr>
                                <td><?= htmlspecialchars($wallet->id) ?></td>
                                <td><?= htmlspecialchars($wallet->user_id) ?></td>
                                <td class="<?= $wallet->balance >= 0 ? 'text-success' : 'text-danger' ?>">
                                    <?= formatCurrency($wallet->balance) ?>
                                </td>
                                <td><?= htmlspecialchars($wallet->created_at) ?></td>
                                <td><?= htmlspecialchars($wallet->updated_at) ?></td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="/wallets/visualize/<?= $wallet->id ?>" class="btn btn-info btn-sm" title="Visualizar">
                                            👁️
                                        </a>
                                        <a href="/wallets/edit/<?= $wallet->id ?>" class="btn btn-warning btn-sm" title="Editar">
                                            ✏️
                                        </a>
                                        <button class="btn btn-danger btn-sm" 
                                                onclick="deleteWallet(<?= $wallet->id ?>)" 
                                                title="Excluir">
                                            🗑️
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted">
                                Nenhuma carteira encontrada
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>
    <script>
        function deleteWallet(id) {
            if (confirm('Tem certeza que deseja excluir esta carteira?')) {
                fetch(`/wallets/remove/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json',
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert('Erro ao excluir carteira: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Erro ao excluir carteira');
                });
            }
        }
    </script>
</body>

</html>