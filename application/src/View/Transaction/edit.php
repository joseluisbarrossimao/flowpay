<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FlowPay - Editar Transação</title>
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
            <h1>✏️ Editar Transação</h1>
            <div>
                <a href="/transactions/visualize/<?= $transaction->id ?? '' ?>" class="btn btn-info">👁️</a>
                <a href="/transactions/listing" class="btn btn-secondary">⬅️</a>
            </div>
        </div>

        <form method="POST" action="/transactions/update/<?= $transaction->id ?? '' ?>" class="transaction-form transaction-form-edit">
            <input type="hidden" name="_method" value="PUT">

            <div class="form-row">
                <div class="inputs">
                    <label for="sender_id" class="label-name<?= !empty($transaction->sender_id) ? ' min-label' : '' ?>">Remetente *</label>
                    <select id="sender_id" name="sender_id" class="form-control" required>
                        <option value=""> </option>
                        <?php if (isset($users) && !empty((array)$users)): ?>
                        <?php foreach ($users as $user): ?>
                        <option value="<?= $user->id ?>" <?= (isset($transaction->sender_id) && $transaction->sender_id == $user->id) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($user->dadopessoal) ?> (<?= htmlspecialchars($user->email) ?>)
                        </option>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>

                <div class="inputs">
                    <label for="receiver_id" class="label-name<?= !empty($transaction->receiver_id) ? ' min-label' : '' ?>">Destinatário *</label>
                    <select id="receiver_id" name="receiver_id" class="form-control" required>
                        <option value=""> </option>
                        <?php if (isset($users) && !empty((array)$users)): ?>
                        <?php foreach ($users as $user): ?>
                        <option value="<?= $user->id ?>" <?= (isset($transaction->receiver_id) && $transaction->receiver_id == $user->id) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($user->dadopessoal) ?> (<?= htmlspecialchars($user->email) ?>)
                        </option>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div class="inputs">
                    <label for="amount" class="label-name<?= !empty($transaction->amount) ? ' min-label' : '' ?>">Valor *</label>
                    <input type="number" id="amount" name="amount" class="form-control"
                        value="<?= htmlspecialchars($transaction->amount ?? '') ?>" required min="0.01" step="0.01"
                        placeholder=" " <?= (isset($transaction->status) && in_array($transaction->status, ['completed', 'failed', 'reversed'])) ? 'readonly' : '' ?>>
                </div>

                <div class="inputs">
                    <label for="transaction_reference" class="label-name<?= !empty($transaction->transaction_reference) ? ' min-label' : '' ?>">Referência *</label>
                    <input type="text" id="transaction_reference" name="transaction_reference" class="form-control"
                        value="<?= htmlspecialchars($transaction->transaction_reference ?? '') ?>" required maxlength="100"
                        placeholder=" " readonly>
                </div>
            </div>

            <div class="form-row">
                <div class="inputs">
                    <label for="external_authorization" class="label-name<?= !empty($transaction->external_authorization) ? ' min-label' : '' ?>">Autorização Externa</label>
                    <input type="text" id="external_authorization" name="external_authorization" class="form-control"
                        value="<?= htmlspecialchars($transaction->external_authorization ?? '') ?>" maxlength="255"
                        placeholder=" ">
                </div>

                <div class="inputs">
                    <label for="status" class="label-name<?= !empty($transaction->status) ? ' min-label' : '' ?>">Status *</label>
                    <select id="status" name="status" class="form-control" required>
                        <option value=""> </option>
                        <option value="pending" <?= (isset($transaction->status) && $transaction->status === 'pending') ? 'selected' : '' ?>>Pendente</option>
                        <option value="completed" <?= (isset($transaction->status) && $transaction->status === 'completed') ? 'selected' : '' ?>>Concluída</option>
                        <option value="failed" <?= (isset($transaction->status) && $transaction->status === 'failed') ? 'selected' : '' ?>>Falhada</option>
                        <?php if (isset($transaction->status) && $transaction->status === 'reversed'): ?>
                        <option value="reversed" selected>Revertida</option>
                        <?php endif; ?>
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div class="inputs">
                    <label for="created_at" class="label-name<?= !empty($transaction->created_at) ? ' min-label' : '' ?>">Criada em</label>
                    <input type="text" id="created_at" class="form-control"
                        value="<?= $transaction->created_at ? date('d/m/Y H:i:s', strtotime($transaction->created_at)) : 'N/A' ?>" 
                        disabled placeholder=" ">
                </div>

                <div class="inputs">
                    <label for="updated_at" class="label-name<?= !empty($transaction->updated_at) ? ' min-label' : '' ?>">Atualizada em</label>
                    <input type="text" id="updated_at" class="form-control"
                        value="<?= $transaction->updated_at ? date('d/m/Y H:i:s', strtotime($transaction->updated_at)) : 'N/A' ?>" 
                        disabled placeholder=" ">
                </div>
            </div>

            <div class="form-row">
                <div class="inputs">
                    <label class="form-check-label" for="notification_sent">
                        <input type="checkbox" id="notification_sent" name="notification_sent" class="form-check-input" value="1" 
                               <?= (isset($transaction->notification_sent) && $transaction->notification_sent) ? 'checked' : '' ?>>
                        Notificação enviada
                    </label>
                </div>
            </div>

            <?php if (isset($transaction->status) && $transaction->status === 'reversed'): ?>
            <div class="alert alert-warning">
                <strong>⚠️ Transação Revertida:</strong> Esta transação foi revertida em 
                <?= $transaction->reversed_at ? date('d/m/Y H:i:s', strtotime($transaction->reversed_at)) : 'data não disponível' ?>.
            </div>
            <?php endif; ?>

            <div class="form-actions">
                <?php if (isset($transaction->status) && $transaction->status === 'pending'): ?>
                <button type="submit" class="btn btn-success">💾 Atualizar Transação</button>
                <?php else: ?>
                <button type="button" class="btn btn-secondary" disabled title="Transação já processada">💾 Somente Leitura</button>
                <?php endif; ?>
                <a href="/transactions/listing" class="btn btn-secondary">❌ Cancelar</a>
            </div>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>
    <script src="/js/netflix-label-animation.js"></script>
    <script>
        // Validação para não permitir mesmo remetente e destinatário
        document.getElementById('sender_id').addEventListener('change', function() {
            const receiverSelect = document.getElementById('receiver_id');
            const selectedSender = this.value;
            
            for (let option of receiverSelect.options) {
                option.disabled = option.value === selectedSender;
            }
        });

        document.getElementById('receiver_id').addEventListener('change', function() {
            const senderSelect = document.getElementById('sender_id');
            const selectedReceiver = this.value;
            
            for (let option of senderSelect.options) {
                option.disabled = option.value === selectedReceiver;
            }
        });

        // Trigger validação inicial
        document.getElementById('sender_id').dispatchEvent(new Event('change'));
        document.getElementById('receiver_id').dispatchEvent(new Event('change'));
    </script>
</body>

</html>