<?php

// [ si nous ne trouvons pas la caisse de la boutique alors creer la caisse.-----21/08/2025
// ...dans ton code d'initialisation ou lors d'une opération mensuelle...
if (!empty($mat_shop)):
    $mois_courant = date('Y-m'); // Format AAAA-MM
    $caisse_mois = select_table_where_2('caisse_shop_mois', 'mat_shop', $mat_shop, 'mois', $mois_courant);

    //================

    if (sizeof($caisse_mois) < 1) {
        // Récupérer le mois précédent
        $mois_precedent = date('Y-m', strtotime('-1 month'));
        $caisse_prec = select_table_where_2('caisse_shop_mois', 'mat_shop', $mat_shop, 'mois', $mois_precedent);
         
        /* 
            ca_Mtn == chiffre d'affaire de la caisse Mtn
            ca_orange == chiffre d'affaire de la caisse Orange
            ca_Caisse == chiffre d'affaire de la caisse Caisse
        */
        
        // Initialiser les montants à 0
        $mtn_prec = 0;
        $orange_prec = 0;
        $caisse_prec_val = 0;

        if (isset($caisse_prec) and sizeof($caisse_prec) > 0) {
            $mtn_prec = $caisse_prec[0]->Mtn;
            $orange_prec = $caisse_prec[0]->Orange;
            $caisse_prec_val = $caisse_prec[0]->Caisse;
        }

        // Créer la caisse du mois en reportant les montants
        $stmt = $Db->prepare("INSERT INTO caisse_shop_mois (mat_shop, Mtn, Orange, Caisse, ca_Mtn, ca_Orange, ca_Caisse, mois) VALUES (:mat_shop, :mtn, :orange, :caisse,0,0,0,:mois)");
        $stmt->execute([
            "mat_shop" => $mat_shop,
            "mtn" => $mtn_prec,
            "orange" => $orange_prec,
            "caisse" => $caisse_prec_val,
            "mois" => $mois_courant
        ]);
    };

    // ...avant toute opération sur caisse_sortie_mois...
    $caisse_sortie_mois = select_table_where_2('caisse_sortie_mois', 'mat_shop', $mat_shop, 'mois', $mois_courant);

    if (sizeof($caisse_sortie_mois) < 1) {
        // Initialise les colonnes selon tes types de sortie (exemple: s1, s2, s3...)
        $stmt = $Db->prepare("INSERT INTO caisse_sortie_mois (mat_shop, s1, s2, s3, s4, s5, s6, s7 ,s8 ,s9 ,s10, mois) VALUES (:mat_shop, 0, 0, 0,0, 0,0,0,0,0,0, :mois)");
        $stmt->execute([
            "mat_shop" => $mat_shop,
            "mois" => $mois_courant
        ]);
    }
    // ...suite du code...
endif;
