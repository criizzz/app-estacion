<?php

require_once 'models/DBAbstract.php';

class TrackerModel extends DBAbstract {
    public function saveClientInfo($ip, $data) {
        $token = hash('sha256', $ip . time());
        $navegador = $_SERVER['HTTP_USER_AGENT'] ?? '';
        $sistema = php_uname('s');
        $sql = "INSERT INTO tracker (token, ip, latitud, longitud, pais, navegador, sistema, add_date) VALUES ('".$token."', '".$ip."', '".$data['latitude']."', '".$data['longitude']."', '".$data['country']."', '".$navegador."', '".$sistema."', NOW())";
        $this->query($sql);
    }
}

if (!isset($_SESSION)) session_start();

if (!isset($_SESSION['user'])) {
    header("Location: ?slug=login");
    exit();
}

$client_ip = $_SERVER['REMOTE_ADDR'];
if ($client_ip == '::1' || $client_ip == '127.0.0.1') {
    $client_ip = '8.8.8.8';
}

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, "http://ipwho.is/".$client_ip);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
curl_close($ch);

if ($response) {
    $data = json_decode($response, true);
    if ($data && isset($data['latitude'])) {
        $tracker = new TrackerModel();
        $tracker->saveClientInfo($client_ip, $data);
    }
}

echo '<link rel="stylesheet" href="static/css/panel.css">';

$tpl = new Enano("panel");
$tpl->printToScreen();

?>