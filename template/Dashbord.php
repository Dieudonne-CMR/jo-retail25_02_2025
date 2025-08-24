<!-- -----romeo-27-02-2025------ requetes de recuperation des information de la page Dashboard.php dans les tables commandes, client et type_paiement -->
<?php 
$liste = select_table_where('commandes', 'Mat_Shop', $mat_shop); //----recuper toutes les commande
// $command_payer = select_table_where_2('commandes', 'Mat_Shop', $mat_shop,'is_paiement',1); // recuper les commandes qui ont ete payer

$count = 0;
$total = 0;
$bon = 0;
$livrer = 0;
$count1 = 0; // nom de devis effectuer
$total1 = 0;
$bon_commande_total = 0;
$livrer1 = 0;
$livraison_jour = 0; // le nombre de livraison qui a ete fait le jour meme
$devis_disponible = 0; // variable pour verifier le nombre de devis qui n'a pas encore ete payé
$nbre_commande_a_livrer = 0;

$nombre_produits_vendu = 0; //--- permet de calculer le nombre de produit vendu par jour
$nombre_produits_vendus = 0; //-- nombre de produit vendu total de l'entreprise
$_produit = []; //-- recuper la quantité de chaque produit vendu et le prix.  

foreach ($liste as $key => $val) :
    $count1 = $count1 + 1;
    $total1 = $total1 + intval($val->Montant_recu);

    if ($val->is_paiement == 1): // on verifie si le devis a ete payer
        $bon_commande_total = $bon_commande_total + 1;
    endif;

    if ($val->is_livre == 1) :
        $livrer1 = $livrer1 + 1;
    endif;

    if ($val->is_paiement == 1 & $val->is_livre == 0) :
        $nbre_commande_a_livrer = $nbre_commande_a_livrer + 1; //
    endif;

    //------------ fin 12/03/2025----------------------------------------

    if ($val->is_paiement == 0): // on verifie si le devis n'est pas encore payer
        $devis_disponible = $devis_disponible + 1;
    endif;

    if ($val->date_bon_livraison == date('Y-m-d')): // on verifie si le bon de livraison a ete fait le jour meme
        $livraison_jour = $livraison_jour + 1;
    endif;

    if ($val->date_devis == date('Y-m-d')) :
        $count = $count + 1;
        $total = $total + intval($val->Montant_recu);
        if ($val->statut_paiement == 12):
            $bon = $bon + 1;
            if ($val->is_livre == 1) :
                $livrer = $livrer + 1;

            endif;
        endif;
    endif;



    // toucher 12/03/2025---------   --------------------------------------
    // ------- permet de calculer le nombre de produit vendu par jour
    if ($val->is_paiement == 1 && $val->date_payement == date('Y-m-d')): // on verifie si le bon de livraison a ete fait le jour meme

        //===================================================================================
        //--- initialisation du montant total
        $produit_com = explode('/#', $val->Produit_acheter);
        // var_dump(sizeof($produit_com));
        // var_dump($produit_com);
        // $montant_total= 0;

        for ($i = 0; $i < sizeof($produit_com) - 1; $i++):
            $mat_produ = explode('/q#', $produit_com[$i]);
            // var_dump($mat_produ);
            //matricule du produit
            $mat_produ1 = $mat_produ[0]; //---matricule des produit

            $quantite = explode('/pu#', @$mat_produ[1]);
            //-quantite de produit
            $quantite1 = @$quantite[0];
            $nombre_produits_vendu += intval($quantite1); //--- on recupere le nombre de produit vendu
        //-prix unitaire
        // var_dump($quantite1);

        // var_dump($nom_produit_vendu);
        //-----prix d'achat ;

        // $recup_info_produit = @select_table_where('produicts_all', 'mat_produit', $mat_produ[0])[0]; //--- on recupere le nom de chaque type de produit pour l'afficher ensuite 
        // Montant total de la command
        // $montant_total = $montant_total + $prix;

        endfor;

    endif;


    //---------------------permet de calculer le nombre de produit vendu de puis le debut---------------------
    //--- initialisation du montant total
    $produit_nombre = explode('/#', $val->Produit_acheter);
    // var_dump(sizeof($produit_com));
    // var_dump($produit_com);
    //  $montant_total= 0;

    for ($i = 0; $i < sizeof($produit_nombre) - 1; $i++):
        $mat_produits = explode('/q#', $produit_nombre[$i]);
        // var_dump($mat_produ);
        //matricule du produit
        $mat_produ1s = $mat_produits[0]; //---matricule des produit

        $quantites = explode('/pu#', @$mat_produits[1]);
        //-quantite de produit
        $quantite1s = @$quantites[0];
        //-prix unitaire
        // var_dump($quantite1);
        $nombre_produits_vendus += intval($quantite1s); //--- on recupere le nombre de produit vendu
        // $prix_unitaire= @$quantite[1];
        //-----prix d'achat ;
        // $prix= intval(@$quantite[0]) *  intval(@$quantite[1]);
        $prix_unitaire = @$quantites[1];
        $prix = intval(@$quantites[0]) *  intval(@$quantites[1]);
        $nombre_produits_vendus += intval($quantite1s); //--- on recupere le nombre de produit vendu
        // Ajouter le produit au panier
        $_produit[$mat_produ1s] = [
            'mat_product' => $mat_produ1s,
            'quantite' => $quantite1s,
            'prix_unitaire' => $prix_unitaire,
            'nombre_vendu' => (isset($_produit[$mat_produ1s]) ? $_produit[$mat_produ1s]['quantite'] + $quantite1s : 1),
            'prix' => (isset($_produit[$mat_produ1s]) ? $_produit[$mat_produ1s]['nombre_vendu'] * $prix_unitaire : $prix_unitaire),
        ];

    // $recup_info_produit = @select_table_where('produicts_all', 'mat_produit', $mat_produ[0])[0]; //--- on recupere le nom de chaque type de produit pour l'afficher ensuite 
    // Montant total de la command
    //  $montant_total = $montant_total + $prix;

    endfor;
    // var_dump($nombre_produits_vendus);
    

