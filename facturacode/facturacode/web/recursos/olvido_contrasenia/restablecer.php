<?php 
require_once 'conexion.php';
require_once '../../../vendor/autoload.php';

use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Reference;
use Symfony\Component\Security\Core\Encoder\EncoderFactoryInterface;
use Symfony\Component\Security\Core\Encoder\MessageDigestPasswordEncoder;
//var_dump($_SERVER);die;
$idusuario = $_POST['id'];
$idusuario = base64_decode($idusuario);
$password = $_POST['password'];
$salt = md5(time());
$encoder = new \Symfony\Component\Security\Core\Encoder\MessageDigestPasswordEncoder('sha512', true, 10);
$password = $encoder->encodePassword($password, $salt);
$sql = "UPDATE User SET password = ?, salt = ? WHERE id = ?";
$consulta = $conn->prepare($sql);
$consulta->bind_param('ssi', $password, $salt, $idusuario);
if ($consulta->execute()) {
    $lista = array(
        true
    );
} else {
    $lista = array(
        false
    );
}
// Devolver la lista como JSON
header('Content-Type: application/json');
echo json_encode($lista);
?>