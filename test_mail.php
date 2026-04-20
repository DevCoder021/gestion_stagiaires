<?php
// ⚠️ FICHIER DE DIAGNOSTIC — À SUPPRIMER APRÈS LE TEST
session_start();
require_once 'config/database.php';
require_once 'config/mailer.php';

echo "<h2>Diagnostic email Stagium</h2>";

// 1. Vérifier le logo
$logo_png = __DIR__ . '/assets/stagium.png';
$logo_svg = __DIR__ . '/assets/stagium.svg';
echo "<p>Logo PNG : " . (file_exists($logo_png) ? "✅ Trouvé" : "❌ Introuvable — " . $logo_png) . "</p>";
echo "<p>Logo SVG : " . (file_exists($logo_svg) ? "✅ Trouvé" : "❌ Introuvable — " . $logo_svg) . "</p>";

// 2. Vérifier la config SMTP
echo "<p>SMTP Host : " . MAIL_HOST . "</p>";
echo "<p>SMTP User : " . MAIL_USERNAME . "</p>";
echo "<p>From : " . MAIL_FROM . "</p>";

// 3. Test envoi direct avec PHPMailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$mail = new PHPMailer(true);
try {
    $mail->isSMTP();
    $mail->Host       = MAIL_HOST;
    $mail->SMTPAuth   = true;
    $mail->Username   = MAIL_USERNAME;
    $mail->Password   = MAIL_PASSWORD;
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
    $mail->Port       = 465;
    $mail->CharSet    = 'UTF-8';
    $mail->SMTPDebug  = 2; // Affiche tous les détails SMTP
    $mail->Debugoutput = 'html';

    $mail->setFrom(MAIL_FROM, MAIL_FROM_NAME);
    $mail->addAddress('aurioledion939@gmail.com', 'Test');
    $mail->isHTML(true);
    $mail->Subject = 'Test SMTP Stagium';
    $mail->Body    = '<p>Test de connexion SMTP.</p>';

    $mail->send();
    echo "<p style='color:green'>✅ Email envoyé avec succès !</p>";
} catch (Exception $e) {
    echo "<p style='color:red'>❌ Erreur : " . $e->getMessage() . "</p>";
    echo "<p style='color:red'>PHPMailer : " . $mail->ErrorInfo . "</p>";
}
?>