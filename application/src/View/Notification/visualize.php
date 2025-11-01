<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FlowPay - Visualizar Notificação</title>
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
            <h1>👁️ Visualizar Notificação</h1>
            <div>
                <a href="/notifications/edit/<?= $notification->id ?? '' ?>" class="btn btn-warning">✏️</a>
                <a href="/notifications/listing" class="btn btn-secondary">⬅️</a>
            </div>
        </div>

        <div class="notification-details">
            <div class="form-row">
                <div class="inputs">
                    <label for="user_info" class="label-name min-label">Usuário</label>
                    <input type="text" id="user_info" class="form-control" 
                        value="<?= htmlspecialchars($notification->user_dadopessoal ?? 'N/A') ?> (<?= htmlspecialchars($notification->user_email ?? 'N/A') ?>)" 
                        disabled placeholder=" ">
                </div>

                <div class="inputs">
                    <label for="notification_type" class="label-name min-label">Tipo de Notificação</label>
                    <input type="text" id="notification_type" class="form-control"
                        value="<?= htmlspecialchars($notification->notification_type ?? '') ?>" disabled placeholder=" ">
                </div>
            </div>

            <div class="form-row">
                <div class="inputs">
                    <label for="title" class="label-name min-label">Título</label>
                    <input type="text" id="title" class="form-control"
                        value="<?= htmlspecialchars($notification->title ?? '') ?>" disabled placeholder=" ">
                </div>

                <div class="inputs">
                    <label for="sent_via" class="label-name min-label">Enviado Via</label>
                    <input type="text" id="sent_via" class="form-control"
                        value="<?= htmlspecialchars($notification->sent_via ?? '') ?>" disabled placeholder=" ">
                </div>
            </div>

            <div class="form-row">
                <div class="inputs full-width">
                    <label for="message" class="label-name min-label">Mensagem</label>
                    <textarea id="message" class="form-control" rows="4" disabled placeholder=" "><?= htmlspecialchars($notification->message ?? '') ?></textarea>
                </div>
            </div>

            <div class="form-row">
                <div class="inputs">
                    <label for="status" class="label-name min-label">Status</label>
                    <input type="text" id="status" class="form-control"
                        value="<?= htmlspecialchars($notification->status ?? '') ?>" disabled placeholder=" ">
                </div>

                <div class="inputs">
                    <label for="retry_count" class="label-name min-label">Tentativas</label>
                    <input type="text" id="retry_count" class="form-control"
                        value="<?= htmlspecialchars($notification->retry_count ?? '0') ?> / <?= htmlspecialchars($notification->max_retries ?? '3') ?>" disabled placeholder=" ">
                </div>
            </div>

            <div class="form-row">
                <div class="inputs">
                    <label for="sent_at" class="label-name min-label">Enviado em</label>
                    <input type="text" id="sent_at" class="form-control"
                        value="<?= $notification->sent_at ? date('d/m/Y H:i:s', strtotime($notification->sent_at)) : 'Não enviado' ?>" disabled placeholder=" ">
                </div>

                <div class="inputs">
                    <label for="read_at" class="label-name min-label">Lido em</label>
                    <input type="text" id="read_at" class="form-control"
                        value="<?= $notification->read_at ? date('d/m/Y H:i:s', strtotime($notification->read_at)) : 'Não lido' ?>" disabled placeholder=" ">
                </div>
            </div>

            <div class="form-row">
                <div class="inputs">
                    <label for="external_api_url" class="label-name min-label">URL da API Externa</label>
                    <input type="text" id="external_api_url" class="form-control"
                        value="<?= htmlspecialchars($notification->external_api_url ?? 'Não informado') ?>" disabled placeholder=" ">
                </div>

                <div class="inputs">
                    <label for="created_at" class="label-name min-label">Criado em</label>
                    <input type="text" id="created_at" class="form-control"
                        value="<?= $notification->created_at ? date('d/m/Y H:i:s', strtotime($notification->created_at)) : 'N/A' ?>" disabled placeholder=" ">
                </div>
            </div>

            <?php if (!empty($notification->external_response)): ?>
            <div class="form-row">
                <div class="inputs full-width">
                    <label for="external_response" class="label-name min-label">Resposta da API Externa</label>
                    <textarea id="external_response" class="form-control" rows="3" disabled placeholder=" "><?= htmlspecialchars($notification->external_response ?? '') ?></textarea>
                </div>
            </div>
            <?php endif; ?>

            <?php if (!empty($notification->transaction_id)): ?>
            <div class="form-row">
                <div class="inputs">
                    <label for="transaction_id" class="label-name min-label">ID da Transação</label>
                    <div class="input-group">
                        <input type="text" id="transaction_id" class="form-control"
                            value="<?= htmlspecialchars($notification->transaction_id ?? 'N/A') ?>" disabled placeholder=" ">
                        <a href="/transactions/visualize/<?= $notification->transaction_id ?>" class="btn btn-outline-secondary" title="Ver Transação">
                            🔗
                        </a>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <div class="form-actions">
                <a href="/notifications/edit/<?= $notification->id ?? '' ?>" class="btn btn-warning">✏️ Editar</a>
                <a href="/notifications/listing" class="btn btn-secondary">⬅️ Voltar</a>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>
</body>

</html>