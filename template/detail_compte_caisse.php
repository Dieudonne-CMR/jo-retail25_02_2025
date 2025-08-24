<?php
//--
$caisse_shop_mois_total = select_table_where('caisse_shop_mois', 'mat_shop', $mat_shop);
// $recup = array_reverse($recup);
// var_dump($recup);
?>
<!doctype html>
<html lang="en">


<!-- Mirrored from themesdesign.in/morvin/layouts/tables-datatable.html by HTTrack Website Copier/3.x [XR&CO'2014], Sun, 20 Oct 2024 05:03:44 GMT -->

<head>


    <meta charset="utf-8" />
    <title>Detail compte de caisse</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Detail compte de caisse" name="description" />
    <meta content="Detail compte de caisse" name="author" />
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

        <?php include_once "includes/header.php" ;
        // $error = isset($_SESSION['error']) ?  $_SESSION['error']: '' ; unset($_SESSION['error']);
        // unset($_SESSION['error']);
        ?>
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
                                    <h4>Detail compte de caisse</h4>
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

                                        <?php /* <p class="card-title-desc"> <a href="add_sortie_caisse" class="btn btn-primary"> Faire une sortie <i class="dripicons-forward"></i></a> </p> */?>
                                        <h4 class="header-title">Recapitulatif des Caisses</h4>

                                        <table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                            <thead>
                                                <tr>
                                                    <th>Date</th>
                                                    <th>Caisse Orange</th>
                                                    <th>Caisse MTN</th>
                                                    <th>Caisse Physique</th>
                                                    <th>C.A Orange</th>
                                                    <th>C.A MTN</th>
                                                    <th>C.A Caisse Physique</th>

                                                </tr>
                                            </thead>


                                            <tbody>
                                                <?php 
                                                   
                                                    // var_dump($sorties);
                                                    foreach ($caisse_shop_mois_total as $caisse_shop_mois_total):
                                                     
                                                ?>
                                                    <tr>
                                                        <td><?= date('M / Y', strtotime($caisse_shop_mois_total->mois)) ?></td>
                                                        <td><?= renise_prix($caisse_shop_mois_total->Orange)  ?></td>
                                                        <td><?= renise_prix($caisse_shop_mois_total->Mtn)  ?></td>
                                                        <td><?= renise_prix($caisse_shop_mois_total->Caisse)  ?></td>
                                                        <td><?= renise_prix($caisse_shop_mois_total->ca_Orange )?></td>
                                                        <td><?= renise_prix($caisse_shop_mois_total->ca_Mtn)  ?></td>
                                                        <td><?= renise_prix($caisse_shop_mois_total->ca_Caisse)  ?></td>

                                                    </tr>
                                                <?php  endforeach?>
                                            </tbody>
                                        </table>

                                    </div>
                                </div>
                            </div> <!-- end col -->
                        </div> <!-- end row -->
                    </div> <!-- end row -->

                </div>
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

    <script>
            // message d'alerte
            <?php if ( @$_SESSION['error'] =='error'): ?>
                Swal.fire({
                    icon: 'error',
                    title: 'Erreur',
                    text: 'Solde du compte insuffisant !',
                })
            <?php elseif(@$_SESSION['error'] =='ok'): ?>
                Swal.fire({
                    icon: 'success',
                    title: 'Succès',
                    text: 'Opération effectuée avec succès !',
                })
            <?php endif; unset($_SESSION['error']); ?>
        </script>

</body>

<!-- Mirrored from themesdesign.in/morvin/layouts/tables-datatable.html by HTTrack Website Copier/3.x [XR&CO'2014], Sun, 20 Oct 2024 05:03:51 GMT -->

</html>