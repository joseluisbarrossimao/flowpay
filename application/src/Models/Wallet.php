<?php

namespace FlowPay\Models;

use FlowCore\Model\Model;

/**
 * Model Wallet do FlowPay
 * Representa carteiras dos usuários do sistema
 */
class Wallet extends Model
{
    protected string $table = 'wallets';
    protected string $primaryKey = 'id';
    
    protected array $fillable = [
        'user_id',
        'balance',
        'last_balance_change_created_by',
        'last_balance_change_updated_by',
        'last_balance_change_deleted_by',
        'created_at',
        'updated_at',
        'deleted_at'
    ];
    
    protected array $hidden = [];
    
    /**
     * Buscar carteira por usuário
     */
    public static function findByUserId(int $userId): ?object
    {
        $wallets = static::where(['user_id' => $userId]);
        return $wallets->{0} ?? null;
    }
    
    /**
     * Buscar carteiras por saldo mínimo
     */
    public static function findByMinimumBalance(float $balance): ?object
    {
        return static::query("SELECT * FROM wallets WHERE balance >= ?", [$balance]);
    }
    
    /**
     * Atualizar saldo da carteira
     */
    public static function updateBalance(int $userId, float $newBalance, int $updatedBy): bool
    {
        $result = static::query("UPDATE wallets SET balance = ?, last_balance_change_updated_by = ?, updated_at = NOW() WHERE user_id = ?", [
            $newBalance, 
            $updatedBy, 
            $userId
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
            'balance',
            'last_balance_change_created_by',
            'last_balance_change_updated_by', 
            'last_balance_change_deleted_by',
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