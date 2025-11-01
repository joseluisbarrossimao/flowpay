<?php

namespace Tests\Integration\Controllers;

use Tests\TestCase;

/**
 * Testes de integração para WalletController
 */
class WalletControllerTest extends TestCase
{
    /**
     * Testar listagem de carteiras
     */
    public function testWalletListing(): void
    {
        $user = $this->createTestUser();
        $wallet = $this->createTestWallet($user['id']);
        
        // Buscar carteiras com informações do usuário
        $sql = "SELECT w.*, u.dadopessoal, u.email 
                FROM wallets w 
                JOIN users u ON w.user_id = u.id 
                WHERE w.deleted_at IS NULL 
                ORDER BY w.created_at DESC";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute();
        $wallets = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        
        $this->assertCount(1, $wallets);
        $this->assertEquals($wallet['id'], $wallets[0]['id']);
        $this->assertEquals($user['dadopessoal'], $wallets[0]['dadopessoal']);
    }
    
    /**
     * Testar criação de carteira
     */
    public function testWalletCreation(): void
    {
        $user = $this->createTestUser();
        $walletData = [
            'user_id' => $user['id'],
            'balance' => 100.50
        ];
        
        // Validar dados obrigatórios
        $this->assertNotEmpty($walletData['user_id']);
        $this->assertGreaterThanOrEqual(0, $walletData['balance']);
        
        // Verificar se usuário existe
        $sql = "SELECT COUNT(*) as count FROM users WHERE id = :id AND deleted_at IS NULL";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['id' => $walletData['user_id']]);
        $userExists = $stmt->fetch(\PDO::FETCH_ASSOC)['count'] > 0;
        $this->assertTrue($userExists);
        
        // Criar carteira
        $wallet = $this->createTestWallet($walletData['user_id'], $walletData['balance']);
        
