<!-- -----romeo-03-03-2025------ requettes de recuperation des informations de la page Dashboard-admin.php dans les tables commandes, client et type_paiement, payer-cammand-->
<?php $Toute_les_boutiques = select_table('shop'); // recuperation des informations sur toutes les boutiques
$nombre_boutiques = 0; // cette variable compte le nombre de boutique
$devis_jour = 0; // cette variable represente le nombre de devis journaliere
$recettes_jour = 0; // cette variable represente la recette du jour
$nombre_ventes_j = 0; // cette variable represente le nombre de vente du jour
$livraison_j = 0; // cette variable represente le nombre de livraison du jour
$tous_les_devis = 0; // cette variable represente le nombre de devis de toute les boutiques 
$toutes_les_recettes = 0; // cette variable represente les recettes de toutes les boutiques
$toutes_les_ventes = 0; // cette variable represente le nombre de vente de toute les boutiques
$toutes_les_livraisons = 0; // cette variable represente les livraisons de toute les boutiques
foreach ($Toute_les_boutiques as $boutiques) :
    $boutique_courante = select_table_where('commandes', 'Mat_Shop', $boutiques->Mat_Shop); // recuperations des commandes d'une boutiques
    $boutique_commandes_payer = select_table_where('payer_cammand', 'mat_shop', $boutiques->Mat_Shop); // recuperations des commandes payer d'une boutiques
    $nombre_boutiques++; // cette variable represente le nombre de boutique
    foreach ($boutique_courante as $key => $val) :
        $tous_les_devis = $tous_les_devis + 1;
        if ($val->statut_paiement == 12):
            $toutes_les_ventes =  $toutes_les_ventes + 1;
            if (intval($val->is_livre) == 1) :
                $toutes_les_livraisons = $toutes_les_livraisons + 1;
            endif;
        endif;
        if ($val->date_devis == date('Y-m-d')) :
            $devis_jour = $devis_jour + 1;
            if ($val->statut_paiement == 12):
                $nombre_ventes_j = $nombre_ventes_j + 1;
                if (intval($val->is_livre) == 1) :
                    $livraison_j = $livraison_j + 1;
                endif;
            endif;
        endif;
    endforeach;
    foreach ($boutique_commandes_payer as $payer):
        $toutes_les_recettes = $toutes_les_recettes + intval($payer->montant_recu);
        if ($payer->date == date('Y-m-d')) :
            $recettes_jour = $recettes_jour + intval($payer->montant_recu);
        endif;
    endforeach;
endforeach;
?>


<!doctype html>
<html lang="en">


