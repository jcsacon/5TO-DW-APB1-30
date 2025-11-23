<?php
/**
 * Procesador de Formulario de Contacto
 * - Validación en servidor
 * - Guardado en base de datos
 * - Envío de email con PHPMailer
 */

// Incluir archivos necesarios
require_once 'config/database.php';
require_once 'phpmailer/PHPMailer.php';
require_once 'phpmailer/SMTP.php';
require_once 'phpmailer/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception as PHPMailerException;

// Evitar que mensajes de error en HTML rompan la respuesta JSON en desarrollo local
ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
error_reporting(0);

// Iniciar buffer de salida para limpiar cualquier salida no deseada
ob_start();

// Configurar cabeceras para JSON
header('Content-Type: application/json; charset=utf-8');

// Función para limpiar datos de entrada
function limpiarDato($dato) {
    $dato = trim($dato);
    $dato = stripslashes($dato);
    $dato = htmlspecialchars($dato, ENT_QUOTES, 'UTF-8');
    return $dato;
}

// Verificar que sea una petición POST
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    ob_clean();
    echo json_encode([
        'success' => false,
        'message' => 'Método no permitido'
    ]);
    ob_end_flush();
    exit;
}

// Variables de respuesta
$response = [
    'success' => false,
    'message' => '',
    'errors' => []
];

// Obtener y limpiar datos del formulario
$nombre = isset($_POST['nombre']) ? limpiarDato($_POST['nombre']) : '';
$email = isset($_POST['email']) ? limpiarDato($_POST['email']) : '';
$mensaje = isset($_POST['mensaje']) ? limpiarDato($_POST['mensaje']) : '';

// VALIDACIONES EN SERVIDOR
$errores = [];

// Validar nombre
if (empty($nombre)) {
    $errores[] = "El nombre es obligatorio";
} elseif (strlen($nombre) < 3) {
    $errores[] = "El nombre debe tener al menos 3 caracteres";
} elseif (strlen($nombre) > 50) {
    $errores[] = "El nombre no puede exceder 50 caracteres";
}

// Validar email
if (empty($email)) {
    $errores[] = "El email es obligatorio";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errores[] = "El formato del email no es válido";
}

// Validar mensaje
if (empty($mensaje)) {
    $errores[] = "El mensaje es obligatorio";
} elseif (strlen($mensaje) < 10) {
    $errores[] = "El mensaje debe tener al menos 10 caracteres";
} elseif (strlen($mensaje) > 500) {
    $errores[] = "El mensaje no puede exceder 500 caracteres";
}

// Si hay errores, devolverlos
if (!empty($errores)) {
    $response['errors'] = $errores;
    $response['message'] = 'Por favor, corrige los errores en el formulario';
    ob_clean();
    echo json_encode($response);
    ob_end_flush();
    exit;
}

// GUARDAR EN BASE DE DATOS
try {
    $conn = getConnection();
    
    // Preparar consulta SQL
    $stmt = $conn->prepare("INSERT INTO contactos (nombre, email, mensaje, ip_address, user_agent) VALUES (?, ?, ?, ?, ?)");
    
    // Obtener información adicional
    $ip_address = $_SERVER['REMOTE_ADDR'];
    $user_agent = $_SERVER['HTTP_USER_AGENT'];
    
    // Vincular parámetros
    $stmt->bind_param("sssss", $nombre, $email, $mensaje, $ip_address, $user_agent);
    
    // Ejecutar consulta
    if (!$stmt->execute()) {
        throw new Exception("Error al guardar en la base de datos");
    }
    
    $stmt->close();
    closeConnection($conn);
    
} catch (\Exception $e) {
    $response['message'] = 'Error al guardar el mensaje. Por favor, intenta nuevamente.';
    $response['errors'][] = $e->getMessage();
    ob_clean();
    echo json_encode($response);
    ob_end_flush();
    exit;
}

// ENVIAR EMAIL CON PHPMAILER
try {
    $mail = new PHPMailer(true);
    
    // Configuración del servidor SMTP
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';  // Cambiar según tu proveedor
    $mail->SMTPAuth   = true;
    $mail->Username   = 'saconjhon@gmail.com';  // TU EMAIL AQUÍ
    $mail->Password   = 'bklz isuq owvu obsn';   // TU CONTRASEÑA DE APLICACIÓN AQUÍ
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
    $mail->Port       = 465;
    $mail->CharSet    = 'UTF-8';
    
    // Configuración del email
    $mail->setFrom('saconjhon@gmail.com', 'Portafolio Jhon Sacon');
    $mail->addAddress('saconjhon@gmail.com', 'Jhon Sacon'); // Tu email donde recibirás los mensajes
    $mail->addReplyTo($email, $nombre); // Email del usuario que envió el mensaje
    
    // Contenido del email
    $mail->isHTML(true);
    $mail->Subject = 'Nuevo mensaje desde el portafolio - ' . $nombre;
    
    $mail->Body = "
    <html>
    <head>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background-color: #0c1618; color: white; padding: 20px; text-align: center; }
            .content { background-color: #f7fbfd; padding: 20px; border: 1px solid #ddd; }
            .field { margin-bottom: 15px; }
            .label { font-weight: bold; color: #6f1d1b; }
            .value { margin-top: 5px; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h2>Nuevo mensaje de contacto</h2>
            </div>
            <div class='content'>
                <div class='field'>
                    <div class='label'>Nombre:</div>
                    <div class='value'>{$nombre}</div>
                </div>
                <div class='field'>
                    <div class='label'>Email:</div>
                    <div class='value'>{$email}</div>
                </div>
                <div class='field'>
                    <div class='label'>Mensaje:</div>
                    <div class='value'>" . nl2br($mensaje) . "</div>
                </div>
                <div class='field'>
                    <div class='label'>Fecha:</div>
                    <div class='value'>" . date('d/m/Y H:i:s') . "</div>
                </div>
            </div>
        </div>
    </body>
    </html>
    ";
    
    $mail->AltBody = "Nuevo mensaje de: {$nombre}\nEmail: {$email}\n\nMensaje:\n{$mensaje}";
    
    // Enviar email
    $mail->send();
    
    // Respuesta exitosa
    $response['success'] = true;
    $response['message'] = '¡Mensaje enviado correctamente! Te contactaré pronto.';
    
} catch (PHPMailerException $e) {
    // Si falla el email por PHPMailer pero se guardó en BD
    $response['success'] = true;
    $response['message'] = 'Mensaje guardado correctamente. El email no pudo ser enviado en este momento.';
    $response['errors'][] = 'Error de email: ' . $e->getMessage();
} catch (\Exception $e) {
    // Cualquier otro error no relacionado con PHPMailer
    $response['success'] = true;
    $response['message'] = 'Mensaje guardado correctamente. Ocurrió un problema al enviar el email.';
    $response['errors'][] = $e->getMessage();
}

// Devolver respuesta JSON
ob_clean();
echo json_encode($response);
ob_end_flush();
?>
