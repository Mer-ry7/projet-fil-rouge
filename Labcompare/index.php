<?php
require_once 'fonctions.php';

// criteres de recherche envoyes par le formulaire (methode GET)
$ville      = trim($_GET['ville'] ?? '');
$quartier   = trim($_GET['quartier'] ?? '');
$analyse_id = trim($_GET['analyse'] ?? '');
$domicile   = $_GET['domicile'] ?? '';

$laboratories = search_laboratories($ville, $quartier, $analyse_id, $domicile);
$analyses = get_analyses();
$nombre = count($laboratories);

require 'acceuil.php';
