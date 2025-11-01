<?php

namespace FlowPay\Controllers;

use FlowCore\Controller\Controller;
use FlowPay\Models\Recovery;
use FlowCore\View\View;

/**
 * RecoveryController do FlowPay
 * Gerencia operações de recovery tokens (apenas listagem para admins)
 */
class RecoveryController extends Controller
{
    /**
     * Executa antes de cada ação do controller
     */
    public function before()
    {
        View::setViewsPath(__DIR__ . '/../View/Recovery');
    }
    
    /**
     * Listar tokens de recovery (apenas para admins)
     */
    public function listing()
    {
        try {
            $userType = $_SESSION['user_type'] ?? 'common';
            
            // Apenas admins podem ver tokens de recovery
            if ($userType !== 'admin') {
                return $this->error('Access denied. Admin privileges required.', 403);
            }
            
            $recoveries = Recovery::all();

            if ($this->isApi()) {
                return $this->success($recoveries, 'Recovery tokens retrieved successfully');
            } else {
                return $this->view('listing', ['recoveries' => $recoveries]);
            }
        } catch (\Exception $e) {
            return $this->error('Failed to retrieve recovery tokens: ' . $e->getMessage(), 500);
        }
    }
}