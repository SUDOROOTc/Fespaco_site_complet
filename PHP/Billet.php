<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Réservation de billets</title>
    <link rel="stylesheet" href="./../CSS/billet.css"> <!-- Lien vers le fichier CSS externe -->
</head>
<body>
    <div class="container">
        <h2>Réserver un billet</h2>
        <form id="reservationForm">
            <label for="email">Adresse Email :</label>
            <input type="email" id="email" name="email" required>

            <label for="quantite">Nombre de billets :</label>
            <input type="number" id="quantite" name="quantite" min="1" required>

            <button type="submit" class="btn">Réserver</button>
        </form>

        <div class="confirmation" id="confirmationMessage">
            Merci ! Votre réservation a bien été enregistrée.
        </div>

        <a href="javascript:history.back()" class="back-button">← Retour</a>
    </div>

    <script>
        const form = document.getElementById('reservationForm');
        const confirmation = document.getElementById('confirmationMessage');

        form.addEventListener('submit', function(event) {
            event.preventDefault();
            confirmation.style.display = 'block';
            form.reset();
        });
    </script>
</body>
</html>