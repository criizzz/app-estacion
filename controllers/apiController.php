<?php
error_reporting(0);
ini_set('display_errors', 0);

require_once __DIR__ . '/../models/DBAbstract.php';
require_once __DIR__ . '/../librarys/MailSender.php';

class ApiController extends DBAbstract {
    
    public function __construct() {
        parent::__construct();
        
        if (isset($_GET['list-clients-location'])) {
            $this->listClientsLocation();
        }
        
        if (isset($_POST['send']) && $_POST['send'] === 'mail') {
            $this->sendMail();
        }
    }
    
    private function listClientsLocation() {
        header('Content-Type: application/json');
        
        $sql = "SELECT ip, latitud, longitud, COUNT(*) as cantidad_accesos 
                FROM tracker 
                WHERE latitud IS NOT NULL AND longitud IS NOT NULL
                GROUP BY ip, latitud, longitud";
        
        $result = $this->query($sql);
        
        $response = [];
        if (is_array($result)) {
            foreach ($result as $row) {
                if ($row['latitud'] != 0 && $row['longitud'] != 0) {
                    $response[] = [
                        'ip' => $row['ip'],
                        'latitud' => floatval($row['latitud']),
                        'longitud' => floatval($row['longitud']),
                        'cantidad_accesos' => intval($row['cantidad_accesos'])
                    ];
                }
            }
        }
        
        echo json_encode($response);
        exit();
    }
    
    private function sendMail() {
        header('Content-Type: application/json');
        
        $destinatario = $_POST['destinatario'] ?? '';
        $motivo = $_POST['motivo'] ?? '';
        $contenido = $_POST['contenido'] ?? '';
        
        if (empty($destinatario) || empty($motivo) || empty($contenido)) {
            echo json_encode(['errno' => 1, 'error' => 'Faltan datos requeridos']);
            exit();
        }
        
        if (!filter_var($destinatario, FILTER_VALIDATE_EMAIL)) {
            echo json_encode(['errno' => 1, 'error' => 'Email inválido']);
            exit();
        }
        
        $mailSender = new MailSender();
        $result = $mailSender->send($destinatario, $motivo, $contenido);
        
        echo json_encode($result);
        exit();
    }
}

new ApiController();

?>