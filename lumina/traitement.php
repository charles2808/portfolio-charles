<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lumina Architecture | Confirmation</title>
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@300;400;700&family=Playfair+Display:ital,wght@0,400;0,600;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        .php-response {
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
        }
        .response-box {
            background: #fff;
            padding: 60px;
            border: 1px solid rgba(26,26,26,0.1);
            max-width: 600px;
        }
        .response-box h2 {
            color: var(--accent-color);
        }
    </style>
</head>
<body>
    <main class="php-response">
        <div class="response-box">
            <?php
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                
                // Récupération et nettoyage de toutes les données du formulaire
                $nom = htmlspecialchars(trim($_POST['user_nom']));
                $email = filter_var(trim($_POST['user_email']), FILTER_SANITIZE_EMAIL);
                // On vérifie si le champ select a bien été rempli, sinon on met "Projet non précisé"
                $projet = isset($_POST['user_projet']) ? htmlspecialchars($_POST['user_projet']) : "Projet non précisé";
                
                // Vérification de base
                if (!empty($nom) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    
                    // Message de succès personnalisé
                    echo "<h2>Merci, " . $nom . ".</h2>";
                    echo "<p>Nous avons bien reçu votre demande concernant votre futur projet de <strong>" . $projet . "</strong>.</p>";
                    echo "<p>Un membre de notre équipe vous recontactera très prochainement à l'adresse <em>" . $email . "</em> pour planifier un premier échange.</p>";
                    
                } else {
                    // Erreur de saisie
                    echo "<h2>Erreur de saisie.</h2>";
                    echo "<p>Les informations fournies sont incomplètes ou l'adresse e-mail n'est pas valide. Veuillez réessayer.</p>";
                }
            } else {
                echo "<h2>Accès non autorisé.</h2>";
                echo "<p>Veuillez utiliser le formulaire de la page d'accueil pour nous contacter.</p>";
            }
            ?>
            <br><br>
            <a href="index.html" class="btn btn-primary">Retour à l'accueil</a>
        </div>
    </main>
</body>
</html>