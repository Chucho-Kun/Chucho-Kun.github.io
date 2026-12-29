<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require 'phpMailer/autoload.php';

$mail = new PHPMailer;
$mail->SMTPDebug = 4;                               
$mail->isSMTP();                                      
$mail->Host = 'mail.gamero.mx';  
$mail->SMTPAuth = true;                               
$mail->Username = 'gamero-bot@gamero.mx';                 
$mail->Password = '@Gatito22@';                           
$mail->SMTPSecure = '';                            
$mail->Port = 587;                                 
$mail->SMTPOptions = array(
	'ssl' => array(
		'verify_peer' => false,
		'verify_peer_name' => false,
		'allow_self_signed' => true
	)
);
$mail->smtpClose();


$mail->setFrom('gamero-bot@gamero.mx', 'GAMERO Avisos:');
//desarrolladorwebodm@gmail.com
$mail->addAddress('desarrolladorwebodm@gmail.com', 'Chucho-Kun');     
//$mail->addAddress('luiscazares@servidor.com');               
//$mail->addReplyTo('webmaster@servidor.com', 'Contacto');
//$mail->addCC('cc@servidor.com');
//$mail->addBCC('bcc@servidor.com');
$mail->isHTML(true);                                  
$mail->CharSet = 'UTF-8';
 
$mail->Subject = '🕹 Chucho-Kun ya nos llegó tu Videojuego';
$mail->Body    = '<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
	<title></title>
</head>
<body style="margin: 0;">
<div style="opacity: 0">🎮 Super Neptunia RPG acaba de llegar a la Sucursal Gamero - Frikiplaza</div>


<div style="width: 100%;text-align: center;">
	<table border="0" style="width: 100%;max-width: 600px;background-color: #efefef;display: inline-table;">
		<tr>
			<td>
				<div style="width: 100%;text-align: center;background-color: #C1272D;"><img style="padding: 10px;" width="90" src="https://gamero.mx/resources/logob.png"></div>
			</td>
		</tr>
		<tr>
			<td>
				<p style="width: 100%;text-align: center;">YA NOS LLEGÓ TU TITULO</p>
			</td>
		</tr>
		<tr>
			<td>
				<table border="1" style="display: inline-table;">
						<tr>
							<td>
							<div style="width: 100%"><img style="width: 100%;max-width: 170px; display: inline-block;" src="https://gamero.mx/portadas/nintendoswitch/18.jpg" /></div>
							</td>
							<td>
								<table border="1" style="display: inline-table;">
									<tr>
										<td>primero</td>
									</tr>
									<tr>
										<td>segundo</td>
									</tr>
									<tr>
										<td>tercero</td>
									</tr>
								</table>
							</td>
						</tr>
				</table>
			</td>
		</tr>
		<tr>
			<td>
				<p style="width: 200px;background-color: #C1272D;color: white;width: 200;display: inline-block;padding: 10px;border-radius: 10px;">COTIZA</p>
			</td>
		</tr>
	</table>
</div>
</body>
</html>';
$mail->AltBody = 'Texto para clientes de correo electrónico sin soporte HTML';
 
if ($mail->send()) {
  echo "MENSAJE SE HA ENVIADO";
} else {
  echo "ERROR AL ENVIAR MENSAJE";
}
























