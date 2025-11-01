<?php

namespace Tests;

use PHPUnit\Framework\TestCase as BaseTestCase;
use PDO;

/**
 * Classe base para todos os testes do FlowPay
 */
abstract class TestCase extends BaseTestCase
{
    protected static ?PDO $connection = null;
    
    /**
     * Setup executado uma vez antes de todos os testes
     */
    public static function setUpBeforeClass(): void
    {
        parent::setUpBeforeClass();
        
        // Configurar banco de dados em memória para testes
        static::$connection = new PDO('sqlite::memory:');
        static::$connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // Criar estrutura do banco
        static::createDatabaseStructure();
    }
    
    /**
     * Setup executado antes de cada teste
     */
    protected function setUp(): void
    {
        parent::setUp();
        
        // Limpar dados entre testes
        $this->cleanDatabase();
    }
    
    /**
     * Cleanup executado após todos os testes
     */
    public static function tearDownAfterClass(): void
    {
        static::$connection = null;
        parent::tearDownAfterClass();
    }
    
    /**
     * Criar estrutura básica do banco de dados
     */
    protected static function createDatabaseStructure(): void
    {
        $sql = "
        CREATE TABLE IF NOT EXISTS users (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            dadopessoal VARCHAR(255) NOT NULL,
            document VARCHAR(14) NOT NULL UNIQUE,
            username VARCHAR(100) NOT NULL UNIQUE,
            email VARCHAR(255) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            password_encrypt TEXT NOT NULL,
            user_type VARCHAR(20) NOT NULL DEFAULT 'common',
            created_by INTEGER NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            updated_by INTEGER NULL,
            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            deleted_by INTEGER NULL,
            deleted_at DATETIME NULL
        );
        
        CREATE TABLE IF NOT EXISTS wallets (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            user_id INTEGER NOT NULL,
            balance DECIMAL(20, 2) NOT NULL DEFAULT 0.00,
            created_by INTEGER NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            updated_by INTEGER NULL,
            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            deleted_by INTEGER NULL,
            deleted_at DATETIME NULL,
            FOREIGN KEY (user_id) REFERENCES users (id)
        );
        
        CREATE TABLE IF NOT EXISTS transactions (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            payer_id INTEGER NOT NULL,
            payee_id INTEGER NOT NULL,
            amount DECIMAL(15, 2) NOT NULL,
            description TEXT NULL,
            status VARCHAR(20) NOT NULL DEFAULT 'pending',
            external_authorization VARCHAR(255) NULL,
            notification_sent BOOLEAN DEFAULT FALSE,
            transaction_reference VARCHAR(100) NOT NULL UNIQUE,
            created_by INTEGER NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            updated_by INTEGER NULL,
            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            deleted_by INTEGER NULL,
            deleted_at DATETIME NULL,
            reversed_at DATETIME NULL,
            FOREIGN KEY (payer_id) REFERENCES users (id),
            FOREIGN KEY (payee_id) REFERENCES users (id)
        );
        
        CREATE TABLE IF NOT EXISTS notifications (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            user_id INTEGER NOT NULL,
            transaction_id INTEGER NULL,
            notification_type VARCHAR(50) NOT NULL,
            title VARCHAR(255) NOT NULL,
            message TEXT NOT NULL,
            sent_via VARCHAR(20) NOT NULL DEFAULT 'email',
            external_api_url VARCHAR(500) NULL,
            external_response TEXT NULL,
            sent_at DATETIME NULL,
            read_at DATETIME NULL,
            retry_count INTEGER DEFAULT 0,
            max_retries INTEGER DEFAULT 3,
            status VARCHAR(20) NOT NULL DEFAULT 'pending',
            created_by INTEGER NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            updated_by INTEGER NULL,
            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            deleted_by INTEGER NULL,
            deleted_at DATETIME NULL,
            FOREIGN KEY (user_id) REFERENCES users (id),
            FOREIGN KEY (transaction_id) REFERENCES transactions (id)
        );
        
        CREATE TABLE IF NOT EXISTS recovery (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            user_id INTEGER NOT NULL,
            token VARCHAR(255) NOT NULL UNIQUE,
            temp_password VARCHAR(255) NULL,
            temp_user VARCHAR(100) NULL,
            recovery_type VARCHAR(20) NOT NULL DEFAULT 'password',
            expires_at DATETIME NOT NULL,
            applied_at DATETIME NULL,
            FOREIGN KEY (user_id) REFERENCES users (id)
        );
        ";
        
        static::$connection->exec($sql);
    }
    
    /**
     * Limpar dados do banco entre testes
     */
    protected function cleanDatabase(): void
    {
        $tables = ['recovery', 'notifications', 'transactions', 'wallets', 'users'];
        
        foreach ($tables as $table) {
            static::$connection->exec("DELETE FROM {$table}");
        }
    }
    
    /**
     * Obter conexão do banco de dados para testes
     */
    protected function getConnection(): PDO
    {
        return static::$connection;
    }
    
    /**
     * Criar usuário de teste
     */
    protected function createTestUser(array $data = []): array
    {
        $defaultData = [
            'dadopessoal' => 'Usuário Teste',
            'document' => '12345678901',
            'username' => 'teste_user',
            'email' => 'teste@teste.com',
            'password' => 'senha123',
            'password_encrypt' => password_hash('senha123', PASSWORD_DEFAULT),
            'user_type' => 'common'
        ];
        
        $userData = array_merge($defaultData, $data);
        
        $sql = "INSERT INTO users (dadopessoal, document, username, email, password, password_encrypt, user_type) 
                VALUES (:dadopessoal, :document, :username, :email, :password, :password_encrypt, :user_type)";
        
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute($userData);
        
        $userData['id'] = $this->getConnection()->lastInsertId();
        
        return $userData;
    }
    
    /**
     * Criar carteira de teste
     */
    protected function createTestWallet(int $userId, float $balance = 100.00): array
    {
        $sql = "INSERT INTO wallets (user_id, balance) VALUES (:user_id, :balance)";
        
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['user_id' => $userId, 'balance' => $balance]);
        
        return [
            'id' => $this->getConnection()->lastInsertId(),
            'user_id' => $userId,
            'balance' => $balance
        ];
    }
    
    /**
     * Criar transação de teste
     */
    protected function createTestTransaction(int $payerId, array $data = []): array
    {
        $defaultData = [
            'payer_id' => $payerId,
            'payee_id' => $payerId + 1,
            'amount' => 50.00,
            'status' => 'pending',
            'transaction_reference' => 'TXN_' . uniqid(),
            'notification_sent' => false
        ];
        
        $transactionData = array_merge($defaultData, $data);
        
        $sql = "INSERT INTO transactions (payer_id, payee_id, amount, description, status, transaction_reference, notification_sent) 
                VALUES (:payer_id, :payee_id, :amount, :description, :status, :transaction_reference, :notification_sent)";
        
        // Adicionar descrição padrão se não fornecida
        if (!isset($transactionData['description'])) {
            $transactionData['description'] = 'Teste de transação';
        }
        
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute($transactionData);
        
        $transactionData['id'] = $this->getConnection()->lastInsertId();
        
        return $transactionData;
    }
}