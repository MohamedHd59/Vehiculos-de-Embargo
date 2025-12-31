<?php
// Configuration
$destinataire = "ton-email@gmail.com"; // REMPLACE PAR TON EMAIL
$sujet = "Nuevo mensaje de contacto";

// Vérifier si le formulaire a été soumis
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Récupérer les données du formulaire
    $nombre = htmlspecialchars($_POST['nombre']);
    $email = htmlspecialchars($_POST['email']);
    $telefono = htmlspecialchars($_POST['telefono']);
    $asunto = htmlspecialchars($_POST['asunto']);
    $mensaje = htmlspecialchars($_POST['mensaje']);
    
    // Date et heure
    $fecha = date("d/m/Y H:i:s");
    
    // Construire le message
    $message = "
    ======================================
    NUEVO MENSAJE DE CONTACTO
    ======================================
    
    📋 INFORMACIÓN DEL CONTACTO:
    ----------------------------
    Nombre: $nombre
    Email: $email
    Teléfono: $telefono
    Asunto: $asunto
    
    📝 MENSAJE:
    ------------
    $mensaje
    
    📅 Fecha y hora: $fecha
    📍 IP del cliente: " . $_SERVER['REMOTE_ADDR'] . "
    
    ======================================
    Este mensaje fue enviado desde el formulario de contacto.
    ";
    
    // Entêtes de l'email
    $headers = "From: Vehiculos de Embargo <no-reply@vehiculosdeembargo.com>\r\n";
    $headers .= "Reply-To: $email\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
    
    // Envoyer l'email
    if (mail($destinataire, $sujet, $message, $headers)) {
        // Redirection vers une page de confirmation
        header("Location: index.html?success=2#contacto");
        exit();
    } else {
        // En cas d'erreur
        header("Location: index.html?error=2#contacto");
        exit();
    }
} else {
    // Si accès direct au fichier
    header("Location: index.html");
    exit();
}
?>