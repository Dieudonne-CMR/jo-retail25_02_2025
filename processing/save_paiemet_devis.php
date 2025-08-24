<?php

if(isset($_POST['payer'])):
    
    // initialisation de la session client
    $date = date('Y-m-d');
    $montant_commande = test_input($_POST['montant_commande']);

    
    $moyen_paiement = test_input($_POST['Moyen_paiement']);
    $montant_recu = intval(test_input($_POST['montant_recu'])) ;
    $mat_commande = test_input($_POST['mat_commande']);
    $shop = test_input($_POST['shop']);
    $mat_client = test_input($_POST['mat_client']);
    $mat_type_paiement = test_input($_POST['mat_type_paiement']);
    
    $mat_produits = $_POST['mat_produits'];
    $quantites = $_POST['quantites'];
    
    //---24/08/2025 -- le nom du moyen de paiement
    $nom_moyen_paiement = select_table_where('moyen_paiement','mat_type',$moyen_paiement)[0]->nom_type;

    //============ fin insertion du client

     // Traiter chaque produit
    foreach ($mat_produits as $index => $mat_product) {
        // var_dump($quantites[$index]);
        $quantite = @$quantites[$index];
        $mat_product =  test_input($mat_product);
        

        $tab = select_table_where_2('produits_boutik', 'Mat_Shop', $mat_shop, 'mat_produit', $mat_product);
        // var_dump($tab);
        $qte_disponible = @$tab[0]->quantite;
        //var_dump($qte_disponible);
        
        // if($qte_disponible >= $quantite_commande):
        $dif_quantite = $qte_disponible - $quantite;
        $dif_quantite = $dif_quantite < 0 ? 0 :$dif_quantite;
        // $sql = update_table_where('produits_boutik', 'quantite', $dif_quantite, 'mat_produit', $mat_product);
        $sql=update_table_where_2('produits_boutik', 'quantite', $dif_quantite, 'mat_produit', $mat_product,'Mat_shop',$mat_shop);               
    }

    
    $recup= select_table_where('commandes','Mat_Com',$mat_commande);

   
    // var_dump($mat_type_paiement);
    
    if(sizeof($recup)>0):
        // var_dump($recupe);
        /*
            $d_m_p = date_montant_paie
            $d_m_pl = date_montant_paie + new date_montant_paie
        */
        $d_m_p='';
      
        if(empty($recup[0]->date_montant_paie)):

            $d_m_p = $date.'MR'.$montant_recu;
        else:
            $d_m_pl = $date.'MR'.$montant_recu;
           $d_m_p = $recup[0]->date_montant_paie.'/'.$d_m_pl;
        endif;
        // var_dump($d_m_p);

        // $DB->query(" UPDATE commandes SET Montant_recu=:Montant_recu WHERE Mat_Com =:Mat_Com
        // ",[
        //     'Montant_recu'=> $montant_recu,
        //     'Mat_Com'=>
        // ])

        //--mise ajouter la facture de la commande
        $DB->query("UPDATE commandes SET Montant_recu = Montant_recu + $montant_recu, 
        date_montant_paie=:date_montant, moyen_paiement =:moyen_paiement, 
        date_payement = :date_payement, statut_paiement = :statut_paiement, is_paiement= :is_paiement
         WHERE Mat_Com =:mat_Com",
        [
            'date_montant'=>$d_m_p,
            'moyen_paiement'=> $nom_moyen_paiement,
            'date_payement' => $date,
            'statut_paiement' => $mat_type_paiement,
            'is_paiement'=>1,
            'mat_Com'=>$mat_commande
        ]);

        //------------ Permette de sauvegarder les ventes des boutique
            //--- si le mottant recu n'est pas vide alors insert le payement de la commande

            $DB->query('INSERT INTO payer_cammand (mat_commande, mat_client, mat_shop, montant_recu, mat_type_paiement, mat_moyen_paiement)
            VALUES (:mat_commande, :mat_client, :mat_shop, :montant_recu, :mat_type_paiement,:mat_moyen_paiement)',
                [
                    "mat_commande" => $mat_commande,
                    "mat_client" => $mat_client,
                    "mat_shop" => $mat_shop,
                    "montant_recu" => $montant_recu,
                    'mat_type_paiement' => $mat_type_paiement,
                    // add 21/08/2025-------
                    'mat_moyen_paiement' => $moyen_paiement,
                    
                ]
            );

            //--- etat de la caisse --------21/08/2025=====================================
            // ...dans ton code d'initialisation ou lors d'une opération mensuelle...
            $mois_courant = date('Y-m'); // Format AAAA-MM
            $caisse_mois = select_table_where_2('caisse_shop_mois', 'mat_shop', $mat_shop, 'mois', $mois_courant);

            // if (sizeof($caisse_mois) < 1) {
            //     // Créer la caisse du mois
            //     $stmt = $Db->prepare("INSERT INTO caisse_shop_mois (mat_shop, Mtn, Orange, Caisse, mois) VALUES (:mat_shop, 0, 0, 0,:mois)");
            //     $stmt->execute([
            //         "mat_shop" => $mat_shop,
            //         "mois" => $mois_courant
            //     ]);
                
            // }
            if(isset($caisse_mois)):
                //--- permet de mettre à jour l'etat de la caisse en fonction du moyen de paiement utiliser
                /* 
                    ca_Mtn == chiffre d'affaire de la caisse Mtn
                    ca_orange == chiffre d'affaire de la caisse Orange
                    ca_Caisse == chiffre d'affaire de la caisse Caisse
                */
                if($moyen_paiement == 'm1'): // m1 == Mtn mobile money
                    $DB->query("UPDATE caisse_shop_mois set Mtn=Mtn + $montant_recu, ca_Mtn=ca_Mtn + $montant_recu WHERE mat_shop=:mat_shop AND mois=:mois",
                    [
                        'mat_shop'=>$mat_shop,
                        'mois'=>$mois_courant,
                    ]);
                elseif($moyen_paiement == 'm2'): // m2 == Orange money
                    $DB->query("UPDATE caisse_shop_mois set Orange=Orange + $montant_recu, ca_Orange=ca_Orange + $montant_recu WHERE mat_shop=:mat_shop AND mois=:mois",
                    [
                        'mat_shop'=>$mat_shop,
                        'mois'=>$mois_courant,
                    ]);
                elseif($moyen_paiement == 'm3'): // m3 == à la Caisse
                    $DB->query("UPDATE caisse_shop_mois set Caisse=Caisse + $montant_recu, ca_Caisse=ca_Caisse + $montant_recu WHERE mat_shop=:mat_shop AND mois=:mois",
                    [
                        'mat_shop'=>$mat_shop,
                        'mois'=>$mois_courant,
                    ]);
                else:
                    //--- si le moyen de paiement n'est pas reconnu alors ne rien faire
                endif;
            endif;

        // old--------------- 10/03/2025-------------- etat de la caisse
        /*
            //--- permet de mettre à jour l'etat de la caisse
        $recupre = select_table_where_2('sortie_caisse','mat_shop',$mat_shop,'date',$date_sans_jour) ;
        if(sizeof($recupre) < 1):

            $mat_sortie=  'sortie-'.random_int(0,8000012);
            $stmt = $Db->prepare("INSERT INTO sortie_caisse (mat_shop ,etat_caisse, date) 
            VALUES (:mat_shop, :etat_caisse, :date)");

                // Exécuter la requête
                $stmt->execute([
                    "mat_shop" => $mat_shop, 
                    "etat_caisse" => $montant_recu,
                    "date" => $date_sans_jour
                    
                ]);
            else:
                $DB->query("UPDATE sortie_caisse set etat_caisse=etat_caisse + $montant_recu
                WHERE mat_shop=:mat_shop AND date=:date ",[
                    'mat_shop'=>$mat_shop,
                    'date'=>$date_sans_jour
                ]);

            endif; */

            //--- fin etat de la caisse
        
    endif;
    $_SESSION['ok']['mat_commande']=$mat_commande;
    header("location: liste-devis/12"); 
    // header("location: pages-facture/$mat_commande"); 
endif; 

?>