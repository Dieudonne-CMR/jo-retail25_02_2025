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
            'moyen_paiement'=> $moyen_paiement,
            'date_payement' => $date,
            'statut_paiement' => $mat_type_paiement,
            'is_paiement'=>1,
            'mat_Com'=>$mat_commande
        ]);

        //------------ Permette de sauvegarder les ventes des boutique
            //--- si le mottant recu n'est pas vide alors insert le payement de la commande

            $DB->query('INSERT INTO payer_cammand (mat_commande, mat_client, mat_shop, montant_recu, mat_type_paiement)
            VALUES (:mat_commande, :mat_client, :mat_shop, :montant_recu, :mat_type_paiement)',
                [
                    "mat_commande" => $mat_commande,
                    "mat_client" => $mat_client,
                    "mat_shop" => $mat_shop,
                    "montant_recu" => $montant_recu,
                    'mat_type_paiement' => $mat_type_paiement,
                    
                ]
            );
        
    endif;
    // $_SESSION['ok']='ok';
    header("location: pages-facture/$mat_commande"); 
endif; 

?>