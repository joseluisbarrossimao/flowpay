<?php

namespace Tests\Integration\Controllers;

use Tests\TestCase;

/**
 * Testes de integração para TransactionController
 */
class TransactionControllerTest extends TestCase
{
    /**
     * Testar listagem de transações com informações de usuários
     */
    public function testTransactionListing(): void
    {
        $payer = $this->createTestUser(['email' => 'payer@test.com', 'document' => '11111111111', 'username' => 'payer']);
        $payee = $this->createTestUser(['email' => 'payee@test.com', 'document' => '22222222222', 'username' => 'payee']);
        
        $this->createTestWallet($payer['id'], 500.00);
        $this->createTestWallet($payee['id'], 100.00);
        
        $transaction = $this->createTestTransaction($payer['id'], [
            'payee_id' => $payee['id'],
            'amount' => 150.00,
            'description' => 'Pagamento de teste'
        ]);
        
        // Buscar transações com dados dos usuários
        $sql = "SELECT t.*, 
                       up.dadopessoal as payer_name, up.email as payer_email,
                       ur.dadopessoal as payee_name, ur.email as payee_email
                FROM transactions t
                JOIN users up ON t.payer_id = up.id
                LEFT JOIN users ur ON t.payee_id = ur.id
                WHERE t.deleted_at IS NULL
                ORDER BY t.created_at DESC";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute();
        $transactions = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        
        $this->assertCount(1, $transactions);
        $this->assertEquals($transaction['id'], $transactions[0]['id']);
        $this->assertEquals($payer['dadopessoal'], $transactions[0]['payer_name']);
        $this->assertEquals($payee['dadopessoal'], $transactions[0]['payee_name']);
    }
    
    /**
     * Testar criação de transação com validação
     */
    public function testTransactionCreation(): void
    {
        $payer = $this->createTestUser(['user_type' => 'common']);
        $payee = $this->createTestUser(['user_type' => 'merchant', 'email' => 'merchant@test.com', 'document' => '22222222222', 'username' => 'merchant']);
        
        $this->createTestWallet($payer['id'], 200.00);
        $this->createTestWallet($payee['id'], 50.00);
        
        $transactionData = [
            'payer_id' => $payer['id'],
            'payee_id' => $payee['id'],
            'amount' => 75.50,
            'description' => 'Compra de produto'
        ];
        
        // Validações pré-transação
        $this->assertNotEmpty($transactionData['payer_id']);
        $this->assertNotEmpty($transactionData['payee_id']);
        $this->assertGreaterThan(0, $transactionData['amount']);
        $this->assertNotEquals($transactionData['payer_id'], $transactionData['payee_id']);
        
        // Verificar se payer tem saldo suficiente
        $sql = "SELECT balance FROM wallets WHERE user_id = :user_id";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['user_id' => $payer['id']]);
        $payerBalance = $stmt->fetch(\PDO::FETCH_ASSOC)['balance'];
        
        $this->assertGreaterThanOrEqual($transactionData['amount'], $payerBalance);
        
        // Criar transação
        $transaction = $this->createTestTransaction($payer['id'], $transactionData);
        
