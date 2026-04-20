<?php

class AuthController {
    public function showLogin() {
        if (Auth::isLoggedIn()) {
            header('Location: /');
            exit;
        }
        require_once __DIR__ . '/../views/login.php';
    }
    
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            require_once __DIR__ . '/../core/CSRF.php';
            
            // 验证CSRF令牌
            $csrfToken = $_POST['csrf_token'] ?? '';
            if (!CSRF::validateToken($csrfToken)) {
                $error = "安全验证失败，请刷新页面重试";
                require_once __DIR__ . '/../views/login.php';
                return;
            }
            
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';
            
            if (Auth::login($username, $password)) {
                header('Location: /');
                exit;
            } else {
                $error = "用户名或密码错误";
                require_once __DIR__ . '/../views/login.php';
            }
        }
    }
    
    public function logout() {
        Auth::logout();
        header('Location: /');
        exit;
    }
}