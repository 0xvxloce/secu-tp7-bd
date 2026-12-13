<?php
// Récupération des données du formulaire
$id = intval($_POST['valId']);
$nom = trim($_POST['valNom']);
$prenom = trim($_POST['valPrenom']);
$points = $_POST['valPoints'];

// Validation côté serveur
if ($id <= 0 || $nom === '' || $prenom === '' || $points < 0) {
    header('Location: formUpdate.php');
    exit;
}
// Connexion avec PDO
$host = "localhost"; $user = "root"; $password = "";
$dbname = "db_persons"; $port = 3306;
$dsn = "mysql:host=".$host.";dbname=".$dbname.";port=".$port;
$pdo = new PDO($dsn, $user, $password);

// Vérifier que l'id existe
$stmt = $pdo->prepare("SELECT id FROM person WHERE id=:id");
$stmt->execute(["id"=>$id]);
if (!$stmt->fetch(PDO::FETCH_ASSOC)) {
    echo "<script>alert('Erreur : l\'ID $id n\'existe pas.'); location.href='formUpdate.php';</script>";
    exit;
}
// Requête paramétrée (slide 98)
$sql = "UPDATE person SET nom=:nom, prenom=:prenom, points=:points WHERE id=:id";
$stmt = $pdo->prepare($sql);
$stmt->execute(["id"=>$id, "nom"=>$nom, "prenom"=>$prenom, "points"=>$points]);
header('Location: index.php');
exit;