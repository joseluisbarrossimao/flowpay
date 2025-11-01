<?php

// Configurar timezone
date_default_timezone_set('America/Sao_Paulo');

// 1. Carregar paths.php primeiro
require_once __DIR__ . '/../config/paths.php';
require_once ROOT_AUTOLOAD;

// 2. Carregar variáveis de ambiente
use Dotenv\Dotenv;
use FlowCore\Log\Logger;

$dotenv = Dotenv::createImmutable(ROOT_CONFIG);
$dotenv->load();

// 3. Configurar Logger
Logger::setLogPath(ROOT_LOGS);

// 4. Usar o mini-framework FlowCore
use FlowCore\Core\Server;
use FlowCore\Http\Request;
use FlowCore\Core\RouteManager;
use FlowCore\Core\Dispatcher;

try {
    // 5. FLUXO: index → server → request → route → dispatcher → response
    
    // Passo 1: index → server
    $server = new Server(ROOT_CONFIG . '.env');
    
    // Passo 2: server → request (obter request DO server, não criar novo!)
    $request = $server->getRequest(); // CORRIGIDO: pegar request do server
    
    // Passo 3: request → route (processar rota)
    $routeManager = new RouteManager();
    
    // Carregar rotas do arquivo de configuração se existir
    if (file_exists(__DIR__ . '/src/config/routes.php')) {
        require __DIR__ . '/src/config/routes.php';
    }
    
    // Fazer dispatch da rota (usar rota limpa sem /api)
    $routeInfo = $routeManager->dispatch($request->getMethod(), $request->getRoute());
    
    // Passo 4: route → dispatcher (processar resposta)
    $dispatcher = new Dispatcher();
    $response = $dispatcher->dispatch($request, $routeInfo);
    
    // Passo 5: dispatcher → response (enviar resposta através do server)
    $server->send($response->getPsr7Response());
    
} catch (\Throwable $e) {
    // Log global de erro
    Logger::error('Erro global no index.php', [
        'message' => $e->getMessage(),
        'file' => $e->getFile(),
        'line' => $e->getLine(),
        'trace' => $e->getTraceAsString()
    ]);
    http_response_code(500);
    header('Content-Type: application/json');
    echo json_encode([
        'error' => 'Internal Server Error'
    ]);
}