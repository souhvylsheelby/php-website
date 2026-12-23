
<?php
require_once __DIR__ . '/includes/config.php';

$titrePage = "Contact";

require __DIR__ . '/includes/header.php';
?>

<h2>Contactez-nous</h2>

<p>Une question ou une suggestion ? Envoyez-nous un message.</p>

<form action="contact.php" method="post">

    <label for="nom">Nom</label>
    <input type="text" id="nom" name="nom" required>

    <label for="email">Email</label>
    <input type="email" id="email" name="email" required>

    <label for="message">Message</label>
    <textarea id="message" name="message" rows="5" required></textarea>

    <button type="submit">Envoyer</button>

</form>

<p><em>Le traitement du formulaire sera réalisé ultérieurement.</em></p>

<?php require __DIR__ . '/includes/footer.php'; ?>
