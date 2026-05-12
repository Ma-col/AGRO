<?php
class AuthController {
    private $userModel;

    public function __construct($userModel) {
        $this->userModel = $userModel;
    }

    public function login($username, $password) {
        $user = $this->userModel->findByUsername($username);
        if ($user && password_verify($password, $user['password_hash'])) {
    if (session_status() == PHP_SESSION_NONE) session_start();
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['role'] = $user['role'];
    $_SESSION['company_name'] = $user['company_name']; 
    return true;
        }
        return false;
    }

    public function register($data) {
        return $this->userModel->register($data['username'], $data['password'], $data['inn'], $data['company_name']);
    }
}