<?php

require_once 'includes/config.php';
require_once 'includes/db.php';

$stmt = $pdo->query("SELECT COUNT(*) FROM livres");
$nombre = $stmt->fetchColumn();

echo "Connexion réussie !<br>";
echo "Nombre de livres : " . $nombre;