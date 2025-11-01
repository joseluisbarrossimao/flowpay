<?php

namespace FlowPay\Controllers;

use FlowCore\Controller\Controller;
use FlowPay\Models\Notification;
use FlowCore\View\View;

/**
 * NotificationController do FlowPay
 * Gerencia operações de notificações do sistema de pagamentos
 */
class NotificationController extends Controller
{
    /**
     * Executa antes de cada ação do controller
     */
    public function before()
    {
        View::setViewsPath(__DIR__ . '/../View/Notification');
    }
    
    /**
     * Listar notificações com controle de permissão
     * - Admin: vê todas as notificações (incluindo soft deleted)
     * - Usuário comum: vê apenas suas notificações
     */
    public function listing()
    {
        try {
            $userType = $_SESSION['user_type'] ?? 'common';
            $userId = $_SESSION['id'] ?? null;
            
            // Admin vê todas as notificações, usuário comum vê apenas as suas
            $notifications = $userType === 'admin' ? Notification::all() : Notification::findByUserId($userId);

            if ($this->isApi()) {
                return $this->success($notifications, 'Notifications retrieved successfully');
            } else {
                return $this->view('listing', ['notifications' => $notifications]);
            }
        } catch (\Exception $e) {
            return $this->error('Failed to retrieve notifications: ' . $e->getMessage(), 500);
        }
    }
    
    /**
     * Exibir formulário de nova notificação
     */
    public function new()
    {
        try {
            if ($this->isApi()) {
                return $this->success(Notification::emptyTable(), 'Empty notification form data');
            } else {
                return $this->view('new', ['notification' => Notification::emptyTable()]);
            }
        } catch (\Exception $e) {
            return $this->error('Failed to load new notification form: ' . $e->getMessage(), 500);
        }
    }
    
    /**
     * Exibir formulário de edição
     */
    public function edit($id)
    {
        try {
            $notification = Notification::find($id);
            
            if (!$notification) {
                return $this->error('Notification not found', 404);
            }
            
            if ($this->isApi()) {
                return $this->success($notification, 'Notification retrieved successfully');
            } else {
                return $this->view('edit', ['notification' => $notification]);
            }
        } catch (\Exception $e) {
            return $this->error('Failed to load notification: ' . $e->getMessage(), 500);
        }
    }
    
    /**
     * Visualizar notificação
     */
    public function visualize($id)
    {
        try {
            $notification = Notification::find($id);
            
            if (!$notification) {
                return $this->error('Notification not found', 404);
            }
            
            // Marcar como lida ao visualizar
            Notification::markAsRead($id);
            
            if ($this->isApi()) {
                return $this->success($notification, 'Notification retrieved successfully');
            } else {
                return $this->view('visualize', ['notification' => $notification]);
            }
        } catch (\Exception $e) {
            return $this->error('Failed to load notification: ' . $e->getMessage(), 500);
        }
    }
    
    /**
     * Criar nova notificação
     */
    public function create()
    {
        try {
            $data = $this->request()->all();
            
            // Validação básica
            $errors = $this->validateNotificationData($data);
            if (!empty($errors)) {
                return $this->error('Validation errors', 422, $errors);
            }
            
            $data['created_by'] = $_SESSION['id'] ?? null;
            $notification = Notification::create($data);
            
            if ($this->isApi()) {
                return $this->success($notification, 'Notification created successfully', 201);
            } else {
                return $this->redirect('/notifications/listing');
            }
        } catch (\Exception $e) {
            return $this->error('Failed to create notification: ' . $e->getMessage(), 500);
        }
    }
    
    /**
     * Atualizar notificação
     */
    public function update($id)
    {
        try {
            $notification = Notification::find($id);
            
            if (!$notification) {
                return $this->error('Notification not found', 404);
            }
            
            $data = $this->request()->all();
            
            // Validação básica
            $errors = $this->validateNotificationData($data, $id);
            if (!empty($errors)) {
                return $this->error('Validation errors', 422, $errors);
            }
            
            $data['updated_by'] = $_SESSION['id'] ?? null;
            $updatedNotification = Notification::update($id, $data);
            
            if ($this->isApi()) {
                return $this->success($updatedNotification, 'Notification updated successfully');
            } else {
                return $this->redirect('/notifications/listing');
            }
        } catch (\Exception $e) {
            return $this->error('Failed to update notification: ' . $e->getMessage(), 500);
        }
    }
    
    /**
     * Remover notificação (soft delete ou hard delete baseado em permissão)
     */
    public function remove($id)
    {
        try {
            $notification = Notification::find($id);
            
            if (!$notification) {
                return $this->error('Notification not found', 404);
            }
            
            $userType = $_SESSION['user_type'] ?? 'common';
            $userId = $_SESSION['id'] ?? null;
            
            if ($userType === 'admin') {
                // Admin pode fazer hard delete
                $result = Notification::delete($id);
                $message = 'Notification permanently deleted';
            } else {
                // Usuários comuns fazem soft delete
                $result = Notification::update($id, [
                    'deleted_by' => $userId,
                    'deleted_at' => date('Y-m-d H:i:s')
                ]);
                $message = 'Notification deleted successfully';
            }
            
            if ($this->isApi()) {
                return $this->success(null, $message);
            } else {
                return $this->redirect('/notifications/listing');
            }
        } catch (\Exception $e) {
            return $this->error('Failed to delete notification: ' . $e->getMessage(), 500);
        }
    }
    
    /**
     * Validação de dados da notificação
     */
    private function validateNotificationData(array $data, ?int $notificationId = null): array
    {
        $errors = [];
        
        // Validação de user_id obrigatório
        if (empty($data['user_id'])) {
            $errors[] = 'User ID is required';
        }
        
        // Validação de notification_type obrigatório
        if (empty($data['notification_type'])) {
            $errors[] = 'Notification type is required';
        }
        
        // Validação de title obrigatório
        if (empty($data['title'])) {
            $errors[] = 'Title is required';
        }
        
        // Validação de message obrigatório
        if (empty($data['message'])) {
            $errors[] = 'Message is required';
        }
        
        // Validação de tipo de notificação
        $validTypes = [
            'transaction_sent', 'transaction_received', 'transaction_failed', 'transaction_reversed',
            'account_created', 'password_changed', 'login_alert', 'balance_low', 'system_maintenance'
        ];
        if (isset($data['notification_type']) && !in_array($data['notification_type'], $validTypes)) {
            $errors[] = 'Invalid notification type';
        }
        
        // Validação de sent_via
        $validSentVia = ['email', 'sms', 'push', 'webhook'];
        if (isset($data['sent_via']) && !in_array($data['sent_via'], $validSentVia)) {
            $errors[] = 'Invalid sent_via value. Must be one of: ' . implode(', ', $validSentVia);
        }
        
        return $errors;
    }
}