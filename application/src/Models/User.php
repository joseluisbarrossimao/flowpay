<?php

namespace FlowPay\Models;

use FlowCore\Model\Model;

/**
 * Model User do FlowPay
 * Representa usuários do sistema de pagamentos
 */
class User extends Model
{
    protected string $table = 'users';
    protected string $primaryKey = 'id';
    
    protected array $fillable = [
        'dadopessoal',
        'document',
        'username', 
        'email',
        'password',
        'password_encrypt',
        'user_type',
        'created_by',
        'updated_by',
        'deleted_by',
        'deleted_at'
    ];
    
    protected array $hidden = [
        'password',
        'password_encrypt'
    ];
    
    /**
     * Buscar usuário por email
     */
    public static function findByEmail(string $email): ?object
    {
        $users = static::where(['email' => $email]);
        return $users->{0} ?? null;
    }
    
    /**
     * Buscar usuário por documento
     */
    public static function findByDocument(string $document): ?object
    {
        $users = static::where(['document' => $document]);
        return $users->{0} ?? null;
    }
    
    /**
     * Buscar usuário por username
     */
    public static function findByUsername(string $username): ?object
    {
        $users = static::where(['username' => $username]);
        return $users->{0} ?? null;
    }
    
    /**
     * Criar usuário com criptografia de senha
     */
    public static function createUser(array $data): ?object
    {
        if (isset($data['password'])) {
            $data['password_encrypt'] = password_hash($data['password'], PASSWORD_DEFAULT);
            // Manter senha simples criptografada também (conforme banco)
            $data['password'] = base64_encode($data['password']);
        }
        
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');
        
        return static::create($data);
    }
    
    /**
     * Verificar senha
     */
    public static function verifyPassword(string $password, string $hash): bool
    {
        return password_verify($password, $hash);
    }
    
    /**
     * Buscar usuários por tipo
     */
    public static function getByType(string $type): ?object
    {
        return static::where(['user_type' => $type]);
    }
    
    /**
     * Verificar se usuário é admin
     */
    public static function isAdmin(object $user): bool
    {
        return $user->user_type === 'admin';
    }
    
    /**
     * Verificar se usuário é merchant
     */
    public static function isMerchant(object $user): bool
    {
        return $user->user_type === 'merchant';
    }
    
    /**
     * Verificar se usuário é usuário comum
     */
    public static function isCommon(object $user): bool
    {
        return $user->user_type === 'common';
    }
    
    /**
     * Validação específica do usuário FlowPay
     */
    protected function validate(array $data): array
    {
        $errors = parent::validate($data);
        
        // Validação de email único
        if (isset($data['email'])) {
            $existing = static::findByEmail($data['email']);
            if ($existing) {
                $errors[] = 'Email already exists';
            }
        }
        
        // Validação de documento único
        if (isset($data['document'])) {
            $existing = static::findByDocument($data['document']);
            if ($existing) {
                $errors[] = 'Document already exists';
            }
            
            // Validação CPF/CNPJ
            if (strlen($data['document']) === 11) {
                // CPF
                if (!$this->isValidCPF($data['document'])) {
                    $errors[] = 'Invalid CPF';
                }
            } elseif (strlen($data['document']) === 14) {
                // CNPJ
                if (!$this->isValidCNPJ($data['document'])) {
                    $errors[] = 'Invalid CNPJ';
                }
            } else {
                $errors[] = 'Document must be CPF (11 digits) or CNPJ (14 digits)';
            }
        }
        
        // Validação de username único
        if (isset($data['username'])) {
            $existing = static::findByUsername($data['username']);
            if ($existing) {
                $errors[] = 'Username already exists';
            }
        }
        
        // Validação de senha
        if (isset($data['password']) && strlen($data['password']) < 6) {
            $errors[] = 'Password must be at least 6 characters';
        }
        
        // Validação de tipo de usuário
        if (isset($data['user_type']) && !in_array($data['user_type'], ['common', 'merchant', 'admin'])) {
            $errors[] = 'Invalid user type';
        }
        
        return $errors;
    }
    
    /**
     * Validar CPF
     */
    private function isValidCPF(string $cpf): bool
    {
        // Implementação básica de validação de CPF
        if (preg_match('/(\d)\1{10}/', $cpf)) {
            return false; // CPF com todos os dígitos iguais
        }
        
        // Aqui você pode implementar a validação completa do CPF
        return true; // Simplificado para o exemplo
    }
    
    /**
     * Validar CNPJ
     */
    private function isValidCNPJ(string $cnpj): bool
    {
        // Implementação básica de validação de CNPJ
        if (preg_match('/(\d)\1{13}/', $cnpj)) {
            return false; // CNPJ com todos os dígitos iguais
        }
        
        // Aqui você pode implementar a validação completa do CNPJ
        return true; // Simplificado para o exemplo
    }
    
    /**
     * Retorna um objeto com todos os campos vazios para formulários
     */
    public static function emptyTable(): object
    {
        $emptyData = [];
        
        // Pega os campos fillable e inicializa como vazios
        $fillable = [
            'id',
            'dadopessoal',
            'document',
            'username', 
            'email',
            'password',
            'password_encrypt',
            'user_type',
            'created_by',
            'updated_by',
            'deleted_by',
            'deleted_at',
            'created_at',
            'updated_at'
        ];
        
        foreach ($fillable as $field) {
            $emptyData[$field] = '';
        }
        
        return (object) $emptyData;
    }
    

    
    /**
     * Atualizar senha do usuário
     */
    public static function updatePassword(string $email, string $password): void
    {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        static::query("UPDATE users SET password_encrypt = ? WHERE email = ?", [
            $hashedPassword, 
            $email
        ]);
    }
}