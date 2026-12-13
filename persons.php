<?php
// Configuration de la connexion (slides 80 à 82)
$host = "localhost";
$user = "root";
$password = "";
$dbname = "db_persons";
$port = 3306;
// Data Source Name (DSN)
$dsn = "mysql:host=".$host.";dbname=".$dbname.";port=".$port;
// Création d'une instance de la classe PDO
$pdo = new PDO($dsn, $user, $password);

// Construire la requête (slide 83)
$stmt = $pdo->query("SELECT * FROM person ORDER BY id");

echo "<h1>Result:</h1>";
echo "<table border='1'>";
// Récupérer les résultats ligne par ligne (slides 84 et 85)
                while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    echo "<tr>";
                    echo "<td>" . $row['id'] . "</td>";
                    echo "<td>" . $row['nom'] . "</td>";
                    echo "<td>" . $row['prenom'] . "</td>";
                    echo "<td>" . $row['points'] . ".0</td>";
                    echo "</tr>";
                }
echo "</table>";
?>