<?php
    if(!empty($_SESSION['panier'][$mat_shop])):
        if(isset($_POST['soumettre']) && !empty($_POST['mat_client'])):
            // initialisation de la session client
            $_SESSION['client'][$mat_shop]=[];
            
            
            /*$qtes = [];
            foreach($_SESSION['panier'][$mat_shop] as $val):
                $qtes[] = $val['quantite'];
            endforeach;
            //var_dump($qtes);*/



            // ----------je veux recuperer uniquement les noms des produits dans ma session panier
            $nom_produit = '';
            foreach($_SESSION['panier'][$mat_shop] as $value):
                $nom_produit .= $value['nom'].'/';
            endforeach;
            // var_dump($nom_produit);

            // $nom_produits = implode(" / ", $nom_produit); //je change mon tableau en chaine de caracteres pour afficher dans la base de donnees
            //------------------------------------------------------------
            //======= 05/02/2025 Moyen_paiement
            $mat_client= test_input($_POST['mat_client']);
            $Moyen_paiement= test_input($_POST['Moyen_paiement']);
            $recup = select_table_where('client','mat_client',$mat_client);

            //var_dump($nom_produits);    // on recupere les informations du panier envoyees via notre formulaire
            $nom_client = $recup[0]->nom; // on recupere le nom du client
            $tel_client = $recup[0]->telephone; // on recupere le telephone du client
            $localisation = $recup[0]->localisation; // on recupere la localisation du client
            $mat_type_client = $recup[0]->mat_type_client; // on recupere le type du client
            $mat_client = $recup[0]->mat_client; // on recupere le matricule du client
            

            $montant_recu = test_input($_POST['montant_recu']);
            $totalPanier = test_input($_POST['prix_total_commande']);  //--Montant total de la commande
            $montant_remise= test_input($_POST['montant_remise']);  //---montant de la remise
            $remise = test_input($_POST['remise']);
            // $mat_membre;
            $mat_type_paiement = test_input($_POST['mat_type_paiement']);
            $nom_type_paiement= select_table_where('type_paiement','mat_type',$mat_type_paiement)[0]->nom_type;
            // var_dump($montant_recu);
            
            // $_SESSION[$mat_shop]['mat_com'] = 'C-'.random_int(0,90000).$mat_shop; '
            $mat_com = $_SESSION['mat_com'][$mat_shop];
            $panier = $_SESSION['panier'][$mat_shop];
            $mat_client= 'C-'.random_int(0,9000).'-'.$mat_shop;
            

            $recup= select_table_where('commande','Mat_Com',$mat_com);
            // var_dump($mat_com);
            
            if(sizeof($recup)<1):
                   

                //--- Ouverture de la session client pour la saisi de facture. 
                $_SESSION['client'][$mat_shop]=[
                    "nom"=>$nom_client, 
                    "telephone"=> $tel_client, 
                    "localisation"=>$localisation, 
                    "mat_shop" => $mat_shop,
                    "mat_type_client"=>$mat_type_client, 
                    "mat_client"=>$mat_client,
                    
                    'montant_recu'=> $montant_recu,
                    'montant_remise'=>$montant_remise,
                    "remise"=>$remise,
                    // --05/02/2025
                    "Moyen_paiement"=>$Moyen_paiement,

                ];
                //============ fin insertion du client
    
                /*-- Cette partie nous permet de verifier si la quantité de produits qu'on veut commander est 
                    superier à la quantité disponible
                */   
                foreach ($panier as $produit) :
                    $mat_product = $produit['mat_product'];
                //    var_dump($mat_product);
                    $quantite_commande = @$produit['quantite'];
    
                    //var_dump($quantite_commande);
                
                    $tab = select_table_where_2('produits_boutik', 'Mat_Shop', $mat_shop, 'mat_produit', $mat_product);
                    // var_dump($tab);
                    $qte_disponible = @$tab[0]->quantite;
                    //var_dump($qte_disponible);
    
                    // if($qte_disponible >= $quantite_commande):
                        $dif_quantite = $qte_disponible - $quantite_commande;
                        $dif_quantite = $dif_quantite < 0 ? 0 :$dif_quantite;
    
                        // $sql = update_table_where('produits_boutik', 'quantite', $dif_quantite, 'mat_produit', $mat_product);
                        $sql=update_table_where_2('produits_boutik', 'quantite', $dif_quantite, 'mat_produit', $mat_product,'Mat_shop',$mat_shop);
                         
                        // else:
                        //     echo 'Quantite disponible insuffisante';
                        //     exit;
                        // endif;
    
                endforeach;
               
                //-----------------------------------
                //==== requete d'insertion des informations de la commande 

                $DB->query('INSERT INTO commande (Mat_Com, Mat_Shop, Mat_Mem, Produit_acheter, Prix, montant_remise,remise , Montant_recu, moyen_paiement, nom_client, telephon_client, localisation, mat_client, statut_command)
                VALUES (:Mat_Com, :Mat_Shop, :Mat_Mem, :Produit_acheter, :Prix, :montant_remise, :remise, :Montant_recu,:moyen_paiement, :nom_client, :telephon_client, :localisation, :mat_client, :statut_command)',
                [
                    'Mat_Com' => $mat_com,
                    'Mat_Shop' => $mat_shop,
                    'Mat_Mem' => $mat_membre,
                    'Produit_acheter' => $nom_produit,
                    'Prix' => $totalPanier,
                    'Montant_recu'=> $montant_recu,
                    // 05/02/2025
                    "moyen_paiement"=>$Moyen_paiement,
                    'montant_remise'=>$montant_remise,
                    'remise'=>$remise,

                    'nom_client' => $nom_client,
                    'telephon_client' => $tel_client,
                    'localisation' => $localisation,
                    'mat_client' =>$mat_client,
                    'statut_command'=> $nom_type_paiement
                ]
                );
                //============ insertion des paiment

                if(!empty($montant_recu)): 
                    //--- si le mottant recu n'est pas vide alors insert le payement de la commande

                    $DB->query('INSERT INTO payer_cammand (mat_commande, mat_client, mat_shop, montant_recu, mat_type_paiement)
                    VALUES (:mat_commande, :mat_client, :mat_shop, :montant_recu, :mat_type_paiement)',
                        [
                            "mat_commande" => $mat_com,
                            "mat_client" => $mat_client ,
                            "mat_shop" => $mat_shop,
                            "montant_recu" => $montant_recu,
                            'mat_type_paiement' => $mat_type_paiement,
                            
                        ]
                    );
                endif;


                // $_SESSION['panier'][$mat_shop]=['momtant_recu'=>$montant_recu];
                
                $_SESSION['ok']='ok';
                // header("location: checkout"); 
                header("location: pages-invoice"); 
                // unset($_SESSION['panier'][$mat_shop]);

            else:
                $_SESSION['ok']='non';
                header("location: checkout");
            endif;

           
            // endforeach;
                    
                
       // } pages-invoice
        
        else:
            header('location:checkout');
    endif;
endif;
?>