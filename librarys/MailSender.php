<?php

class MailSender {
    private $config;
    
    public function __construct($config = []) {
        $this->config = $config;
    }
    
    public function send($destinatario, $motivo, $contenido, $isHTML = true) {
        // Usar cURL para enviar al mp-mailer
        $ch = curl_init();
        
        curl_setopt($ch, CURLOPT_URL, 'https://mattprofe.com.ar/alumno/9900/mp-mailer-master/sendmail.php');
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, [
            'destinatario' => $destinatario,
            'motivo' => $motivo,
            'contenido' => $contenido,
            'send' => 'mail'
        ]);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        
        $response = curl_exec($ch);
        curl_close($ch);
        
        if ($response === FALSE) {
            return ['errno' => 1, 'error' => 'Error de conexión'];
        }
        
        $result = json_decode($response, true);
        return $result ?: ['errno' => 0, 'error' => 'Enviado con éxito'];
    }
}