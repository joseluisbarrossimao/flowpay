<?php

namespace FlowPay\Models;

use FlowCore\Model\Model;

/**
 * Model Notification do FlowPay
 * Representa notificações do sistema
 */
class Notification extends Model
{
    protected string $table = 'notifications';
    protected string $primaryKey = 'id';
    
    protected array $fillable = [
        'user_id',
        'transaction_id',
        'notification_type',
        'title',
        'message',
        'sent_via',
        'external_api_url',
        'external_response',
        'sent_at',
        'read_at',
        'retry_count',
        'max_retries',
        'status',
        'created_by',
        'updated_by',
        'deleted_by',
        'created_at',
        'updated_at',
        'deleted_at'
    ];
    
    protected array $hidden = [
        'external_response'
    ];
    
    /**
     * Buscar notificações por usuário
     */
    public static function findByUserId(int $userId): ?object
    {
        return static::where(['user_id' => $userId]);
    }
    
    /**
     * Buscar notificações por transação
     */
    public static function findByTransactionId(int $transactionId): ?object
    {
        return static::where(['transaction_id' => $transactionId]);
    }
    
    /**
     * Buscar notificações por tipo
     */
    public static function findByType(string $type): ?object
    {
        return static::where(['notification_type' => $type]);
    }
    
    /**
     * Buscar notificações por status
     */
    public static function findByStatus(string $status): ?object
    {
        return static::where(['status' => $status]);
    }
    
    /**
     * Marcar notificação como lida
     */
    public static function markAsRead(int $notificationId): bool
    {
        $result = static::query("UPDATE notifications SET read_at = NOW(), status = 'read' WHERE id = ?", [
            $notificationId
        ]);
        
        return $result !== null;
    }
    
    /**
     * Buscar notificações não lidas por usuário
     */
    public static function findUnreadByUserId(int $userId): ?object
    {
        return static::query("SELECT * FROM notifications WHERE user_id = ? AND read_at IS NULL ORDER BY created_at DESC", [
            $userId
        ]);
    }
    
    /**
     * Incrementar contador de retry
     */
    public static function incrementRetry(int $notificationId): bool
    {
        $result = static::query("UPDATE notifications SET retry_count = retry_count + 1, updated_at = NOW() WHERE id = ?", [
            $notificationId
        ]);
        
        return $result !== null;
    }
    
    /**
     * Retorna um objeto com todos os campos vazios para formulários
     */
    public static function emptyTable(): object
    {
        $emptyData = [];
        
        $fillable = [
            'id',
            'user_id',
            'transaction_id',
            'notification_type',
            'title',
            'message',
            'sent_via',
            'external_api_url',
            'external_response',
            'sent_at',
            'read_at',
            'retry_count',
            'max_retries',
            'status',
            'created_by',
            'updated_by',
            'deleted_by',
            'created_at',
            'updated_at',
            'deleted_at'
        ];
        
        foreach ($fillable as $field) {
            $emptyData[$field] = '';
        }
        
        return (object) $emptyData;
    }
}