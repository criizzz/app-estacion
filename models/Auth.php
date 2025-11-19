<?php

class Auth extends DBAbstract {
    
    public function __construct() {
        parent::__construct();
    }
    
    public function generateToken() {
        return bin2hex(random_bytes(32));
    }
    
    public function isLoggedIn() {
        return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
    }
    
    public function getUserByEmail($email) {
        $stmt = $this->db->prepare("SELECT * FROM usuariosEstacion WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
    
    public function getUserByToken($token) {
        $stmt = $this->db->prepare("SELECT * FROM usuariosEstacion WHERE token = ?");
        $stmt->bind_param("s", $token);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
    
    public function getUserByTokenAction($tokenAction) {
        $stmt = $this->db->prepare("SELECT * FROM usuariosEstacion WHERE token_action = ?");
        $stmt->bind_param("s", $tokenAction);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
    
    public function createUser($email, $password) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $token = $this->generateToken();
        $tokenAction = $this->generateToken();
        
        $stmt = $this->db->prepare("INSERT INTO usuariosEstacion (email, password, token, token_action, activo, bloqueado, recupero, add_date) VALUES (?, ?, ?, ?, 0, 0, 0, NOW())");
        $stmt->bind_param("ssss", $email, $hashedPassword, $token, $tokenAction);
        
        if ($stmt->execute()) {
            return ['success' => true, 'token_action' => $tokenAction];
        }
        return ['success' => false];
    }
    
    public function activateUser($tokenAction) {
        $stmt = $this->db->prepare("UPDATE usuariosEstacion SET activo = 1, token_action = NULL, active_date = NOW(), update_date = NOW() WHERE token_action = ? AND activo = 0");
        $stmt->bind_param("s", $tokenAction);
        return $stmt->execute() && $stmt->affected_rows > 0;
    }
    
    public function blockUser($token) {
        $tokenAction = $this->generateToken();
        $stmt = $this->db->prepare("UPDATE usuariosEstacion SET bloqueado = 1, token_action = ?, blocked_date = NOW(), update_date = NOW() WHERE token = ?");
        $stmt->bind_param("ss", $tokenAction, $token);
        
        if ($stmt->execute() && $stmt->affected_rows > 0) {
            return ['success' => true, 'token_action' => $tokenAction];
        }
        return ['success' => false];
    }
    
    public function initiateRecovery($email) {
        $tokenAction = $this->generateToken();
        $stmt = $this->db->prepare("UPDATE usuariosEstacion SET recupero = 1, token_action = ?, recover_date = NOW(), update_date = NOW() WHERE email = ?");
        $stmt->bind_param("ss", $tokenAction, $email);
        
        if ($stmt->execute() && $stmt->affected_rows > 0) {
            return ['success' => true, 'token_action' => $tokenAction];
        }
        return ['success' => false];
    }
    
    public function resetPassword($tokenAction, $newPassword) {
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare("UPDATE usuariosEstacion SET password = ?, token_action = NULL, bloqueado = 0, recupero = 0, update_date = NOW() WHERE token_action = ?");
        $stmt->bind_param("ss", $hashedPassword, $tokenAction);
        return $stmt->execute() && $stmt->affected_rows > 0;
    }
    
    public function login($email, $password) {
        $user = $this->getUserByEmail($email);
        
        if (!$user) {
            return ['errno' => 404, 'error' => 'Credenciales no válidas'];
        }
        
        if (!password_verify($password, $user['password'])) {
            return ['errno' => 403, 'error' => 'Credenciales no válidas', 'user' => $user];
        }
        
        if ($user['activo'] == 0) {
            return ['errno' => 401, 'error' => 'Su usuario aún no se ha validado, revise su casilla de correo'];
        }
        
        if ($user['bloqueado'] == 1 || $user['recupero'] == 1) {
            return ['errno' => 402, 'error' => 'Su usuario está bloqueado, revise su casilla de correo'];
        }
        
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_email'] = $user['email'];
        
        return ['errno' => 202, 'error' => 'Acceso válido', 'user' => $user];
    }
    
    public function logout() {
        session_destroy();
    }
    
    public function getClientInfo() {
        return [
            'ip' => $_SERVER['REMOTE_ADDR'] ?? 'Unknown',
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown'
        ];
    }
}

?>