<!-- Mirrored from themesdesign.in/morvin/layouts/tables-datatable.html by HTTrack Website Copier/3.x [XR&CO'2014], Sun, 20 Oct 2024 05:03:44 GMT -->

<head>

    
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
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">Dashboard</a></li>
                                        <li class="breadcrumb-item active">Statistiques</li>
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
                <!-- ----------- romeo-03-03-2025 ajout des informations recuperer dans la page---------------- -->
                <div class="container-fluid">
                    <div class="page-content-wrapper">
                        <div class="row">
                            <div class="col-xl-7">
                                <div class="row">
                                    <div class="col-xl-4 col-6">
                                        <div class="card">
                                            <div class="card-body">
                                                <div class="text-center">
                                                    <p class="">Nombre de boutiques</p>
                                                    <div class="mini-stat-icon mx-auto mb-4 mt-3">
                                                        <span class="avatar-title rounded-circle bg-soft-primary">
                                                            <i class="dripicons-store"></i>
                                                        </span>
                                                    </div>
                                                    <h5 class="font-size-22"> <?= $nombre_boutiques; ?></h5>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-6">
                                        <div class="card">
                                            <div class="card-body">
                                                <div class="text-center">
                                                    <p class="">Devis du jour</p>
                                                    <div class="mini-stat-icon mx-auto mb-4 mt-3">
                                                        <span class="avatar-title rounded-circle bg-soft-primary">
                                                            <i class="dripicons-to-do"></i>
                                                        </span>
                                                    </div>
                                                    <h5 class="font-size-22"> <?= $devis_jour; ?></h5>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-4 col-6">
                                        <div class="card">
                                            <div class="card-body">
                                                <div class="text-center">
                                                    <p class="">Nombre de Ventes</p>
                                                    <div class="mini-stat-icon mx-auto mb-4 mt-3">
                                                        <span class="avatar-title rounded-circle bg-soft-primary">
                                                            <i class="dripicons-shopping-bag"></i>
                                                        </span>
                                                    </div>
                                                    

                                                    <p class="text-muted"><?= renise_prix($nombre_ventes_j) ; ?></p>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-5">
                                <div class="row">
                                    <div class="col-xl-6 col-6">
                                        <div class="card">
                                            <div class="card-body">
                                                <div class="text-center">
                                                    <p class="">Recettes du jour</p>
                                                    <div class="mini-stat-icon mx-auto mb-4 mt-3">
                                                        <span class="avatar-title rounded-circle bg-soft-success">
                                                            <i class="dripicons-user-id"></i>
                                                        </span>
                                                    </div>
                                               

                                                    <p class="text-muted"><?= renise_prix($recettes_jour) ?></p>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-6 col-6">
                                        <div class="card">
                                            <div class="card-body">
                                                <div class="text-center">
                                                    <p class="">Livraison du jour</p>
                                                    <div class="mini-stat-icon mx-auto mb-4 mt-3">
                                                        <span class="avatar-title rounded-circle bg-soft-success">
                                                            <i class="fas fa-baby-carriage"></i>
                                                        </span>
                                                    </div>
                                                    <h5 class="font-size-22"> <?= $livraison_j; ?></h5>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <!-- ---------------------------------------romeo-03-03-2025--------- requette permetant le remplissage des informations des boutiques dans le tableau de la liste des boutiques-->

                        <div class="row">

                            <div class="col-xl-6">
                                <div class="row">
                                    <div class="col-xl-6 col-6">
                                        <div class="card">
                                            <div class="card-body">
                                                <div class="text-center">
                                                    <p class="">Tous les devis</p>
                                                    <div class="mini-stat-icon mx-auto mb-4 mt-3">
                                                        <span class="avatar-title rounded-circle bg-soft-primary">
                                                            <i class="dripicons-weight"></i>
                                                        </span>
                                                    </div>
                                                    <h5 class="font-size-22"> <?= $tous_les_devis; ?></h5>
                                                    <p class="text-muted">Dans les boutiques</p>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-6 col-6">
                                        <div class="card">
                                            <div class="card-body">
                                                <div class="text-center">
                                                    <p class="">Nombre de ventes</p>
                                                    <div class="mini-stat-icon mx-auto mb-4 mt-3">
                                                        <span class="avatar-title rounded-circle bg-soft-success">
                                                        <i class="fas fa-chart-bar"></i>
                                                        </span>
                                                    </div>
                                                    <h5 class="font-size-22"> <?= $toutes_les_ventes; ?> </h5>

                                                    <p class="text-muted">Dans les boutiques</p>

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
                                                    <p class="">Recettes Total</p>
                                                    <div class="mini-stat-icon mx-auto mb-4 mt-3">
                                                        <span class="avatar-title rounded-circle bg-soft-primary">
                                                        <i class="mdi mdi-speedometer-slow"></i>
                                                        </span>
                                                    </div>
                                                    <h5 class="font-size-22"></h5>

                                                    <p class="text-muted"> <?= renise_prix($toutes_les_recettes)  ?></p>
                                                    <p class="text-muted"> dans les boutiques</p>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-6 col-6">
                                        <div class="card">
                                            <div class="card-body">
                                                <div class="text-center">
                                                    <p class="">Nombre de livraison</p>
                                                    <div class="mini-stat-icon mx-auto mb-4 mt-3">
                                                        <span class="avatar-title rounded-circle bg-soft-success">
                                                            <i class="dripicons-export"></i>
                                                        </span>
                                                    </div>
                                                    <h5 class="font-size-22"> <?= $toutes_les_livraisons; ?></h5>

                                                    <p class="text-muted">Dans les boutiques</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="header-title">Boutiques</h4>
                                        <table id="datatable" class="table table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                            <thead>
                                                <tr>
                                                    <th>logo</th>
                                                    <th>Boutiques</th>
                                                    <th>Devis J</th>
                                                    <th>Devis</th>
                                                    <th>Ventes J</th>
                                                    <th>Ventes</th>
                                                    <th>Recettes J</th>
                                                    <th>Recettes</th>
                                                    <th>livrées J</th>
                                                    <th>livrées</th>
                                                </tr>
<!-- ---------------------------------------romoe-03-03-2025--------- requette permetant le remplissage des informations des boutiques dans le tableau de la liste des boutiques-->
                                            <tbody>
                                                <?php
                                                foreach ($Toute_les_boutiques as $boutique) :
                                                    $devis_jour = 0;
                                                    $recettes_jour = 0;
                                                    $nombre_ventes_j = 0;
                                                    $livraison_j = 0;
                                                    $tous_les_devis = 0;
                                                    $toutes_les_recettes = 0;
                                                    $toutes_les_ventes = 0;
                                                    $toutes_les_livraisons = 0;
                                                    $boutique_courante = select_table_where('commandes', 'Mat_Shop', $boutique->Mat_Shop); // recuperations des commandes d'une boutiques
                                                    $boutique_commandes_payer = select_table_where('payer_cammand', 'mat_shop', $boutique->Mat_Shop); // recuperations des commandes payer d'une boutiques
                                                    foreach ($boutique_courante as $key => $val) :
                                                        $tous_les_devis = $tous_les_devis + 1;
                                                        if ($val->statut_paiement == 12):
                                                            $toutes_les_ventes =  $toutes_les_ventes + 1;
                                                            if (intval($val->is_livre) == 1) :
                                                                $toutes_les_livraisons = $toutes_les_livraisons + 1;
                                                            endif;
                                                        endif;
                                                        if ($val->date_devis == date('Y-m-d')) :
                                                            $devis_jour = $devis_jour + 1;
                                                            if ($val->statut_paiement == 12):
                                                                $nombre_ventes_j = $nombre_ventes_j + 1;
                                                                if (intval($val->is_livre) == 1) :
                                                                    $livraison_j = $livraison_j + 1;
                                                                endif;
                                                            endif;
                                                        endif;
                                                    endforeach;
                                                    foreach ($boutique_commandes_payer as $payer):
                                                        $toutes_les_recettes = $toutes_les_recettes + intval($payer->montant_recu);
                                                        if ($payer->date == date('Y-m-d')) :
                                                            $recettes_jour = $recettes_jour + intval($payer->montant_recu);
                                                        endif;
                                                    endforeach;
                                                ?> 
                                                
                                                    <tr>
                                                   
                                                        <td>
                                                            <img src=" <?= $dossier_logo . $boutique->logo ?>" style="max-width: 60px;" alt="">
                                                        </td>
                                                        <td> <span><a href='change_shop/<?=$boutique->Mat_Shop?>'> <?php echo $boutique->Nom_Shop; ?> </a></span> </td>                 
                                                        <td><?= $devis_jour;  ?></td>
                                                        <td><?= $tous_les_devis; ?></td>
                                                        <td><?= $nombre_ventes_j; ?> </td>
                                                        <td><?= $toutes_les_ventes; ?></td>
                                                        <td> <?= $recettes_jour ?>F</td>
                                                        <td> <?= $toutes_les_recettes ?>F</td>
                                                        <td><?= $livraison_j; ?></td>
                                                        <td><?= $toutes_les_livraisons; ?></td> 
                                                    </tr>
                                                 
                                                <?php endforeach; ?>
                                                <?php ?>
                                            </tbody>
                                        </table>

                                    </div>
                                </div>
                            </div> <!-- end col -->
                        </div> <!-- end row -->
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