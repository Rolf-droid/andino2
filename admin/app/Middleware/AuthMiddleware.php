<?php
namespace App\Middleware;

class AuthMiddleware {
    public static function handle() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        if (!isset($_SESSION['admin_id'])) {
            header('Location: /admin/index.php?action=login');
            exit;
        }
    }
    
    public static function guest() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        if (isset($_SESSION['admin_id'])) {
            header('Location: /admin/dashboard.php');
            exit;
        }
    }
}
