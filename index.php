<?php
// Connexion avec PDO
$host = "localhost"; $user = "root"; $password = "";
$dbname = "db_persons"; $port = 3306;
$dsn = "mysql:host=".$host.";dbname=".$dbname.";port=".$port;
$pdo = new PDO($dsn, $user, $password);

// Lecture (slides 83 et 84)
$stmt = $pdo->query('SELECT id, nom, prenom, points FROM person ORDER BY id');
$persons = [];
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $persons[] = $row;
}
// Nombre de lignes et total des points
$lignes = count($persons);
$points = 0;
foreach ($persons as $person) {
    $points += $person['points'];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau De Personnes</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main>
    <h1>Gestion des personnes</h1>
    <table>
        <thead class="tabhead">
            <tr>
                <th class="col_number">N</th>
                <th class="col_text">Nom</th>
                <th class="col_text">Prénom</th>
                <th class="col_number">Points</th>
            </tr>
        </thead>
        <tbody class="vartable">
        <?php foreach ($persons as $person){ /* une ligne par personne */ ?>
            <tr class="row">
                <!-- N° = id réel dans la base (utile pour Modifier/Supprimer) -->
                <td class="col_number"><?php echo $person['id']; ?></td>
                <!-- htmlspecialchars protège contre l'injection de HTML -->
                <td class="col_text"><?php echo htmlspecialchars($person['nom']); ?></td>
                <td class="col_text"><?php echo htmlspecialchars($person['prenom']); ?></td>
                <td class="col_number"><?php echo $person['points']; ?></td>
            </tr>
        <?php }; ?>
        </tbody>
    </table>
    <div id="container_summary">
        <p id="p1"><?php echo $lignes; ?>-ligne(s)</p>
        <p id="p3">Total point(s)= <?php echo $points; ?></p>
    </div>
    <div class="btns-en-bas">
        <button class="btn-consol" id="tabconsole" onclick="location.href='dataJson.php'">Console Tableau</button>
        <button class="btn-del" onclick="location.href='formDelete.php'">Supprimer</button>
        <button class="btn-upd" onclick="location.href='formUpdate.php'">Modifier</button>
        <button class="btn-add" onclick="location.href='formAdd.php'">Ajouter</button>
    </div>
</main>
</body>
</html>
