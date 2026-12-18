<?php

// Recuperer les analyses depuis le fichier JSON
function get_analyses() {
    $fichier = __DIR__ . '/data/analyses.json';

    if (file_exists($fichier)) {
        $contenu_json = file_get_contents($fichier);
        $analyses = json_decode($contenu_json, true);

        if (is_array($analyses)) {
            return $analyses;
        }
    }

    return [];
}


// Recuperer les laboratoires depuis le fichier JSON
function get_laboratories() {
    $fichier = __DIR__ . '/data/laboratoires.json';

    if (file_exists($fichier)) {
        $contenu_json = file_get_contents($fichier);
        $laboratories = json_decode($contenu_json, true);

        if (is_array($laboratories)) {
            return $laboratories;
        }
    }

    return [];
}


// Recuperer le nom d'une analyse avec son ID
function get_analysis_name($id, $analyses) {
    foreach ($analyses as $analyse) {
        if ($analyse['id'] == $id) {
            return $analyse['nom'];
        }
    }

    return 'Unknown test';
}