<?php

namespace FlowPay\Controllers;

use FlowCore\View\View; 
use FlowPay\Models\User;
use FlowPay\Models\Recovery;
use FlowCore\Http\Request;
use FlowCore\Http\Response;
use FlowCore\Controller\Controller;

class MainController extends Controller
{
    public function login(): Response
    {
        View::setViewsPath(__DIR__ . '/../View/Main');
        return $this->view('login', ['user' => User::emptyTable()]);
    }

    public function logging(): Response
    {
        // Buscar usuário usando username E a senha criptografada (primeira barreira de segurança)
        $result = User::where([
            'username' => $this->request()->input('username'),
            'password' => openssl_encrypt(
                $this->request()->input('password'),
                'AES-128-CBC',
                'd5cf705155810666f7f3',
                0,
                'TkRUY3ExMEVuVGpi'
            )
        ]);
        
        // Verificação mais robusta do resultado
        if(empty($result) || !is_array($result) || !isset($result[0]) || is_null($result[0])) {
            return (new Response())->html('<h1>Usuário ou senha inválidos</h1>');
        }
        
        // Verificar se password_encrypt existe
        if(!property_exists($result[0], 'password_encrypt') || empty($result[0]->password_encrypt)) {
            return (new Response())->html('<h1>Erro de configuração do usuário</h1>');
        }
        
        // Segunda barreira: password_verify para validação final
        if(password_verify($this->request()->input('password'), $result[0]->password_encrypt)) {
            // Garantir que a sessão está iniciada
            if (session_status() !== PHP_SESSION_ACTIVE) {
                session_start();
            }
            
            // Verificar se o objeto tem propriedades antes de iterar
            if(is_object($result[0]) && !empty((array)$result[0])) {
                foreach ($result[0] as $key => $value) {
                    if(!in_array($key, ['password', 'password_encrypt','created_at','created_by','updated_at','updated_by','deleted_at','deleted_by'])) {
                        $_SESSION[$key] = $value;
                    }
                }
            }
            return (new Response())->redirect('/main/dashboard');
        }
        return (new Response())->html('<h1>senha ou usuário inválido</h1>');
    }

    public function dashboard(): Response
    {
        View::setViewsPath(__DIR__ . '/../View/Main');
        return $this->view('dashboard');
    }

    public function logout(): Response
    {
        session_destroy();
        return (new Response())->redirect('/main/login');
    }

    public function recovery(): Response
    {
        View::setViewsPath(__DIR__ . '/../View/Main');
        return $this->view('recovery');
    }

    public function recoveryMail(): Response
    {
        View::setViewsPath(__DIR__ . '/../View/Main');
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $this->request()->input('email');
            
            if (empty($email)) {
                return $this->view('recovery', ['error' => 'E-mail é obrigatório']);
            }
            
            $user = User::findByEmail($email);
            
            if ($user) {
                // Gerar token de recuperação
                $token = bin2hex(random_bytes(32));
                $expires_at = date('Y-m-d H:i:s', strtotime('+1 hour'));
                
                // Invalidar tokens anteriores e salvar novo token
                Recovery::invalidatePreviousTokens($email);
                Recovery::create([
                    'email' => $email,
                    'token' => $token,
                    'expires_at' => $expires_at,
                    'created_at' => date('Y-m-d H:i:s')
                ]);
                
                // Em um ambiente real, você enviaria o e-mail aqui
                // Por enquanto, vamos simular o sucesso
                return $this->view('recovery', ['success' => 'Instruções de recuperação enviadas para seu e-mail!']);
            } else {
                return $this->view('recovery', ['error' => 'E-mail não encontrado']);
            }
        }
        
        return $this->view('recovery');
    }
    
    public function recovering(): Response
    {
        View::setViewsPath(__DIR__ . '/../View/Main');
        $token = $this->request()->input('token');
        
        if (empty($token)) {
            return (new Response())->redirect('/main/recovery');
        }
        
        // Verificar se o token é válido
        $tokenData = Recovery::findValidToken($token);
        
        if (!$tokenData) {
            return $this->view('recovery', ['error' => 'Token inválido ou expirado']);
        }
        
        // Mostrar formulário para nova senha
        $user = User::findByEmail($tokenData['email']);
        return $this->view('recovering', [
            'token' => $token,
            'user' => $user
        ]);
    }

    public function recovered(): Response
    {
        View::setViewsPath(__DIR__ . '/../View/Main');
        $token = $this->request()->input('token');
        
        if (empty($token)) {
            return (new Response())->redirect('/main/recovery');
        }
        
        // Verificar se o token é válido
        $tokenData = Recovery::findValidToken($token);
        
        if (!$tokenData) {
            return $this->view('recovery', ['error' => 'Token inválido ou expirado']);
        }
        
        // Processar a nova senha
        $password = $this->request()->input('password');
        $confirmPassword = $this->request()->input('confirm_password');
        
        if (empty($password) || empty($confirmPassword)) {
            $user = User::findByEmail($tokenData['email']);
            return $this->view('recovering', [
                'error' => 'Todos os campos são obrigatórios',
                'token' => $token,
                'user' => $user
            ]);
        }
        
        if ($password !== $confirmPassword) {
            $user = User::findByEmail($tokenData['email']);
            return $this->view('recovering', [
                'error' => 'As senhas não coincidem',
                'token' => $token,
                'user' => $user
            ]);
        }
        
        if (strlen($password) < 6) {
            $user = User::findByEmail($tokenData['email']);
            return $this->view('recovering', [
                'error' => 'A senha deve ter pelo menos 6 caracteres',
                'token' => $token,
                'user' => $user
            ]);
        }
        
        // Atualizar a senha do usuário
        User::updatePassword($tokenData['email'], $password);
        
        // Marcar token como usado
        Recovery::markAsUsed($token);
        
        return $this->redirect('/main/login');
    }

}