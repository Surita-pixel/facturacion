<?php
require_once('PHPMailer-5.2.26/PHPMailerAutoload.php');
require_once 'conexion.php';
include ('configuration.php');
// Recuperar el valor del usuario enviado por AJAX
$correo = $_POST['correo'];
$sql = "SELECT id, username,nombre,email FROM User WHERE email = ? or username = ? or telefono = ?";
$consulta = $conn->prepare($sql);
$consulta->bind_param('sss', $correo,$correo,$correo);
$consulta->execute();
$resultado = $consulta->get_result();
// Verificar si la consulta fue exitosa
if ($resultado->num_rows > 0) {
    // Obtener un solo resultado como array asociativo
    $fila = $resultado->fetch_assoc();
    if($fila != null or $fila != ''){
        $mail = new PHPMailer;
        $mail->isSMTP();                            // Set mailer to use SMTP
        $mail->Host = HOST;             // Specify main and backup SMTP servers
        $mail->SMTPAuth = true;                     // Enable SMTP authentication
        $mail->Username = USERMAIL;          // SMTP username
        $mail->Password = PASSMAIL; // SMTP password
        $mail->SMTPSecure = SECURE;                  // Enable TLS encryption, `ssl` also accepted
        $mail->Port = PORT;                  // TCP port to connect to
        $cor = $fila['email'];
        $id = base64_encode($fila['id']);
        $username = base64_encode($fila['username']);
        $email = base64_encode($fila['email']);
        if (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') {
            $http = 'https';
        } else {
            $http = 'http';
        }
        $SERVER_NAME= $_SERVER['SERVER_NAME'];
        $SERVER_PORT= $_SERVER['SERVER_PORT'];

        //$mail->addAddress('juanpulga99o@gmail.com');   // Add a recipient
        $mail->addAddress($cor);
        $mail->isHTML(true);  // Set email format to HTML
        $mail->setFrom('pulgajuan1999@gmail.com', 'InvoExpress');
        $bodyContent = "Estimado(a):<br><bold> " . $fila['nombre'] .  ",</bold><br> para la recuperacion de la contraseña ingrese al siguiente link
        <br> <a href='".$http."://".$SERVER_NAME.":".$SERVER_PORT."/recursos/olvido_contrasenia/new_password.php?id=`". $id ."`&username=`". $username ."`&email=`". $email ."`'>ingresar</a>";
        $mail->Subject = ' Facturacion Electronica';
        $mail->Body = $bodyContent;
        //$mail->addAttachment('../../comprobantes/'.$claveAcceso.'.pdf');
        //$mail->addAttachment('../../comprobantes/'.$claveAcceso.'.xml');
        
        if (!$mail->send()) {
            echo 'Message could not be sent.';
            echo 'Mailer Error: ' . $mail->ErrorInfo;
            $lista = array(
                false
            );
        } else {
            $lista = $fila;
        }
        var_dump($mail->send());die;    
    }else{
        $lista = array(
            false
        );
    }
} else {
    echo "Error en la consulta: " . $conn->error;
}
// Devolver la lista como JSON
header('Content-Type: application/json');
echo json_encode($lista);
?>