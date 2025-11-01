<?php

namespace FlowPay\Controllers;

use FlowCore\Controller\Controller;
use FlowPay\Models\Wallet;
use FlowCore\View\View;

/**
 * WalletController do FlowPay
 * Gerencia operações de carteiras do sistema de pagamentos
 */
class WalletController extends Controller
{
    /**
     * Executa antes de cada ação do controller
     */
    public function before()
    {
        View::setViewsPath(__DIR__ . '/../View/Wallet');
    }
    
    /**
     * Listar carteiras com controle de permissão
     * - Admin: vê todas as carteiras (incluindo soft deleted)
     * - Usuário comum: vê apenas sua própria carteira
     */
    public function listing()
    {
        try {
            $userType = $_SESSION['user_type'] ?? 'common';
            $userId = $_SESSION['id'] ?? null;
            
            // Admin vê todas as carteiras, usuário comum vê apenas a sua
            $wallets = $userType === 'admin' ? Wallet::all() : Wallet::findByUserId($userId);

            if ($this->isApi()) {
                return $this->success($wallets, 'Wallets retrieved successfully');
            } else {
                return $this->view('listing', ['wallets' => $wallets]);
            }
        } catch (\Exception $e) {
            return $this->error('Failed to retrieve wallets: ' . $e->getMessage(), 500);
        }
    }
    
    /**
     * Exibir formulário de nova carteira
     */
    public function new()
    {
        try {
            if ($this->isApi()) {
                return $this->success(Wallet::emptyTable(), 'Empty wallet form data');
            } else {
                return $this->view('new', ['wallet' => Wallet::emptyTable()]);
            }
        } catch (\Exception $e) {
            return $this->error('Failed to load new wallet form: ' . $e->getMessage(), 500);
        }
    }
    
    /**
     * Exibir formulário de edição
     */
    public function edit($id)
    {
        try {
            $wallet = Wallet::find($id);
            
            if (!$wallet) {
                return $this->error('Wallet not found', 404);
            }
            
            if ($this->isApi()) {
                return $this->success($wallet, 'Wallet retrieved successfully');
            } else {
                return $this->view('edit', ['wallet' => $wallet]);
            }
        } catch (\Exception $e) {
            return $this->error('Failed to load wallet: ' . $e->getMessage(), 500);
        }
    }
    
    /**
     * Visualizar carteira
     */
    public function visualize($id)
    {
        try {
            $wallet = Wallet::find($id);
            
            if (!$wallet) {
                return $this->error('Wallet not found', 404);
            }
            
            if ($this->isApi()) {
                return $this->success($wallet, 'Wallet retrieved successfully');
            } else {
                return $this->view('visualize', ['wallet' => $wallet]);
            }
        } catch (\Exception $e) {
            return $this->error('Failed to load wallet: ' . $e->getMessage(), 500);
        }
    }
    
    /**
     * Criar nova carteira
     */
    public function create()
    {
        try {
            $data = $this->request()->all();
            
            // Validação básica
            $errors = $this->validateWalletData($data);
            if (!empty($errors)) {
                return $this->error('Validation errors', 422, $errors);
            }
            
            $data['last_balance_change_created_by'] = $_SESSION['id'] ?? null;
            $wallet = Wallet::create($data);
            
            if ($this->isApi()) {
                return $this->success($wallet, 'Wallet created successfully', 201);
            } else {
                return $this->redirect('/wallets/listing');
            }
        } catch (\Exception $e) {
            return $this->error('Failed to create wallet: ' . $e->getMessage(), 500);
        }
    }
    
    /**
     * Atualizar carteira
     */
    public function update($id)
    {
        try {
            $wallet = Wallet::find($id);
            
            if (!$wallet) {
                return $this->error('Wallet not found', 404);
            }
            
            $data = $this->request()->all();
            
            // Validação básica
            $errors = $this->validateWalletData($data, $id);
            if (!empty($errors)) {
                return $this->error('Validation errors', 422, $errors);
            }
            
            $data['last_balance_change_updated_by'] = $_SESSION['id'] ?? null;
            $updatedWallet = Wallet::update($id, $data);
            
            if ($this->isApi()) {
                return $this->success($updatedWallet, 'Wallet updated successfully');
            } else {
                return $this->redirect('/wallets/listing');
            }
        } catch (\Exception $e) {
            return $this->error('Failed to update wallet: ' . $e->getMessage(), 500);
        }
    }
    
    /**
     * Remover carteira (soft delete ou hard delete baseado em permissão)
     */
    public function remove($id)
    {
        try {
            $wallet = Wallet::find($id);
            
            if (!$wallet) {
                return $this->error('Wallet not found', 404);
            }
            
            $userType = $_SESSION['user_type'] ?? 'common';
            $userId = $_SESSION['id'] ?? null;
            
            if ($userType === 'admin') {
                // Admin pode fazer hard delete
                $result = Wallet::delete($id);
                $message = 'Wallet permanently deleted';
            } else {
                // Usuários comuns fazem soft delete
                $result = Wallet::update($id, [
                    'last_balance_change_deleted_by' => $userId,
                    'deleted_at' => date('Y-m-d H:i:s')
                ]);
                $message = 'Wallet deleted successfully';
            }
            
            if ($this->isApi()) {
                return $this->success(null, $message);
            } else {
                return $this->redirect('/wallets/listing');
            }
        } catch (\Exception $e) {
            return $this->error('Failed to delete wallet: ' . $e->getMessage(), 500);
        }
    }
    
    /**
     * Validação de dados da carteira
     */
    private function validateWalletData(array $data, ?int $walletId = null): array
    {
        $errors = [];
        
        // Validação de user_id obrigatório
        if (empty($data['user_id'])) {
            $errors[] = 'User ID is required';
        }
        
        // Validação de saldo
        if (isset($data['balance']) && !is_numeric($data['balance'])) {
            $errors[] = 'Balance must be a valid number';
        }
        
        if (isset($data['balance']) && $data['balance'] < 0) {
            $errors[] = 'Balance cannot be negative';
        }
        
        return $errors;
    }
}