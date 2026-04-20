<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require_once __DIR__ . '/../config/mailer.php';

function notification_compter_non_lues(): int {
    return (int) get_pdo()->query("SELECT COUNT(*) FROM notifications WHERE lu = 0")->fetchColumn();
}

function notification_get_by_stagiaire(int $id): array {
    $stmt = get_pdo()->prepare("SELECT * FROM notifications WHERE stagiaire_id = :id ORDER BY created_at DESC");
    $stmt->execute([':id' => $id]);
    return $stmt->fetchAll();
}

function notification_get_all(): array {
    return get_pdo()->query("
        SELECT n.*, s.prenom, s.nom, s.matricule
        FROM notifications n
        JOIN stagiaires s ON n.stagiaire_id = s.id
        ORDER BY n.created_at DESC
    ")->fetchAll();
}

function notification_generer_tous(): void {
    $pdo = get_pdo();
    $stagiaires = $pdo->query("
        SELECT s.*, tc.libelle AS contrat_libelle
        FROM stagiaires s
        LEFT JOIN types_contrat tc ON s.type_contrat_id = tc.id
        WHERE s.statut = 'en_cours'
        AND s.date_debut IS NOT NULL
        AND s.date_fin IS NOT NULL
    ")->fetchAll();
    foreach ($stagiaires as $s) {
        notification_generer($s['id']);
    }
}

function notification_generer(int $stagiaire_id): void {

    $pdo  = get_pdo();
    $stmt = $pdo->prepare("
        SELECT s.*, tc.libelle AS contrat_libelle
        FROM stagiaires s
        LEFT JOIN types_contrat tc ON s.type_contrat_id = tc.id
        WHERE s.id = :id
    ");
    $stmt->execute([':id' => $stagiaire_id]);
    $s = $stmt->fetch();

    if (!$s || !$s['date_debut'] || !$s['date_fin']) return;
    if ($s['statut'] !== 'en_cours') return;

    $debut = new DateTime($s['date_debut']);
    $fin   = new DateTime($s['date_fin']);
    $auj   = new DateTime();

    $diff_debut    = $debut->diff($auj);
    $mois_ecoules  = ($diff_debut->y * 12) + $diff_debut->m;
    $diff_fin      = $auj->diff($fin);
    $mois_restants = ($fin > $auj) ? ($diff_fin->y * 12) + $diff_fin->m : 0;

    if ($mois_ecoules <= 0) return;

    $type = ($mois_restants <= 1) ? 'fin_proche' : 'mois_ecoule';

    // Vérifier si cette notif existe déjà pour ce mois
    // OU si une notif a déjà été générée AUJOURD'HUI pour ce stagiaire
    // Cela évite la régénération immédiate après suppression
    $check = $pdo->prepare("
        SELECT id FROM notifications
        WHERE stagiaire_id = :sid
        AND mois_ecoule = :mois
        AND (type = :type OR DATE(created_at) = CURDATE())
    ");
    $check->execute([':sid' => $stagiaire_id, ':type' => $type, ':mois' => $mois_ecoules]);
    if ($check->fetch()) return;

    $nom     = $s['prenom'] . ' ' . $s['nom'];
    $message = "{$nom} a épuisé {$mois_ecoules} mois"
             . ($mois_restants > 0
                ? " — il lui reste {$mois_restants} mois pour terminer son stage."
                : " — le stage est arrivé à terme.");

    // Insérer en base
    $ins = $pdo->prepare("
        INSERT INTO notifications (stagiaire_id, type, message, mois_ecoule, mois_restants, lu, date_notif)
        VALUES (:sid, :type, :msg, :me, :mr, 0, CURDATE())
    ");
    $ins->execute([
        ':sid'  => $stagiaire_id,
        ':type' => $type,
        ':msg'  => $message,
        ':me'   => $mois_ecoules,
        ':mr'   => $mois_restants,
    ]);

    // Récupérer nom admin
    $admin     = $pdo->query("SELECT nom FROM utilisateurs WHERE actif = 1 LIMIT 1")->fetch();
    $nom_admin = $admin['nom'] ?? '';

    // Email au maître de stage
    $sujet_admin = ($type === 'fin_proche')
        ? "⚠️ Fin de contrat imminente — {$nom}"
        : "🔔 Suivi de stage — {$nom}";
    $html_admin = email_notification_html($nom, $message, $type, $nom_admin, false);
    envoyer_email($sujet_admin, $html_admin);

    // Email au stagiaire si email renseigné
    if (!empty($s['email'])) {
        _envoyer_email_stagiaire($s['email'], $s['prenom'], $nom, $message, $type);
    }
}

// Envoi dédié au stagiaire — port 465 SSL
function _envoyer_email_stagiaire(string $email, string $prenom, string $nom_complet, string $message, string $type): void {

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
        $mail->addAddress($email, $nom_complet);
        $mail->isHTML(true);

        $sujet = ($type === 'fin_proche')
            ? "⚠️ Votre stage arrive bientôt à terme — Stagium UAO"
            : "🔔 Mise à jour de votre stage — Stagium UAO";

        $mail->Subject = $sujet;
        $mail->Body    = email_notification_html($nom_complet, $message, $type, $prenom, true);

        // Logo en CID
        $logo_path = __DIR__ . '/../assets/stagium.png';
        $logo_svg  = __DIR__ . '/../assets/stagium.svg';
        if (file_exists($logo_path)) {
            $mail->addEmbeddedImage($logo_path, 'logo_stagium', 'stagium.png', 'base64', 'image/png');
        } elseif (file_exists($logo_svg)) {
            $mail->addEmbeddedImage($logo_svg, 'logo_stagium', 'stagium.svg', 'base64', 'image/svg+xml');
        }

        $mail->send();

    } catch (Exception $e) {
        error_log('Email stagiaire erreur : ' . $e->getMessage());
    }
}

function notification_marquer_lu_par_id(int $id): void {
    $stmt = get_pdo()->prepare("UPDATE notifications SET lu = 1 WHERE id = :id");
    $stmt->execute([':id' => $id]);
}

function notification_tout_marquer_lu(): void {
    get_pdo()->query("UPDATE notifications SET lu = 1");
}

function notification_supprimer(int $id): void {
    $stmt = get_pdo()->prepare("DELETE FROM notifications WHERE id = :id");
    $stmt->execute([':id' => $id]);
}