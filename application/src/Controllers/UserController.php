<?php

namespace FlowPay\Controllers;

use FlowCore\Controller\Controller;
use FlowPay\Models\User;
use FlowCore\View\View;

/**
 * UserController do FlowPay
 * Gerencia operações de usuários do sistema de pagamentos
 */
class UserController extends Controller
{
    /**
     * Executa antes de cada ação do controller
     */
    public function before()
    {
        View::setViewsPath(__DIR__ . '/../View/User');
    }
    
    /**
     * Listar usuários com controle de permissão
     * - Admin: vê todos os registros (incluindo soft deleted)
     * - Usuário comum: vê apenas seu próprio registro
     */
    public function listing()
    {
        try {
            $userType = $_SESSION['user_type'] ?? 'common';
            $userId = $_SESSION['id'] ?? null;
            
            // Admin vê todos os usuários (incluindo soft deleted)
            $users = $userType === 'admin' ? User::all() : User::getUserById($userId);

            if ($this->isApi()) {
                return $this->success($users, 'Users retrieved successfully');
            } else {
                return $this->view('listing', ['users' => $users]);
            }
        } catch (\Exception $e) {
            return $this->error('Failed to retrieve users: ' . $e->getMessage(), 500);
        }
    }
    
    /**
     * Exibir formulário de novo usuário
     */
    public function new()
    {
        return $this->view('new', ['user' => User::emptyTable()]);
    }

    /**
     * Editar usuário
     */
    public function edit()
    {
        $id = $this->request()->getRouteParam('id');
        $user = User::find($id);
        if (!$user) {
            header('Location: /users/listing?error=User not found');
            exit;
        }
        return $this->view('edit', ['user' => $user]);
    }

    /**
     * Visualizar usuário
     */
    public function visualize()
    {
        $user = User::find($this->request()->getRouteParam('id'));
        if (!$user) {
            header('Location: /users/listing?error=User not found');
            exit;
        }
        return $this->view('visualize', ['user' => $user]);
    }

    /**
     * Criar usuário (POST)
     */
    public function create()
    {
        try {
                        $validated = $this->validate([
                'dadopessoal' => 'required|min:2|max:255',
                'document' => 'required|min:11|max:14|unique:users,document',
                'username' => 'required|min:3|max:100|unique:users,username',
                'email' => 'required|email|max:255|unique:users,email',
                'password' => 'required|min:6|max:255',
                'user_type' => 'in:common,merchant,admin'
            ]);
            
            // Adicionar created_by automaticamente (usuário logado)
            if (isset($_SESSION['id'])) {
                $validated['created_by'] = $_SESSION['id'];
            }
            return $this->success(User::createUser($validated), 'User created successfully', 201);
        } catch (\Exception $e) {
            return $this->error('Failed to create user: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Alterar usuário (PUT)
     */
    public function change()
    {
        try {
            $id = $this->request()->getRouteParam('id');
                        $validated = $this->validate([
                'dadopessoal' => 'min:2|max:255',
                'document' => 'min:11|max:14|unique:users,document,' . $id,
                'username' => 'min:3|max:100|unique:users,username,' . $id,
                'email' => 'email|max:255|unique:users,email,' . $id,
                'password' => 'min:6|max:255',
                'user_type' => 'in:common,merchant,admin'
            ]);
            
            // Se uma nova senha foi fornecida, gerar password_encrypt
            if (!empty($validated['password'])) {
                $validated['password_encrypt'] = password_hash($validated['password'], PASSWORD_DEFAULT);
            } else {
                // Remover password se estiver vazio para não atualizar
                unset($validated['password']);
            }
            
            // Adicionar updated_by automaticamente (usuário logado)
            if (isset($_SESSION['id'])) {
                $validated['updated_by'] = $_SESSION['id'];
            }
            
            $result = User::update($id, $validated);
            if ($result) {
                return $this->success(User::find($id), 'User updated successfully');
            } else {
                return $this->error('User not found or could not be updated', 404);
            }
        } catch (\Exception $e) {
            return $this->error('Failed to update user: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Remover usuário (DELETE)
     * Implementa soft delete e hard delete para admins
     */
    public function remove()
    {
        try {
            $id = $this->request()->getRouteParam('id');
            $user = User::find($id);
            
            if (!$user) {
                return $this->error('User not found', 404);
            }
            
            // Verificar se usuário logado é admin
            $isAdmin = isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'admin';
            
            // Se usuário já foi soft deleted e quem está removendo é admin
            if ($user->deleted_by && $isAdmin) {
                // Hard delete (remoção física do banco)
                $result = User::delete($id);
                if ($result) {
                    return $this->success([], 'User permanently deleted');
                } else {
                    return $this->error('Failed to permanently delete user', 500);
                }
            } else {
                // Soft delete (marcar como removido)
                $softDeleteData = [
                    'deleted_by' => $_SESSION['id'] ?? null,
                    'deleted_at' => date('Y-m-d H:i:s')
                ];
                
                $result = User::update($id, $softDeleteData);
                if ($result) {
                    return $this->success([], 'User soft deleted successfully');
                } else {
                    return $this->error('Failed to soft delete user', 500);
                }
            }
        } catch (\Exception $e) {
            return $this->error('Failed to remove user: ' . $e->getMessage(), 500);
        }
    }
}