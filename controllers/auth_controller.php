<?php
// =============================================================
//  controllers/auth_controller.php
//  Gère la connexion et la déconnexion de l'admin
//  Deux fonctions : auth_login() et auth_logout()
// =============================================================


// =============================================================
//  auth_login()
//  Appelée par index.php quand ?page=auth&action=login
//  Si formulaire soumis (POST) → vérifie identifiants
//  Sinon → affiche juste la page de login
// =============================================================
function auth_login() {

    $erreur = ''; // Contiendra le message d'erreur si login raté

    // $_SERVER['REQUEST_METHOD'] indique comment la page a été appelée
    // GET  = l'utilisateur arrive sur la page pour la première fois
    // POST = l'utilisateur vient de soumettre le formulaire
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        // On récupère ce que l'utilisateur a tapé dans le formulaire
        // trim() supprime les espaces inutiles avant/après
        $email    = trim($_POST['email']    ?? '');
        $password = trim($_POST['password'] ?? '');

        // Vérification basique : les deux champs sont-ils remplis ?
        if (empty($email) || empty($password)) {
            $erreur = "Veuillez remplir tous les champs.";

        } else {
            // On cherche l'utilisateur dans la base par son email
            // On utilise une requête préparée — JAMAIS mettre $email directement dans le SQL
            // Ex à ne JAMAIS faire : "SELECT * FROM utilisateurs WHERE email = '$email'"
            // Avec les requêtes préparées : le :email est un placeholder, pas du vrai SQL
            $pdo  = get_pdo();
            $stmt = $pdo->prepare("
                SELECT id, nom, email, mot_de_passe, role
                FROM utilisateurs
                WHERE email = :email
                AND actif = 1
            ");
            // On lie la vraie valeur au placeholder — PDO s'occupe de l'échappement
            $stmt->execute([':email' => $email]);

            // fetchAll retourne un tableau de lignes
            // fetch() retourne UNE seule ligne (ou false si aucun résultat)
            $admin = $stmt->fetch();

            // password_verify() compare le mot de passe tapé avec le hash en base
            // Elle retourne true si ça correspond, false sinon
            // On ne stocke JAMAIS le mot de passe en clair en base de données
            if ($admin && password_verify($password, $admin['mot_de_passe'])) {

                // Connexion réussie — on enregistre l'admin dans la session
                // La session est un espace mémoire côté serveur lié à ce navigateur
                $_SESSION['admin_id']  = $admin['id'];
                $_SESSION['admin_nom'] = $admin['nom'];
                $_SESSION['admin_role'] = $admin['role'] ?? 'admin';

                // On met à jour la date de dernière connexion
                $stmt2 = $pdo->prepare("
                    UPDATE utilisateurs SET dernier_login = NOW() WHERE id = :id
                ");
                $stmt2->execute([':id' => $admin['id']]);

                // Redirection vers le tableau de bord
                header('Location: index.php?page=dashboard');
                exit;

            } else {
                // Email ou mot de passe incorrect
                // On dit "identifiants incorrects" et non "email introuvable"
                // pour ne pas indiquer à un attaquant si l'email existe
                $erreur = "Email ou mot de passe incorrect.";
            }
        }
    }

    // Affiche la vue login en lui passant la variable $erreur
    // Si pas d'erreur, $erreur = '' donc rien ne s'affiche
    require 'views/auth/login.php';
}


// =============================================================
//  auth_logout()
//  Appelée quand ?page=auth&action=logout
//  Détruit la session et redirige vers le login
// =============================================================
function auth_logout() {

    // 1. Vider toutes les variables de session
    $_SESSION = [];

    // 2. Détruire le cookie de session dans le navigateur
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }

    // 3. Détruire la session côté serveur
    session_destroy();

    // 4. Retour au login
    header('Location: index.php?page=auth&action=login');
    exit;
}


// =============================================================
//  auth_register()
//  Permet aux maîtres de stage de créer leur compte
//  Accessible depuis la page de login
// =============================================================
function auth_register() {

    $erreur   = '';
    $succes   = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $nom       = trim($_POST['nom']       ?? '');
        $prenom    = trim($_POST['prenom']    ?? '');
        $email     = trim($_POST['email']     ?? '');
        $password  = trim($_POST['password']  ?? '');
        $password2 = trim($_POST['password2'] ?? '');
        $departement = trim($_POST['departement'] ?? '');
        $telephone   = trim($_POST['telephone']   ?? '');

        // Validation
        if (empty($nom) || empty($prenom) || empty($email) || empty($password)) {
            $erreur = "Tous les champs obligatoires doivent être remplis.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erreur = "L'adresse email n'est pas valide.";
        } elseif (strlen($password) < 6) {
            $erreur = "Le mot de passe doit contenir au moins 6 caractères.";
        } elseif ($password !== $password2) {
            $erreur = "Les deux mots de passe ne correspondent pas.";
        } else {

            $pdo = get_pdo();

            // Vérifier si l'email existe déjà
            $stmt = $pdo->prepare("SELECT id FROM utilisateurs WHERE email = :email");
            $stmt->execute([':email' => $email]);
            if ($stmt->fetch()) {
                $erreur = "Cette adresse email est déjà utilisée.";
            } else {

                // Créer le compte maître de stage
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("
                    INSERT INTO utilisateurs (nom, email, mot_de_passe, role, actif, created_at)
                    VALUES (:nom, :email, :password, 'maitre', 1, NOW())
                ");
                $stmt->execute([
                    ':nom'      => $nom,
                    ':email'    => $email,
                    ':password' => $hash
                ]);

                $user_id = $pdo->lastInsertId();

                // Créer l'entrée dans maitres_stage
                $stmt = $pdo->prepare("
                    INSERT INTO maitres_stage (nom, prenom, email, telephone, departement, actif, created_at)
                    VALUES (:nom, :prenom, :email, :telephone, :departement, 1, NOW())
                ");
                $stmt->execute([
                    ':nom'         => $nom,
                    ':prenom'      => $prenom,
                    ':email'       => $email,
                    ':telephone'   => $telephone,
                    ':departement' => $departement
                ]);

                $succes = "Votre compte a été créé avec succès ! Vous pouvez maintenant vous connecter.";
            }
        }
    }

    // Variables pour la vue
    $page_titre = 'Inscription Maître de stage';

    require 'views/auth/register.php';
}