<?php
require '../MODELO/conexion.php'; // tu conexión a la BD

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $correo = filter_var($_POST['correo'], FILTER_SANITIZE_EMAIL);
    if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        echo "Correo inválido.";
        exit;
    }

    // 1. Verificar si existe el usuario
    $stmt = $conexion->prepare("SELECT id FROM usuarios WHERE correo = ?");
    $stmt->bind_param("s", $correo);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        $id = $row['id'];

        // 2. Generar token único y guardarlo
        $token = bin2hex(random_bytes(16));
        $expira = date("Y-m-d H:i:s", strtotime("+1 hour"));

        $conexion->query("INSERT INTO password_resets (user_id, token, expira)
                          VALUES ('$id', '$token', '$expira')");

        // 3. Enlace de recuperación
        $link = "http://proyectc.mywebcommunity.org/VISTA/reset.php?token=" . $token;

        // 4. Preparar y enviar correo con Brevo
        $subject = "Recuperar contraseña";
        $message = "Haz clic en este enlace para recuperar tu contraseña:<br><a href='$link'>$link</a>";

        sendMailBrevo($correo, $subject, $message);

    } else {
        echo "No existe un usuario con ese correo.";
    }
}

/**
 * Función para enviar correo con Brevo API
 */
function sendMailBrevo($to, $subject, $message) {
    $apiKey = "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"; // cambia por tu API Key

    $data = [
        "sender" => ["name" => "ALIDET", "email" => "sergio.quetzal.j.t@gmail.com"], // cambiar por remitente verificado
        "to" => [["email" => $to]],
        "subject" => $subject,
        "htmlContent" => "<html><body>$message</body></html>"
    ];

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, "https://api.brevo.com/v3/smtp/email");
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "accept: application/json",
        "api-key: $apiKey",
        "content-type: application/json"
    ]);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

    $response = curl_exec($ch);

    if (curl_errno($ch)) {
        error_log("Error cURL Brevo: " . curl_error($ch));
        echo "Error al enviar el correo.";
    } else {
        $responseData = json_decode($response, true);
        if(isset($responseData['messageId'])) {
            echo "Se envió un correo con el enlace de recuperación.";
        } else {
            error_log("Error al enviar correo Brevo: " . $response);
            echo "Error al enviar el correo.";
        }
    }

    curl_close($ch);
}
