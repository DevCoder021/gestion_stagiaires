<?php
// =============================================================
//  config/mailer.php
//  Fonction centrale d'envoi d'email via PHPMailer + Brevo
// =============================================================

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/mail.php';

// =============================================================
//  envoyer_email($sujet, $message_html, $message_texte)
//  Envoie un email au maître de stage (MAIL_ADMIN)
//  Retourne true si succès, false si échec
// =============================================================
function envoyer_email(string $sujet, string $message_html, string $message_texte = '', array $destinataires_sup = []): bool {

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

        $mail->setFrom(MAIL_FROM, MAIL_FROM_NAME);

        // Destinataire principal — le maître de stage (admin)
        $pdo   = get_pdo();
        $admin = $pdo->query("SELECT nom, email FROM utilisateurs WHERE actif = 1 LIMIT 1")->fetch();

        if (!$admin || empty($admin['email'])) {
            error_log('Envoi email : aucun admin trouvé en base');
            return false;
        }

        $mail->addAddress($admin['email'], $admin['nom']);

        // Destinataires supplémentaires (ex: le stagiaire)
        foreach ($destinataires_sup as $dest) {
            if (!empty($dest['email'])) {
                $mail->addAddress($dest['email'], $dest['nom'] ?? '');
            }
        }

        // Contenu
        $mail->isHTML(true);
        $mail->Subject = $sujet;
        $mail->Body    = $message_html;
        $mail->AltBody = $message_texte ?: strip_tags($message_html);

        // Attacher le logo en pièce jointe inline (CID)
        // Chercher stagium.png OU stagium.svg selon ce qui existe
        $logo_path = __DIR__ . '/../assets/stagium.png';
        $logo_svg  = __DIR__ . '/../assets/stagium.svg';

        if (file_exists($logo_path)) {
            $mail->addEmbeddedImage($logo_path, 'logo_stagium', 'stagium.png', 'base64', 'image/png');
        } elseif (file_exists($logo_svg)) {
            $mail->addEmbeddedImage($logo_svg, 'logo_stagium', 'stagium.svg', 'base64', 'image/svg+xml');
        }
        // Si aucun logo trouvé, l'email part quand même sans logo

        $mail->send();
        return true;

    } catch (Exception $e) {
        error_log('Erreur envoi email : ' . $e->getMessage() . ' | ' . $mail->ErrorInfo);
        return false;
    }
}

