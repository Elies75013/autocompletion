<?php
$pdo = new PDO("mysql:host=localhost;dbname=autocompletion;charset=utf8", "root", "");
$id = $_GET['id'] ?? 0;

$stmt = $pdo->prepare("SELECT * FROM suggestions WHERE id = ?");
$stmt->execute([$id]);
$element = $stmt->fetch();
?>

<?php include("header.php"); ?>

<main>
    <?php if ($element): ?>
        <h1><?= htmlspecialchars($element['suggestion']) ?></h1>
        <p>Ajouté le : <?= $element['created_at'] ?></p>
    <?php else: ?>
        <p>Élément introuvable.</p>
    <?php endif; ?>
</main>

</body>
</html>
