<?php

class MailSender {
    
    public function send($destinatario, $motivo, $contenido, $isHTML = true) {
        $ch = curl_init();
        
        $baseUrl = 'https://mattprofe.com.ar/alumno/9900/Sentinel';
        $sendmailUrl = $baseUrl . '/sendmail.php';
        
        curl_setopt($ch, CURLOPT_URL, $sendmailUrl);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, [
            'destinatario' => $destinatario,
            'motivo' => $motivo,
            'contenido' => $contenido,
            'send' => 'mail'
        ]);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($response === FALSE || $httpCode !== 200) {
            return ['errno' => 1, 'error' => 'Error de conexión con el servicio'];
        }
        
        $result = json_decode($response, true);
        return $result ?: ['errno' => 0, 'error' => 'Correo enviado exitosamente'];
    }
    
    public function getClientInfo() {
        $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'Unknown';
        
        // Detectar SO
        $os = 'Unknown';
        if (preg_match('/Windows/i', $userAgent)) $os = 'Windows';
        elseif (preg_match('/Mac/i', $userAgent)) $os = 'macOS';
        elseif (preg_match('/Linux/i', $userAgent)) $os = 'Linux';
        elseif (preg_match('/Android/i', $userAgent)) $os = 'Android';
        elseif (preg_match('/iPhone|iPad/i', $userAgent)) $os = 'iOS';
        
        // Detectar navegador
        $browser = 'Unknown';
        if (preg_match('/Chrome/i', $userAgent)) $browser = 'Chrome';
        elseif (preg_match('/Firefox/i', $userAgent)) $browser = 'Firefox';
        elseif (preg_match('/Safari/i', $userAgent)) $browser = 'Safari';
        elseif (preg_match('/Edge/i', $userAgent)) $browser = 'Edge';
        
        return [
            'ip' => $ip,
            'os' => $os,
            'browser' => $browser
        ];
    }
}