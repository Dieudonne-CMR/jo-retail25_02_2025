<?php
    if(!empty($_SESSION['panier'][$mat_shop])):
        if(isset($_POST['soumettre']) && !empty($_POST['mat_client'])):
            // initialisation de la session client
            $_SESSION['client'][$mat_shop]=[];


            // ----------je veux recuperer uniquement les noms des produits dans ma session panier
            $nom_produit = '';
            $commandes='';
            foreach($_SESSION['panier'][$mat_shop] as $value):
                $nom_produit .= $value['nom'].'/';
                $commandes .=  $value['mat_product'].'/q#'. $value['quantite'].'/pu#'.$value['prix'].'/#';
            endforeach;
            var_dump($commandes);

            // $nom_produits = implode(" / ", $nom_produit); //je change mon tableau en chaine de caracteres pour afficher dans la base de donnees
            //------------------------------------------------------------
            //======= 05/02/2025 Moyen_paiement
            $mat_client= test_input($_POST['mat_client']);
          
            $recup = select_table_where('client','mat_client',$mat_client);

            //var_dump($nom_produits);    // on recupere les informations du panier envoyees via notre formulaire
            $nom_client = $recup[0]->nom; // on recupere le nom du client
            $tel_client = $recup[0]->telephone; // on recupere le telephone du client
            $localisation = $recup[0]->localisation; // on recupere la localisation du client
            $mat_type_client = $recup[0]->mat_type_client; // on recupere le type du client
            $mat_client = $recup[0]->mat_client; // on recupere le matricule du client
            

            $totalPanier = test_input($_POST['prix_total_commande']);  //--Montant total de la commande
            $montant_remise= test_input($_POST['montant_remise']);  //---montant de la remise
            $remise = test_input($_POST['remise']);
            
            // $_SESSION[$mat_shop]['mat_com'] = 'C-'.random_int(0,90000).$mat_shop; '
            $mat_com = $_SESSION['mat_com'][$mat_shop];
            $panier = $_SESSION['panier'][$mat_shop];
            
            $recup= select_table_where('commandes','Mat_Com',$mat_com);
            // var_dump($panier);
            
            if(sizeof($recup)<1):
                   
                //--- Ouverture de la session client pour la saisi de facture. 
                $_SESSION['client'][$mat_shop]=[
                    "nom"=>$nom_client, 
                    "telephone"=> $tel_client, 
                    "localisation"=>$localisation, 
                    "mat_shop" => $mat_shop,
                    "mat_type_client"=>$mat_type_client, 
                    "mat_client"=>$mat_client,
                    "remise"=>$remise,
                    // --05/02/2025
                ];
                //============ fin insertion du client

                //-----------------------------------
                //==== requete d'insertion des informations de la commande 

                $DB->query('INSERT INTO commandes (Mat_Com, Mat_Shop, Mat_Mem, Produit_acheter, Prix,remise ,mat_client, is_devis)
                VALUES (:Mat_Com, :Mat_Shop, :Mat_Mem, :Produit_acheter, :Prix, :remise, :mat_client, :is_devis)',
                [
                    'Mat_Com' => $mat_com,
                    'Mat_Shop' => $mat_shop,
                    'Mat_Mem' => $mat_membre,
                    'Produit_acheter' => $commandes,
                    'Prix' => $totalPanier,
                    // 05/02/2025
                    'remise'=>$remise,
                    'mat_client' =>$mat_client,
                    'is_devis'=> 1
                ]
                ); 

                // $_SESSION['panier'][$mat_shop]=['momtant_recu'=>$montant_recu];
                
                $_SESSION['ok']='ok';
                header("location: panier"); 
                // header("location: pages-invoice"); 
                // unset($_SESSION['panier'][$mat_shop]);

            else:
                $_SESSION['ok']='non';
                // header("location: checkout");
                 header("location: panier");
            endif;

           
            // endforeach;
                    
                
       // } pages-invoice
        
        else:
            // header('location:checkout');
    endif;
endif;
?>