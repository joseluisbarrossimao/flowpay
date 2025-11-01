<?php
// Função para formatar valor monetário
function formatCurrency($value) {
    return 'R$ ' . number_format($value, 2, ',', '.');
}

// Função para formatar status com cores
function formatStatus($status) {
    $classes = [
        'pending' => 'badge bg-warning',
        'completed' => 'badge bg-success', 
        'failed' => 'badge bg-danger',
        'reversed' => 'badge bg-secondary'
    ];
    
    $labels = [
        'pending' => 'Pendente',
        'completed' => 'Concluída',
        'failed' => 'Falhada',
        'reversed' => 'Revertida'
    ];
    
    $class = $classes[$status] ?? 'badge bg-light';
    $label = $labels[$status] ?? $status;
    
    return "<span class='$class'>$label</span>";
}
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FlowPay - Lista de Transações</title>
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
        <a href="/wallets/listing" class="sidebar-link">
            <span class="sidebar-icon">💰</span>
            <span class="sidebar-text">Carteiras</span>
        </a>
        <a href="/transactions/listing" class="sidebar-link active">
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
            <h1>💸 Gerenciar Transações</h1>
            <a href="/transactions/new" class="btn btn-success">➕</a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Referência</th>
                        <th>Remetente</th>
                        <th>Destinatário</th>
                        <th>Valor</th>
                        <th>Status</th>
                        <th>Data</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (isset($transactions) && !empty((array)$transactions)): ?>
                    <?php foreach ($transactions as $transaction): ?>
                    <tr>
                        <td><?= htmlspecialchars($transaction->id) ?></td>
                        <td>
                            <small><?= htmlspecialchars($transaction->transaction_reference) ?></small>
                        </td>
                        <td><?= htmlspecialchars($transaction->sender_id) ?></td>
                        <td><?= htmlspecialchars($transaction->receiver_id) ?></td>
                        <td class="text-end">
                            <?= formatCurrency($transaction->amount) ?>
                        </td>
                        <td><?= formatStatus($transaction->status) ?></td>
                        <td><?= htmlspecialchars($transaction->created_at) ?></td>
                        <td class="actions">
                            <?php if (!$transaction->deleted_at): ?>
                            <a href="/users/visualize/<?= $transaction->id ?>" class="btn btn-info">👁️</a>
                            <a href="/users/edit/<?= $transaction->id ?>" class="btn btn-warning">✏️</a>
                            <?php endif; ?>

                            <?php if (isset($transactionType) && $transactionType === 'admin'): ?>
                            <?php if ($transaction->deleted_at): ?>
                            <button type="button" class="btn btn-danger" data-user-id="<?= $transaction->id ?>"
                                onclick="openDeleteModal(this)" title="Deletar permanentemente">💀</button>
                            <?php else: ?>
                            <button type="button" class="btn btn-warning" data-user-id="<?= $transaction->id ?>"
                                onclick="openDeleteModal(this)" title="Soft delete">🗑️</button>
                            <?php endif; ?>
                            <?php else: ?>
                            <?php if (!$transaction->deleted_at): ?>
                            <button type="button" class="btn btn-warning" data-user-id="<?= $transaction->id ?>"
                                onclick="openDeleteModal(this)">🗑️</button>
                            <?php endif; ?>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php else: ?>
                    <tr>
                        <td colspan="8" class="text-center text-muted">
                            Nenhuma transação encontrada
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
    function reverseTransaction(id) {
        if (confirm('Tem certeza que deseja reverter esta transação?')) {
            fetch(`/transactions/remove/${id}`, {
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
                        alert('Erro ao reverter transação: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Erro ao reverter transação');
                });
        }
    }
    </script>
</body>

</html>