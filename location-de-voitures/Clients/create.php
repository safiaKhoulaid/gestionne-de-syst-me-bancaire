<?php
$name = '';
$adress = '';
$tel = '';
$error_message = '';
$sucess_message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['nom'];
    $adress = $_POST['adresse'];
    $tel = $_POST['tel'];

    // Vérification si les champs sont vides
    if (empty($name) || empty($adress) || empty($tel)) {
        $error_message = 'Tous les champs sont obligatoires';
    } else {
        // Traitez les données (par exemple, enregistrer dans la base de données)
        // Message de succès
        $sucess_message = 'Client ajouté avec succès!';
        
        // Réinitialiser les champs après la soumission réussie
        $name = '';
        $adress = '';
        $tel = '';
    }
};
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CarFlex</title>
    <link rel="stylesheet" href="/style.css">
</head>

<body>
    <nav class="navbar">
        <div class="logo"><a href="#"><img src="/img/CarFlex.png" alt=""></a></div>
        <div>
            <ul class="section">
                <li><a href="#">Voitures</a></li>
                <li><a href="#">Clients</a></li>
                <li><a href="#">Contrats</a></li>
            </ul>
        </div>
    </nav>

    <div class="container-creat">
        <!-- Affichage du message d'erreur -->
        <?php 
        if (!empty($error_message)) {
            echo "
            <div class=\"alert-warning\" role=\"alert\">
                <strong>$error_message</strong>
                <button type=\"button\" aria-label=\"close\" data-dismiss=\"alert\"></button>
            </div>
            ";
        }
        ?>

        <h1>Ajouter votre Client:</h1>

        <form method="post">
            <div class="nom">
                <label for="nom">Le Nom :</label>
                <!-- Affichage des valeurs dans les champs -->
                <input type="text" name="nom" value="<?php echo $name; ?>">
            </div>

            <div class="adresse">
                <label for="adresse">L'Adresse:</label>
                <input type="text" name="adresse" value="<?php echo $adress; ?>">
            </div>

            <div class="tel">
                <label for="tel">Le téléphone :</label>
                <input type="text" name="tel" value="<?php echo $tel; ?>">
            </div>

            <!-- Affichage du message de succès -->
            <?php
            if (!empty($sucess_message)) {
                echo "
                <div >
                    <strong>$sucess_message</strong>
                    <button type=\"button\" aria-label=\"close\" data-dismiss=\"alert\"></button>
                </div>
                ";
            }
            ?>

            <div class="option">
                <button type="submit">
                    Sauvegarder
                </button>

                <button type="button">
                    <a href="/Clients/clients.php">
                        Annuler
                    </a>
                </button>
            </div>

        </form>
    </div>
</body>

</html>
