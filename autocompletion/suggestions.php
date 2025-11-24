<?php
$pdo = new PDO("mysql:host=localhost;dbname=autocompletion;charset=utf8", "root", "");

$q = $_GET['q'] ?? "";

if ($q === '') {
    echo json_encode([]);
    exit;
}

// On récupère uniquement les personnages qui commencent par la lettre / texte
$stmt = $pdo->prepare("SELECT * FROM suggestions WHERE suggestion LIKE ? ORDER BY suggestion");
$stmt->execute([$q.'%']);
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($results);
