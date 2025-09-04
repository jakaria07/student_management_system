<?php
require_once 'FileManager.php';

class User {
    private $fileManager;
    private $usersFile = 'data/users.json';
    
    public function __construct() {
        $this->fileManager = new FileManager();
    }
    
    public function login($username, $password) {
        $users = $this->fileManager->readJson($this->usersFile);
        foreach ($users as $user) {
            if ($user['username'] === $username && $user['password'] === $password) {
                return true;
            }
        }
        return false;
    }
}
?>