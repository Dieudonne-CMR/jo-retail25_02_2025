<?php 
// var_dump($caisse_shop );
// exit();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if(isset($_POST['valider_sortie'])):
        
        /*
            ==  recupere les données du formulaire
            -- mat du sortie
            -- montant sortie
            -- mat shop
            -- moyen paiement
            -- type sortie

            == Donnees provenant dans ficher query/requets.php
            $caisse_mtn ; 
            $caisse_orange;
            $caisse_caisse ;
        */

        $caisse_mtn ; //--
        $caisse_orange; //--
        $caisse_caisse ; //--

        //---------- Formulaire
        $mat_sortie = test_input($_POST['mat_sortie']);
        $montant_sortie = test_input($_POST['montant_sortie']);
        $mat_shop = test_input($_POST['mat_shop']);
        $mat_type_paiement = test_input($_POST['mat_type_paiement']);
        $mat_type_sorti = test_input($_POST['mat_type_sorti']);
        //--- permet d'approver la validation de la sortie
        $valide = 0;

        //--- Update the caisse_shop_mois table to deduct the sortie amount based on the payment method
    
        if( $mat_type_paiement == 'm1' ): // m1 == Mtn mobile money
            // soustrait le montont de la caisse dans la table caisse_shop_mois
            $diff= $caisse_mtn - $montant_sortie; 
            // diff est < 0 une sortie ne peu pas etre effectu
            if(($diff >= 0)):
                $DB->query("UPDATE caisse_shop_mois SET Mtn = $diff WHERE mat_shop = :mat_shop AND mois = :mois", [
                    'mat_shop' => $mat_shop,
                    'mois' => $date_sans_jour
                ]);
                //---
                $valide=1;
            else:
                $_SESSION['error']= 'error';
                header('location: sortie_caisse');
            endif;

        elseif( $mat_type_paiement == 'm2' ): // m2 == Orange money
            // soustrait le montont de la caisse dans la table caisse_shop_mois
            $diff= $caisse_orange - $montant_sortie; 
            if(($diff >= 0)):
                $DB->query("UPDATE caisse_shop_mois SET Orange = $diff WHERE mat_shop = :mat_shop AND mois = :mois", [
                    'mat_shop' => $mat_shop,
                    'mois' => $date_sans_jour
                ]);
                //--
                $valide=1;
            else:
                $_SESSION['error']= 'error';
                header('location: sortie_caisse');
            endif;

        elseif( $mat_type_paiement == 'm3' ): // m3 == à la Caisse
            // soustrait le montont de la caisse dans la table caisse_shop_mois
            $diff= $caisse_caisse - $montant_sortie; 
            if(($diff >= 0)):
                $DB->query("UPDATE caisse_shop_mois SET Caisse = $diff WHERE mat_shop = :mat_shop AND mois = :mois", [
                    'mat_shop' => $mat_shop,
                    'mois' => $date_sans_jour
                ]);
                 //--
                $valide=1;
            else:
                $_SESSION['error']= 'error';
                header('location: sortie_caisse');
            endif;

        endif; 

        //--------- Approuver la sortie de caisse
        
        if($valide==1):
            //---- Update the sortie_caisse table to mark the sortie as valid

             $stmt = $Db->prepare("UPDATE sortie_caisse_new SET is_valide = 1 WHERE mat_sortie = :mat_sortie AND mat_shop = :mat_shop");
            $stmt->execute([
                'mat_sortie' => $mat_sortie,
                'mat_shop' => $mat_shop
            ]); 

            //--- Insert the sortie into the caisse_sortie_mois table
            // faire inclemantation de la sortie de caise mois.
            // var_dump($mat_type_sorti);
            // exit();
            if(isset($mat_type_sorti)): // s1 == Achat de marchandise
                $DB->query("UPDATE caisse_sortie_mois SET $mat_type_sorti = $mat_type_sorti + $montant_sortie WHERE mat_shop = :mat_shop AND mois = :mois", [
                    'mat_shop' => $mat_shop,
                    'mois' => $date_sans_jour
                ]);
    
            endif;
        endif;

        
        // Optionally, you can also update the caisse balance here if needed
        // ...
    elseif(isset($_POST['annuler_sortie'])):
        $mat_sortie = test_input($_POST['mat_sortie']);
        $montant_sortie = test_input($_POST['montant_sortie']);
        $mat_shop = test_input($_POST['mat_shop']);
        $date = test_input($_POST['date']);
        $valide=2 ; // 2 == Annuler la sortie de caisse
        
        $stmt = $Db->prepare("UPDATE sortie_caisse_new SET is_valide = $valide WHERE mat_sortie = :mat_sortie AND mat_shop = :mat_shop");
        $stmt->execute([
            'mat_sortie' => $mat_sortie,
            'mat_shop' => $mat_shop
        ]);
        
        // Optionally, you can also update the caisse balance here if needed
        // ...
        
    endif;
        $_SESSION['error']= 'ok';
        header('Location: sortie_caisse');
    } else {
        echo "Aucune donnée reçue.";
    }

?>