<?php

namespace Tests\Unit\Models;

use Tests\TestCase;

/**
 * Testes para o modelo Wallet
 */
class WalletTest extends TestCase
{
    /**
     * Testar criação de carteira
     */
    public function testCreateWallet(): void
    {
        $user = $this->createTestUser();
        $wallet = $this->createTestWallet($user['id'], 500.00);
        
        $this->assertIsArray($wallet);
        $this->assertEquals($user['id'], $wallet['user_id']);
        $this->assertEquals(500.00, $wallet['balance']);
        $this->assertArrayHasKey('id', $wallet);
    }
    
    /**
     * Testar busca de carteira por usuário
     */
    public function testFindByUserId(): void
    {
        $user = $this->createTestUser();
        $wallet = $this->createTestWallet($user['id'], 250.75);
        
        $sql = "SELECT * FROM wallets WHERE user_id = :user_id";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['user_id' => $user['id']]);
        $result = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        $this->assertNotFalse($result);
        $this->assertEquals($user['id'], $result['user_id']);
        $this->assertEquals(250.75, $result['balance']);
    }
    
    /**
     * Testar atualização de saldo
     */
    public function testUpdateBalance(): void
    {
        $user = $this->createTestUser();
        $wallet = $this->createTestWallet($user['id'], 100.00);
        
        $newBalance = 350.25;
        $sql = "UPDATE wallets SET balance = :balance, updated_at = CURRENT_TIMESTAMP WHERE user_id = :user_id";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['balance' => $newBalance, 'user_id' => $user['id']]);
        
        // Verificar se o saldo foi atualizado
        $sql = "SELECT balance FROM wallets WHERE user_id = :user_id";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['user_id' => $user['id']]);
        $result = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        $this->assertEquals($newBalance, $result['balance']);
    }
    
    /**
     * Testar busca por saldo mínimo
     */
    public function testFindByMinimumBalance(): void
    {
        // Criar carteiras com saldos diferentes
        $user1 = $this->createTestUser(['email' => 'user1@test.com', 'document' => '11111111111', 'username' => 'user1']);
        $user2 = $this->createTestUser(['email' => 'user2@test.com', 'document' => '22222222222', 'username' => 'user2']);
        $user3 = $this->createTestUser(['email' => 'user3@test.com', 'document' => '33333333333', 'username' => 'user3']);
        
        $this->createTestWallet($user1['id'], 50.00);
        $this->createTestWallet($user2['id'], 200.00);
        $this->createTestWallet($user3['id'], 1000.00);
        
        // Buscar carteiras com saldo >= 150
        $sql = "SELECT * FROM wallets WHERE balance >= :min_balance";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['min_balance' => 150.00]);
        $results = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        
        $this->assertCount(2, $results);
        
        foreach ($results as $result) {
            $this->assertGreaterThanOrEqual(150.00, $result['balance']);
        }
    }
    
    /**
     * Testar unicidade de carteira por usuário
     */
    public function testUniqueUserWallet(): void
    {
        $user = $this->createTestUser();
        
        // Criar primeira carteira
        $this->createTestWallet($user['id'], 100.00);
        
        // Verificar se já existe carteira para o usuário
        $sql = "SELECT COUNT(*) as count FROM wallets WHERE user_id = :user_id";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['user_id' => $user['id']]);
        $count = $stmt->fetch(\PDO::FETCH_ASSOC)['count'];
        
        $this->assertEquals(1, $count);
    }
    
    /**
     * Testar validação de saldo negativo
     */
    public function testNegativeBalance(): void
    {
        $user = $this->createTestUser();
        $wallet = $this->createTestWallet($user['id'], 100.00);
        
        // Simular operação que resultaria em saldo negativo
        $newBalance = -50.00;
        $sql = "UPDATE wallets SET balance = :balance WHERE user_id = :user_id";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['balance' => $newBalance, 'user_id' => $user['id']]);
        
        // Verificar se o saldo negativo foi permitido (para testes de validação)
        $sql = "SELECT balance FROM wallets WHERE user_id = :user_id";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['user_id' => $user['id']]);
        $result = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        $this->assertEquals($newBalance, $result['balance']);
    }
    
    /**
     * Testar histórico de mudanças de saldo
     */
    public function testBalanceChangeHistory(): void
    {
        $admin = $this->createTestUser(['user_type' => 'admin', 'email' => 'admin@test.com', 'document' => '99999999999', 'username' => 'admin']);
        $user = $this->createTestUser();
        $wallet = $this->createTestWallet($user['id'], 100.00);
        
        // Simular mudança de saldo
        $sql = "UPDATE wallets SET balance = :balance, updated_by = :updated_by WHERE user_id = :user_id";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute([
            'balance' => 200.00,
            'updated_by' => $admin['id'],
            'user_id' => $user['id']
        ]);
        
        // Verificar se o saldo foi alterado
        $sql = "SELECT * FROM wallets WHERE user_id = :user_id";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['user_id' => $user['id']]);
        $result = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        $this->assertEquals(200.00, $result['balance']);
        $this->assertEquals($admin['id'], $result['updated_by']);
        $this->assertNotNull($result['updated_at']);
    }
}