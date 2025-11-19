<?php

require_once 'models/DBAbstract.php';

class AdminModel extends DBAbstract {
    public function getUserCount() {
        $result = $this->query("SELECT COUNT(*) as total FROM usuariosEstacion");
        return $result[0]['total'];
    }
    
    public function getClientCount() {
        $result = $this->query("SELECT COUNT(DISTINCT ip) as total FROM tracker");
        return $result[0]['total'];
    }
}

if (!isset($_SESSION)) session_start();

if (!isset($_SESSION['user']) || $_SESSION['user']['email'] != 'admin-estacion') {
    header("Location: ?slug=login");
    exit();
}

$admin = new AdminModel();
$userCount = $admin->getUserCount();
$clientCount = $admin->getClientCount();

$tpl = new Enano("administrator");
$tpl->assignVar([
    "USER_COUNT" => $userCount,
    "CLIENT_COUNT" => $clientCount
]);
$tpl->printToScreen();

?>