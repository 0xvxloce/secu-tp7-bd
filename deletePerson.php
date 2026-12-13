<?php
// Récupération de l'id à supprimer
$id = intval($_POST['valId']);

// Connexion avec PDO
$host = "localhost"; $user = "root"; $password = "";
$dbname = "db_persons"; $port = 3306;
$dsn = "mysql:host=".$host.";dbname=".$dbname.";port=".$port;
$pdo = new PDO($dsn, $user, $password);

// Vérifier que l'id existe
$stmt = $pdo->prepare("SELECT id FROM person WHERE id=:id");
$stmt->execute(["id"=>$id]);
if (!$stmt->fetch(PDO::FETCH_ASSOC)) {
    echo "<script>alert('Erreur : l\'ID $id n\'existe pas.'); location.href='formDelete.php';</script>";
    exit;
}
// Requête paramétrée (slide 103)
$sql = "DELETE FROM person WHERE id=:id";
$stmt = $pdo->prepare($sql);
$stmt->execute(["id"=>$id]);
header('Location: index.php');
exit;