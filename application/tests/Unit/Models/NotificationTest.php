<?php

namespace Tests\Unit\Models;

use Tests\TestCase;

/**
 * Testes para o modelo Notification
 */
class NotificationTest extends TestCase
{
    /**
     * Testar criação de notificação
     */
    public function testCreateNotification(): void
    {
        $user = $this->createTestUser();
        
        $notificationData = [
            'user_id' => $user['id'],
            'notification_type' => 'account_created',
            'title' => 'Conta Criada',
            'message' => 'Sua conta foi criada com sucesso!',
            'sent_via' => 'email',
            'status' => 'pending'
        ];
        
        $sql = "INSERT INTO notifications (user_id, notification_type, title, message, sent_via, status) 
                VALUES (:user_id, :notification_type, :title, :message, :sent_via, :status)";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute($notificationData);
        
        $notificationId = $this->getConnection()->lastInsertId();
        
        // Verificar se a notificação foi criada
        $sql = "SELECT * FROM notifications WHERE id = :id";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['id' => $notificationId]);
        $result = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        $this->assertNotFalse($result);
        $this->assertEquals($user['id'], $result['user_id']);
        $this->assertEquals('account_created', $result['notification_type']);
        $this->assertEquals('Conta Criada', $result['title']);
        $this->assertEquals('pending', $result['status']);
    }
    
    /**
     * Testar busca de notificações por usuário
     */
    public function testFindByUserId(): void
    {
        $user1 = $this->createTestUser(['email' => 'user1@test.com', 'document' => '11111111111', 'username' => 'user1']);
        $user2 = $this->createTestUser(['email' => 'user2@test.com', 'document' => '22222222222', 'username' => 'user2']);
        
        // Criar notificações para user1
        $this->createNotification($user1['id'], 'account_created');
        $this->createNotification($user1['id'], 'login_alert');
        
        // Criar notificação para user2
        $this->createNotification($user2['id'], 'account_created');
        
        // Buscar notificações do user1
        $sql = "SELECT * FROM notifications WHERE user_id = :user_id";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['user_id' => $user1['id']]);
        $results = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        
        $this->assertCount(2, $results);
        
        foreach ($results as $result) {
            $this->assertEquals($user1['id'], $result['user_id']);
        }
    }
    
    /**
     * Testar busca por tipo de notificação
     */
    public function testFindByType(): void
    {
        $user1 = $this->createTestUser(['email' => 'user1@test.com', 'document' => '11111111111', 'username' => 'user1']);
        $user2 = $this->createTestUser(['email' => 'user2@test.com', 'document' => '22222222222', 'username' => 'user2']);
        
        // Criar diferentes tipos de notificações
        $this->createNotification($user1['id'], 'transaction_sent');
        $this->createNotification($user2['id'], 'transaction_sent');
        $this->createNotification($user1['id'], 'account_created');
        
        // Buscar notificações de transação enviada
        $sql = "SELECT * FROM notifications WHERE notification_type = :type";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['type' => 'transaction_sent']);
        $results = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        
        $this->assertCount(2, $results);
        
        foreach ($results as $result) {
            $this->assertEquals('transaction_sent', $result['notification_type']);
        }
    }
    
    /**
     * Testar busca por status
     */
    public function testFindByStatus(): void
    {
        $user = $this->createTestUser();
        
        // Criar notificações com diferentes status
        $this->createNotification($user['id'], 'account_created', 'pending');
        $this->createNotification($user['id'], 'login_alert', 'sent');
        $this->createNotification($user['id'], 'password_changed', 'pending');
        
        // Buscar notificações pendentes
        $sql = "SELECT * FROM notifications WHERE status = :status";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['status' => 'pending']);
        $results = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        
        $this->assertCount(2, $results);
        
        foreach ($results as $result) {
            $this->assertEquals('pending', $result['status']);
        }
    }
    
    /**
     * Testar marcar notificação como lida
     */
    public function testMarkAsRead(): void
    {
        $user = $this->createTestUser();
        $notificationId = $this->createNotification($user['id'], 'account_created');
        
        // Marcar como lida
        $sql = "UPDATE notifications SET read_at = CURRENT_TIMESTAMP, status = 'read' WHERE id = :id";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['id' => $notificationId]);
        
        // Verificar se foi marcada como lida
        $sql = "SELECT * FROM notifications WHERE id = :id";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['id' => $notificationId]);
        $result = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        $this->assertEquals('read', $result['status']);
        $this->assertNotNull($result['read_at']);
    }
    
    /**
     * Testar busca de notificações não lidas
     */
    public function testFindUnreadByUserId(): void
    {
        $user = $this->createTestUser();
        
        // Criar notificações
        $notification1 = $this->createNotification($user['id'], 'account_created');
        $notification2 = $this->createNotification($user['id'], 'login_alert');
        $notification3 = $this->createNotification($user['id'], 'password_changed');
        
        // Marcar uma como lida
        $sql = "UPDATE notifications SET read_at = CURRENT_TIMESTAMP, status = 'read' WHERE id = :id";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['id' => $notification2]);
        
        // Buscar não lidas
        $sql = "SELECT * FROM notifications WHERE user_id = :user_id AND read_at IS NULL";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['user_id' => $user['id']]);
        $results = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        
        $this->assertCount(2, $results);
        
        foreach ($results as $result) {
            $this->assertNull($result['read_at']);
        }
    }
    
    /**
     * Testar incremento do contador de retry
     */
    public function testIncrementRetry(): void
    {
        $user = $this->createTestUser();
        $notificationId = $this->createNotification($user['id'], 'account_created');
        
        // Incrementar retry count
        $sql = "UPDATE notifications SET retry_count = retry_count + 1 WHERE id = :id";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['id' => $notificationId]);
        
        // Verificar se o contador foi incrementado
        $sql = "SELECT retry_count FROM notifications WHERE id = :id";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['id' => $notificationId]);
        $result = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        $this->assertEquals(1, $result['retry_count']);
    }
    
    /**
     * Testar notificação vinculada a transação
     */
    public function testNotificationWithTransaction(): void
    {
        $sender = $this->createTestUser(['email' => 'sender@test.com', 'document' => '11111111111', 'username' => 'sender']);
        $receiver = $this->createTestUser(['email' => 'receiver@test.com', 'document' => '22222222222', 'username' => 'receiver']);
        
        $transaction = $this->createTestTransaction($sender['id'], [
            'payee_id' => $receiver['id']
        ]);
        
        // Criar notificação vinculada à transação
        $sql = "INSERT INTO notifications (user_id, transaction_id, notification_type, title, message, sent_via, status) 
                VALUES (:user_id, :transaction_id, :notification_type, :title, :message, :sent_via, :status)";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute([
            'user_id' => $sender['id'],
            'transaction_id' => $transaction['id'],
            'notification_type' => 'transaction_sent',
            'title' => 'Transação Enviada',
            'message' => 'Sua transação foi enviada',
            'sent_via' => 'email',
            'status' => 'pending'
        ]);
        
        $notificationId = $this->getConnection()->lastInsertId();
        
        // Verificar vinculação
        $sql = "SELECT * FROM notifications WHERE id = :id";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['id' => $notificationId]);
        $result = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        $this->assertEquals($transaction['id'], $result['transaction_id']);
        $this->assertEquals('transaction_sent', $result['notification_type']);
    }
    
    /**
     * Helper para criar notificação
     */
    private function createNotification(int $userId, string $type, string $status = 'pending'): int
    {
        $sql = "INSERT INTO notifications (user_id, notification_type, title, message, sent_via, status) 
                VALUES (:user_id, :notification_type, :title, :message, :sent_via, :status)";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute([
            'user_id' => $userId,
            'notification_type' => $type,
            'title' => ucfirst(str_replace('_', ' ', $type)),
            'message' => 'Mensagem de teste para ' . $type,
            'sent_via' => 'email',
            'status' => $status
        ]);
        
        return (int) $this->getConnection()->lastInsertId();
    }
}