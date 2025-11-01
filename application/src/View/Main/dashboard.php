<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FlowPay - Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" 
          rel="stylesheet" 
          integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" 
          crossorigin="anonymous">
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
            <h1>🏠 Dashboard</h1>
        </div>
        <div style="text-align: center; padding: 40px;">
            <h2>Bem-vindo ao painel!</h2>
            <p>Selecione uma opção do menu lateral para começar.</p>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>
</body>

</html>