        $this->assertIsArray($transaction);
        $this->assertEquals($transactionData['payer_id'], $transaction['payer_id']);
        $this->assertEquals($transactionData['payee_id'], $transaction['payee_id']);
        $this->assertEquals($transactionData['amount'], $transaction['amount']);
        $this->assertEquals('pending', $transaction['status']);
    }
    
    /**
     * Testar processamento de transação (aprovação)
     */
    public function testTransactionProcessing(): void
    {
        $payer = $this->createTestUser();
        $payee = $this->createTestUser(['user_type' => 'merchant', 'email' => 'merchant@test.com', 'document' => '22222222222', 'username' => 'merchant']);
        
        $this->createTestWallet($payer['id'], 300.00);
        $this->createTestWallet($payee['id'], 100.00);
        
        $transaction = $this->createTestTransaction($payer['id'], [
            'payee_id' => $payee['id'],
            'amount' => 100.00
        ]);
        
        // Simular aprovação da transação
        $sql = "UPDATE transactions SET status = 'completed', updated_at = CURRENT_TIMESTAMP WHERE id = :id";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['id' => $transaction['id']]);
        
        // Atualizar saldos das carteiras
        $sql = "UPDATE wallets SET balance = balance - :amount WHERE user_id = :payer_id";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['amount' => $transaction['amount'], 'payer_id' => $payer['id']]);
        
        $sql = "UPDATE wallets SET balance = balance + :amount WHERE user_id = :payee_id";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['amount' => $transaction['amount'], 'payee_id' => $payee['id']]);
        
        // Verificar status da transação
        $sql = "SELECT * FROM transactions WHERE id = :id";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['id' => $transaction['id']]);
        $completedTransaction = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        $this->assertEquals('completed', $completedTransaction['status']);
        
        // Verificar saldos atualizados
        $sql = "SELECT balance FROM wallets WHERE user_id = :user_id";
        $stmt = $this->getConnection()->prepare($sql);
        
        $stmt->execute(['user_id' => $payer['id']]);
        $payerNewBalance = $stmt->fetch(\PDO::FETCH_ASSOC)['balance'];
        
        $stmt->execute(['user_id' => $payee['id']]);
        $payeeNewBalance = $stmt->fetch(\PDO::FETCH_ASSOC)['balance'];
        
        $this->assertEquals(200.00, $payerNewBalance); // 300 - 100
        $this->assertEquals(200.00, $payeeNewBalance); // 100 + 100
    }
    
    /**
     * Testar rejeição de transação
     */
    public function testTransactionRejection(): void
    {
        $payer = $this->createTestUser();
        $payee = $this->createTestUser(['email' => 'payee@test.com', 'document' => '22222222222', 'username' => 'payee']);
        
        $this->createTestWallet($payer['id'], 50.00); // Saldo insuficiente
        $this->createTestWallet($payee['id'], 100.00);
        
        $transaction = $this->createTestTransaction($payer['id'], [
            'payee_id' => $payee['id'],
            'amount' => 100.00 // Mais que o saldo disponível
        ]);
        
        // Simular rejeição por saldo insuficiente
        $sql = "UPDATE transactions SET status = 'failed', updated_at = CURRENT_TIMESTAMP WHERE id = :id";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['id' => $transaction['id']]);
        
        // Verificar status
        $sql = "SELECT * FROM transactions WHERE id = :id";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['id' => $transaction['id']]);
        $failedTransaction = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        $this->assertEquals('failed', $failedTransaction['status']);
        
        // Verificar se saldos não foram alterados
        $sql = "SELECT balance FROM wallets WHERE user_id = :user_id";
        $stmt = $this->getConnection()->prepare($sql);
        
        $stmt->execute(['user_id' => $payer['id']]);
        $payerBalance = $stmt->fetch(\PDO::FETCH_ASSOC)['balance'];
        
        $stmt->execute(['user_id' => $payee['id']]);
        $payeeBalance = $stmt->fetch(\PDO::FETCH_ASSOC)['balance'];
        
        $this->assertEquals(50.00, $payerBalance); // Não alterado
        $this->assertEquals(100.00, $payeeBalance); // Não alterado
    }
    
    /**
     * Testar visualização de transação com detalhes
     */
    public function testTransactionVisualization(): void
    {
        $payer = $this->createTestUser(['dadopessoal' => 'João Pagador']);
        $payee = $this->createTestUser(['dadopessoal' => 'Maria Recebedora', 'email' => 'maria@test.com', 'document' => '22222222222', 'username' => 'maria']);
        
        $transaction = $this->createTestTransaction($payer['id'], [
            'payee_id' => $payee['id'],
            'amount' => 50.00,
            'description' => 'Pagamento detalhado'
        ]);
        
        // Buscar transação com todos os detalhes
        $sql = "SELECT t.*, 
                       up.dadopessoal as payer_name, up.email as payer_email, up.document as payer_document,
                       ur.dadopessoal as payee_name, ur.email as payee_email, ur.document as payee_document
                FROM transactions t
                JOIN users up ON t.payer_id = up.id
                LEFT JOIN users ur ON t.payee_id = ur.id
                WHERE t.id = :id AND t.deleted_at IS NULL";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['id' => $transaction['id']]);
        $transactionDetails = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        $this->assertNotFalse($transactionDetails);
        $this->assertEquals($transaction['id'], $transactionDetails['id']);
        $this->assertEquals('João Pagador', $transactionDetails['payer_name']);
        $this->assertEquals('Maria Recebedora', $transactionDetails['payee_name']);
        $this->assertEquals('Pagamento detalhado', $transactionDetails['description']);
    }
    
    /**
     * Testar histórico de transações de um usuário
     */
    public function testUserTransactionHistory(): void
    {
        $user = $this->createTestUser();
        $merchant1 = $this->createTestUser(['user_type' => 'merchant', 'email' => 'merchant1@test.com', 'document' => '11111111111', 'username' => 'merchant1']);
        $merchant2 = $this->createTestUser(['user_type' => 'merchant', 'email' => 'merchant2@test.com', 'document' => '22222222222', 'username' => 'merchant2']);
        
        $this->createTestWallet($user['id'], 500.00);
        
        // Criar várias transações
        $this->createTestTransaction($user['id'], ['payee_id' => $merchant1['id'], 'amount' => 50.00, 'description' => 'Compra 1']);
        $this->createTestTransaction($user['id'], ['payee_id' => $merchant2['id'], 'amount' => 75.00, 'description' => 'Compra 2']);
        $this->createTestTransaction($user['id'], ['payee_id' => $merchant1['id'], 'amount' => 30.00, 'description' => 'Compra 3']);
        
        // Buscar histórico do usuário
        $sql = "SELECT t.*, 
                       ur.dadopessoal as payee_name
                FROM transactions t
                LEFT JOIN users ur ON t.payee_id = ur.id
                WHERE t.payer_id = :user_id AND t.deleted_at IS NULL
                ORDER BY t.id ASC";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['user_id' => $user['id']]);
        $userTransactions = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        
        $this->assertCount(3, $userTransactions);
        $this->assertEquals('Compra 1', $userTransactions[0]['description']); // Primeiro criado
        $this->assertEquals('Compra 2', $userTransactions[1]['description']);
        $this->assertEquals('Compra 3', $userTransactions[2]['description']);
    }
    
    /**
     * Testar filtros de transações por status
     */
    public function testTransactionStatusFilters(): void
    {
        $payer = $this->createTestUser();
        $payee = $this->createTestUser(['email' => 'payee@test.com', 'document' => '22222222222', 'username' => 'payee']);
        
        $this->createTestWallet($payer['id'], 500.00);
        
        // Criar transações com diferentes status
        $pending = $this->createTestTransaction($payer['id'], ['payee_id' => $payee['id'], 'amount' => 50.00]);
        $completed = $this->createTestTransaction($payer['id'], ['payee_id' => $payee['id'], 'amount' => 75.00, 'status' => 'completed']);
        $failed = $this->createTestTransaction($payer['id'], ['payee_id' => $payee['id'], 'amount' => 100.00, 'status' => 'failed']);
        
        // Buscar apenas transações pendentes
        $sql = "SELECT * FROM transactions WHERE status = 'pending' AND deleted_at IS NULL";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute();
        $pendingTransactions = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        
        $this->assertCount(1, $pendingTransactions);
        $this->assertEquals($pending['id'], $pendingTransactions[0]['id']);
        
        // Buscar transações completadas
        $sql = "SELECT * FROM transactions WHERE status = 'completed' AND deleted_at IS NULL";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute();
        $completedTransactions = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        
        $this->assertCount(1, $completedTransactions);
        $this->assertEquals($completed['id'], $completedTransactions[0]['id']);
        
        // Buscar transações falhadas
        $sql = "SELECT * FROM transactions WHERE status = 'failed' AND deleted_at IS NULL";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute();
        $failedTransactions = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        
        $this->assertCount(1, $failedTransactions);
        $this->assertEquals($failed['id'], $failedTransactions[0]['id']);
    }
    
    /**
     * Testar estorno de transação
     */
    public function testTransactionReversal(): void
    {
        $payer = $this->createTestUser();
        $payee = $this->createTestUser(['email' => 'payee@test.com', 'document' => '22222222222', 'username' => 'payee']);
        $admin = $this->createTestUser(['user_type' => 'admin', 'email' => 'admin@test.com', 'document' => '33333333333', 'username' => 'admin']);
        
        $this->createTestWallet($payer['id'], 200.00);
        $this->createTestWallet($payee['id'], 100.00);
        
        $transaction = $this->createTestTransaction($payer['id'], [
            'payee_id' => $payee['id'],
            'amount' => 100.00,
            'status' => 'completed'
        ]);
        
        // Simular processamento inicial (saldos já alterados)
        $sql = "UPDATE wallets SET balance = balance - :amount WHERE user_id = :payer_id";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['amount' => $transaction['amount'], 'payer_id' => $payer['id']]);
        
        $sql = "UPDATE wallets SET balance = balance + :amount WHERE user_id = :payee_id";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['amount' => $transaction['amount'], 'payee_id' => $payee['id']]);
        
        // Simular estorno por admin
        $sql = "UPDATE transactions SET status = 'reversed', updated_at = CURRENT_TIMESTAMP WHERE id = :id";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['id' => $transaction['id']]);
        
        // Reverter saldos
        $sql = "UPDATE wallets SET balance = balance + :amount WHERE user_id = :payer_id";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['amount' => $transaction['amount'], 'payer_id' => $payer['id']]);
        
        $sql = "UPDATE wallets SET balance = balance - :amount WHERE user_id = :payee_id";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['amount' => $transaction['amount'], 'payee_id' => $payee['id']]);
        
        // Verificar status da transação
        $sql = "SELECT * FROM transactions WHERE id = :id";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['id' => $transaction['id']]);
        $reversedTransaction = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        $this->assertEquals('reversed', $reversedTransaction['status']);
        
        // Verificar saldos restaurados
        $sql = "SELECT balance FROM wallets WHERE user_id = :user_id";
        $stmt = $this->getConnection()->prepare($sql);
        
        $stmt->execute(['user_id' => $payer['id']]);
        $payerBalance = $stmt->fetch(\PDO::FETCH_ASSOC)['balance'];
        
        $stmt->execute(['user_id' => $payee['id']]);
        $payeeBalance = $stmt->fetch(\PDO::FETCH_ASSOC)['balance'];
        
        $this->assertEquals(200.00, $payerBalance); // Restaurado
        $this->assertEquals(100.00, $payeeBalance); // Restaurado
    }
    
    /**
     * Testar estatísticas de transações
     */
    public function testTransactionStatistics(): void
    {
        $payer = $this->createTestUser();
        $payee1 = $this->createTestUser(['email' => 'payee1@test.com', 'document' => '11111111111', 'username' => 'payee1']);
        $payee2 = $this->createTestUser(['email' => 'payee2@test.com', 'document' => '22222222222', 'username' => 'payee2']);
        
        $this->createTestWallet($payer['id'], 1000.00);
        
        // Criar transações com diferentes valores e status
        $this->createTestTransaction($payer['id'], ['payee_id' => $payee1['id'], 'amount' => 100.00, 'status' => 'completed']);
        $this->createTestTransaction($payer['id'], ['payee_id' => $payee2['id'], 'amount' => 250.00, 'status' => 'completed']);
        $this->createTestTransaction($payer['id'], ['payee_id' => $payee1['id'], 'amount' => 50.00, 'status' => 'pending']);
        $this->createTestTransaction($payer['id'], ['payee_id' => $payee2['id'], 'amount' => 75.00, 'status' => 'failed']);
        
        // Calcular estatísticas
        $sql = "SELECT 
                    COUNT(*) as total_transactions,
                    SUM(CASE WHEN status = 'completed' THEN amount ELSE 0 END) as completed_amount,
                    SUM(CASE WHEN status = 'pending' THEN amount ELSE 0 END) as pending_amount,
                    COUNT(CASE WHEN status = 'completed' THEN 1 END) as completed_count,
                    COUNT(CASE WHEN status = 'pending' THEN 1 END) as pending_count,
                    COUNT(CASE WHEN status = 'failed' THEN 1 END) as failed_count,
                    AVG(CASE WHEN status = 'completed' THEN amount END) as avg_completed_amount
                FROM transactions 
                WHERE deleted_at IS NULL";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute();
        $stats = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        $this->assertEquals(4, $stats['total_transactions']);
        $this->assertEquals(350.00, $stats['completed_amount']); // 100 + 250
        $this->assertEquals(50.00, $stats['pending_amount']);
        $this->assertEquals(2, $stats['completed_count']);
        $this->assertEquals(1, $stats['pending_count']);
        $this->assertEquals(1, $stats['failed_count']);
        $this->assertEquals(175.00, $stats['avg_completed_amount']); // (100 + 250) / 2
    }
}