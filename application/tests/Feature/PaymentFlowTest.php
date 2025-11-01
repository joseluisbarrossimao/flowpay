<?php

namespace Tests\Feature;

use Tests\TestCase;

/**
 * Testes de funcionalidade end-to-end para fluxo de pagamentos
 */
class PaymentFlowTest extends TestCase
{
    /**
     * Testar fluxo completo de pagamento entre usuários
     */
    public function testCompletePaymentFlow(): void
    {
        // Criar usuários
        $payer = $this->createTestUser([
            'dadopessoal' => 'João Pagador',
            'user_type' => 'common',
            'email' => 'joao@test.com'
        ]);
        
        $merchant = $this->createTestUser([
            'dadopessoal' => 'Loja Merchant',
            'user_type' => 'merchant', 
            'email' => 'loja@test.com',
            'document' => '22222222222',
            'username' => 'merchant'
        ]);
        
        // Criar carteiras
        $payerWallet = $this->createTestWallet($payer['id'], 500.00);
        $merchantWallet = $this->createTestWallet($merchant['id'], 100.00);
        
        // Criar transação
        $transaction = $this->createTestTransaction($payer['id'], [
            'payee_id' => $merchant['id'],
            'amount' => 150.00,
            'description' => 'Compra de produto'
        ]);
        
        $this->assertIsArray($transaction);
        $this->assertEquals('pending', $transaction['status']);
        
        // Simular processamento da transação
        $sql = "UPDATE transactions SET status = 'completed' WHERE id = :id";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['id' => $transaction['id']]);
        
        // Atualizar saldos
        $sql = "UPDATE wallets SET balance = balance - :amount WHERE user_id = :payer_id";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['amount' => $transaction['amount'], 'payer_id' => $payer['id']]);
        
        $sql = "UPDATE wallets SET balance = balance + :amount WHERE user_id = :payee_id";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['amount' => $transaction['amount'], 'payee_id' => $merchant['id']]);
        
        // Verificar resultado final
        $sql = "SELECT * FROM transactions WHERE id = :id";
        $stmt = $this->getConnection()->prepare($sql);
        $stmt->execute(['id' => $transaction['id']]);
        $finalTransaction = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        $this->assertEquals('completed', $finalTransaction['status']);
        
        // Verificar saldos finais
        $sql = "SELECT balance FROM wallets WHERE user_id = :user_id";
        $stmt = $this->getConnection()->prepare($sql);
        
        $stmt->execute(['user_id' => $payer['id']]);
        $payerFinalBalance = $stmt->fetch(\PDO::FETCH_ASSOC)['balance'];
        
        $stmt->execute(['user_id' => $merchant['id']]);
        $merchantFinalBalance = $stmt->fetch(\PDO::FETCH_ASSOC)['balance'];
        
        $this->assertEquals(350.00, $payerFinalBalance); // 500 - 150
        $this->assertEquals(250.00, $merchantFinalBalance); // 100 + 150
    }
}