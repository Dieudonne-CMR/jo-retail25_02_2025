<?php


// $nom_shop= select_table_where('shop','Mat_Shop', $mat_shop);

// var_dump($nom_shop[0]->Nom_Shop);


$url = "";
// // 23/02/2025
// $date = date('Y-m-d');
// $date_sans_jour = date('Y-m');


//===============================
if (isset($_GET['url'])):
    $url = explode('/', $_GET['url']);
endif;


if(!empty($mat_shop) || $id_role == '1'): // si le matricule de la boutique est vide ou si le role est supper admin

    //=========================================== Route supper admin
    if ($gest_boutik == 0 && empty($mat_shop)):

        //--- afficher la d'accueille du supper administrateur
        if (@$url == '' || @$url[0] == 'Dashbord-admin' || $url[0] == 'home'):
            $boutik_all = select_table('shop'); //-----recupere toutes les boutiques
            $boutik_recents = array_slice($boutik_all, 0, 40); //---------- recuper les 4 dernieres boutique
            // include('template/accueil_sup_ad.php');
            include_once("template/Dashbord-admin.php");
        endif;
        /* //--- afficher la d'accueille du supper administrateur
        if(@$url==''):
            include('template/accueil_sup_ad.php');
        endif;
        //--- afficher la d'accueille du supper administrateur
        if(@$url[0]=='home'):
            include('template/accueil_sup_ad.php');
        endif; */

        //-------- ajoute d'un gerant
        if (@$url[0] == 'add-gerant'):
            include_once 'template/add-gerant.php';
        endif;
        //------- Ajout d'une boutique 
        if (@$url[0] == 'add-shop'):
            include_once("template/add-shop.php");
        endif;
        //------liste des gerants
        if (@$url[0] == 'liste-gerant'):
            include_once("template/liste-gerant.php");
        endif;


    elseif ($gest_boutik == 1 || isset($mat_shop)):
        // inition de la sortie de caise par mois
        // cette fonction se trouve dans query/requets.php 
        // initioalisation_sortie_caisse($mat_shop, $date_sans_jour);

        // $etate_de_caise = initioalisation_sortie_caisse($mat_shop, $date_sans_jour);
        // $etat_caisse = @$etate_de_caise[0]->etat_caisse;

        //-------- page d'accueil pour les gerants dans boutiques
        if (@$url[0] == 'home' || @$url == '' || @$url[0] == 'accueil_sup_ad'):
            //----------------------------23/02/2025---------------------------------------------------------
            // unset($_SESSION['panier'][$mat_shop]);
            // unset($_SESSION[$mat_shop]['mat_com']);
            include_once("template/produits_boutique.php");
        endif;

    else:
        //=====---------28/03/2025---------------

    endif;

    // if(!empty($mat_shop)):
    // else:
    //     //=====---------28/03/2025---------------
    //     header("location:pages-erreur");
    // endif;

    $panier = !empty($_SESSION['panier'][$mat_shop]) ? $_SESSION['panier'][$mat_shop] : [];
    //===== fin Route supper admin produits_boutique.php

    if (@$url[0] == 'shops'):
        include('template/shops.php');
    endif;
    //-------11/03/2025-------
    if (@$url[0] == 'produits_boutique'):
        include("template/$url[0].php");
    endif;
    //----------------

    if (@$url[0] == 'products'):

        $produits = [];
        if ($gest_boutik == 0 and empty($mat_shop)): //--
            //------recuper les produits de toutes les boutiques
            $produits = select_table("produicts_all");
            $titre = 'Produits dans les boutiques';
            
            //---------------14/04/2025----------------------------------------------------
            include_once('template/products_admin.php');
        else:
            //------recuper les produits d'une boutique
            $produits = select_table_where("produits_boutik", "Mat_shop", $mat_shop); //on recupere tout les matricules des boutiques des gerants
            //var_dump($produits);
            $titre = 'Liste des Produits'; 

            //------------14/04/2025----------------------------------------------------
            include_once('template/products.php');
        endif;

    endif;

    if (@$url[0] == 'product-detail'):
        include_once('template/product-detail.php');
    endif;

    if (@$url[0] == 'achat'):
        include_once('template/achat.php');
    endif;


    // ----------------------------------------------------- romeo-26-02-2025 -----------------------------------
    // ------------------- cette route recupere les informations des clients d'une boutique
    if (@$url[0] == 'liste-clients'):
        $titree = 'Liste des clients de la boutique';
        $client = select_table_where("client", "mat_shop", $mat_shop); // on recupere les clients de la boutique courante   
        include_once('template/liste-clients.php');
    endif;

    //------ 07/02/2025
    if (@$url[0] == 'imprimer_liste_vente'):

        //------permet de recuper les ventes du jour
        //---- 07/02/2025
        $tittre = "Recouvrement recette";
        if (isset($url[1])) {
            $a = $url[1];
            $tittre = 'Recouvrement recette journaliere';

            // var_dump($url[1]);
            $list_vente_jour = [];
            $date_aujourdhui = date('Y-m-d'); // date du jour
            foreach ($liste_vente as $vente_j):
                $date_vente = explode(' ', $vente_j->date_at)[0];
                if ($date_aujourdhui == $date_vente):
                    $list_vente_jour[] = $vente_j;
                endif;
            endforeach;
            $liste_vente = $list_vente_jour;
        }

        //----- fin
        include_once("template/$url[0].php");
    endif;


    //page d'ajout d'un produit par un admin   
    if (@$url[0] == 'aj_produit_admin'):
        $mat_type = $url[1];
        $verif_mat_type = select_table_where('type_produit', 'mat_type', $mat_type);
        //var_dump($verif_mat_type);
        if (!empty($verif_mat_type)):
            include_once('template/ajout_produit_admin.php');
        else:
            header('Location:../home');
        endif;

    endif;


    //page d'ajout d'un prospect par un gerant
    if (@$url[0] == 'add-prospect'):
        include_once('template/add-prospect.php');
    endif;


    //page de listing de tous les prospects 
    if (@$url[0] == 'liste_prospects'):
        include_once('template/liste_prospects.php');
    endif;

    //page de listing de tous les prospects  
    if (@$url[0] == 'demo'):

        include_once('demo.php');
    endif;

    //------04/02/2025 

    if (@$url[0] == 'change_shop'):
        $_SESSION['mat_shop'] = $url[1];
        header('location:../home');
    endif;

    if (@$url[0] == 'origine'):
        unset($_SESSION['mat_shop']);
        header('location:home');
    endif;

    //------------------27/02/2025 pages Dashbord.-----
    if (@$url[0] == 'Dashbord'):
        // $mat_shop = $url[1];
        include_once("template/$url[0].php");
    endif;

    /* //---03/03/2025 pages Dashbord-admin--------------------------
    if(@$url[0]=='Dashbord-admin'):
    
        include_once("template/$url[0].php");
    endif; */

    //--03/02/2025  pages-bon-livraison.  add_sortie_caisse.php
    if (@$url[0] == 'option'):
        include_once("template/$url[0].php");
    endif;

    if (@$url[0] == 'bon_livraison'):
        include_once("template/$url[0].php");
    endif;

    // 12/02/2025----------------------------------------
    if (@$url[0] == 'aprovision'):
        include_once("template/$url[0].php");
    endif;
    if (@$url[0] == 'pages-approvision'):
        include_once("template/$url[0].php");
    endif;
    //-----------------

    if (@$url[0] == 'pages-bon-livraison'):
        include_once("template/$url[0].php");
    endif;
    //------------------------------27/02/2025-------------------
    if (@$url[0] == 'pages-bon-livre'):
        include_once("template/$url[0].php");
    endif;


    //page de listing de tous les prospects 
    if (@$url[0] == 'demo2'):
        include_once('demo2.php');
    endif;


    //page d;ajout d;un type de produit 
    if (@$url[0] == 'add-type_produit'):
        include_once('template/add-type_produit.php');
    endif;

    //==================panier
    //====########## permet de donner l'access au commerciaux
    if ($iscommercial == 'on' || $id_role == '1'):
        if (@$url[0] == 'panier'):
            include_once('template/panier.php');
        endif;
    endif;

    //===############ permet de donner l'access au  caissier
    if ($iscaisser == 'on' || $id_role == '1'):
        if (@$url[0] == 'liste-vente'):

            //------permet de recuper les ventes du jour
            //---- 07/02/2025
            if (isset($url[1])) {
                $a = $url[1];
                // var_dump($url[1]);
                $list_vente_jour = [];
                $date_aujourdhui = date('Y-m-d'); // date du jour
                foreach ($liste_vente as $vente_j):
                    $date_vente = explode(' ', $vente_j->date_at)[0];
                    if ($date_aujourdhui == $date_vente):
                        $list_vente_jour[] = $vente_j;
                    endif;
                endforeach;
                $liste_vente = $list_vente_jour;
            }
            //----- fin
            include_once('template/liste-vente.php');
        endif;
        //--------- liste des ventes
        if (@$url[0] == 'liste-devis'):
            //-----------------------------23/02/2025-----------
            if (isset($url[1])):
                include_once('template/liste-devis-paie.php');
            else:
                include_once('template/liste-devis.php');
            endif;
        endif;

        //--------09/03/2025----------------------------
        if (@$url[0] == 'add_sortie_caisse'):
            include_once("template/$url[0].php");
        endif;

        //-------------------------------------------12/03/2025----------------------------
        if (@$url[0] == 'sortie_caisse'):
            include_once("template/$url[0].php");
        endif;
    endif;

    //===############ permet de donner l'access au  caissier
    if ($ismagasinier == 'on' || $id_role == '1'):
        //------liste des bon de livraison
        if (@$url[0] == 'liste-bons-livraison'):
            include_once('template/' . $url[0] . '.php');
        endif;

    endif;

    //--suivis-commandes --------- 28/03/2025--
    if (@$url[0] == 'suivis-commande'):
        include_once('template/' . $url[0] . '.php');
    endif;



    if (@$url[0] == 'add-product'):  //route permettant a un gerant de selectionner le type de produit qu'il souhaite ajouter dans sa boutique

        $mat_type = $url[1];
        $verif_mat_type = select_table_where('type_produit', 'mat_type', $mat_type);
        if (!empty($verif_mat_type)):
            include_once('template/add-product.php');
        else:
            header('Location:../home');
        endif;
    endif;

    //--------devis 20/20/2025--------------
    if (@$url[0] == 'pages-devis'):
        include_once('template/' . $url[0] . '.php');
    endif;

    //----------------------------------------------- romeo 25/02/2025 ------------------------------------
    if (@$url[0] == 'commandes-livrer'):
        include_once('template/' . $url[0] . '.php');
    endif;


    if (@$url[0] == 'pages-facture'):
        if (!isset($url[1])) {
            header("location:../liste-devis");
        }
        $mat_commande = $url[1];
        include_once('template/' . $url[0] . '.php');
    endif;

    //--------Chechout de la commande  
    if (@$url[0] == 'pages-invoice'):

        include_once('template/pages-invoice.php');
    endif;

    if (@$url[0] == 'checkout'):
        include_once('template/checkout.php');
    endif;

    //----------- gestion de finance -----------------------------------21/08/2025-----------------------------
    if (@$url[0] == 'gestion-finance'):
        include_once('template/gestion-finance.php');
    endif;
    //---- detail compte caisses
    if (@$url[0] == 'detail_compte_caisse'):
        include_once('template/detail_compte_caisse.php');
    endif;




    //----------- cette route nous permet de faire la modification d'un produit

    if (@$url[0] == 'modifi-product'):

        // var_dump(@$url[1]);
        if (empty($url[1])):
            header("location:../products");
        else:
            $mat_type = test_input($url[1]);  // matricule du type de produits
            $mat_pro = test_input($url[2]); // Matricule du produits

            //-------- ici nous allons verifier que le produit existe avant de modifier 
            $product = select_table_where("produicts_all", "mat_produit", $mat_pro);
            // var_dump($product);

            if (sizeof($product) > 0):
                $type = $product[0]->nom_produit; //----- recuperation du nom du type de produits
                $mat_produit = $product[0]->mat_produit;
                $nom_gamme = $product[0]->nom_gamme;
                
                include_once('template/modifi-product.php');
            else:
                header("location:../products");
            endif;
        endif;

    endif;

    //------cette route nous permet de faire la modification d'une boutique
    if ($ismagasinier == 'on' || $id_role == '1' || $iscaisser == 'on' || $iscommercial == 'on'):
        if (@$url[0] == 'modifi-shop'):
            $recup = select_table_where('shop', 'Mat_Shop', $mat_shop);
            // var_dump($recup);
            if (sizeof($recup) < 1):
                header("location:home");
            endif;
            $recup = $recup[0];
            include_once("template/modifi-shop.php");
        endif;
    endif;

    //------cette route nous permet de faire la modification d'un membre
    if (@$url[0] == 'modifi-gerant'):
        $recup = select_table_where('membre', 'Mat_Shop', $mat_shop);
        // var_dump($recup);
        if (sizeof($recup) < 1):
            header("location:home");
        endif;
        $recup = $recup[0];
        include_once("template/modifi-gerant.php");
    endif;

    //------- route pour la page de felicitations apres la sauvegarde d'une commande
    if (@$url[0] == 'felicitation'):
        $test = select_table('commande');  //--- recuperation de toutes les commandes effectuees
        $commande = $test[count($test) - 1]; //--- recuperation de la derniere commande effectue juste apres la sauvegarde
        //var_dump($last);
        include_once 'template/felicitation.php';
    endif;



    //=== les routes en POST : routes d'insertions checkout  save_devis_commande
    //
    if (@$url[0] == 'udp_produits_super-admin'):
        include_once "processing/$url[0].php";
    endif;
    //---------------09/03/2025------------------------
    if (@$url[0] == 'aj_sortie'):
        include_once "processing/$url[0].php";
    endif;

    //------ 20/02/2025-----------------------------------------------------------------------------------------------------------------
    if (@$url[0] == 'save_devis_commande'):
        include_once "processing/$url[0].php";
    endif;
    if (@$url[0] == 'save_paiemet_devis'):
        include_once "processing/$url[0].php";
    endif;

    //------ 05/02/2025
    if (@$url[0] == 'aj_clients'):
        include_once "processing/$url[0].php";
    endif;

    //------ 12/02/2025---------------------------------
    if (@$url[0] == 'aj_approvision'):
        include_once "processing/$url[0].php";
    endif;

    //-------------------13/02/2025------------------------
    if (@$url[0] == 'aj_approvisionnement_poduit'):
        include_once("processing/$url[0].php");
    endif;

    //----- 03/02/2025
    if (@$url[0] == 'aj_bon_livraison'):
        include_once "processing/$url[0].php";
    endif;

    //------21/08/2025 Validation de la sortie de caisse=======================21/08/2025 =============================================================================
    if (@$url[0] == 'valider_sortie_caisse'):
        include_once "processing/$url[0].php";
    endif;

    if (@$url[0] == 'aj-gerant'):
        include_once 'processing/aj-gerant.php';
    endif;
    // ----------- romeo-28-02-2025 ajout de la route pour la mise a jour d'un gerant ---------
    if (@$url[0] == 'upd-boutique-gerant'):
        include_once 'processing/upd-boutique-gerant.php';
    endif;

    if (@$url[0] == 'aj-shop'):
        include_once 'processing/aj-shop.php';
    endif;

    if (@$url[0] == 'aj-product'):
        include_once 'processing/aj-product.php';
    endif;

    if (@$url[0] == 'mod-shop'):
        include_once 'processing/mod-shop.php';
    endif;

    if (@$url[0] == 'mod-gerant'):
        include_once 'processing/mod-gerant.php';
    endif;
    //---------
    if (@$url[0] == 'mod-product'):
        include_once 'processing/mod-product.php';
    endif;

    //-----traitement produit dans le panier vide_panier
    if (@$url[0] == 'aj_panier'):
        include_once 'processing/ajouter_au_panier.php';
    endif;
    //---vider le panier
    if (@$url[0] == 'vide_panier'):
        unset($_SESSION['panier'][$mat_shop]);
        unset($_SESSION[$mat_shop]['mat_com']);
        header("location:home");
    endif;

    //--------Mise ajour du panier
    if (@$url[0] == 'mettre_a_jour_panier'):
        include_once 'processing/mettre_a_jour_panier.php';
    endif;

    //--------Mise ajour d'un bon de livraison romeo-25/02/2025------------------------
    if (@$url[0] == 'livrer'):
        include_once 'processing/upd_bon_livraison.php';
    endif;
    if (@$url[0] == 'non-livrer'):
        include_once 'processing/upd_bon_livraison2.php';
    endif;
    //--------sauvegarde d'une commande
    if (@$url[0] == 'save_checkout'):
        include_once 'processing/save_checkout.php';
    endif;

    //--------traitement d'ajout d'une campagne
    if (@$url[0] == 'aj_campagne'):
        include_once 'processing/aj_campagne.php';
    endif;


    //--------traitement d'ajout d'un prospect
    if (@$url[0] == 'aj_prospect'):
        include_once 'processing/aj_prospect.php';
    endif;


    //--------route pour le traitement de la selection d'un produit par un gerant(ajout dans produi_boutik)
    if (@$url[0] == 'select_produit'):
        include_once 'processing/select_produit.php';
    endif;


    //--------traitement d'ajout d'un type de produit
    if (@$url[0] == 'aj_type_produit'):
        include_once 'processing/aj_type_produit.php';
    endif;


    if (@$url[0] == 'panier'):
        include_once 'processing/supprimer_panier.php';
    endif;


    //route d'ajout d'une gamme,dimension ou epaisseur
    if (@$url[0] == 'aj_dim-gam-ep'):
        include_once 'processing/aj_dim-gam-ep.php';
    endif;

    //route d'ajout d'un produit par un admin
    if (@$url[0] == 'aj_produits_super-admin'):
        include_once 'processing/aj_produits_super-admin.php';
    endif;

    //suppression d'un produit dans la commande
    if (@$url[0] == 'supprimer_panier'):
        include_once "processing/$url[0].php";
    endif;

    //======== Les actions 
else:
    include_once("template/pages-erreur.php");
endif;
//------deconnexion
if (@$url[0] == 'deconnexion'):
    require "processing/deconnexion.php";
endif; 
// fin dez