<!-- index.php - Page d'accueil -->
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MediRDV - Système de Réservation</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <div class="container">
            <h1>MediRDV</h1>
            <nav>
                <ul>
                    <li><a href="index.php" class="active">Accueil</a></li>
                    <li><a href="reservation.php">Prendre RDV</a></li>
                    <li><a href="mes-rdv.php">Mes RDV</a></li>
                    <li><a href="login.php">Connexion</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="container">
        <section class="hero">
            <h2>Prenez rendez-vous avec nos médecins spécialistes</h2>
            <p>Simple, rapide et sécurisé</p>
            <a href="reservation.php" class="btn btn-primary">Prendre RDV maintenant</a>
        </section>

        <section class="features">
            <div class="feature">
                <h3>Trouvez un spécialiste</h3>
                <p>Consultez notre liste de médecins par spécialité</p>
            </div>
            <div class="feature">
                <h3>Réservez en ligne</h3>
                <p>Choisissez un créneau horaire qui vous convient</p>
            </div>
            <div class="feature">
                <h3>Gérez vos rendez-vous</h3>
                <p>Consultez, modifiez ou annulez vos rendez-vous</p>
            </div>
        </section>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2025 MediRDV - Tous droits réservés</p>
        </div>
    </footer>
</body>
</html>