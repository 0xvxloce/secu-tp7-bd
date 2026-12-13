<?php
// Connexion avec PDO
$host = "localhost"; $user = "root"; $password = "";
$dbname = "db_persons"; $port = 3306;
$dsn = "mysql:host=".$host.";dbname=".$dbname.";port=".$port;
$pdo = new PDO($dsn, $user, $password);

// Lecture
$stmt = $pdo->query('SELECT * FROM person ORDER BY id');
$persons = [];
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $persons[] = $row;
}
// Total des points
$points = 0;
foreach ($persons as $person) {
    $points += $person['points'];
}
$data = ['data' => $persons, 'lignes' => count($persons), 'points' => $points];
$json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Console Tableau</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="form-add-container">
        <pre><?= htmlspecialchars($json) ?></pre>
        <div class="buttons-container-center">
            <a href="index.php" class="btn-cancel-add">Retour</a>
        </div>
    </div>
</body>
</html>
