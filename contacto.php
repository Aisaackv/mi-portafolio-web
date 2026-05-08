<?php
/**
 * Script PHP para procesar el formulario de contacto
 * Este archivo debe ser subido junto al index.html a un servidor que soporte PHP.
 */

// Permitir peticiones desde el mismo origen (útil si el front-end y back-end se separan después)
header('Access-Control-Allow-Origin: *');
// Indicar que la respuesta es texto plano
header('Content-Type: text/plain; charset=utf-8');

// Comprobar que la solicitud es POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 1. Recolectar y limpiar los datos del formulario
    $name = strip_tags(trim($_POST["name"]));
    // Eliminar saltos de línea del nombre
    $name = str_replace(array("\r","\n"),array(" "," "),$name);
    
    $email = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
    $subject = strip_tags(trim($_POST["subject"]));
    $message = trim($_POST["message"]);

    // 2. Validación básica
    if ( empty($name) || empty($message) || empty($subject) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        // Establecer código de respuesta 400 (Bad Request)
        http_response_code(400);
        echo "Por favor, completa todos los campos correctamente.";
        exit;
    }

    // 3. Configuración del correo
    // REEMPLAZA ESTO CON TU CORREO REAL
    $recipient = "isaacizurietabaus2009@gmail.com"; 

    // Asunto del correo que recibirás
    $email_subject = "Nuevo Contacto de Portfolio: $subject";

    // Cuerpo del correo
    $email_content = "Has recibido un nuevo mensaje desde tu portfolio web.\n\n";
    $email_content .= "Nombre: $name\n";
    $email_content .= "Email: $email\n\n";
    $email_content .= "Mensaje:\n$message\n";

    // Cabeceras del correo (Para que puedas responder directamente pulsando 'Responder')
    $email_headers = "From: Portfolio Contacto <noreply@tudominio.com>\r\n";
    $email_headers .= "Reply-To: $name <$email>\r\n";
    $email_headers .= "X-Mailer: PHP/" . phpversion();

    // 4. Enviar el correo
    if (mail($recipient, $email_subject, $email_content, $email_headers)) {
        // Éxito - Establecer código 200 (OK)
        http_response_code(200);
        echo "¡Gracias! Tu mensaje ha sido enviado correctamente.";
    } else {
        // Error de servidor - Establecer código 500 (Internal Server Error)
        http_response_code(500);
        echo "¡Ups! Algo salió mal y no pudimos enviar tu mensaje.";
    }

} else {
    // Si no es petición POST - Establecer código 403 (Forbidden)
    http_response_code(403);
    echo "Hubo un problema con tu envío, por favor intenta de nuevo.";
}
?>
