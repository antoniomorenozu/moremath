<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") exit("Acceso no autorizado");
if (!isset($_POST["consentimiento"])) exit("Consentimiento no otorgado");

$nombre  = trim(strip_tags($_POST["nombre"] ?? ""));
$email   = filter_var($_POST["email"] ?? "", FILTER_SANITIZE_EMAIL);
$mensaje = trim(strip_tags($_POST["mensaje"] ?? ""));

if ($nombre === "" || $email === "") exit("Datos incompletos");

// 1. Definir el nombre del archivo (ejemplo: contactos.txt)
$archivo = "contactos.txt";

// 2. Formatear el contenido que se guardará
// Usamos PHP_EOL para un salto de línea compatible con cualquier sistema
$contenido = "------------------------------------------\n";
$contenido .= "Fecha: " . date("Y-m-d H:i:s") . "\n";
$contenido .= "Nombre: $nombre\n";
$contenido .= "Email: $email\n";
$contenido .= "Mensaje: $mensaje\n";
$contenido .= "Consentimiento GDPR otorgado.\n";
$contenido .= "------------------------------------------\n\n";

// 3. Guardar en el archivo
// FILE_APPEND evita que se borre lo anterior; LOCK_EX evita escritura simultánea
file_put_contents($archivo, $contenido, FILE_APPEND | LOCK_EX);

echo "Datos guardados correctamente.";

header("Location: https://www.paypal.com/donate/?hosted_button_id=L8DVQAHBXWR3Q");
exit;
