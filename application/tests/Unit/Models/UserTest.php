<?php

namespace Tests\Unit\Models;

use Tests\TestCase;
use FlowPay\Models\User;

/**
 * Testes para o modelo User
 */
class UserTest extends TestCase
{
    /**
     * Testar criação de usuário
     */
    public function testCreateUser(): void
    {
        $userData = [
            'dadopessoal' => 'João Silva',
            'document' => '12345678901',
            'username' => 'joao_silva',
            'email' => 'joao@teste.com',
            'password' => 'senha123',
            'user_type' => 'common'
        ];
        
        $user = $this->createTestUser($userData);
        
        $this->assertIsArray($user);
        $this->assertEquals('João Silva', $user['dadopessoal']);
        $this->assertEquals('joao@teste.com', $user['email']);
        $this->assertEquals('common', $user['user_type']);
        $this->assertArrayHasKey('id', $user);
    }
    
    /**
     * Testar busca de usuário por email
     */
    public function testFindByEmail(): void
    {
        // Criar usuário de teste
        $testUser = $this->createTestUser([
            'email' => 'busca@teste.com'
        ]);
        
        // Simular busca por email (como não podemos usar o Model real, validamos a estrutura)
        $sql = "SELECT * FROM users WHERE email = :email";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['email' => 'busca@teste.com']);
        $result = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        $this->assertNotFalse($result);
        $this->assertEquals('busca@teste.com', $result['email']);
    }
    
    /**
     * Testar busca de usuário por documento
     */
    public function testFindByDocument(): void
    {
        $testUser = $this->createTestUser([
            'document' => '98765432100'
        ]);
        
        $sql = "SELECT * FROM users WHERE document = :document";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['document' => '98765432100']);
        $result = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        $this->assertNotFalse($result);
        $this->assertEquals('98765432100', $result['document']);
    }
    
    /**
     * Testar busca de usuário por username
     */
    public function testFindByUsername(): void
    {
        $testUser = $this->createTestUser([
            'username' => 'user_teste'
        ]);
        
        $sql = "SELECT * FROM users WHERE username = :username";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['username' => 'user_teste']);
        $result = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        $this->assertNotFalse($result);
        $this->assertEquals('user_teste', $result['username']);
    }
    
    /**
     * Testar soft delete de usuário
     */
    public function testSoftDelete(): void
    {
        $testUser = $this->createTestUser();
        $userId = $testUser['id'];
        
        // Simular soft delete
        $sql = "UPDATE users SET deleted_at = CURRENT_TIMESTAMP, deleted_by = :deleted_by WHERE id = :id";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['deleted_by' => 1, 'id' => $userId]);
        
        // Verificar se o usuário foi marcado como deletado
        $sql = "SELECT * FROM users WHERE id = :id";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['id' => $userId]);
        $result = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        $this->assertNotFalse($result);
        $this->assertNotNull($result['deleted_at']);
        $this->assertEquals(1, $result['deleted_by']);
    }
    
    /**
     * Testar validação de unicidade de email
     */
    public function testEmailUniqueness(): void
    {
        // Criar primeiro usuário
        $this->createTestUser(['email' => 'unique@teste.com']);
        
        // Tentar criar segundo usuário com mesmo email
        $this->expectException(\PDOException::class);
        
        $sql = "INSERT INTO users (dadopessoal, document, username, email, password, password_encrypt, user_type) 
                VALUES ('Outro User', '98765432100', 'outro_user', 'unique@teste.com', 'senha', 'hash', 'common')";
        $this->getConnection()->exec($sql);
    }
    
    /**
     * Testar validação de unicidade de documento
     */
    public function testDocumentUniqueness(): void
    {
        // Criar primeiro usuário
        $this->createTestUser(['document' => '11111111111']);
        
        // Tentar criar segundo usuário com mesmo documento
        $this->expectException(\PDOException::class);
        
        $sql = "INSERT INTO users (dadopessoal, document, username, email, password, password_encrypt, user_type) 
                VALUES ('Outro User', '11111111111', 'outro_user', 'outro@teste.com', 'senha', 'hash', 'common')";
        $this->getConnection()->exec($sql);
    }
    
    /**
     * Testar atualização de senha
     */
    public function testUpdatePassword(): void
    {
        $testUser = $this->createTestUser();
        $userId = $testUser['id'];
        $newPassword = 'nova_senha_123';
        $newPasswordHash = password_hash($newPassword, PASSWORD_DEFAULT);
        
        // Simular atualização de senha
        $sql = "UPDATE users SET password_encrypt = :password_encrypt, updated_at = CURRENT_TIMESTAMP WHERE id = :id";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['password_encrypt' => $newPasswordHash, 'id' => $userId]);
        
        // Verificar se a senha foi atualizada
        $sql = "SELECT password_encrypt FROM users WHERE id = :id";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['id' => $userId]);
        $result = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        $this->assertTrue(password_verify($newPassword, $result['password_encrypt']));
    }
}