// =============================================================
//  email_notification_html() — Template professionnel Stagium
// =============================================================
function email_notification_html(string $nom_stagiaire, string $message, string $type, string $nom_admin = '', bool $pour_stagiaire = false): string {

    $couleur = match($type) {
        'fin_proche'    => '#DC2626',
        'stage_termine' => '#4B5563',
        default         => '#059669',
    };
    $couleur_bg = match($type) {
        'fin_proche'    => '#FEF2F2',
        'stage_termine' => '#F9FAFB',
        default         => '#ECFDF5',
    };
    $titre = match($type) {
        'fin_proche'    => 'Fin de contrat imminente',
        'stage_termine' => 'Stage clôturé',
        default         => 'Rapport de suivi de stage',
    };
    $icone = match($type) {
        'fin_proche'    => '⚠️',
        'stage_termine' => '✅',
        default         => '🔔',
    };

    // Salutation personnalisée
    if ($pour_stagiaire) {
        $salutation  = "Bonjour <strong>{$nom_stagiaire}</strong>,";
        $intro       = "Nous vous adressons ce message de la plateforme <strong>Stagium</strong>, concernant l'avancement de votre stage.";
        $cta_texte   = "Contacter votre maître de stage";
        $sous_titre  = "Information concernant votre stage en cours.";
    } else {
        $salutation  = !empty($nom_admin) ? "Bonjour <strong>{$nom_admin}</strong>," : "Bonjour,";
        $intro       = "Vous recevez cette alerte automatique de <strong>Stagium</strong> concernant un stagiaire placé sous votre encadrement à l'Université Alassane Ouattara de Bouaké.";
        $cta_texte   = "Accéder au dossier";
        $sous_titre  = match($type) {
            'fin_proche'    => "Une action est requise concernant un stagiaire sous votre encadrement.",
            'stage_termine' => "Le stage suivant a atteint sa date d'échéance.",
            default         => "Une mise à jour automatique concerne un stagiaire sous votre encadrement.",
        };
    }

    $date     = date('d/m/Y');
    $heure    = date('H:i');
    // Logo intégré via CID — attaché directement dans l'email
    $logo_src = 'cid:logo_stagium';

    $html = <<<HTML
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>{$titre} — Stagium</title></head>
<body style="margin:0;padding:0;background:#F1F5F9;font-family:Arial,sans-serif;">
<table width="100%" cellpadding="0" cellspacing="0" style="background:#F1F5F9;padding:40px 16px;">
<tr><td align="center">
<table width="580" cellpadding="0" cellspacing="0" style="max-width:580px;width:100%;">

  <tr><td align="center" style="padding-bottom:24px;">
    <table cellpadding="0" cellspacing="0"><tr>
      <td style="vertical-align:middle;padding-right:12px;">
        <img src="{$logo_src}" width="44" height="44" alt="Stagium" style="display:block;">
      </td>
      <td style="vertical-align:middle;">
        <p style="margin:0;font-size:22px;font-weight:700;color:#0F172A;">Stagium</p>
        <p style="margin:2px 0 0;font-size:11px;color:#64748B;text-transform:uppercase;letter-spacing:.05em;">Université Alassane Ouattara · Bouaké</p>
      </td>
    </tr></table>
  </td></tr>

  <tr><td style="background:#fff;border-radius:20px;overflow:hidden;box-shadow:0 4px 24px rgba(0,0,0,.06);">

    <table width="100%" cellpadding="0" cellspacing="0">
      <tr><td style="background:{$couleur};padding:28px 36px;">
        <p style="margin:0;font-size:26px;line-height:1;">{$icone}</p>
        <p style="margin:10px 0 0;font-size:20px;font-weight:700;color:#fff;">{$titre}</p>
        <p style="margin:6px 0 0;font-size:13px;color:rgba(255,255,255,.85);">{$sous_titre}</p>
      </td></tr>
    </table>

    <table width="100%" cellpadding="0" cellspacing="0">
      <tr><td style="padding:32px 36px;">

        <p style="margin:0 0 8px;font-size:15px;color:#374151;line-height:1.7;">{$salutation}</p>
        <p style="margin:0 0 28px;font-size:14px;color:#6B7280;line-height:1.8;">{$intro}</p>

        <table width="100%" cellpadding="0" cellspacing="0" style="background:{$couleur_bg};border-radius:14px;border-left:5px solid {$couleur};margin-bottom:28px;">
          <tr><td style="padding:20px 24px;">
            <p style="margin:0 0 4px;font-size:10px;font-weight:700;color:#9CA3AF;text-transform:uppercase;letter-spacing:.1em;">Stagiaire concerné</p>
            <p style="margin:0 0 12px;font-size:18px;font-weight:700;color:#111827;">{$nom_stagiaire}</p>
            <p style="margin:0;font-size:14px;color:#374151;line-height:1.7;">{$message}</p>
          </td></tr>
        </table>

        <p style="margin:0 0 24px;font-size:14px;color:#6B7280;line-height:1.7;">
          Pour consulter le dossier complet et effectuer les actions nécessaires, veuillez vous connecter à votre espace de gestion Stagium.
        </p>

        <table cellpadding="0" cellspacing="0">
          <tr><td style="background:{$couleur};border-radius:12px;">
            <a href="http://localhost/gestion_stagiaires/" style="display:inline-block;padding:14px 32px;font-size:14px;font-weight:700;color:#fff;text-decoration:none;">
              {$cta_texte} →
            </a>
          </td></tr>
        </table>

      </td></tr>
    </table>

    <table width="100%" cellpadding="0" cellspacing="0">
      <tr><td style="background:#F8FAFC;border-top:1px solid #E2E8F0;padding:16px 36px;">
        <p style="margin:0 0 4px;font-size:12px;color:#94A3B8;">Ce message est généré automatiquement par <strong style="color:#64748B;">Stagium</strong>. Merci de ne pas y répondre directement.</p>
        <p style="margin:0;font-size:12px;color:#CBD5E1;">Envoyé le {$date} à {$heure} · Université Alassane Ouattara de Bouaké · Côte d'Ivoire</p>
      </td></tr>
    </table>

  </td></tr>

  <tr><td align="center" style="padding-top:20px;">
    <p style="margin:0;font-size:12px;color:#94A3B8;"><strong style="color:#64748B;">Stagium</strong> · Université Alassane Ouattara de Bouaké · Direction des Études · Côte d'Ivoire</p>
  </td></tr>

</table>
</td></tr>
</table>
</body>
</html>
HTML;

    return $html;
}