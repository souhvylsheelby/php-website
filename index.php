
<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/donnees.php';
require_once __DIR__ . '/includes/fonctions.php';

$titrePage = "Accueil";
$selection = matieresPrioritaires($matieres);

require __DIR__ . '/includes/header.php';
?>

<h2>Bienvenue sur <?= NOM_SITE ?></h2>

<p>Tu as actuellement <?= count($matieres) ?> matières à réviser.</p>

<h3>Mes matières prioritaires</h3>

<ul>
    <?php foreach ($selection as $matiere): ?>
        <li>
            <?= $matiere["nom"] ?> —
            <strong><?= libellePriorite($matiere["priorite"]) ?></strong>
        </li>
    <?php endforeach; ?>
</ul>

<h3>Ma progression générale</h3>

<p>
    <strong><?= round(progressionMoyenne($matieres), 2) ?> %</strong>
</p>

<?php require __DIR__ . '/includes/footer.php'; ?>
