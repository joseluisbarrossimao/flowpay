<?php

namespace FlowPay\Models;

use FlowCore\Model\Model;

/**
 * Model Transaction do FlowPay  
 * Representa transações financeiras do sistema
 */
class Transaction extends Model
{
    protected string $table = 'transactions';
    protected string $primaryKey = 'id';
    
    protected array $fillable = [
        'sender_id',
        'receiver_id',
        'amount',
        'status',
        'external_authorization',
        'notification_sent',
        'transaction_reference',
        'reversed_created_by',
        'reversed_updated_by',
        'reversed_deleted_by',
        'created_at',
        'updated_at',
        'reversed_at'
    ];
    
    protected array $hidden = [];
    
    /**
     * Buscar transação por referência
     */
    public static function findByReference(string $reference): ?object
    {
        $transactions = static::where(['transaction_reference' => $reference]);
        return $transactions->{0} ?? null;
    }
    
    /**
     * Buscar transações por remetente
     */
    public static function findBySenderId(int $senderId): ?object
    {
        return static::where(['sender_id' => $senderId]);
    }
    
    /**
     * Buscar transações por destinatário  
     */
    public static function findByReceiverId(int $receiverId): ?object
    {
        return static::where(['receiver_id' => $receiverId]);
    }
    
    /**
     * Buscar transações por status
     */
    public static function findByStatus(string $status): ?object
    {
        return static::where(['status' => $status]);
    }
    
    /**
     * Buscar transações por usuário (remetente ou destinatário)
     */
    public static function findByUserId(int $userId): ?object
    {
        return static::query("SELECT * FROM transactions WHERE sender_id = ? OR receiver_id = ? ORDER BY created_at DESC", [
            $userId, 
            $userId
        ]);
    }
    
    /**
     * Atualizar status da transação
     */
    public static function updateStatus(int $transactionId, string $status): bool
    {
        $result = static::query("UPDATE transactions SET status = ?, updated_at = NOW() WHERE id = ?", [
            $status, 
            $transactionId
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
            'sender_id',
            'receiver_id', 
            'amount',
            'status',
            'external_authorization',
            'notification_sent',
            'transaction_reference',
            'reversed_created_by',
            'reversed_updated_by',
            'reversed_deleted_by', 
            'created_at',
            'updated_at',
            'reversed_at'
        ];
        
        foreach ($fillable as $field) {
            $emptyData[$field] = '';
        }
        
        return (object) $emptyData;
    }
}