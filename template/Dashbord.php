<!-- -----romeo-27-02-2025------ requetes de recuperation des information de la page Dashboard.php dans les tables commandes, client et type_paiement -->
<?php $liste = select_table_where('commandes', 'Mat_Shop', $mat_shop);
$count = 0;
$total = 0;
$bon = 0;
$livrer = 0;
$count1 = 0;
$total1 = 0;
$bon_commande_total = 0;
$livrer1 = 0;
$livraison_jour = 0; // le nombre de livraison qui a ete fait le jour meme
$devis_disponible=0; // variable pour verifier le nombre de devis qui n'a pas encore ete payé
$nbre_commande_a_livrer=0; 

foreach ($liste as $key => $val) :
    $count1 = $count1 + 1;
    $total1 = $total1 + intval($val->Montant_recu);

    if ($val->is_paiement==1): // on verifie si le devis a ete payer
        $bon_commande_total = $bon_commande_total + 1;
    endif;

    if ($val->is_livre == 1) :
        $livrer1 = $livrer1 + 1;
    endif;

    if ( $val->is_paiement==1 && $val->is_livre == 0) :
        $nbre_commande_a_livrer = $nbre_commande_a_livrer + 1; //
    endif;

    if($val->is_paiement==0): // on verifie si le devis n'est pas encore payer
        $devis_disponible = $devis_disponible + 1 ;
    endif;

    if($val->date_bon_livraison == date('Y-m-d')): // on verifie si le bon de livraison a ete fait le jour meme
        $livraison_jour = $livraison_jour + 1;  
    endif;

    if ($val->date_devis == date('Y-m-d') ) :
        $count = $count + 1;
        $total = $total + intval($val->Montant_recu);
        if ($val->statut_paiement == 12):
            $bon = $bon + 1;
            if ($val->is_livre == 1) :
                $livrer = $livrer + 1;
                
            endif;
        endif;
    endif;

endforeach;

//=================
$recettes = select_table_where('payer_cammand', 'mat_shop', $mat_shop);
$recette_jour = 0; //----------vente de la journee
$nbre_vente_jour = 0; //----------nombre de vente de la journee
$recette_total = 0; //----------vente total
foreach ($recettes as $key => $recette) {
    if ($recette->date == date('Y-m-d')) :
        $nbre_vente_jour=$nbre_vente_jour + 1;
        $recette_jour = $recette_jour + intval($recette->montant_recu);
    endif;
    $recette_total = $recette_total + intval($recette->montant_recu);
};

