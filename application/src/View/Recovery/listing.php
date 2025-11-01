<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FlowPay - Tokens de Recovery</title>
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
        <a href="/notifications/listing" class="sidebar-link">
            <span class="sidebar-icon">🔔</span>
            <span class="sidebar-text">Notificações</span>
        </a>
        <a href="/recovery/listing" class="sidebar-link active">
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
            <h1>🔑 Tokens de Recovery</h1>
            <div class="alert alert-info">
                <strong>ℹ️ Área Administrativa:</strong> Esta seção é visível apenas para administradores.
            </div>
        </div>
        
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Email</th>
                        <th>Token</th>
                        <th>Expira em</th>
                        <th>Criado em</th>
                        <th>Usado em</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (isset($recoveries) && !empty((array)$recoveries)): ?>
                        <?php foreach ($recoveries as $recovery): ?>
                            <?php 
                                $isExpired = strtotime($recovery->expires_at) < time();
                                $isUsed = !empty($recovery->used_at);
                                
                                if ($isUsed) {
                                    $statusClass = 'badge bg-secondary';
                                    $statusLabel = 'Usado';
                                } elseif ($isExpired) {
                                    $statusClass = 'badge bg-danger';
                                    $statusLabel = 'Expirado';
                                } else {
                                    $statusClass = 'badge bg-success';
                                    $statusLabel = 'Ativo';
                                }
                            ?>
                            <tr class="<?= $isUsed ? 'table-secondary' : ($isExpired ? 'table-danger' : '') ?>">
                                <td><?= htmlspecialchars($recovery->id) ?></td>
                                <td><?= htmlspecialchars($recovery->email) ?></td>
                                <td>
                                    <code class="small">
                                        <?= htmlspecialchars(substr($recovery->token, 0, 16)) ?>...
                                    </code>
                                </td>
                                <td>
                                    <?= htmlspecialchars($recovery->expires_at) ?>
                                    <?php if ($isExpired && !$isUsed): ?>
                                        <br><small class="text-danger">⏰ Expirado</small>
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($recovery->created_at) ?></td>
                                <td>
                                    <?= $recovery->used_at ? htmlspecialchars($recovery->used_at) : '-' ?>
                                </td>
                                <td>
                                    <span class="<?= $statusClass ?>"><?= $statusLabel ?></span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted">
                                Nenhum token de recovery encontrado
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <div class="mt-4">
            <div class="row">
                <div class="col-md-4">
                    <div class="card bg-success text-white">
                        <div class="card-body text-center">
                            <h5>Ativos</h5>
                            <h3 id="activeCount">-</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bg-danger text-white">
                        <div class="card-body text-center">
                            <h5>Expirados</h5>
                            <h3 id="expiredCount">-</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bg-secondary text-white">
                        <div class="card-body text-center">
                            <h5>Usados</h5>
                            <h3 id="usedCount">-</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>
    <script>
        // Contar estatísticas
        document.addEventListener('DOMContentLoaded', function() {
            let activeCount = 0;
            let expiredCount = 0;
            let usedCount = 0;
            
            document.querySelectorAll('.badge').forEach(badge => {
                if (badge.classList.contains('bg-success')) activeCount++;
                else if (badge.classList.contains('bg-danger')) expiredCount++;
                else if (badge.classList.contains('bg-secondary')) usedCount++;
            });
            
            document.getElementById('activeCount').textContent = activeCount;
            document.getElementById('expiredCount').textContent = expiredCount;
            document.getElementById('usedCount').textContent = usedCount;
        });
    </script>
</body>

</html>