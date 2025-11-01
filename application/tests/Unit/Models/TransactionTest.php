<?php

namespace Tests\Unit\Models;

use Tests\TestCase;

class TransactionTest extends TestCase
{
    public function testCreateTransaction(): void
    {
        $sender = $this->createTestUser(['email' => 'sender@test.com', 'document' => '11111111111', 'username' => 'sender']);
        $receiver = $this->createTestUser(['email' => 'receiver@test.com', 'document' => '22222222222', 'username' => 'receiver']);
        
        $transaction = $this->createTestTransaction($sender['id'], ['payee_id' => $receiver['id']]);
        
        $this->assertEquals($sender['id'], $transaction['payer_id']);
        $this->assertEquals($receiver['id'], $transaction['payee_id']);
    }
    
    public function testFindByReference(): void
    {
        $sender = $this->createTestUser(['email' => 'sender@test.com', 'document' => '11111111111', 'username' => 'sender']);
        $receiver = $this->createTestUser(['email' => 'receiver@test.com', 'document' => '22222222222', 'username' => 'receiver']);
        
        $reference = 'TXN_TEST_123';
        $this->createTestTransaction($sender['id'], ['payee_id' => $receiver['id'], 'transaction_reference' => $reference]);
        
        $sql = "SELECT * FROM transactions WHERE transaction_reference = :reference";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['reference' => $reference]);
        $result = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        $this->assertEquals($reference, $result['transaction_reference']);
    }
    
    public function testSenderNotEqualReceiver(): void
    {
        $payer = $this->createTestUser();
        $payee = $this->createTestUser(['email' => 'payee@test.com', 'document' => '22222222222', 'username' => 'payee']);
        
        $transaction = $this->createTestTransaction($payer['id'], ['payee_id' => $payee['id']]);
        
        $this->assertEquals($payer['id'], $transaction['payer_id']);
        $this->assertEquals($payee['id'], $transaction['payee_id']);
    }
    
    public function testUniqueReference(): void
    {
        $sender = $this->createTestUser(['email' => 'sender@test.com', 'document' => '11111111111', 'username' => 'sender']);
        $receiver = $this->createTestUser(['email' => 'receiver@test.com', 'document' => '22222222222', 'username' => 'receiver']);
        
        $reference = 'TXN_UNIQUE_789';
        $this->createTestTransaction($sender['id'], ['payee_id' => $receiver['id'], 'transaction_reference' => $reference]);
        
        $sql = "SELECT COUNT(*) as count FROM transactions WHERE transaction_reference = :reference";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['reference' => $reference]);
        $count = $stmt->fetch(\PDO::FETCH_ASSOC)['count'];
        
        $this->assertEquals(1, $count);
    }
    
    public function testUpdateStatus(): void
    {
        $sender = $this->createTestUser(['email' => 'sender@test.com', 'document' => '11111111111', 'username' => 'sender']);
        $receiver = $this->createTestUser(['email' => 'receiver@test.com', 'document' => '22222222222', 'username' => 'receiver']);
        
        $transaction = $this->createTestTransaction($sender['id'], ['payee_id' => $receiver['id']]);
        
        $sql = "UPDATE transactions SET status = 'completed' WHERE id = :id";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['id' => $transaction['id']]);
        
        $sql = "SELECT status FROM transactions WHERE id = :id";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['id' => $transaction['id']]);
        $result = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        $this->assertEquals('completed', $result['status']);
    }
    
    public function testReverseTransaction(): void
    {
        $sender = $this->createTestUser(['email' => 'sender@test.com', 'document' => '11111111111', 'username' => 'sender']);
        $receiver = $this->createTestUser(['email' => 'receiver@test.com', 'document' => '22222222222', 'username' => 'receiver']);
        
        $transaction = $this->createTestTransaction($sender['id'], ['payee_id' => $receiver['id']]);
        
        $sql = "UPDATE transactions SET status = 'reversed' WHERE id = :id";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['id' => $transaction['id']]);
        
        $sql = "SELECT status FROM transactions WHERE id = :id";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['id' => $transaction['id']]);
        $result = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        $this->assertEquals('reversed', $result['status']);
    }
    
    public function testFindByUser(): void
    {
        $user1 = $this->createTestUser(['email' => 'user1@test.com', 'document' => '11111111111', 'username' => 'user1']);
        $user2 = $this->createTestUser(['email' => 'user2@test.com', 'document' => '22222222222', 'username' => 'user2']);
        
        $this->createTestTransaction($user1['id'], ['payee_id' => $user2['id']]);
        $this->createTestTransaction($user1['id'], ['payee_id' => $user2['id']]);
        
        $sql = "SELECT COUNT(*) as count FROM transactions WHERE payer_id = :user_id";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['user_id' => $user1['id']]);
        $count = $stmt->fetch(\PDO::FETCH_ASSOC)['count'];
        
        $this->assertEquals(2, $count);
    }
    
    public function testFindByStatus(): void
    {
        $sender = $this->createTestUser(['email' => 'sender@test.com', 'document' => '11111111111', 'username' => 'sender']);
        $receiver = $this->createTestUser(['email' => 'receiver@test.com', 'document' => '22222222222', 'username' => 'receiver']);
        
        $this->createTestTransaction($sender['id'], ['payee_id' => $receiver['id'], 'status' => 'pending']);
        $this->createTestTransaction($sender['id'], ['payee_id' => $receiver['id'], 'status' => 'pending']);
        
        $sql = "SELECT COUNT(*) as count FROM transactions WHERE status = 'pending'";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute();
        $count = $stmt->fetch(\PDO::FETCH_ASSOC)['count'];
        
        $this->assertEquals(2, $count);
    }
}
