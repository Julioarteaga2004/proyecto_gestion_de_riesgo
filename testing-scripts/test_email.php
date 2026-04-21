<?php
// Script de prueba para envío de email
$to = "dbcesardiaz@gmail.com";
$subject = "Prueba de envío - SRARO";
$message = "Esta es una prueba del sistema de envío de correos.";
$headers = "From: test@sraro.com\r\n";
$headers .= "Reply-To: test@sraro.com\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

$result = mail($to, $subject, $message, $headers);

if ($result) {
    echo "Email enviado exitosamente";
} else {
    echo "Error al enviar email";
}

// Mostrar configuración actual
echo "<br><br>Configuración SMTP:<br>";
echo "SMTP: " . ini_get('SMTP') . "<br>";
echo "smtp_port: " . ini_get('smtp_port') . "<br>";
echo "sendmail_path: " . ini_get('sendmail_path') . "<br>";
?>