<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once ROOT_PATH . '/vendor/autoload.php';
require_once ROOT_PATH . '/controllers/input-common.php';

$name = '';
$email = '';
$message = '';

$errors = [];
$successMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim((string) ($_POST['name'] ?? ''));
    $email   = trim((string) ($_POST['email'] ?? ''));
    $message = trim((string) ($_POST['message'] ?? ''));

    $errors = checkEmail($email);

    if ($name === '') {
        $errors[] = 'El nombre es obligatorio.';
    } elseif (mb_strlen($name) > 100) {
        $errors[] = 'El nombre no puede superar los 100 caracteres.';
    }

    if ($message === '') {
        $errors[] = 'El mensaje es obligatorio.';
    } elseif (mb_strlen($message) > 5000) {
        $errors[] = 'El mensaje no puede superar los 5000 caracteres.';
    }

    if (!$errors) {
        $smtpUsername  = env('SMTP_USERNAME');
        $smtpPassword  = env('SMTP_PASSWORD');
        $smtpFromEmail = env('SMTP_FROM_EMAIL', $smtpUsername);
        $smtpToEmail   = env('SMTP_TO_EMAIL', $smtpUsername);

        if (
            empty($smtpUsername) ||
            empty($smtpPassword) ||
            empty($smtpFromEmail) ||
            empty($smtpToEmail)
        ) {
            $errors[] = 'El servicio de correo no está configurado correctamente.';
        } else {
            $mail = new PHPMailer(true);

            try {
                $mail->CharSet = 'UTF-8';
                $mail->isSMTP();
                $mail->Host       = env('SMTP_HOST', 'smtp.gmail.com');
                $mail->Port       = (int) env('SMTP_PORT', '587');
                $mail->SMTPAuth   = true;
                $mail->Username   = $smtpUsername;
                $mail->Password   = $smtpPassword;
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;

                $mail->setFrom($smtpFromEmail, 'Afterdark - Formulario de contacto');
                $mail->addAddress($smtpToEmail);
                $mail->addReplyTo($email, $name);

                $mail->isHTML(true);

                $nameForSubject = str_replace(["\r", "\n"], ' ', $name);
                $mail->Subject = 'Nuevo mensaje de contacto: ' . $nameForSubject;

                $mail->Body =
                    '<b>Nombre:</b> ' . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . '<br>' .
                    '<b>Correo:</b> ' . htmlspecialchars($email, ENT_QUOTES, 'UTF-8') . '<br>' .
                    '<b>Mensaje:</b><br>' .
                    nl2br(htmlspecialchars($message, ENT_QUOTES, 'UTF-8'));

                $mail->send();

                $successMessage = 'Mensaje enviado correctamente. Te responderemos lo antes posible.';

                $name = '';
                $email = '';
                $message = '';
            } catch (Exception $exception) {
                $errors[] = 'No se ha podido enviar el correo. Inténtalo de nuevo más tarde.';
            }
        }
    }
}

require ROOT_PATH . '/views/pages/contacto.php';