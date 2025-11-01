<?php

// Sistema de rotas básico para FlowPay
// Usando nikic/fast-route

// Rota web principal
$r->get('/', ['MainController', 'login']);
$r->get('/main/login', ['MainController', 'login']);
$r->post('/main/logging', ['MainController', 'logging']);
$r->get('/main/dashboard', ['MainController', 'dashboard']);
$r->get('/main/logout', ['MainController', 'logout']);
$r->get('/main/recovery', ['MainController', 'recovery']);
$r->post('/main/recoverymail', ['MainController', 'recoveryMail']);
$r->get('/main/recovering', ['MainController', 'recovering']);
$r->post('/main/recovered', ['MainController', 'recovered']);

// === ROTAS DE USUÁRIO (WEB) ===
$r->get('/users/listing', ['UserController', 'listing']);
$r->get('/users/new', ['UserController', 'new']);
$r->get('/users/edit/{id:\d+}', ['UserController', 'edit']);
$r->get('/users/visualize/{id:\d+}', ['UserController', 'visualize']);
$r->post('/users/create', ['UserController', 'create']);
$r->put('/users/update/{id:\d+}', ['UserController', 'update']);
$r->delete('/users/remove/{id:\d+}', ['UserController', 'remove']);

// === ROTAS DE CARTEIRAS (WEB) ===
$r->get('/wallets/listing', ['WalletController', 'listing']);
$r->get('/wallets/new', ['WalletController', 'new']);
$r->get('/wallets/edit/{id:\d+}', ['WalletController', 'edit']);
$r->get('/wallets/visualize/{id:\d+}', ['WalletController', 'visualize']);
$r->post('/wallets/create', ['WalletController', 'create']);
$r->put('/wallets/update/{id:\d+}', ['WalletController', 'update']);
$r->delete('/wallets/remove/{id:\d+}', ['WalletController', 'remove']);

// === ROTAS DE TRANSAÇÕES (WEB) ===
$r->get('/transactions/listing', ['TransactionController', 'listing']);
$r->get('/transactions/new', ['TransactionController', 'new']);
$r->get('/transactions/edit/{id:\d+}', ['TransactionController', 'edit']);
$r->get('/transactions/visualize/{id:\d+}', ['TransactionController', 'visualize']);
$r->post('/transactions/create', ['TransactionController', 'create']);
$r->put('/transactions/update/{id:\d+}', ['TransactionController', 'update']);
$r->delete('/transactions/remove/{id:\d+}', ['TransactionController', 'remove']);

// === ROTAS DE NOTIFICAÇÕES (WEB) ===
$r->get('/notifications/listing', ['NotificationController', 'listing']);
$r->get('/notifications/new', ['NotificationController', 'new']);
$r->get('/notifications/edit/{id:\d+}', ['NotificationController', 'edit']);
$r->get('/notifications/visualize/{id:\d+}', ['NotificationController', 'visualize']);
$r->post('/notifications/create', ['NotificationController', 'create']);
$r->put('/notifications/update/{id:\d+}', ['NotificationController', 'update']);
$r->delete('/notifications/remove/{id:\d+}', ['NotificationController', 'remove']);

// === ROTAS DE RECOVERY (WEB) ===
$r->get('/recovery/listing', ['RecoveryController', 'listing']);