<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MediBook - Gestion de Rendez-vous Médicaux</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <div class="container">
            <h1>MediBook</h1>
            <nav>
                <ul>
                    <li><a href="index.php" class="active">Accueil</a></li>
                    <li><a href="appointment.php">Prendre Rendez-vous</a></li>
                    <li><a href="my-appointments.php">Mes Rendez-vous</a></li>
                    <li><a href="admin.php">Espace Médecin</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="container">
        <section class="hero">
            <h2>Prenez rendez-vous avec votre médecin en ligne</h2>
            <p>Simple, rapide et sécurisé</p>
            <a href="appointment.php" class="btn">Prendre rendez-vous</a>
        </section>

        <section class="features">
            <div class="feature-card">
                <h3>Médecins Qualifiés</h3>
                <p>Accédez à un réseau de médecins certifiés dans diverses spécialités.</p>
            </div>
            <div class="feature-card">
                <h3>Disponibilité en Temps Réel</h3>
                <p>Consultez les créneaux disponibles et réservez instantanément.</p>
            </div>
            <div class="feature-card">
                <h3>Rappels Automatiques</h3>
                <p>Recevez des rappels par email et SMS pour ne pas oublier votre rendez-vous.</p>
            </div>
        </section>
    </main>

    <footer>
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> MediBook. Tous droits réservés.</p>
        </div>
    </footer>

    <script src="js/script.js"></script>
</body>
</html>