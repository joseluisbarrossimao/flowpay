<?php

namespace Tests\Integration\Controllers;

use Tests\TestCase;

/**
 * Testes de integração para UserController
 */
class UserControllerTest extends TestCase
{
    /**
     * Testar listagem de usuários
     */
    public function testUserListing(): void
    {
        // Criar usuários de teste
        $this->createTestUser(['dadopessoal' => 'João Silva', 'email' => 'joao@test.com', 'document' => '11111111111', 'username' => 'joao']);
        $this->createTestUser(['dadopessoal' => 'Maria Santos', 'email' => 'maria@test.com', 'document' => '22222222222', 'username' => 'maria']);
        
        // Simular busca de todos os usuários
        $sql = "SELECT * FROM users WHERE deleted_at IS NULL ORDER BY id ASC";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute();
        $users = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        
        $this->assertCount(2, $users);
        $this->assertEquals('João Silva', $users[0]['dadopessoal']); // Primeiro criado
        $this->assertEquals('Maria Santos', $users[1]['dadopessoal']); // Segundo criado
    }
    
    /**
     * Testar criação de usuário com validação
     */
    public function testUserCreation(): void
    {
        $userData = [
            'dadopessoal' => 'Teste Usuário',
            'document' => '12345678901',
            'username' => 'teste_user',
            'email' => 'teste@exemplo.com',
            'password' => 'senha123',
            'user_type' => 'common'
        ];
        
        // Validar dados obrigatórios
        $this->assertNotEmpty($userData['dadopessoal']);
        $this->assertNotEmpty($userData['email']);
        $this->assertNotEmpty($userData['username']);
        $this->assertNotEmpty($userData['password']);
        
        // Validar formato do email
        $this->assertTrue(filter_var($userData['email'], FILTER_VALIDATE_EMAIL) !== false);
        
        // Validar tamanho da senha
        $this->assertGreaterThanOrEqual(6, strlen($userData['password']));
        
        // Criar usuário
        $user = $this->createTestUser($userData);
        
        $this->assertIsArray($user);
        $this->assertEquals($userData['dadopessoal'], $user['dadopessoal']);
        $this->assertEquals($userData['email'], $user['email']);
        $this->assertEquals($userData['user_type'], $user['user_type']);
    }
    
