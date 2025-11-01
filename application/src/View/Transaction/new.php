<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FlowPay - Nova Transação</title>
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
            <h1>💸 Nova Transação</h1>
            <a href="/transactions/listing" class="btn btn-secondary">⬅️ Voltar</a>
        </div>

        <form method="POST" action="/transactions/create" class="transaction-form">
            <div class="form-row">
                <div class="inputs">
                    <label for="sender_id" class="label-name">Remetente *</label>
                    <select id="sender_id" name="sender_id" class="form-control" required
                        onfocus="applyNetflixLabelAnimation(this, 'focus')"
                        onblur="applyNetflixLabelAnimation(this, 'blur')">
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
                    <label for="receiver_id" class="label-name">Destinatário *</label>
                    <select id="receiver_id" name="receiver_id" class="form-control" required
                        onfocus="applyNetflixLabelAnimation(this, 'focus')"
                        onblur="applyNetflixLabelAnimation(this, 'blur')">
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
                    <label for="amount" class="label-name">Valor *</label>
                    <input type="number" id="amount" name="amount" class="form-control"
                        value="<?= htmlspecialchars($transaction->amount ?? '') ?>" required min="0.01" step="0.01"
                        placeholder=" " onfocus="applyNetflixLabelAnimation(this, 'focus')"
                        onblur="applyNetflixLabelAnimation(this, 'blur')">
                </div>

                <div class="inputs">
                    <label for="transaction_reference" class="label-name">Referência *</label>
                    <input type="text" id="transaction_reference" name="transaction_reference" class="form-control"
                        value="<?= htmlspecialchars($transaction->transaction_reference ?? 'TXN_' . uniqid()) ?>" required maxlength="100"
                        placeholder=" " onfocus="applyNetflixLabelAnimation(this, 'focus')"
                        onblur="applyNetflixLabelAnimation(this, 'blur')">
                </div>
            </div>

            <div class="form-row">
                <div class="inputs">
                    <label for="external_authorization" class="label-name">Autorização Externa</label>
                    <input type="text" id="external_authorization" name="external_authorization" class="form-control"
                        value="<?= htmlspecialchars($transaction->external_authorization ?? '') ?>" maxlength="255"
                        placeholder=" " onfocus="applyNetflixLabelAnimation(this, 'focus')"
                        onblur="applyNetflixLabelAnimation(this, 'blur')">
                </div>

                <div class="inputs">
                    <label for="status" class="label-name">Status *</label>
                    <select id="status" name="status" class="form-control" required
                        onfocus="applyNetflixLabelAnimation(this, 'focus')"
                        onblur="applyNetflixLabelAnimation(this, 'blur')">
                        <option value=""> </option>
                        <option value="pending" <?= (isset($transaction->status) && $transaction->status === 'pending') ? 'selected' : 'selected' ?>>Pendente</option>
                        <option value="completed" <?= (isset($transaction->status) && $transaction->status === 'completed') ? 'selected' : '' ?>>Concluída</option>
                        <option value="failed" <?= (isset($transaction->status) && $transaction->status === 'failed') ? 'selected' : '' ?>>Falhada</option>
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div class="inputs">
                    <label class="form-check-label" for="notification_sent">
                        <input type="checkbox" id="notification_sent" name="notification_sent" class="form-check-input" value="1" 
                               <?= (isset($transaction->notification_sent) && $transaction->notification_sent) ? 'checked' : '' ?>>
                        Enviar notificação
                    </label>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-success">💾 Salvar Transação</button>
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
            
            // Resetar opções do destinatário
            for (let option of receiverSelect.options) {
                option.disabled = option.value === selectedSender;
            }
        });

        document.getElementById('receiver_id').addEventListener('change', function() {
            const senderSelect = document.getElementById('sender_id');
            const selectedReceiver = this.value;
            
            // Resetar opções do remetente
            for (let option of senderSelect.options) {
                option.disabled = option.value === selectedReceiver;
            }
        });
    </script>
</body>

</html>