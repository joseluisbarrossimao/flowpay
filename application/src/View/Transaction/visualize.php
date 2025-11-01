<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FlowPay - Visualizar Transação</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="/css/transactions.css">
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
            <h1>👁️ Visualizar Transação</h1>
            <div>
                <?php if (isset($transaction->status) && $transaction->status === 'pending'): ?>
                <a href="/transactions/edit/<?= $transaction->id ?? '' ?>" class="btn btn-warning">✏️</a>
                <?php endif; ?>
                <a href="/transactions/listing" class="btn btn-secondary">⬅️</a>
            </div>
        </div>

        <div class="transaction-details">
            <!-- Status Badge -->
            <div class="status-badge">
                <?php
                $statusClasses = [
                    'pending' => 'bg-warning text-dark',
                    'completed' => 'bg-success',
                    'failed' => 'bg-danger',
                    'reversed' => 'bg-secondary'
                ];
                $statusLabels = [
                    'pending' => '⏳ Pendente',
                    'completed' => '✅ Concluída',
                    'failed' => '❌ Falhada',
                    'reversed' => '↩️ Revertida'
                ];
                $statusClass = $statusClasses[$transaction->status ?? 'pending'] ?? 'bg-light text-dark';
                $statusLabel = $statusLabels[$transaction->status ?? 'pending'] ?? $transaction->status ?? 'Desconhecido';
                ?>
                <span class="badge <?= $statusClass ?> fs-6 p-2"><?= $statusLabel ?></span>
            </div>

            <div class="form-row">
                <div class="inputs">
                    <label for="transaction_reference" class="label-name min-label">Referência da Transação</label>
                    <input type="text" id="transaction_reference" class="form-control"
                        value="<?= htmlspecialchars($transaction->transaction_reference ?? '') ?>" disabled placeholder=" ">
                </div>

                <div class="inputs">
                    <label for="amount" class="label-name min-label">Valor</label>
                    <input type="text" id="amount" class="form-control transaction-amount"
                        value="R$ <?= number_format($transaction->amount ?? 0, 2, ',', '.') ?>" disabled placeholder=" ">
                </div>
            </div>

            <div class="form-row">
                <div class="inputs">
                    <label for="sender_info" class="label-name min-label">Remetente</label>
                    <div class="input-group">
                        <input type="text" id="sender_info" class="form-control" 
                            value="<?= htmlspecialchars($transaction->sender_dadopessoal ?? 'N/A') ?>" 
                            disabled placeholder=" ">
                        <a href="/users/visualize/<?= $transaction->sender_id ?>" class="btn btn-outline-secondary" title="Ver Usuário">
                            👥
                        </a>
                    </div>
                </div>

                <div class="inputs">
                    <label for="receiver_info" class="label-name min-label">Destinatário</label>
                    <div class="input-group">
                        <input type="text" id="receiver_info" class="form-control" 
                            value="<?= htmlspecialchars($transaction->receiver_dadopessoal ?? 'N/A') ?>" 
                            disabled placeholder=" ">
                        <a href="/users/visualize/<?= $transaction->receiver_id ?>" class="btn btn-outline-secondary" title="Ver Usuário">
                            👥
                        </a>
                    </div>
                </div>
            </div>

            <div class="form-row">
                <div class="inputs">
                    <label for="external_authorization" class="label-name min-label">Autorização Externa</label>
                    <input type="text" id="external_authorization" class="form-control"
                        value="<?= htmlspecialchars($transaction->external_authorization ?? 'Não informado') ?>" disabled placeholder=" ">
                </div>

                <div class="inputs">
                    <label for="notification_sent" class="label-name min-label">Notificação</label>
                    <input type="text" id="notification_sent" class="form-control"
                        value="<?= $transaction->notification_sent ? '✅ Enviada' : '❌ Não enviada' ?>" disabled placeholder=" ">
                </div>
            </div>

            <div class="form-row">
                <div class="inputs">
                    <label for="created_at" class="label-name min-label">Criada em</label>
                    <input type="text" id="created_at" class="form-control"
                        value="<?= $transaction->created_at ? date('d/m/Y H:i:s', strtotime($transaction->created_at)) : 'N/A' ?>" disabled placeholder=" ">
                </div>

                <div class="inputs">
                    <label for="updated_at" class="label-name min-label">Atualizada em</label>
                    <input type="text" id="updated_at" class="form-control"
                        value="<?= $transaction->updated_at ? date('d/m/Y H:i:s', strtotime($transaction->updated_at)) : 'N/A' ?>" disabled placeholder=" ">
                </div>
            </div>

            <?php if (isset($transaction->status) && $transaction->status === 'reversed'): ?>
            <div class="alert alert-warning">
                <h5>⚠️ Informações da Reversão</h5>
                <div class="row">
                    <div class="col-md-6">
                        <strong>Revertida em:</strong> 
                        <?= $transaction->reversed_at ? date('d/m/Y H:i:s', strtotime($transaction->reversed_at)) : 'N/A' ?>
                    </div>
                    <div class="col-md-6">
                        <strong>Revertida por:</strong> 
                        <?= htmlspecialchars($transaction->reversed_by_name ?? 'Sistema') ?>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <!-- Histórico de Notificações relacionadas -->
            <?php if (isset($notifications) && !empty((array)$notifications)): ?>
            <div class="related-notifications">
                <h5>📨 Notificações Relacionadas</h5>
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Tipo</th>
                                <th>Usuário</th>
                                <th>Status</th>
                                <th>Enviada em</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($notifications as $notification): ?>
                            <tr>
                                <td><?= htmlspecialchars($notification->notification_type) ?></td>
                                <td><?= htmlspecialchars($notification->user_dadopessoal ?? 'N/A') ?></td>
                                <td>
                                    <?php
                                    $notifStatusClasses = [
                                        'sent' => 'bg-success',
                                        'pending' => 'bg-warning text-dark',
                                        'failed' => 'bg-danger'
                                    ];
                                    $notifClass = $notifStatusClasses[$notification->status] ?? 'bg-light text-dark';
                                    ?>
                                    <span class="badge <?= $notifClass ?>"><?= ucfirst($notification->status) ?></span>
                                </td>
                                <td><?= $notification->sent_at ? date('d/m/Y H:i', strtotime($notification->sent_at)) : 'N/A' ?></td>
                                <td>
                                    <a href="/notifications/visualize/<?= $notification->id ?>" class="btn btn-sm btn-outline-primary">👁️</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php endif; ?>

            <div class="form-actions">
                <?php if (isset($transaction->status) && $transaction->status === 'pending'): ?>
                <a href="/transactions/edit/<?= $transaction->id ?? '' ?>" class="btn btn-warning">✏️ Editar</a>
                <?php endif; ?>
                <?php if (isset($transaction->status) && in_array($transaction->status, ['completed', 'failed'])): ?>
                <button class="btn btn-danger" onclick="reverseTransaction(<?= $transaction->id ?>)">↩️ Reverter</button>
                <?php endif; ?>
                <a href="/transactions/listing" class="btn btn-secondary">⬅️ Voltar</a>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>
    <script>
        function reverseTransaction(id) {
            if (confirm('Tem certeza que deseja reverter esta transação? Esta ação não pode ser desfeita.')) {
                fetch(`/transactions/reverse/${id}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Transação revertida com sucesso!');
                        location.reload();
                    } else {
                        alert('Erro ao reverter transação: ' + (data.message || 'Erro desconhecido'));
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Erro ao reverter transação. Tente novamente.');
                });
            }
        }
    </script>
</body>

</html>