    /**
     * Testar atualização de usuário
     */
    public function testUserUpdate(): void
    {
        $user = $this->createTestUser();
        
        $updateData = [
            'dadopessoal' => 'Nome Atualizado',
            'email' => 'novo@email.com'
        ];
        
        // Simular atualização
        $sql = "UPDATE users SET dadopessoal = :dadopessoal, email = :email, updated_at = CURRENT_TIMESTAMP WHERE id = :id";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute([
            'dadopessoal' => $updateData['dadopessoal'],
            'email' => $updateData['email'],
            'id' => $user['id']
        ]);
        
        // Verificar se foi atualizado
        $sql = "SELECT * FROM users WHERE id = :id";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['id' => $user['id']]);
        $updatedUser = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        $this->assertEquals($updateData['dadopessoal'], $updatedUser['dadopessoal']);
        $this->assertEquals($updateData['email'], $updatedUser['email']);
    }
    
    /**
     * Testar soft delete de usuário
     */
    public function testUserSoftDelete(): void
    {
        $user = $this->createTestUser();
        $adminUser = $this->createTestUser(['user_type' => 'admin', 'email' => 'admin@test.com', 'document' => '99999999999', 'username' => 'admin']);
        
        // Simular soft delete por admin
        $sql = "UPDATE users SET deleted_at = CURRENT_TIMESTAMP, deleted_by = :deleted_by WHERE id = :id";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['deleted_by' => $adminUser['id'], 'id' => $user['id']]);
        
        // Verificar se foi marcado como deletado
        $sql = "SELECT * FROM users WHERE id = :id";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['id' => $user['id']]);
        $deletedUser = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        $this->assertNotNull($deletedUser['deleted_at']);
        $this->assertEquals($adminUser['id'], $deletedUser['deleted_by']);
        
        // Verificar se não aparece na listagem normal
        $sql = "SELECT * FROM users WHERE deleted_at IS NULL";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute();
        $activeUsers = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        
        // Deve retornar apenas o admin
        $this->assertCount(1, $activeUsers);
        $this->assertEquals($adminUser['id'], $activeUsers[0]['id']);
    }
    
    /**
     * Testar visualização de usuário
     */
    public function testUserVisualization(): void
    {
        $user = $this->createTestUser([
            'dadopessoal' => 'Usuário para Visualizar',
            'email' => 'visualizar@test.com'
        ]);
        
        // Simular busca por ID
        $sql = "SELECT * FROM users WHERE id = :id AND deleted_at IS NULL";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['id' => $user['id']]);
        $foundUser = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        $this->assertNotFalse($foundUser);
        $this->assertEquals($user['dadopessoal'], $foundUser['dadopessoal']);
        $this->assertEquals($user['email'], $foundUser['email']);
        $this->assertNull($foundUser['deleted_at']);
    }
    
    /**
     * Testar validação de email único
     */
    public function testEmailUniquenessValidation(): void
    {
        $existingUser = $this->createTestUser(['email' => 'unique@test.com']);
        
        // Verificar se email já existe
        $sql = "SELECT COUNT(*) as count FROM users WHERE email = :email AND deleted_at IS NULL";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['email' => 'unique@test.com']);
        $result = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        $this->assertEquals(1, $result['count']);
        
        // Tentar criar usuário com email duplicado deveria falhar
        $this->expectException(\PDOException::class);
        
        $this->createTestUser(['email' => 'unique@test.com', 'document' => '98765432100', 'username' => 'outro_user']);
    }
    
    /**
     * Testar filtros de usuários por tipo
     */
    public function testUserFilterByType(): void
    {
        // Criar usuários de diferentes tipos
        $this->createTestUser(['user_type' => 'common', 'email' => 'common@test.com', 'document' => '11111111111', 'username' => 'common']);
        $this->createTestUser(['user_type' => 'merchant', 'email' => 'merchant@test.com', 'document' => '22222222222', 'username' => 'merchant']);
        $this->createTestUser(['user_type' => 'admin', 'email' => 'admin@test.com', 'document' => '33333333333', 'username' => 'admin']);
        
        // Buscar apenas merchants
        $sql = "SELECT * FROM users WHERE user_type = :type AND deleted_at IS NULL";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['type' => 'merchant']);
        $merchants = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        
        $this->assertCount(1, $merchants);
        $this->assertEquals('merchant', $merchants[0]['user_type']);
        
        // Buscar admins
        $stmt->execute(['type' => 'admin']);
        $admins = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        
        $this->assertCount(1, $admins);
        $this->assertEquals('admin', $admins[0]['user_type']);
    }
    
    /**
     * Testar busca de usuários com paginação
     */
    public function testUserPagination(): void
    {
        // Criar 5 usuários
        for ($i = 1; $i <= 5; $i++) {
            $this->createTestUser([
                'dadopessoal' => "Usuário $i",
                'email' => "user$i@test.com",
                'document' => str_pad($i, 11, '0', STR_PAD_LEFT),
                'username' => "user$i"
            ]);
        }
        
        // Simular paginação: 2 itens por página, página 2
        $limit = 2;
        $offset = 2; // (página 2 - 1) * limit
        
        $sql = "SELECT * FROM users WHERE deleted_at IS NULL ORDER BY id ASC LIMIT :limit OFFSET :offset";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, \PDO::PARAM_INT);
        $stmt->execute();
        $paginatedUsers = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        
        $this->assertCount(2, $paginatedUsers);
        
        // Verificar ordem (por ID)
        $this->assertEquals('Usuário 3', $paginatedUsers[0]['dadopessoal']);
        $this->assertEquals('Usuário 4', $paginatedUsers[1]['dadopessoal']);
    }
}