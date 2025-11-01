<?php

// Define timezone para testes
date_default_timezone_set('America/Sao_Paulo');

// Carregar autoload do Composer
require_once __DIR__ . '/../vendor/autoload.php';

// Carregar configurações de path
require_once __DIR__ . '/../config/paths.php';

// Carregar base TestCase
require_once __DIR__ . '/TestCase.php';

// Carregar variáveis de ambiente para testes
use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(ROOT_CONFIG);
$dotenv->safeLoad();

// Configurar Logger para testes
use FlowCore\Log\Logger;
Logger::setLogPath(ROOT_LOGS);

// Definir ambiente como testing
$_ENV['APP_ENV'] = 'testing';
$_SERVER['REQUEST_METHOD'] = 'GET';
$_SERVER['REQUEST_URI'] = '/';
$_SERVER['HTTP_HOST'] = 'localhost';

// Definir constantes de teste
define('PHPUNIT_RUNNING', true);