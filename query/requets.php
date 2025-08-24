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


//===------------------ 10/03/2025 ------ Initioalisation de la sortie de caisse chaque mois ========================
// var_dump(select_table_where('shop','Mat_Shop', $mat_shop)[0]->Nom_Shop);
/*
function initioalisation_sortie_caisse($mat_shop, $date_sans_jour)
{
    global $Db;
    $recupre = select_table_where_2('sortie_caisse', 'mat_shop', $mat_shop, 'date', $date_sans_jour);
    // var_dump($recupre);
    if (sizeof($recupre) < 1) {
        $mat_sortie = 'sortie-' . random_int(0, 8000012);
    
        // Préparation de la requête sécurisée
            
        $stmt = $Db->prepare("
        INSERT INTO sortie_caisse (mat_shop, etat_caisse, date)
        SELECT ?, etat_caisse, ?
        FROM sortie_caisse  
        WHERE mat_shop = ?
        AND date_at BETWEEN DATE_FORMAT(NOW() - INTERVAL 1 MONTH, '%Y-%m-01') -- Début du mois précédent
        AND LAST_DAY(NOW() - INTERVAL 1 MONTH) -- Fin du mois précédent
        LIMIT 1
    ");
    
    // Exécution avec les paramètres sécurisés
    $stmt->execute([$mat_shop,$date_sans_jour,$mat_shop]);
    };
    return $recupre;
    
} */
//-------- fin 10/03/2025 ------ Initioalisation de la sortie de caisse chaque mois ========================

//--------- 21/08/2025 --Nouveau---- Initialisation de la caisse de la boutique chaque mois ========================
// moyen de paiement.
 $mayen_paiements = select_table('moyen_paiement');

$date = date('Y-m-d');
$date_sans_jour = date('Y-m');

//--- Affiche la caisse de la boutique
$caisse_shop = select_table_where_2('caisse_shop_mois', 'mat_shop', $mat_shop,'mois',$date_sans_jour);
// $caisse_shop= select_table_where('caisse_shop_mois', 'mat_shop', $mat_shop);

$caisse_mtn= @$caisse_shop[0]->Mtn;
$caisse_orange= @$caisse_shop[0]->Orange;
$caisse_caisse= @$caisse_shop[0]->Caisse;
//--l'etat de la caisse tous les mois.
$etat_caisse = $caisse_mtn + $caisse_orange + $caisse_caisse;
//--l'etat de la caisse tous les mois.
/*
$ca_mtn = chiffre affaire mtn
$ca_orange = chiffre affaire orange
$ca_caisse = chiffre affaire caisse
$ca_des_caisse = chiffre affaire de la caisse (total)
*/
$ca_mtn= @$caisse_shop[0]->ca_Mtn;
$ca_orange = @$caisse_shop[0]->ca_Orange;
$ca_caisse = @$caisse_shop[0]->ca_Caisse;
$ca_des_caisse = $ca_mtn + $ca_orange + $ca_caisse;
// var_dump($caisse_shop);
//-----sortie de caisse

$sortie_caisse = select_table_where_2('caisse_sortie_mois', 'mat_shop', $mat_shop, 'mois', $date_sans_jour);

$total_sortie_caisse_mois = 0;
if (!empty($sortie_caisse)) {
    for ($i = 1; $i <= 9; $i++) {
        $col = 's' . $i;
        $total_sortie_caisse_mois += @$sortie_caisse[0]->$col;
    }
}

// type de sortir
$type_sortie = select_table('type_sorti');
// var_dump($total_sortie_caisse_mois);
