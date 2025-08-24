<?php 
include_once ("data_base/class.db.php");
include_once ('fonction/fontion.php');
include_once ('includes/main_header/main_header.php');
include_once ('query/requets.php');
//--------ajouter 24/08/2025
include_once ('includes/main_header/initialise_caisse_shop_mois.php');

//--------ajouter 29/01/2025
// le dossier ou setrouve les logo des boutiques
$dossier_logo= "assets/src/logo_shop/"; 
$image_produit="assets/src/image_produit/";

//--------ajouter 29/01/2025
$logo = "assets/images/logo-dark.png";
$chemin_dossier = __DIR__ . '/documents';
$facture ='/documents/';
if (!file_exists($chemin_dossier)) {
    mkdir($chemin_dossier, 0777, true);
}
include_once ("route/routes.php");

//== les routes

