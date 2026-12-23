<?php

function libellePriorite(string $priorite): string
{
    if ($priorite === "Haute") {
        return "Priorité élevée";
    }

    if ($priorite === "Moyenne") {
        return "Priorité moyenne";
    }

    return "Priorité faible";
}


function matieresParCategorie(array $matieres, string $categorie): array
{
    return array_filter(
        $matieres,
        fn($matiere) => $matiere["categorie"] === $categorie
    );
}


function categories(array $matieres): array
{
    $categories = array_unique(array_column($matieres, "categorie"));
    sort($categories);

    return $categories;
}


function matieresPrioritaires(array $matieres, int $nombre = 3): array
{
    $prioritaires = array_filter(
        $matieres,
        fn($matiere) => $matiere["priorite"] === "Haute"
    );

    return array_slice($prioritaires, 0, $nombre);
}


function progressionMoyenne(array $matieres): float
{
    if (count($matieres) === 0) {
        return 0;
    }

    $total = array_sum(array_column($matieres, "progression"));

    return $total / count($matieres);
}