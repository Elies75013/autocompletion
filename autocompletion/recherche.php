<?php
$pdo = new PDO("mysql:host=localhost;dbname=autocompletion;charset=utf8", "root", "");
$search = $_GET['search'] ?? "";

$stmt = $pdo->prepare("SELECT * FROM elements WHERE nom LIKE ?");
$stmt->execute(['%'.$search.'%']);
$results = $stmt->fetchAll();
?>

<?php include("header.php"); ?>

<main>
    <h1>Résultats pour « <?= htmlspecialchars($search) ?> »</h1>

    <?php foreach ($results as $row): ?>
        <p><a href="element.php?id=<?= $row['id'] ?>"><?= $row['nom'] ?></a></p>
    <?php endforeach; ?>

    <?php if (empty($results)): ?>
        <p>Aucun résultat trouvé.</p>
    <?php endif; ?>
</main>

</body>
</html>

