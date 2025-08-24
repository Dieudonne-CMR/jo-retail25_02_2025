<?php
$recup = select_table_where('sortie_caisse', 'mat_shop', $mat_shop);
$recup = array_reverse($recup);
// var_dump($recup);
?>
<!doctype html>
<html lang="en">


<!-- Mirrored from themesdesign.in/morvin/layouts/tables-datatable.html by HTTrack Website Copier/3.x [XR&CO'2014], Sun, 20 Oct 2024 05:03:44 GMT -->

<head>


    <meta charset="utf-8" />
    <title>Les Sorties de caisse</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Les Sorties de caisse" name="description" />
    <meta content="Themesdesign" name="author" />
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

</head>


<body>

    <!-- Begin page -->
    <div id="layout-wrapper">

        <?php include_once "includes/header.php" ?>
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
                                    <h4>Les Sorties de caisse</h4>
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">Dashbord</a></li>
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">Caisse</a></li>
                                        <li class="breadcrumb-item active">Sortie de caisse</li>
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


                <div class="container-fluid">

                    <div class="page-content-wrapper">

                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body">

                                        <h4 class="header-title">Les Sorties de caisse</h4>
                                        <p class="card-title-desc"> <a href="add_sortie_caisse" class="btn btn-primary"> Faire une sortie <i class="dripicons-forward"></i></a> </p>

                                        <table id="datatable" class="table table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                            <thead>
                                                <tr>
                                                    <th>Id</th>
                                                    <th>Mois</th>
                                                    <th>Sortie_caisse</th>
                                                    <th>Etat_de_caise</th>
                                                    <?php /*<th>Start date</th>
                                                    <th>Salary</th> */ ?>
                                                </tr>
                                            </thead>


                                            <tbody>
                                                <?php $i = 0;
                                                foreach ($recup as $value): ?>
                                                    <tr class="<?= $value->date == $date_sans_jour ? "bg-success" : '' ?>">

                                                        <td><?= $i++  ?>
                                                            <!-- modal pour le detail pour affichier le detail de la sortit de caisse -->
                                                            <div class="modal fade  a<?= $value->id ?>" tabindex="-1" aria-labelledby="#exampleModalFullscreenLabel" style="display: none;" aria-hidden="true">
                                                            <div class="modal-dialog modal-fullscreen">
                                                                <div class="modal-content">
                                                                    <div class="modal-header">
                                                                        <h5 class="modal-title mt-0" id="exampleModalFullscreenLabel">Detail des sorties de caisse <?= $value->id ?></h5>
                                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                                    </div>
                                                                        <div class="modal-body">
                                                                            <div class="row">
                                                                                <div class="col-lg-12">
                                                                                
                                                                                    <div class="card">
                                                                                        <div class="col-lg-12">
                                                                                            <div class="card">
                                                                                                <div class="card-body">
                                                                                                    <h4 class="header-title">Detail des sorties de caisse </h4>

                                                                                                    <div class="table-responsive">
                                                                                                        <table class="table table-bordered border-primary mb-0">
                                                                    
                                                                                                            <thead>
                                                                                                                <tr>
                                                                                                                    <th>#</th>
                                                                                                                    <th>Menbre</th>
                                                                                                                    <th>date</th>
                                                                                                                    <th>Motif</th>
                                                                                                                    <th>Montant</th>
                                                                                                                </tr>
                                                                                                            </thead>
                                                                                                            <tbody>
                                                                                                                <?php 
                                                                                                                    //--- initialisation du montant total
                                                                                                                    $sortie_caisse= explode('mo/',$value->matif_sortie);
                                                                                                                    // var_dump($produit_com);
                                                                                                                    $somme=0;

                                                                                                                    for($ie=1;$ie<sizeof($sortie_caisse); $ie++):
                                                                                                                        $mat_membre= $sortie_caisse[0];
                                                                                                                        // var_dump($mat_membre);
                                                                                                                        $motif= explode('mont/', $sortie_caisse[$ie]);
                                                                                                                        $motif1= @$motif[0]; // motif de sortie de caisse
                                                                                                                        $montant= explode('dat/', @$motif[1]);
                                                                                                                        $montant1 = @$montant[0]; // montant de sortie de caisse
                                                                                                                        $datee= explode('#/',@$montant[1]);
                                                                                                                        $somme += $montant1;
                                                                                                                        $datee1= @$datee[0]; // date de sortie de caisse

                                                                                                                        // var_dump($datee1);
                                                                                                                        $info_membre= select_table_where('membre', 'Matricule', $mat_membre)[0];
                                                                                                                ?>
                                                                                                                <tr>
                                                                                                                    <th scope="row"><?= $ie ?></th>
                                                                                                                    <td><?= $info_membre ->Nom ?></td>
                                                                                                                    <td><?= $datee1 ?></td>
                                                                                                                    <td><?= $motif1 ?></td>
                                                                                                                    <td><?= renise_prix($montant1)  ?></td>
                                                                                                                </tr>
                                                                                                                <?php endfor; ?>
                                                                                                                
                                                                                                                
                                                                                                            </tbody>
                                                                                                            <tfooter>
                                                                                                                <tr >
                                                                                                                        <th scope="row" >#</th>
                                                                                                                        <th scope="row" colspan="3"> Sortie de caisse du mois</th>
                                                                                                                        
                                                                                                                        <th><?= renise_prix($somme) ?></th>
                                                                                                                </tr>
                                                                                                            </tfooter>
                                                                                                        </table>
                                                                                                    </div>
                                                                    
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                
                                                                                </div>
                                                                            </div>
                                                                            <!-- end row -->
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                
                                                            </div><!-- /.modal-content -->
                                                            <!-- fin -->
                                                        </td>

                                                        <td><?= $value->date  ?></td>
                                                        <td>
                                                            <button type="button" class=" btn-primary" data-bs-toggle="modal" data-bs-target=".a<?= $value->id ?>">
                                                            <?= renise_prix($value->montant_sortie)   ?>
                                                            </button>
                                                        </td>
                                                        <td><?= renise_prix($value->etat_caisse)   ?></td>

                                                    </tr>


                                                <?php endforeach ?>
                                            </tbody>
                                        </table>

                                    </div>
                                </div>
                            </div> <!-- end col -->
                        </div> <!-- end row -->

                    </div>


                </div> <!-- container-fluid -->
            </div>
            <!-- End Page-content -->



            <?php include_once('includes/footer.php') ?>
        </div>
        <!-- end main content-->

    </div>
    <!-- END layout-wrapper -->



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

</body>

<!-- Mirrored from themesdesign.in/morvin/layouts/tables-datatable.html by HTTrack Website Copier/3.x [XR&CO'2014], Sun, 20 Oct 2024 05:03:51 GMT -->

</html>