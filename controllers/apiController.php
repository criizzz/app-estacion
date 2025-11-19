<?php

require_once 'models/DBAbstract.php';

class ApiController extends DBAbstract {
    
    public function __construct() {
        parent::__construct();
        
        if (isset($_GET['list-clients-location'])) {
            $this->listClientsLocation();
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
}

new ApiController();

?>