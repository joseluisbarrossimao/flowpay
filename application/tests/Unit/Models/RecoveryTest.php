<?php

namespace Tests\Unit\Models;

use Tests\TestCase;

/**
 * Testes para o modelo Recovery
 */
class RecoveryTest extends TestCase
{
    /**
     * Testar criação de token de recuperação
     */
    public function testCreateRecoveryToken(): void
    {
        $user = $this->createTestUser();
        
        $tokenData = [
            'user_id' => $user['id'],
            'token' => 'recovery_token_123456',
            'recovery_type' => 'password',
            'expires_at' => date('Y-m-d H:i:s', strtotime('+1 hour'))
        ];
        
        $sql = "INSERT INTO recovery (user_id, token, recovery_type, expires_at) 
                VALUES (:user_id, :token, :recovery_type, :expires_at)";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute($tokenData);
        
        $recoveryId = $this->getConnection()->lastInsertId();
        
        // Verificar se o token foi criado
        $sql = "SELECT * FROM recovery WHERE id = :id";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['id' => $recoveryId]);
        $result = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        $this->assertNotFalse($result);
        $this->assertEquals($user['id'], $result['user_id']);
        $this->assertEquals('recovery_token_123456', $result['token']);
        $this->assertEquals('password', $result['recovery_type']);
        $this->assertNull($result['applied_at']);
    }
    
    /**
     * Testar busca de token válido
     */
    public function testFindValidToken(): void
    {
        $user = $this->createTestUser();
        
        $validToken = 'valid_token_123';
        $expiredToken = 'expired_token_456';
        $usedToken = 'used_token_789';
        
        // Criar token válido (não expirado, não usado)
        $this->createRecoveryToken($user['id'], $validToken, '+1 hour', null);
        
        // Criar token expirado
        $this->createRecoveryToken($user['id'], $expiredToken, '-1 hour', null);
        
        // Criar token usado
        $usedTokenId = $this->createRecoveryToken($user['id'], $usedToken, '+1 hour', null);
        $sql = "UPDATE recovery SET applied_at = :applied_at WHERE id = :id";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['id' => $usedTokenId, 'applied_at' => date('Y-m-d H:i:s')]);
        
        $currentTime = date('Y-m-d H:i:s');
        
        // Buscar token válido
        $sql = "SELECT * FROM recovery WHERE token = :token AND applied_at IS NULL AND expires_at > :current_time";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['token' => $validToken, 'current_time' => $currentTime]);
        $validResult = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        // Tentar buscar token expirado
        $stmt->execute(['token' => $expiredToken, 'current_time' => $currentTime]);
        $expiredResult = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        // Tentar buscar token usado
        $stmt->execute(['token' => $usedToken, 'current_time' => $currentTime]);
        $usedResult = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        $this->assertNotFalse($validResult);
        $this->assertEquals($validToken, $validResult['token']);
        $this->assertFalse($expiredResult);
        $this->assertFalse($usedResult);
    }
    
    /**
     * Testar unicidade do token
     */
    public function testUniqueToken(): void
    {
        $user1 = $this->createTestUser(['email' => 'user1@test.com', 'document' => '11111111111', 'username' => 'user1']);
        $user2 = $this->createTestUser(['email' => 'user2@test.com', 'document' => '22222222222', 'username' => 'user2']);
        
        $token = 'duplicate_token';
        
        // Criar primeiro token
        $this->createRecoveryToken($user1['id'], $token);
        
        // Tentar criar segundo token com mesmo valor
        $this->expectException(\PDOException::class);
        
        $sql = "INSERT INTO recovery (user_id, token, recovery_type, expires_at) 
                VALUES (:user_id, :token, :recovery_type, :expires_at)";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute([
            'user_id' => $user2['id'],
            'token' => $token,
            'recovery_type' => 'password',
            'expires_at' => date('Y-m-d H:i:s', strtotime('+1 hour'))
        ]);
    }
    
    /**
     * Testar aplicação do token
     */
    public function testApplyToken(): void
    {
        $user = $this->createTestUser();
        $token = 'apply_token_123';
        $tokenId = $this->createRecoveryToken($user['id'], $token);
        
        // Aplicar o token
        $sql = "UPDATE recovery SET applied_at = CURRENT_TIMESTAMP WHERE id = :id";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['id' => $tokenId]);
        
        // Verificar se foi aplicado
        $sql = "SELECT * FROM recovery WHERE id = :id";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['id' => $tokenId]);
        $result = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        $this->assertNotNull($result['applied_at']);
    }
    
    /**
     * Testar diferentes tipos de recuperação
     */
    public function testRecoveryTypes(): void
    {
        $user = $this->createTestUser();
        
        // Criar tokens para diferentes tipos
        $this->createRecoveryToken($user['id'], 'password_token', '+1 hour', null, 'password');
        $this->createRecoveryToken($user['id'], 'username_token', '+1 hour', null, 'username');
        $this->createRecoveryToken($user['id'], 'both_token', '+1 hour', null, 'both');
        
        // Buscar por tipo
        $sql = "SELECT * FROM recovery WHERE user_id = :user_id AND recovery_type = :type";
        $stmt = $this->getConnection()->prepare($sql);
        
        // Verificar tipo password
        $stmt->execute(['user_id' => $user['id'], 'type' => 'password']);
        $passwordResult = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        // Verificar tipo username
        $stmt->execute(['user_id' => $user['id'], 'type' => 'username']);
        $usernameResult = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        // Verificar tipo both
        $stmt->execute(['user_id' => $user['id'], 'type' => 'both']);
        $bothResult = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        $this->assertEquals('password', $passwordResult['recovery_type']);
        $this->assertEquals('username', $usernameResult['recovery_type']);
        $this->assertEquals('both', $bothResult['recovery_type']);
    }
    
    /**
     * Testar limpeza de tokens expirados
     */
    public function testCleanExpiredTokens(): void
    {
        $user = $this->createTestUser();
        
        // Criar tokens válidos e expirados
        $this->createRecoveryToken($user['id'], 'valid_token_1', '+1 hour');
        $this->createRecoveryToken($user['id'], 'expired_token_1', '-2 hours');
        $this->createRecoveryToken($user['id'], 'expired_token_2', '-1 day');
        $this->createRecoveryToken($user['id'], 'valid_token_2', '+30 minutes');
        
        // Contar tokens antes da limpeza
        $sql = "SELECT COUNT(*) as total FROM recovery WHERE user_id = :user_id";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['user_id' => $user['id']]);
        $beforeCount = $stmt->fetch(\PDO::FETCH_ASSOC)['total'];
        
        // Simular limpeza de tokens expirados
        $currentTime = date('Y-m-d H:i:s');
        $sql = "DELETE FROM recovery WHERE expires_at < :current_time";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['current_time' => $currentTime]);
        
        // Contar tokens após limpeza
        $sql = "SELECT COUNT(*) as total FROM recovery WHERE user_id = :user_id";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['user_id' => $user['id']]);
        $afterCount = $stmt->fetch(\PDO::FETCH_ASSOC)['total'];
        
        $this->assertEquals(4, $beforeCount);
        $this->assertEquals(2, $afterCount);
    }
    
    /**
     * Testar token com dados temporários
     */
    public function testTokenWithTempData(): void
    {
        $user = $this->createTestUser();
        
        $tokenData = [
            'user_id' => $user['id'],
            'token' => 'temp_data_token',
            'temp_password' => 'temp_password_123',
            'temp_user' => 'temp_username',
            'recovery_type' => 'both',
            'expires_at' => date('Y-m-d H:i:s', strtotime('+1 hour'))
        ];
        
        $sql = "INSERT INTO recovery (user_id, token, temp_password, temp_user, recovery_type, expires_at) 
                VALUES (:user_id, :token, :temp_password, :temp_user, :recovery_type, :expires_at)";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute($tokenData);
        
        $tokenId = $this->getConnection()->lastInsertId();
        
        // Verificar dados temporários
        $sql = "SELECT * FROM recovery WHERE id = :id";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['id' => $tokenId]);
        $result = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        $this->assertEquals('temp_password_123', $result['temp_password']);
        $this->assertEquals('temp_username', $result['temp_user']);
        $this->assertEquals('both', $result['recovery_type']);
    }
    
    /**
     * Helper para criar token de recuperação
     */
    private function createRecoveryToken(
        int $userId, 
        string $token, 
        string $expiresOffset = '+1 hour',
        ?string $appliedAt = null,
        string $recoveryType = 'password'
    ): int {
        $sql = "INSERT INTO recovery (user_id, token, recovery_type, expires_at, applied_at) 
                VALUES (:user_id, :token, :recovery_type, :expires_at, :applied_at)";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute([
            'user_id' => $userId,
            'token' => $token,
            'recovery_type' => $recoveryType,
            'expires_at' => date('Y-m-d H:i:s', strtotime($expiresOffset)),
            'applied_at' => $appliedAt
        ]);
        
        return (int) $this->getConnection()->lastInsertId();
    }
}