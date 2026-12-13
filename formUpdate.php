<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier une personne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="form-add-container">
        <h1>Modifier une personne</h1>
        <!-- Les données sont envoyées en POST vers updatePerson.php -->
        <form action="updatePerson.php" method="POST">
            <!-- Champs obligatoires (required) -->
            <div class="form-group-row">
                <label for="form_id" class="form-label-fixed">ID:</label>
                <input type="number" min="1" id="form_id" name="valId" required class="form-input-standard">
            </div>
            <div class="form-group-row">
                <label for="form_nom" class="form-label-fixed">Nom:</label>
                <input type="text" maxlength="20" id="form_nom" name="valNom" required class="form-input-standard">
            </div>
            <div class="form-group-row">
                <label for="form_prenom" class="form-label-fixed">Prénom:</label>
                <input type="text" maxlength="20" id="form_prenom" name="valPrenom" required class="form-input-standard">
            </div>
            <div class="form-group-row">
                <label for="form_points" class="form-label-fixed">Points:</label>
                <input type="number" min="0" step="any" id="form_points" name="valPoints" required class="form-input-standard">
            </div>
            <div class="buttons-container-center">
                <input type="submit" value="Modifier" class="btn-submit-add">
                <!-- Retour à l'accueil sans rien envoyer -->
                <a href="index.php" class="btn-cancel-add">Annuler</a>
            </div>
        </form>
    </div>
</body>
</html>
