<?php

namespace FlowPay\Models;

use FlowCore\Model\Model;

/**
 * Model Recovery do FlowPay
 * Representa tokens de recuperação de senha
 */
class Recovery extends Model
{
    protected string $table = 'recovery';
    protected string $primaryKey = 'id';
    
    protected array $fillable = [
        'email',
        'token',
        'expires_at',
        'created_at',
        'used_at'
    ];
    
    /**
     * Invalidar tokens anteriores para um email
     */
    public static function invalidatePreviousTokens(string $email): void
    {
        static::query("UPDATE recovery SET used_at = ? WHERE email = ? AND used_at IS NULL", [
            date('Y-m-d H:i:s'), 
            $email
        ]);
    }
    
    /**
     * Buscar token válido
     */
    public static function findValidToken(string $token): ?array
    {
        $result = static::query("SELECT email, expires_at FROM recovery WHERE token = ? AND used_at IS NULL AND expires_at > ?", [
            $token, 
            date('Y-m-d H:i:s')
        ]);
        
        return isset($result->{0}) ? (array) $result->{0} : null;
    }
    
    /**
     * Marcar token como usado
     */
    public static function markAsUsed(string $token): void
    {
        static::query("UPDATE recovery SET used_at = ? WHERE token = ?", [
            date('Y-m-d H:i:s'), 
            $token
        ]);
    }
}