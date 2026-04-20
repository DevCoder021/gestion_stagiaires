<?php
require_once 'config/database.php';
$pdo = get_pdo();

// Corriger les rôles
$pdo->exec("UPDATE utilisateurs SET role = 'super_admin' WHERE id = 1");
$pdo->exec("UPDATE utilisateurs SET role = 'maitre' WHERE id > 1");

echo "Rôles corrigés :\n";
$stmt = $pdo->query('SELECT id, nom, role FROM utilisateurs');
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo $row['id'] . ' - ' . $row['nom'] . ' - role: ' . ($row['role'] ?? 'NULL') . "\n";
}
?>