$clients = select_table_where('client', 'mat_shop', $mat_shop); // on recupere la liste des clients de la boutique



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
                                        <li class="breadcrumb-item active">Statistiques</li> */?>
                                    </ol>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="float-end d-none d-sm-block">
                                    <button class="btn btn-success" onclick="window.history.back()"> <- Retour</button>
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
                                                    <div class="text-center">
                                                        <p class="font-size-16">Devis du jour</p>
                                                        <div class="mini-stat-icon mx-auto mb-4 mt-3">
                                                            <span class="avatar-title rounded-circle bg-soft-primary">
                                                                <i class="dripicons-clipboard"></i>
                                                            </span>
                                                        </div>
                                                        <h5 class="font-size-22"><?= $count; ?></h5>
    
                                                    </div>
                                                </div>
                                            <!-- </a> -->
                                        </div>
                                    </div>

                                    <div class="col-xl-6 col-6">
                                        <div class="card">
                                            <div class="card-body">
                                                <!-- <a href="liste-vente/tj"> -->
                                                    <div class="text-center">
                                                        <p class="font-size-16">Recettes du jour</p>
                                                        <div class="mini-stat-icon mx-auto mb-4 mt-3">
                                                            <span class="avatar-title rounded-circle bg-soft-success">
                                                                <i class="mdi mdi-speedometer-slow"></i>
                                                            </span>
                                                        </div>
                                                        <p class="text-muted"> <?php echo renise_prix($recette_jour ); //renise_prix($total)  ?></p>
                                                    </div>
                                                <!-- </a> -->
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
                                                <!-- <a href=""></a> -->
                                                <div class="text-center">
                                                    <p class="font-size-16">Nombre de vente</p>
                                                    <div class="mini-stat-icon mx-auto mb-4 mt-3">
                                                        <span class="avatar-title rounded-circle bg-soft-primary">
                                                            <i class="dripicons-export"></i>
                                                        </span>
                                                    </div>
                                                    <h5 class="font-size-22"><?= $nbre_vente_jour; ?></h5>

                                                 
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-xl-6 col-6">
                                        <div class="card">
                                            <div class="card-body">
                                                <div class="text-center">
                                                    <p class="font-size-16">Livraison jour</p>
                                                    <div class="mini-stat-icon mx-auto mb-4 mt-3">
                                                        <span class="avatar-title rounded-circle bg-soft-success">
                                                            <i class="dripicons-export"></i>
                                                        </span>
                                                    </div>
                                                    <h5 class="font-size-22"><?= $livraison_jour; ?></h5>

                 
                                                </div>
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
                                                <div class="text-center">
                                                    <p class="font-size-16">Devis Total</p>
                                                    <div class="mini-stat-icon mx-auto mb-4 mt-3">
                                                        <span class="avatar-title rounded-circle bg-soft-primary">
                                                            <i class="dripicons-clipboard"></i>
                                                        </span>
                                                    </div>
                                                    <h5 class="font-size-22"> <?= $devis_disponible ?> / <?= $count1; ?></h5>

                                                    <?php /*<p class="text-muted">70% Target</p>

                                                    <div class="progress mt-3" style="height: 4px;">
                                                        <div class="progress-bar progress-bar bg-primary" role="progressbar" style="width: 70%" aria-valuenow="70" aria-valuemin="0" aria-valuemax="70">
                                                        </div>

                                                    </div> */?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-xl-6 col-6 ">
                                        <div class="card">
                                            <div class="card-body">
                                                <div class="text-center">
                                                    <p class="font-size-16">Recettes Total</p>
                                                    <div class="mini-stat-icon mx-auto mb-4 mt-3">
                                                        <span class="avatar-title rounded-circle bg-soft-success">
                                                            <i class="mdi mdi-speedometer-slow"></i>
                                                        </span>
                                                    </div>
                                                    <h5 class="font-size-22"><?= '' // $total1 . "FCFA"; ?></h5>

                                                    
                                                    <p class="text-muted"> <?=  renise_prix($recette_total)   ?></p>
                                                    <?php /*
                                                    <div class="progress mt-3" style="height: 4px;">
                                                        <div class="progress-bar progress-bar bg-success" role="progressbar" style="width: 80%" aria-valuenow="80" aria-valuemin="0" aria-valuemax="80">
                                                        </div>

                                                    </div> */?>
                                                </div>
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
                                                <div class="text-center">
                                                    <p class="font-size-16">Commandes livrées</p>
                                                    <div class="mini-stat-icon mx-auto mb-4 mt-3">
                                                        <span class="avatar-title rounded-circle bg-soft-primary">
                                                            <i class="dripicons-export"></i>
                                                        </span>
                                                    </div>
                                                    <h5 class="font-size-22"> <?= $nbre_commande_a_livrer ?> / <?= $livrer1; ?></h5>

                                                    <?php /*<p class="text-muted">70% Target</p>

                                                    <div class="progress mt-3" style="height: 4px;">
                                                        <div class="progress-bar progress-bar bg-primary" role="progressbar" style="width: 70%" aria-valuenow="70" aria-valuemin="0" aria-valuemax="70">
                                                        </div>

                                                    </div> */?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-xl-6 col-6">
                                        <div class="card">
                                            <div class="card-body">
                                                <div class="text-center">
                                                    <p class="font-size-16">Commande effectués</p>
                                                    <div class="mini-stat-icon mx-auto mb-4 mt-3">
                                                        <span class="avatar-title rounded-circle bg-soft-success">
                                                            <i class="dripicons-export"></i>
                                                        </span>
                                                    </div>
                                                    <h5 class="font-size-22"><?=  $bon_commande_total ?></h5>
                                                </div>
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
                                        <h4 class="header-title mb-4"> 5 Derniers prospects
                                        </h4>
                                        <ul class="inbox-wid list-unstyled mb-0">
                                            <?php
                                            foreach (array_reverse($clients) as $ky => $client):
                                                if ($ky < 5):
                                            ?>
                                                    <li class="inbox-list-item">
                                                        <a href="#">
                                                            <div class="media">

                                                                <div class="media-body overflow-hidden mt-1">
                                                                    <h5 class="font-size-15 mb-1"><?= $client->nom; ?></h5>
                                                                    <p class="text-muted mb-0"><?= select_table_where('type_client', 'mat_type', $client->mat_type_client)[0]->nom_type ?></p>
                                                                </div>
                                                                <span class='badge badge-pill badge-soft-primary font-size-13'> Téléphone: .<?= $client->telephone ?>  </span>
                                                            </div>
                                                        </a>
                                                    </li>
                                            <?php
                                                endif;
                                            endforeach;
                                            ?>
                                            <?php /*
                                            <li class="inbox-list-item">
                                                <a href="#">
                                                    <div class="media">
                                                        <div class="me-3 align-self-center">
                                                            <div class="avatar-sm rounded bg-info align-self-center">
                                                                <span class="avatar-title">
                                                                    <i
                                                                        class="ti-twitter-alt text-white font-size-18"></i>
                                                                </span>
                                                            </div>
                                                        </div>
                                                        <div class="media-body overflow-hidden mt-1">
                                                            <h5 class="font-size-15 mb-1">Twitter Ads</h5>
                                                            <p class="text-muted mb-0">3.1k Sale - 3.7k Like</p>
                                                        </div>
                                                        <p class="ms-2 pt-3">
                                                            <i class="mdi mdi-arrow-top-right text-success me-1"></i>45%
                                                        </p>
                                                    </div>
                                                </a>
                                            </li>
                                            <li class="inbox-list-item">
                                                <a href="#">
                                                    <div class="media">
                                                        <div class="me-3 align-self-center">
                                                            <div class="avatar-sm rounded bg-danger align-self-center">
                                                                <span class="avatar-title">
                                                                    <i class="ti-linkedin text-white font-size-18"></i>
                                                                </span>
                                                            </div>
                                                        </div>
                                                        <div class="media-body overflow-hidden mt-1">
                                                            <h5 class="font-size-15 mb-1">linkedin Ads</h5>
                                                            <p class="text-muted mb-0">4.3k Sale - 4.3k Like</p>
                                                        </div>
                                                        <p class="ms-2 pt-3">
                                                            <i
                                                                class="mdi mdi-arrow-bottom-right text-danger me-1"></i>30%
                                                        </p>
                                                    </div>
                                                </a>
                                            </li>


                                            <li class="inbox-list-item">
                                                <a href="#">
                                                    <div class="media">
                                                        <div class="me-3 align-self-center">
                                                            <div class="avatar-sm rounded bg-danger align-self-center">
                                                                <span class="avatar-title">
                                                                    <i class="ti-youtube text-white font-size-18"></i>
                                                                </span>
                                                            </div>
                                                        </div>
                                                        <div class="media-body overflow-hidden mt-1">
                                                            <h5 class="font-size-15 mb-1">Youtube Ads</h5>
                                                            <p class="text-muted mb-0">4.2k Sale - 3.7k Like</p>
                                                        </div>
                                                        <p class="ms-2 pt-3">
                                                            <i class="mdi mdi-arrow-top-right text-success me-1"></i>35%
                                                        </p>
                                                    </div>
                                                </a>
                                            </li>

                                            <li class="inbox-list-item">
                                                <a href="#" class="pb-0">
                                                    <div class="media">
                                                        <div class="me-3 align-self-center">
                                                            <div class="avatar-sm rounded bg-dark align-self-center">
                                                                <span class="avatar-title">
                                                                    <i class="ti-github text-white font-size-18"></i>
                                                                </span>
                                                            </div>
                                                        </div>
                                                        <div class="media-body overflow-hidden mt-1">
                                                            <h5 class="font-size-15 mb-1">GitHub Ads</h5>
                                                            <p class="text-muted mb-2">4.9k Sale - 4.1k Like</p>
                                                        </div>
                                                        <p class="ms-2 pt-3">
                                                            <i class="mdi mdi-arrow-top-right text-success me-1"></i>40%
                                                        </p>
                                                    </div>
                                                </a>
                                            </li>
                                            */ ?>
                                        </ul>


                                    </div>
                                </div>
                            </div>

                            <div class="col-xl-8">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="header-title mb-4"> 5 Dernieres Recettes </h4>
                                        <div class="table-responsive">
                                            <table class="table table-centered table-nowrap mb-0">
                                                <thead class="thead-light">
                                                    <tr>
                                                        <th>Mat commande</th>
                                                        <th>Date</th>
                                                        <th>Nom Client</th>
                                                        <th>Montant Payer</th>
                                                        <?php /*<th>Statut Paiement</th> */?>
                                                    </tr>
                                                </thead>
         
                                                <?php foreach (array_reverse($recettes) as $ky => $value): // on recupere la liste des commandes d'une boutique en inversant la date d'ajout dans la base de donnees.
                                                    if ($ky < 6):
                                                ?>
                                                        <tbody>
                                                            <tr class="<?= $value->date == date('Y-m-d') ? "bg-success" :'' ?>">
                                                                <td><?= $value->mat_commande; ?></td>
                                                                <td><?= $value->date; ?></td>
                                                                <td><?= @select_table_where('client', 'mat_client', @$value->mat_client)[0]->nom; ?></td>
                                                                <td><?= renise_prix($value->montant_recu); ?></td>
                                                                <?php /*<td>
                                                                    <?php
                                                                    $value->Prix = intval($value->Prix);
                                                                    $value->Montant_recu = intval($value->Montant_recu);
                                                                    if ($value->Prix - $value->Montant_recu == 0) :
                                                                        echo "<span class='badge badge-pill badge-soft-primary font-size-13'>Paiement comptent</span>";
                                                                    elseif ($value->Prix - $value->Montant_recu == $value->Prix):
                                                                        echo "<span class='badge badge-pill badge-soft-primary font-size-13'> En cour </span>";
                                                                    else :
                                                                        echo "<span class='badge badge-pill badge-soft-primary font-size-13'>Avance</span>";
                                                                    endif; ?>
                                                                </td> */?>
                                                            </tr>
                                                         
                                                        </tbody>
                                                    <?php
                                                    endif;
                                                endforeach; ?>
                                            </table>
                                        </div>
                                        <!-- end table-responsive -->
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