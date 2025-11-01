<?php
// Função para formatar status com cores
function formatStatus($status) {
    $classes = [
        'pending' => 'badge bg-warning',
        'sending' => 'badge bg-primary',
        'sent' => 'badge bg-success', 
        'failed' => 'badge bg-danger',
        'read' => 'badge bg-secondary'
    ];
    
    $labels = [
        'pending' => 'Pendente',
        'sending' => 'Enviando',
        'sent' => 'Enviada',
        'failed' => 'Falhada',
        'read' => 'Lida'
    ];
    
    $class = $classes[$status] ?? 'badge bg-light';
    $label = $labels[$status] ?? $status;
    
    return "<span class='$class'>$label</span>";
}

// Função para formatar tipo de notificação
function formatType($type) {
    $icons = [
        'transaction_sent' => '📤',
        'transaction_received' => '📥',
        'transaction_failed' => '❌',
        'transaction_reversed' => '↩️',
        'account_created' => '🆕',
        'password_changed' => '🔐',
        'login_alert' => '🚨',
        'balance_low' => '⚠️',
        'system_maintenance' => '🔧'
    ];
    
    $icon = $icons[$type] ?? '📢';
    return $icon . ' ' . ucfirst(str_replace('_', ' ', $type));
}
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FlowPay - Lista de Notificações</title>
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
        <a href="/transactions/listing" class="sidebar-link">
            <span class="sidebar-icon">💸</span>
            <span class="sidebar-text">Transações</span>
        </a>
        <a href="/notifications/listing" class="sidebar-link active">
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
            <h1>🔔 Gerenciar Notificações</h1>
            <a href="/notifications/new" class="btn btn-success">➕</a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Usuário</th>
                        <th>Tipo</th>
                        <th>Título</th>
                        <th>Via</th>
                        <th>Status</th>
                        <th>Criada em</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (isset($notifications) && !empty((array)$notifications)): ?>
                    <?php foreach ($notifications as $notification): ?>
                    <tr class="<?= $notification->read_at ? '' : 'table-warning' ?>">
                        <td><?= htmlspecialchars($notification->id) ?></td>
                        <td><?= htmlspecialchars($notification->user_id) ?></td>
                        <td>
                            <small><?= formatType($notification->notification_type) ?></small>
                        </td>
                        <td>
                            <strong><?= htmlspecialchars($notification->title) ?></strong>
                            <?php if (!$notification->read_at): ?>
                            <span class="badge bg-info ms-1">Não lida</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark">
                                <?= strtoupper($notification->sent_via) ?>
                            </span>
                        </td>
                        <td><?= formatStatus($notification->status) ?></td>
                        <td><?= htmlspecialchars($notification->created_at) ?></td>
                        <td class="actions">
                            <?php if (!$notification->deleted_at): ?>
                            <a href="/users/visualize/<?= $notification->id ?>" class="btn btn-info">👁️</a>
                            <a href="/users/edit/<?= $notification->id ?>" class="btn btn-warning">✏️</a>
                            <?php endif; ?>

                            <?php if (isset($notificationType) && $notificationType === 'admin'): ?>
                            <?php if ($notification->deleted_at): ?>
                            <button type="button" class="btn btn-danger" data-user-id="<?= $notification->id ?>"
                                onclick="openDeleteModal(this)" title="Deletar permanentemente">💀</button>
                            <?php else: ?>
                            <button type="button" class="btn btn-warning" data-user-id="<?= $notification->id ?>"
                                onclick="openDeleteModal(this)" title="Soft delete">🗑️</button>
                            <?php endif; ?>
                            <?php else: ?>
                            <?php if (!$notification->deleted_at): ?>
                            <button type="button" class="btn btn-warning" data-user-id="<?= $notification->id ?>"
                                onclick="openDeleteModal(this)">🗑️</button>
                            <?php endif; ?>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php else: ?>
                    <tr>
                        <td colspan="8" class="text-center text-muted">
                            Nenhuma notificação encontrada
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
    function deleteNotification(id) {
        if (confirm('Tem certeza que deseja excluir esta notificação?')) {
            fetch(`/notifications/remove/${id}`, {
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
                        alert('Erro ao excluir notificação: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Erro ao excluir notificação');
                });
        }
    }
    </script>
</body>

</html>