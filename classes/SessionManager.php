<?php
session_start();

class SessionManager {
    public function setLoggedIn($username) {
        $_SESSION['username'] = $username;
    }
    
    public function isLoggedIn() {
        return isset($_SESSION['username']);
    }
    
    public function getUsername() {
        return $_SESSION['username'] ?? '';
    }
    
    public function logout() {
        session_destroy();
        $_SESSION = [];
    }
}
?>