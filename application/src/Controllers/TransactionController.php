<?php

namespace FlowPay\Controllers;

use FlowCore\Controller\Controller;
use FlowPay\Models\Transaction;
use FlowCore\View\View;

/**
 * TransactionController do FlowPay
 * Gerencia operações de transações do sistema de pagamentos
 */
class TransactionController extends Controller
{
    /**
     * Executa antes de cada ação do controller
     */
    public function before()
    {
        View::setViewsPath(__DIR__ . '/../View/Transaction');
    }
    
    /**
     * Listar transações com controle de permissão
     * - Admin: vê todas as transações
     * - Usuário comum: vê apenas suas transações
     */
    public function listing()
    {
        try {
            $userType = $_SESSION['user_type'] ?? 'common';
            $userId = $_SESSION['id'] ?? null;
            
            // Admin vê todas as transações, usuário comum vê apenas as suas
            $transactions = $userType === 'admin' ? Transaction::all() : Transaction::findByUserId($userId);

            if ($this->isApi()) {
                return $this->success($transactions, 'Transactions retrieved successfully');
            } else {
                return $this->view('listing', ['transactions' => $transactions]);
            }
        } catch (\Exception $e) {
            return $this->error('Failed to retrieve transactions: ' . $e->getMessage(), 500);
        }
    }
    
    /**
     * Exibir formulário de nova transação
     */
    public function new()
    {
        try {
            if ($this->isApi()) {
                return $this->success(Transaction::emptyTable(), 'Empty transaction form data');
            } else {
                return $this->view('new', ['transaction' => Transaction::emptyTable()]);
            }
        } catch (\Exception $e) {
            return $this->error('Failed to load new transaction form: ' . $e->getMessage(), 500);
        }
    }
    
    /**
     * Exibir formulário de edição
     */
    public function edit($id)
    {
        try {
            $transaction = Transaction::find($id);
            
            if (!$transaction) {
                return $this->error('Transaction not found', 404);
            }
            
            if ($this->isApi()) {
                return $this->success($transaction, 'Transaction retrieved successfully');
            } else {
                return $this->view('edit', ['transaction' => $transaction]);
            }
        } catch (\Exception $e) {
            return $this->error('Failed to load transaction: ' . $e->getMessage(), 500);
        }
    }
    
    /**
     * Visualizar transação
     */
    public function visualize($id)
    {
        try {
            $transaction = Transaction::find($id);
            
            if (!$transaction) {
                return $this->error('Transaction not found', 404);
            }
            
            if ($this->isApi()) {
                return $this->success($transaction, 'Transaction retrieved successfully');
            } else {
                return $this->view('visualize', ['transaction' => $transaction]);
            }
        } catch (\Exception $e) {
            return $this->error('Failed to load transaction: ' . $e->getMessage(), 500);
        }
    }
    
    /**
     * Criar nova transação
     */
    public function create()
    {
        try {
            $data = $this->request()->all();
            
            // Validação básica
            $errors = $this->validateTransactionData($data);
            if (!empty($errors)) {
                return $this->error('Validation errors', 422, $errors);
            }
            
            // Gerar referência única se não fornecida
            if (empty($data['transaction_reference'])) {
                $data['transaction_reference'] = 'TXN_' . uniqid() . '_' . time();
            }
            
            $transaction = Transaction::create($data);
            
            if ($this->isApi()) {
                return $this->success($transaction, 'Transaction created successfully', 201);
            } else {
                return $this->redirect('/transactions/listing');
            }
        } catch (\Exception $e) {
            return $this->error('Failed to create transaction: ' . $e->getMessage(), 500);
        }
    }
    
    /**
     * Atualizar transação
     */
    public function update($id)
    {
        try {
            $transaction = Transaction::find($id);
            
            if (!$transaction) {
                return $this->error('Transaction not found', 404);
            }
            
            $data = $this->request()->all();
            
            // Validação básica
            $errors = $this->validateTransactionData($data, $id);
            if (!empty($errors)) {
                return $this->error('Validation errors', 422, $errors);
            }
            
            $updatedTransaction = Transaction::update($id, $data);
            
            if ($this->isApi()) {
                return $this->success($updatedTransaction, 'Transaction updated successfully');
            } else {
                return $this->redirect('/transactions/listing');
            }
        } catch (\Exception $e) {
            return $this->error('Failed to update transaction: ' . $e->getMessage(), 500);
        }
    }
    
    /**
     * Remover transação (soft delete via reversal)
     */
    public function remove($id)
    {
        try {
            $transaction = Transaction::find($id);
            
            if (!$transaction) {
                return $this->error('Transaction not found', 404);
            }
            
            $userId = $_SESSION['id'] ?? null;
            
            // Marcar como reversada ao invés de deletar
            $result = Transaction::update($id, [
                'status' => 'reversed',
                'reversed_created_by' => $userId,
                'reversed_at' => date('Y-m-d H:i:s')
            ]);
            
            if ($this->isApi()) {
                return $this->success(null, 'Transaction reversed successfully');
            } else {
                return $this->redirect('/transactions/listing');
            }
        } catch (\Exception $e) {
            return $this->error('Failed to reverse transaction: ' . $e->getMessage(), 500);
        }
    }
    
    /**
     * Validação de dados da transação
     */
    private function validateTransactionData(array $data, ?int $transactionId = null): array
    {
        $errors = [];
        
        // Validação de sender_id obrigatório
        if (empty($data['sender_id'])) {
            $errors[] = 'Sender ID is required';
        }
        
        // Validação de receiver_id obrigatório
        if (empty($data['receiver_id'])) {
            $errors[] = 'Receiver ID is required';
        }
        
        // Validar que sender e receiver são diferentes
        if (isset($data['sender_id']) && isset($data['receiver_id']) && $data['sender_id'] == $data['receiver_id']) {
            $errors[] = 'Sender and receiver must be different';
        }
        
        // Validação de amount
        if (empty($data['amount'])) {
            $errors[] = 'Amount is required';
        } elseif (!is_numeric($data['amount'])) {
            $errors[] = 'Amount must be a valid number';
        } elseif ($data['amount'] <= 0) {
            $errors[] = 'Amount must be greater than zero';
        }
        
        // Validação de status
        $validStatuses = ['pending', 'completed', 'failed', 'reversed'];
        if (isset($data['status']) && !in_array($data['status'], $validStatuses)) {
            $errors[] = 'Invalid status. Must be one of: ' . implode(', ', $validStatuses);
        }
        
        return $errors;
    }
}