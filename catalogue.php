
<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/donnees.php';
require_once __DIR__ . '/includes/fonctions.php';

$titrePage = "Mes matières";

require __DIR__ . '/includes/header.php';
?>

<h2>Mes matières</h2>

<p><?= count($matieres) ?> matières enregistrées dans StudyFlow.</p>

<?php foreach (categories($matieres) as $categorie): ?>

    <h3><?= $categorie ?></h3>

    <table>
        <thead>
            <tr>
                <th>Matière</th>
                <th>Priorité</th>
                <th>Progression</th>
                <th>Date d'examen</th>
            </tr>
        </thead>

        <tbody>

        <?php foreach (matieresParCategorie($matieres, $categorie) as $matiere): ?>

            <tr>
                <td>
                    <?= $matiere["nom"] ?>

                    <?php if ($matiere["nouveau"]): ?>
                        <span class="badge">Nouveau</span>
                    <?php endif; ?>
                </td>

                <td><?= libellePriorite($matiere["priorite"]) ?></td>

                <td><?= $matiere["progression"] ?> %</td>

                <td><?= date('d/m/Y', strtotime($matiere["exam"])) ?></td>
            </tr>

        <?php endforeach; ?>

        </tbody>
    </table>

<?php endforeach; ?>

<p>
    Progression moyenne :
    <strong><?= round(progressionMoyenne($matieres), 2) ?> %</strong>
</p>

<?php require __DIR__ . '/includes/footer.php'; ?>
