<?php
function contrat_get_all(): array {
    return get_pdo()->query("SELECT * FROM types_contrat ORDER BY libelle")->fetchAll();
}