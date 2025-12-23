<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\UserModel;
use App\Middleware\AuthMiddleware;

class AuthController extends Controller {
    private $userModel;
    
    public function __construct() {
        $this->userModel = new UserModel();
    }
    
    public function login() {
        if ($this->isPost()) {
            $username = $this->input('username');
            $password = $this->input('password');
            
            $user = $this->userModel->findByUsername($username);
            
            if ($user && $this->userModel->verifyPassword($password, $user['password'])) {
                if (session_status() === PHP_SESSION_NONE) {
                    session_start();
                }
                $_SESSION['admin_id'] = $user['id'];
                $_SESSION['admin_username'] = $user['username'];
                
                $this->json(['success' => true, 'message' => 'Login exitoso']);
            } else {
                $this->json(['success' => false, 'message' => 'Credenciales incorrectas'], 401);
            }
        }
        
        AuthMiddleware::guest();
        $this->view('auth/login');
    }
    
    public function logout() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        session_destroy();
        $this->redirect('/admin/index.php?action=login');
    }
}
