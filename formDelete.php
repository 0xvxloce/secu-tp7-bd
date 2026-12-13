<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Supprimer une personne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="form-delete-container">
        <h1>Supprimer une personne</h1>
        <!-- Les données sont envoyées en POST vers deletePerson.php -->
        <form action="deletePerson.php" method="POST">
            <!-- Champs obligatoires (required) -->
            <div class="form-group-row">
                <label for="form_id" class="form-label-fixed">ID:</label>
                <input type="number" min="1" id="form_id" name="valId" required class="form-input-standard">
            </div>
            <div class="buttons-container-center">
                <input type="submit" value="Supprimer" class="btn-submit-add">
                <!-- Retour à l'accueil sans rien envoyer -->
                <a href="index.php" class="btn-cancel-add">Annuler</a>
            </div>
        </form>
    </div>
</body>
</html>
