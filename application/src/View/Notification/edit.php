<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FlowPay - Editar Notificação</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="/css/notifications.css">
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
            <h1>✏️ Editar Notificação</h1>
            <div>
                <a href="/notifications/visualize/<?= $notification->id ?? '' ?>" class="btn btn-info">👁️</a>
                <a href="/notifications/listing" class="btn btn-secondary">⬅️</a>
            </div>
        </div>

        <form method="POST" action="/notifications/update/<?= $notification->id ?? '' ?>" class="notification-form notification-form-edit">
            <input type="hidden" name="_method" value="PUT">

            <div class="form-row">
                <div class="inputs">
                    <label for="user_id" class="label-name<?= !empty($notification->user_id) ? ' min-label' : '' ?>">Usuário *</label>
                    <select id="user_id" name="user_id" class="form-control" required>
                        <option value=""> </option>
                        <?php if (isset($users) && !empty((array)$users)): ?>
                        <?php foreach ($users as $user): ?>
                        <option value="<?= $user->id ?>" <?= (isset($notification->user_id) && $notification->user_id == $user->id) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($user->dadopessoal) ?> (<?= htmlspecialchars($user->email) ?>)
                        </option>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>

                <div class="inputs">
                    <label for="notification_type" class="label-name<?= !empty($notification->notification_type) ? ' min-label' : '' ?>">Tipo de Notificação *</label>
                    <select id="notification_type" name="notification_type" class="form-control" required>
                        <option value=""> </option>
                        <option value="transaction_sent" <?= (isset($notification->notification_type) && $notification->notification_type === 'transaction_sent') ? 'selected' : '' ?>>Transferência Enviada</option>
                        <option value="transaction_received" <?= (isset($notification->notification_type) && $notification->notification_type === 'transaction_received') ? 'selected' : '' ?>>Transferência Recebida</option>
                        <option value="transaction_failed" <?= (isset($notification->notification_type) && $notification->notification_type === 'transaction_failed') ? 'selected' : '' ?>>Transferência Falhada</option>
                        <option value="transaction_reversed" <?= (isset($notification->notification_type) && $notification->notification_type === 'transaction_reversed') ? 'selected' : '' ?>>Transferência Revertida</option>
                        <option value="account_created" <?= (isset($notification->notification_type) && $notification->notification_type === 'account_created') ? 'selected' : '' ?>>Conta Criada</option>
                        <option value="password_changed" <?= (isset($notification->notification_type) && $notification->notification_type === 'password_changed') ? 'selected' : '' ?>>Senha Alterada</option>
                        <option value="login_alert" <?= (isset($notification->notification_type) && $notification->notification_type === 'login_alert') ? 'selected' : '' ?>>Alerta de Login</option>
                        <option value="balance_low" <?= (isset($notification->notification_type) && $notification->notification_type === 'balance_low') ? 'selected' : '' ?>>Saldo Baixo</option>
                        <option value="system_maintenance" <?= (isset($notification->notification_type) && $notification->notification_type === 'system_maintenance') ? 'selected' : '' ?>>Manutenção do Sistema</option>
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div class="inputs">
                    <label for="title" class="label-name<?= !empty($notification->title) ? ' min-label' : '' ?>">Título *</label>
                    <input type="text" id="title" name="title" class="form-control"
                        value="<?= htmlspecialchars($notification->title ?? '') ?>" required maxlength="255"
                        placeholder=" ">
                </div>

                <div class="inputs">
                    <label for="sent_via" class="label-name<?= !empty($notification->sent_via) ? ' min-label' : '' ?>">Enviar Via *</label>
                    <select id="sent_via" name="sent_via" class="form-control" required>
                        <option value=""> </option>
                        <option value="email" <?= (isset($notification->sent_via) && $notification->sent_via === 'email') ? 'selected' : '' ?>>Email</option>
                        <option value="sms" <?= (isset($notification->sent_via) && $notification->sent_via === 'sms') ? 'selected' : '' ?>>SMS</option>
                        <option value="push" <?= (isset($notification->sent_via) && $notification->sent_via === 'push') ? 'selected' : '' ?>>Push Notification</option>
                        <option value="webhook" <?= (isset($notification->sent_via) && $notification->sent_via === 'webhook') ? 'selected' : '' ?>>Webhook</option>
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div class="inputs full-width">
                    <label for="message" class="label-name<?= !empty($notification->message) ? ' min-label' : '' ?>">Mensagem *</label>
                    <textarea id="message" name="message" class="form-control" required rows="4"
                        placeholder=" "><?= htmlspecialchars($notification->message ?? '') ?></textarea>
                </div>
            </div>

            <div class="form-row">
                <div class="inputs">
                    <label for="external_api_url" class="label-name<?= !empty($notification->external_api_url) ? ' min-label' : '' ?>">URL da API Externa</label>
                    <input type="url" id="external_api_url" name="external_api_url" class="form-control"
                        value="<?= htmlspecialchars($notification->external_api_url ?? '') ?>" maxlength="500"
                        placeholder=" ">
                </div>

                <div class="inputs">
                    <label for="max_retries" class="label-name<?= !empty($notification->max_retries) ? ' min-label' : '' ?>">Máximo de Tentativas</label>
                    <input type="number" id="max_retries" name="max_retries" class="form-control"
                        value="<?= htmlspecialchars($notification->max_retries ?? '3') ?>" min="1" max="10"
                        placeholder=" ">
                </div>
            </div>

            <div class="form-row">
                <div class="inputs">
                    <label for="status" class="label-name<?= !empty($notification->status) ? ' min-label' : '' ?>">Status</label>
                    <select id="status" name="status" class="form-control">
                        <option value=""> </option>
                        <option value="pending" <?= (isset($notification->status) && $notification->status === 'pending') ? 'selected' : '' ?>>Pendente</option>
                        <option value="sending" <?= (isset($notification->status) && $notification->status === 'sending') ? 'selected' : '' ?>>Enviando</option>
                        <option value="sent" <?= (isset($notification->status) && $notification->status === 'sent') ? 'selected' : '' ?>>Enviada</option>
                        <option value="failed" <?= (isset($notification->status) && $notification->status === 'failed') ? 'selected' : '' ?>>Falhou</option>
                        <option value="read" <?= (isset($notification->status) && $notification->status === 'read') ? 'selected' : '' ?>>Lida</option>
                    </select>
                </div>

                <div class="inputs">
                    <label for="retry_count" class="label-name<?= !empty($notification->retry_count) ? ' min-label' : '' ?>">Tentativas</label>
                    <input type="number" id="retry_count" name="retry_count" class="form-control" readonly
                        value="<?= htmlspecialchars($notification->retry_count ?? '0') ?>"
                        placeholder=" ">
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-success">💾 Atualizar Notificação</button>
                <a href="/notifications/listing" class="btn btn-secondary">❌ Cancelar</a>
            </div>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>
    <script src="/js/netflix-label-animation.js"></script>
</body>

</html>