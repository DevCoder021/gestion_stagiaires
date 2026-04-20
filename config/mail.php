<?php
// =============================================================
//  config/mail.php
// =============================================================

define('MAIL_HOST',       'smtp-relay.brevo.com');
define('MAIL_PORT',       465);
define('MAIL_USERNAME',   'a56e2d001@smtp-brevo.com');
define('MAIL_PASSWORD',   '0NkU8nbLOzEdXhmx');

// Expéditeur = le compte Gmail dédié à l'appli (pas une adresse perso)
define('MAIL_FROM',       'uaostagiairesapp@gmail.com');
define('MAIL_FROM_NAME',  'Stagium — UAO Bouaké');

// Destinataire = récupéré dynamiquement depuis la BDD (email du maître de stage)
// Voir config/mailer.php → fonction envoyer_email()