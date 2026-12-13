<?php
// Récupération des données du formulaire
$nom = trim($_POST['valNom']);
$prenom = trim($_POST['valPrenom']);
$points = $_POST['valPoints'];

// Validation côté serveur
if ($nom !== '' && $prenom !== '' && $points >= 0) {
    // Connexion avec PDO (slides 80 à 82)
    $host = "localhost"; $user = "root"; $password = "";
    $dbname = "db_persons"; $port = 3306;
    $dsn = "mysql:host=".$host.";dbname=".$dbname.";port=".$port;
    $pdo = new PDO($dsn, $user, $password);

    // Plus grand id + 1 
    $stmt = $pdo->query("SELECT MAX(id) AS max_id FROM person");
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    $id = $row['max_id'] + 1;

    // Requête paramétrée (slide 91)
    $sql = "INSERT INTO person (id, nom, prenom, points) VALUES(:id, :nom, :prenom, :points)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(["id"=>$id, "nom"=>$nom, "prenom"=>$prenom, "points"=>$points]);
}
header('Location: index.php'); // redirection
exit;