endforeach;

echo $nbre_commande_a_livrer;

//=================
$recettes = select_table_where('payer_cammand', 'mat_shop', $mat_shop);
$recette_jour = 0; //----------vente de la journee
$nbre_vente_jour = 0; //----------nombre de vente de la journee
$recette_total = 0; //----------vente total
foreach ($recettes as $key => $recette) {
    if ($recette->date == date('Y-m-d')) :
        $nbre_vente_jour = $nbre_vente_jour + 1;
        $recette_jour = $recette_jour + intval($recette->montant_recu);
    endif;
    $recette_total = $recette_total + intval($recette->montant_recu);
};

$clients = select_table_where('client', 'mat_shop', $mat_shop); // on recupere la liste des clients de la boutique


// var_dump($_produit);
// var_dump($nombre_produits_vendu);
?>


<!doctype html>
<html lang="en">


<!-- Mirrored from themesdesign.in/morvin/layouts/tables-datatable.html by HTTrack Website Copier/3.x [XR&CO'2014], Sun, 20 Oct 2024 05:03:44 GMT -->

<head>

    <!-- <base href="../"> -->
    <meta charset="utf-8" />
    <?php $titre = 'Accueil pour le gerant';
    include_once('includes/meta.php') ?>
    <!-- App favicon -->
    <link rel="shortcut icon" href="assets/images/favicon.ico">

    <!-- Bootstrap Css -->
    <link href="assets/css/bootstrap.min.css" id="bootstrap-style" rel="stylesheet" type="text/css" />
    <!-- Icons Css -->
    <link href="assets/css/icons.min.css" rel="stylesheet" type="text/css" />
    <!-- App Css-->
    <link href="assets/css/app.min.css" id="app-style" rel="stylesheet" type="text/css" />


    <!-- DataTables -->
    <link href="assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css" rel="stylesheet" type="text/css" />
    <link href="assets/libs/datatables.net-buttons-bs4/css/buttons.bootstrap4.min.css" rel="stylesheet" type="text/css" />

    <!-- Responsive datatable examples -->
    <link href="assets/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css" rel="stylesheet" type="text/css" />

    <style>
        .bouton-livrer {
            background-color: rgb(28, 38, 185);
            /* Couleur bleu */
            color: #ffffff;
            /* Couleur du texte en blanc */
            border: none;
            /* Supprimer la bordure */
            padding: 10px 20px;
            /* Espacement interne */
            text-align: center;
            /* Centrer le texte */
            text-decoration: none;
            /* Supprimer la décoration du texte (soulignement) */
            display: inline-block;
            /* Affichage en ligne */
            font-size: 13px;
            /* Taille de la police */
            border-radius: 5px;
            /* Coins arrondis */
            cursor: pointer;
            /* Curseur pointeur */
        }

        .bouton-livrer:hover {
            background-color: #0056b3;
            /* Couleur bleu foncé au survol */
        }
    </style>
</head>


<body>

    <!-- Begin page -->
    <div id="layout-wrapper">

        <?php include_once "includes/header.php" ?>

        <!-- ========== Left Sidebar Start ========== -->

        <!-- Left Sidebar End -->

        <!-- ============================================================== -->
        <!-- Start right Content here -->
        <!-- ============================================================== -->
        <div class="main-content">

            <div class="page-content">

                <!-- start page title -->
                <div class="page-title-box">
                    <div class="container-fluid">
                        <div class="row align-items-center">
                            <div class="col-sm-6">
                                <div class="page-title">
                                    <h4>DASHBOARD</h4>
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">Dashboard</a></li>
                                        <?php /*<li class="breadcrumb-item"><a href="javascript: void(0);">Dashboard</a></li>
                                        <li class="breadcrumb-item active">Statistiques</li> */ ?>
                                    </ol>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="float-end d-none d-sm-block">
                                    <a href="panier" class="btn btn-success">Etablir un devis <i class="dripicons-cart"></i></a>
                                    <!-- <button class="btn btn-success" onclick="window.history.back()"> <- Retour</button> -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- end page title -->
                <!-- ----------- romeo-27-02-2025 ajout des informations recuperer dans la page---------------- -->
                <div class="container-fluid">

                    <div class="page-content-wrapper">
                        <div class="row">

                            <div class="col-xl-6">
                                <div class="row">
                                    <div class="col-xl-6 col-6">
                                        <div class="card">
                                            <!-- <a href="liste-devis"> -->
                                            <div class="card-body">
                                                <a href="liste-devis">
                                                    <div class="text-center">
                                                        <p class="font-size-16">Devis du jour</p>
                                                        <div class="mini-stat-icon mx-auto mb-4 mt-3">
                                                            <span class="avatar-title rounded-circle bg-soft-primary">
                                                                <i class="dripicons-clipboard"></i>
                                                            </span>
                                                        </div>
                                                        <h5 class="font-size-22"><?= $count; ?></h5>
                                                    </div>
                                                </a>
                                            </div>
                                            <!-- </a> -->
                                        </div>
                                    </div>

                                    <div class="col-xl-6 col-6">
                                        <div class="card">
                                            <div class="card-body">
                                                <a href="liste-vente/tj">
                                                <div class="text-center">
                                                    <p class="font-size-16">Recettes du jour</p>
                                                    <div class="mini-stat-icon mx-auto mb-4 mt-3">
                                                        <span class="avatar-title rounded-circle bg-soft-success">
                                                            <i class="mdi mdi-speedometer-slow"></i>
                                                        </span>
                                                    </div>
                                                    <p class="text-muted"> <?php echo renise_prix($recette_jour); //renise_prix($total)  
                                                                            ?></p>
                                                </div>
                                                </a>

                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                            <div class="col-xl-6">
                                <div class="row">
                                    <div class="col-xl-6 col-6">
                                        <div class="card">
                                            <div class="card-body">
                                                <a href="liste-devis/12">
                                                    <div class="text-center">
                                                        <p class="font-size-16">Produits vendus</p>
                                                        <div class="mini-stat-icon mx-auto mb-4 mt-3">
                                                            <span class="avatar-title rounded-circle bg-soft-primary">
                                                                <i class="dripicons-export"></i>
                                                            </span>
                                                        </div>
                                                        <h5 class="font-size-22"><?= $nombre_produits_vendu; ?></h5>
                                                    </div>
                                                </a>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-xl-6 col-6">
                                        <div class="card">
                                            <div class="card-body">
                                                <a href="commandes-livrer">
                                                    <div class="text-center">
                                                        <p class="font-size-16">Livraison jour</p>
                                                        <div class="mini-stat-icon mx-auto mb-4 mt-3">
                                                            <span class="avatar-title rounded-circle bg-soft-success">
                                                                <i class="dripicons-export"></i>
                                                            </span>
                                                        </div>
                                                        <h5 class="font-size-22"><?= $livraison_jour; ?></h5>
    
    
                                                    </div>
                                                </a>
                                            </div>
                                        </div>
                                    </div>

                                </div>


                            </div>
                        </div>

                        <div class="row">

                            <div class="col-xl-6">
                                <div class="row">

                                    <div class="col-xl-6 col-6">
                                        <div class="card">
                                            <div class="card-body">
                                                <a href="liste-devis">
                                                    <div class="text-center">
                                                        <p class="font-size-16">Devis effectués</p>
                                                        <div class="mini-stat-icon mx-auto mb-4 mt-3">
                                                            <span class="avatar-title rounded-circle bg-soft-success">
                                                                <i class="dripicons-export"></i>
                                                            </span>
                                                        </div>
                                                        <h5 class="font-size-22"><?= $count1 ?></h5>
                                                    </div>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
              
                                    <div class="col-xl-6 col-6 ">
                                        <div class="card">
                                            <div class="card-body">
                                                <a href="gestion-finance">
                                                    <div class="text-center">
                                                        <p class="font-size-16">Etat de caisse</p>
                                                        <div class="mini-stat-icon mx-auto mb-4 mt-3">
                                                            <span class="avatar-title rounded-circle bg-soft-success">
                                                                <i class="mdi mdi-speedometer-slow"></i>
                                                            </span>
                                                        </div>
                                                        <h5 class="font-size-22"><?= '' // $total1 . "FCFA"; 
                                                                                    ?></h5>
    
    
                                                        <p class="text-muted"> <?= renise_prix($etat_caisse)   ?></p>
                                                        <?php /*
                                                        <div class="progress mt-3" style="height: 4px;">
                                                            <div class="progress-bar progress-bar bg-success" role="progressbar" style="width: 80%" aria-valuenow="80" aria-valuemin="0" aria-valuemax="80">
                                                            </div>
    
                                                        </div> */ ?>
                                                    </div>
                                                </a>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                            <div class="col-xl-6">
                                <div class="row">

                                    <div class="col-xl-6 col-6">
                                        <div class="card">
                                            <div class="card-body">
                                                <a href="commandes-livrer">
                                                    <div class="text-center">
                                                        <p class="font-size-16"> Produits Vendus</p>
                                                        <div class="mini-stat-icon mx-auto mb-4 mt-3">
                                                            <span class="avatar-title rounded-circle bg-soft-primary">
                                                                <i class="dripicons-export"></i>
                                                            </span>
                                                        </div>
                                                        <h5 class="font-size-22"> <?= $nombre_produits_vendus ?></h5>
    
                                                        
                                                    </div>
                                                </a>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-xl-6 col-6">
                                        <div class="card">
                                            <div class="card-body">
                                                <a href="liste-bons-livraison">
                                                    <div class="text-center">
                                                        <p class="font-size-16">Bon de livraison</p>
                                                        <div class="mini-stat-icon mx-auto mb-4 mt-3">
                                                            <span class="avatar-title rounded-circle bg-soft-primary">
                                                                <i class="dripicons-clipboard"></i>
                                                            </span>
                                                        </div>
                                                        <h5 class="font-size-22"> <?= $nbre_commande_a_livrer ?> / <?= $bon_commande_total; ?></h5>
                                                    </div>
                                                </a>
                                            </div>
                                        </div>
                                    </div>

                                </div>


                            </div>
                        </div>
                        <div class="row">

                            <div class="col-xl-4">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="header-title mb-4"> 5 Produits les plus vendus

                                        </h4>

                                        <ul class="inbox-wid list-unstyled mb-0">

                                        <?php
                                                //--faire le tri en fonction des produits le plus vendu
                                                usort($_produit, function ($a, $b) {
                                                    return $b['nombre_vendu'] <=> $a['nombre_vendu'];
                                                });

                                                ?>

                                                <?php foreach ($_produit as $ky => $value): // on recupere la liste des commandes d'une boutique en inversant la date d'ajout dans la base de donnees.
                                                    $recup_info_produit = @select_table_where('produicts_all', 'mat_produit', $value['mat_product'])[0]; //--- on recupere le nom de chaque type de produit pour l'afficher ensuite 
                                                    $nom_type = @select_table_where('type_produit', 'mat_type', @$recup_info_produit->mat_type)[0]->nom_type;
                                                    // var_dump($value);
                                                    if ($ky < 8):
                                                ?>

                                            <li class="inbox-list-item">
                                                <a href="#">
                                                    <div class="media">
                                                        <div class="me-3 align-self-center">
                                                            <div class="avatar-sm rounded bg-primary align-self-center">
                                                                <span class="avatar-title">
                                                                    <img src="<?= $image_produit . $recup_info_produit->Img1 ?>" alt="product-img" title="product-img" class="avatar-md p-2" />
                                                                </span>
                                                            </div>
                                                        </div>
                                                        <div class="media-body overflow-hidden mt-1">
                                                            <h5 class="font-size-15 mb-1"><?= @$recup_info_produit->nom_produit ?></h5>
                                                            <p class="text-muted mb-0"><?= @$recup_info_produit->nom_produit ?> | <?= @$recup_info_produit->nom_gamme ?> | <?= @$recup_info_produit->dimensions ?></p>
                                                            <p>Montant: <?= renise_prix($value['prix'])  ?></p>
                                                        </div>
                                                        <p class="ms-2 pt-3">
                                                            <i class="mdi mdi-arrow-top-right text-success me-1"></i><?= $value['nombre_vendu'] ?>
                                                        </p>
                                                    </div>
                                                </a>
                                            </li>
                                            <?php 
                                                endif;
                                                    endforeach; 
                                                    ?>

                                        </ul>


                                    </div>
                                </div>
                            </div>

                            <div class="col-xl-8">
                                <div class="card">
                                    <div class="card-body">
        
                                        <h4 class="header-title">Etat des commandes</h4>
                                        
                                        <table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                            <thead>
                                            <tr>
                                                <th>mat_commande</th>
                                                <th>Montant</th>
                                                <th>Is_payer</th>
                                                <th>Is_livré</th>
                                                <th>Start date</th>
                                            </tr>
                                            </thead>
        
        
                                            <tbody>
                                                <?php foreach( array_reverse($liste) as $produits): ?>
                                                    <tr>
                                                        <td><?= $produits->Mat_Com  ?></td>
                                                        <td><?= renise_prix($produits->Prix, $produits->remise)  ?></td>
                                                        <td> 
                                                            <?php if($produits->is_devis == 0): ?>
                                                                <div class="badge badge-soft- danger font-size-12"> <?php // echo $info_status -> nom_type ; ?> En attend</div>
                                                            <?php elseif(reste_a_payer($produits->Prix, $produits->remise, $produits->Montant_recu)==0): ?>
                                                                    <div class="badge badge-soft-success font-size-12"> <?php // echo $info_status -> nom_type ; ?> Paiement Complet</div>
                                                            <?php else: ?>
                                                                    <div class="badge badge-soft-primary font-size-12"> <?php // echo $info_status -> nom_type ; ?> Avance</div>
                                                            <?php endif ?>
                                                        </td>
                                                        <td>
                                                            <?php if($produits->is_livre ==1): ?>
                                                                <div class="badge badge-soft-success font-size-12"> <?php // echo $info_status -> nom_type ; ?> Livré </div>
                                                                <?php else: ?>
                                                                    <div class="badge badge-soft-danger font-size-12"> <?php // echo $info_status -> nom_type ; ?> En Attend</div>
                                                            <?php endif ?>
                                                        </td>
                                                        <td><?= $produits->date_payement?></td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                           
                    </div>
                </div>
            </div> <!-- container-fluid -->
        </div>
        <!-- End Page-content -->



        <?php include_once('includes/footer.php') ?>
    </div>
    <!-- end main content-->

    </div>
    <!-- END layout-wrapper -->

    <!-- Right Sidebar -->
    <!-- /Right-bar -->

    <!-- Right bar overlay-->
    <div class="rightbar-overlay"></div>

    <!-- JAVASCRIPT -->
    <script src="assets/libs/jquery/jquery.min.js"></script>
    <script src="assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="assets/libs/metismenu/metisMenu.min.js"></script>
    <script src="assets/libs/simplebar/simplebar.min.js"></script>
    <script src="assets/libs/node-waves/waves.min.js"></script>

    <!-- Required datatable js -->
    <script src="assets/libs/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="assets/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js"></script>
    <!-- Buttons examples -->
    <script src="assets/libs/datatables.net-buttons/js/dataTables.buttons.min.js"></script>
    <script src="assets/libs/datatables.net-buttons-bs4/js/buttons.bootstrap4.min.js"></script>
    <script src="assets/libs/jszip/jszip.min.js"></script>
    <script src="assets/libs/pdfmake/build/pdfmake.min.js"></script>
    <script src="assets/libs/pdfmake/build/vfs_fonts.js"></script>
    <script src="assets/libs/datatables.net-buttons/js/buttons.html5.min.js"></script>
    <script src="assets/libs/datatables.net-buttons/js/buttons.print.min.js"></script>
    <script src="assets/libs/datatables.net-buttons/js/buttons.colVis.min.js"></script>
    <!-- Responsive examples -->
    <script src="assets/libs/datatables.net-responsive/js/dataTables.responsive.min.js"></script>
    <script src="assets/libs/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js"></script>

    <!-- Datatable init js -->
    <script src="assets/js/pages/datatables.init.js"></script>


    <script src="assets/js/app.js"></script>
    <script src="assets/js/aj-panier.js"></script>


</body>

<!-- Mirrored from themesdesign.in/morvin/layouts/tables-datatable.html by HTTrack Website Copier/3.x [XR&CO'2014], Sun, 20 Oct 2024 05:03:51 GMT -->

</html>






<?php /*
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Facture Maison de la Mousse</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .invoice-header {
            border-bottom: 2px solid #000;
            margin-bottom: 30px;
        }
        .total-table td {
            border: none!important;
        }
        .product-description li {
            list-style-type: '- ';
            margin-left: 1em;
        }
    </style>
</head>
<body class="p-4">

    <div class="container">
        <!-- En-tête -->
        <div class="row invoice-header pb-3">
            <div class="col-6">
                <h2>MAISON DE LA MOUSSE ET DU IV</h2>
                <p>MAKEPE TOITURE VERTE<br>
                DOUALA<br>
                Téléphone: 656 15 66 13</p>
            </div>
            <div class="col-6 text-end">
                <h3>Facture à</h3>
                <p>DELMAS MBENDANG<br>
                LENDI<br>
                DOUALA<br>
                679 51 81 21</p>
            </div>
        </div>

        <!-- Info Facture -->
        <table class="table table-bordered mb-4">
            <tr>
                <td>Facture #<br><strong>001/05/24</strong></td>
                <td>Date<br><strong>2024-05-22</strong></td>
                <td>ID client<br><strong>3</strong></td>
                <td>Validité<br><strong>Net 30 jours</strong></td>
            </tr>
        </table>

        <!-- Produits -->
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>DESCRIPTION</th>
                    <th>Qté</th>
                    <th>Prix unitaire</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <strong>Matelas à ressort 2 et demi places:</strong>
                        <ul class="product-description">
                            <li>Gamme : Eden</li>
                            <li>Description : matelas à ressorts ensachés</li>
                            <li>Épaisseur 25cm</li>
                            <li>Dimension : 2,5 places (25x160x190)</li>
                        </ul>
                    </td>
                    <td>1</td>
                    <td>142 000</td>
                    <td>142 000</td>
                </tr>
                <!-- Répéter le même pattern pour les autres produits -->
                
                <!-- Total -->
                <tr class="total-table">
                    <td colspan="3" class="text-end">Sous-total<br>TVA (19,25 %)<br><strong>Total</strong></td>
                    <td>718 000 FCFA<br>0 FCFA<br><strong>718 000 FCFA</strong></td>
                </tr>
            </tbody>
        </table>

        <!-- Footer -->
        <div class="mt-4">
            <p class="fw-bold">Devis arrêté à la présente somme de : SEPT CENT DIX-HUIT MILLE F CFA</p>
            <p>Délai de validité de l'offre : 30 jours<br>
            Livraison inclus<br>
            Conditions de paiement : 70% à la commande et 30% à la livraison</p>
            
            <div class="text-end mt-5">
                <p>Le Gérant</p>
            </div>
        </div>
    </div>
</body>
</html> */ ?>