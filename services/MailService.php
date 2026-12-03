<?php

require_once dirname(__DIR__) . '/vendor/autoload.php';

// Point to the parent directory where .env actually lives
$dotenv = Dotenv\Dotenv::createImmutable(dirname(__DIR__));
$dotenv->safeLoad(); // safeLoad() prevents crashes if already loaded or missing

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

function sendVerificationEmail($toEmail, $code)
{
    $smtpUser = $_ENV['SMTP_USER'] ?? getenv('SMTP_USER') ?: '';
    $smtpPass = $_ENV['SMTP_PASS'] ?? getenv('SMTP_PASS') ?: '';
    $fromName = $_ENV['SMTP_FROM_NAME'] ?? getenv('SMTP_FROM_NAME') ?: 'MediBooking';

    if ($smtpUser === '' || $smtpPass === '') {
        error_log("Mailer Error: SMTP_USER or SMTP_PASS is missing from .env");
        return false;
    }

    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = $smtpUser;
        $mail->Password = $smtpPass;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;
        $mail->CharSet = 'UTF-8';

        // Gmail requires setFrom() to match the authenticated SMTP account (or an authorized alias)
        $mail->setFrom($smtpUser, $fromName);
        $mail->addAddress($toEmail);

        $mail->isHTML(true);
        $mail->Subject = 'Votre code de vérification';

        $mail->Body = '
            <div style="font-family: Arial, sans-serif; padding: 20px; background-color: #f9f9f9; color: #333;">
                <div style="max-width: 600px; margin: auto; background: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                    <div style="background-color: #007bff; color: white; padding: 20px; text-align: center;">
                        <h2 style="margin: 0;">MediBooking</h2>
                    </div>
                    <div style="padding: 30px; text-align: center;">
                        <h3 style="margin-bottom: 10px;">Code de vérification</h3>
                        <p style="font-size: 18px; margin-bottom: 20px;">Merci de vérifier votre adresse e-mail.</p>
                        <div style="display: inline-block; padding: 15px 25px; background-color: #007bff; color: #fff; font-size: 24px; border-radius: 6px; letter-spacing: 2px;">
                            ' . htmlspecialchars((string) $code, ENT_QUOTES, 'UTF-8') . '
                        </div>
                        <p style="margin-top: 30px; font-size: 14px; color: #666;">
                            Si vous n\'avez pas demandé ce code, veuillez ignorer cet e-mail.
                        </p>
                    </div>
                    <div style="background-color: #f1f1f1; padding: 15px; text-align: center; font-size: 12px; color: #888;">
                        © ' . date("Y") . ' MediBooking. Tous droits réservés.
                    </div>
                </div>
            </div>';

        $mail->AltBody = "Votre code de vérification est : $code\n\nSi vous n'avez pas demandé ce code, veuillez ignorer ce message.\n\nMediBooking";

        $mail->send();
        return true;

    } catch (Exception $e) {
        error_log("Mailer Error: {$mail->ErrorInfo}");
        return false;
    }
}