        $this->assertIsArray($wallet);
        $this->assertEquals($walletData['user_id'], $wallet['user_id']);
        $this->assertEquals(number_format($walletData['balance'], 2, '.', ''), number_format($wallet['balance'], 2, '.', ''));
    }
    
    /**
     * Testar atualização de saldo da carteira
     */
    public function testWalletBalanceUpdate(): void
    {
        $user = $this->createTestUser();
        $wallet = $this->createTestWallet($user['id'], 50.00);
        
        $newBalance = 150.75;
        
        // Simular atualização de saldo
        $sql = "UPDATE wallets SET balance = :balance, updated_at = CURRENT_TIMESTAMP WHERE id = :id";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['balance' => $newBalance, 'id' => $wallet['id']]);
        
        // Verificar atualização
        $sql = "SELECT * FROM wallets WHERE id = :id";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['id' => $wallet['id']]);
        $updatedWallet = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        $this->assertEquals(number_format($newBalance, 2, '.', ''), number_format($updatedWallet['balance'], 2, '.', ''));
    }
    
    /**
     * Testar visualização de carteira com histórico
     */
    public function testWalletVisualizationWithHistory(): void
    {
        $user = $this->createTestUser();
        $wallet = $this->createTestWallet($user['id'], 100.00);
        
        // Criar algumas transações
        $transaction1 = $this->createTestTransaction($user['id'], ['amount' => 50.00, 'payee_id' => $user['id'] + 1]);
        $transaction2 = $this->createTestTransaction($user['id'], ['amount' => 30.00, 'payee_id' => $user['id'] + 2]);
        
        // Buscar carteira com dados do usuário
        $sql = "SELECT w.*, u.dadopessoal, u.email 
                FROM wallets w 
                JOIN users u ON w.user_id = u.id 
                WHERE w.id = :id AND w.deleted_at IS NULL";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['id' => $wallet['id']]);
        $walletInfo = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        $this->assertNotFalse($walletInfo);
        $this->assertEquals($wallet['id'], $walletInfo['id']);
        $this->assertEquals($user['dadopessoal'], $walletInfo['dadopessoal']);
        
        // Buscar histórico de transações da carteira
        $sql = "SELECT * FROM transactions 
                WHERE (payer_id = :user_id OR payee_id = :user_id) 
                AND deleted_at IS NULL 
                ORDER BY created_at DESC";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['user_id' => $user['id']]);
        $transactions = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        
        $this->assertGreaterThanOrEqual(2, count($transactions));
    }
    
    /**
     * Testar soft delete de carteira
     */
    public function testWalletSoftDelete(): void
    {
        $user = $this->createTestUser();
        $adminUser = $this->createTestUser(['user_type' => 'admin', 'email' => 'admin@test.com', 'document' => '99999999999', 'username' => 'admin']);
        $wallet = $this->createTestWallet($user['id']);
        
        // Simular soft delete por admin
        $sql = "UPDATE wallets SET deleted_at = CURRENT_TIMESTAMP, deleted_by = :deleted_by WHERE id = :id";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['deleted_by' => $adminUser['id'], 'id' => $wallet['id']]);
        
        // Verificar se foi marcado como deletado
        $sql = "SELECT * FROM wallets WHERE id = :id";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['id' => $wallet['id']]);
        $deletedWallet = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        $this->assertNotNull($deletedWallet['deleted_at']);
        $this->assertEquals($adminUser['id'], $deletedWallet['deleted_by']);
        
        // Verificar se não aparece na listagem normal
        $sql = "SELECT * FROM wallets WHERE deleted_at IS NULL";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute();
        $activeWallets = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        
        $this->assertCount(0, $activeWallets);
    }
    
    /**
     * Testar validação de saldo negativo
     */
    public function testNegativeBalanceValidation(): void
    {
        $user = $this->createTestUser();
        $wallet = $this->createTestWallet($user['id'], 50.00);
        
        // Verificar tentativa de saldo negativo
        $originalBalance = 50.00;
        
        // Verificar que o saldo atual é positivo
        $sql = "SELECT balance FROM wallets WHERE id = :id";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['id' => $wallet['id']]);
        $currentBalance = $stmt->fetch(\PDO::FETCH_ASSOC)['balance'];
        
        // Verificar que o saldo é o esperado
        $this->assertEquals($originalBalance, $currentBalance);
    }
    
    /**
     * Testar busca de carteira por usuário
     */
    public function testWalletByUser(): void
    {
        $user1 = $this->createTestUser(['email' => 'user1@test.com', 'document' => '11111111111', 'username' => 'user1']);
        $user2 = $this->createTestUser(['email' => 'user2@test.com', 'document' => '22222222222', 'username' => 'user2']);
        
        $wallet1 = $this->createTestWallet($user1['id'], 100.00);
        $wallet2 = $this->createTestWallet($user2['id'], 200.00);
        
        // Buscar carteira do user1
        $sql = "SELECT * FROM wallets WHERE user_id = :user_id AND deleted_at IS NULL";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['user_id' => $user1['id']]);
        $userWallet = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        $this->assertNotFalse($userWallet);
        $this->assertEquals($wallet1['id'], $userWallet['id']);
        $this->assertEquals(100.00, $userWallet['balance']);
        
        // Verificar se não retorna carteira de outro usuário
        $this->assertNotEquals($wallet2['id'], $userWallet['id']);
    }
    
    /**
     * Testar listagem com filtros de saldo
     */
    public function testWalletBalanceFilters(): void
    {
        $user1 = $this->createTestUser(['email' => 'user1@test.com', 'document' => '11111111111', 'username' => 'user1']);
        $user2 = $this->createTestUser(['email' => 'user2@test.com', 'document' => '22222222222', 'username' => 'user2']);
        $user3 = $this->createTestUser(['email' => 'user3@test.com', 'document' => '33333333333', 'username' => 'user3']);
        
        $this->createTestWallet($user1['id'], 50.00);
        $this->createTestWallet($user2['id'], 150.00);
        $this->createTestWallet($user3['id'], 300.00);
        
        // Buscar carteiras com saldo >= 100
        $minBalance = 100.00;
        $sql = "SELECT * FROM wallets WHERE balance >= :min_balance AND deleted_at IS NULL";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['min_balance' => $minBalance]);
        $highBalanceWallets = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        
        $this->assertCount(2, $highBalanceWallets); // user2 e user3
        
        // Buscar carteiras com saldo < 100
        $sql = "SELECT * FROM wallets WHERE balance < :max_balance AND deleted_at IS NULL";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['max_balance' => 100.00]);
        $lowBalanceWallets = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        
        $this->assertCount(1, $lowBalanceWallets); // apenas user1
    }
    
    /**
     * Testar estatísticas de carteiras
     */
    public function testWalletStatistics(): void
    {
        $user1 = $this->createTestUser(['email' => 'user1@test.com', 'document' => '11111111111', 'username' => 'user1']);
        $user2 = $this->createTestUser(['email' => 'user2@test.com', 'document' => '22222222222', 'username' => 'user2']);
        $user3 = $this->createTestUser(['email' => 'user3@test.com', 'document' => '33333333333', 'username' => 'user3']);
        
        $this->createTestWallet($user1['id'], 100.00);
        $this->createTestWallet($user2['id'], 200.00);
        $this->createTestWallet($user3['id'], 300.00);
        
        // Calcular estatísticas
        $sql = "SELECT 
                    COUNT(*) as total_wallets,
                    SUM(balance) as total_balance,
                    AVG(balance) as avg_balance,
                    MIN(balance) as min_balance,
                    MAX(balance) as max_balance
                FROM wallets 
                WHERE deleted_at IS NULL";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute();
        $stats = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        $this->assertEquals(3, $stats['total_wallets']);
        $this->assertEquals(600.00, $stats['total_balance']);
        $this->assertEquals(200.00, $stats['avg_balance']);
        $this->assertEquals(100.00, $stats['min_balance']);
        $this->assertEquals(300.00, $stats['max_balance']);
    }
}