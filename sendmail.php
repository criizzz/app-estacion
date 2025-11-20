<?php

require_once 'librarys/mp-mailer/Mailer/src/PHPMailer.php';
require_once 'librarys/mp-mailer/Mailer/src/SMTP.php';
require_once 'librarys/mp-mailer/Mailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

if ($_POST['send'] == 'mail') {

	$mail = new PHPMailer(true);

	try {
		$mail->isSMTP();
		$mail->Host       = 'smtp.gmail.com';
		$mail->SMTPAuth   = true;
		$mail->Username   = 's99921896@gmail.com';
		$mail->Password   = 'uhhc cliy itmj vgcq';
		$mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
		$mail->Port       = 587;

		$mail->setFrom('s99921896@gmail.com', 'MP-Mailer');
		$mail->addAddress($_POST['destinatario']);

		$mail->isHTML(true);
		$mail->Subject = $_POST['motivo'];
		$mail->Body    = $_POST['contenido'];

		$mail->send();
		echo json_encode(['errno' => 0, 'error' => 'Mensaje enviado']);
	} catch (Exception $e) {
		echo json_encode(['errno' => 1, 'error' => "Error: {$mail->ErrorInfo}"]);
	}
}

?>