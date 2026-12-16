<?php

/**
 * recuperer la liste des analyses depuis fichier json
 * @return array liste des analyses
 */
function get_analyses() {
    $fichier = __DIR__ . '/data/analyses.json';
    if (!file_exists($fichier)) {
        return [];
    }

    $contenu_json = file_get_contents($fichier);
    $analyses = json_decode($contenu_json, true);
    return is_array($analyses) ? $analyses : [];
}

/**
 * recuperer la liste des laboratoires depuis fichier json
 * @return array liste des laboratoires
 */
function get_laboratories() {
    $fichier = __DIR__ . '/data/laboratoires.json';
    if (!file_exists($fichier)) {
        return [];
    }

    $contenu_json = file_get_contents($fichier);
    $laboratories = json_decode($contenu_json, true);
    return is_array($laboratories) ? $laboratories : [];
}

/**
 * recuperer le nom d'une analyse a partir de son id
 * @param mixed $id id de l'analyse
 * @return string nom de l'analyse
 */
function get_analysis_name($id) {
    foreach (get_analyses() as $analyse) {
        if ($analyse['id'] == $id) {
            return $analyse['nom'];
        }
    }

    return 'Unknown test';
}

/**
 * recuperer le prix d'une analyse dans un laboratoire
 * @param array $lab le laboratoire
 * @param mixed $analyse_id id de l'analyse
 * @return array|null la ligne de prix, ou null si le laboratoire ne propose pas l'analyse
 */
function get_price($lab, $analyse_id) {
    foreach ($lab['prix'] as $offre) {
        if ($offre['analyse_id'] == $analyse_id) {
            return $offre;
        }
    }

    return null;
}

/**
 * recuperer le prix a afficher sur la carte d'un laboratoire :
 * celui de l'analyse choisie, sinon le premier de la liste
 * @param array $lab le laboratoire
 * @param string $analyse_id id de l'analyse choisie (vide si aucune)
 * @return array|null la ligne de prix
 */
function get_displayed_price($lab, $analyse_id) {
    if ($analyse_id !== '') {
        return get_price($lab, $analyse_id);
    }

    return $lab['prix'][0] ?? null;
}

/**
 * chercher les laboratoires selon les criteres du formulaire
 * @param string $ville ville tapee
 * @param string $quartier quartier tape
 * @param string $analyse_id id de l'analyse choisie (vide si aucune)
 * @param string $domicile "oui", "non" ou vide
 * @return array liste des laboratoires trouves
 */
function search_laboratories($ville, $quartier, $analyse_id, $domicile) {
    $resultats = [];

    foreach (get_laboratories() as $lab) {

        // ville et quartier : le texte tape doit etre trouve dans le nom
        if ($ville !== '' && mb_stripos($lab['ville'], $ville) === false) {
            continue;
        }
        if ($quartier !== '' && mb_stripos($lab['quartier'], $quartier) === false) {
            continue;
        }

        // prelevement a domicile
        if ($domicile === 'oui' && !$lab['prelevement_domicile']) {
            continue;
        }
        if ($domicile === 'non' && $lab['prelevement_domicile']) {
            continue;
        }

        // le laboratoire doit proposer l'analyse choisie
        if ($analyse_id !== '' && get_price($lab, $analyse_id) === null) {
            continue;
        }

        $resultats[] = $lab;
    }

    // si une analyse est choisie, le moins cher vient en premier
    if ($analyse_id !== '') {
        usort($resultats, function ($a, $b) use ($analyse_id) {
            return get_price($a, $analyse_id)['prix'] - get_price($b, $analyse_id)['prix'];
        });
    }

    return $resultats;
}

/**
 * verifier si la photo du laboratoire existe dans le dossier images
 * @param array $lab le laboratoire
 * @return bool true si le fichier existe
 */
function has_photo($lab) {
    return file_exists(__DIR__ . '/images/' . $lab['image']);
}

/**
 * mettre un prix au format "120.00 MAD"
 * @param mixed $prix le prix
 * @return string prix formate
 */
function format_price($prix) {
    return number_format($prix, 2, '.', '') . ' MAD';
}

/**
 * calculer le nombre de jours entre une date et aujourd'hui
 * @param string $date date au format AAAA-MM-JJ
 * @return int nombre de jours
 */
function days_since($date) {
    $aujourdhui = new DateTime('today');
    $autre = new DateTime($date);

    return (int) $aujourdhui->diff($autre)->days;
}

/**
 * donner le texte de mise a jour d'un prix
 * ex : "today", "5 days ago", "1 week ago", "2 months ago"
 * @param string $date date au format AAAA-MM-JJ
 * @return string texte
 */
function get_update_text($date) {
    $jours = days_since($date);

    if ($jours == 0) {
        return 'today';
    }
    if ($jours == 1) {
        return 'yesterday';
    }
    if ($jours < 7) {
        return $jours . ' days ago';
    }
    if ($jours < 14) {
        return '1 week ago';
    }
    if ($jours < 30) {
        return floor($jours / 7) . ' weeks ago';
    }

    $mois = floor($jours / 30);
    return $mois . ($mois == 1 ? ' month ago' : ' months ago');
}