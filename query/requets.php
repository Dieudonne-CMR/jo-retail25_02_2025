<?php

// /*= -Cette fonction permet de recuperer les donnees d'une table
//     - Elle prend comme parametre le nom de la table 
//     Exple: $nom_table= 'membre'

// */

// function select_table($nom_table)
// {
//     global $DB;
//     $recup = $DB->query("SELECT * FROM $nom_table ");
//     return $recup;
// }

// //======= recuper les donner d'une table lorsque $nom_champ== $val
// function select_table_where($nom_table, $nom_champ, $val)
// {
//     global $DB;

//     $recup = $DB->query("SELECT * FROM $nom_table WHERE $nom_champ = :var", array("var" => $val));
//     return $recup;
// }
// //======== Traitement des images et insertion dans un dossier 

// //======= recuper les donner d'une table lorsque $nom_champ== $val
// function select_table_where_2($nom_table, $nom_champ1, $val1, $nom_champ2, $val2)
// {
//     global $DB;

//     $recup = $DB->query("SELECT * FROM $nom_table WHERE $nom_champ1 = :var1 AND $nom_champ2 = :var2" , 
//     array("var1" => $val1, "var2"=> $val2));
//     return $recup;
// }


// //=========== requete pour modifier la valeur d'un champ
// function update_table_where($nom_table ,$nom_champ, $val_champ_modifier, $champ_unique_table, $val_champ_unique)
// {
//     global $DB;
//     $DB->query("UPDATE $nom_table SET $nom_champ = :val_champ_modifier WHERE $champ_unique_table = :val_champ_unique limit 1",
//             [
//                 'val_champ_modifier' => $val_champ_modifier,
//                 'val_champ_unique' => $val_champ_unique,
//             ]
//         );
//     return true;
// }

// //=========== requete pour modifier la valeur d'un champ
// function update_table_where_2($nom_table ,$nom_champ, $val_champ_modifier, $champ_unique_table, $val_champ_unique,$nom_champ2, $val_champ_unique2 )
// {
//     global $DB;
//     $DB->query("UPDATE $nom_table SET $nom_champ = :val_champ_modifier WHERE $champ_unique_table = :val_champ_unique AND $nom_champ2= :val_champ_unique2 limit 1",
//             [
//                 'val_champ_modifier' => $val_champ_modifier,
//                 'val_champ_unique' => $val_champ_unique,
//                 'val_champ_unique2' => $val_champ_unique2,
//             ]
//         );
//     return true;
// }



$type_client = select_table('type_client');
$type_paiement = select_table('type_paiement');


$commande ='';
if(isset($mat_shop)):
    //-- Achiffe la liste des devis par boutique
    $commande = select_table_where('commande','Mat_Shop ',$mat_shop);
    //--- Achiffe la liste des ventes par boutique (27/01/2025)
    $liste_vente = select_table_where('payer_cammand','mat_shop ',$mat_shop);
// var_dump($liste_vente);
   
elseif(@$gest_boutik ==0):
    //-- Achiffe la liste des devis des boutiques
    $commande = select_table('commande');
    //--- Achiffe la liste des ventes de toutes les boutique (27/01/2025)
    $liste_vente = select_table('payer_cammand');
endif;

$client = select_table_where('client','mat_shop',$mat_shop);

// -------- 04/02/2025
$liste_boutique = select_table('shop');


// var_dump($client);

// var_dump($gest_boutik);

