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

                                        <p class="card-title-desc"> <a href="add_sortie_caisse" class="btn btn-primary"> Faire une sortie <i class="dripicons-forward"></i></a> </p>
                                        <h4 class="header-title">Recapitulatif des sorties de caisse</h4>

                                        <table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                            <thead>
                                                <tr>
                                                    <th>Motif de sortie</th>
                                                    <th>Montant</th>
                                                    <th>Moyen de sorti</th>
                                                    <th>Date</th>
                                                    <th>Status</th>
                                                    <th>Action</th>

                                                </tr>
                                            </thead>


                                            <tbody>
                                                <?php 
                                                    $sorties = select_table_where('sortie_caisse_new', 'mat_shop', $mat_shop);
                                                    // var_dump($sorties);
                                                    foreach ($sorties as $sortie):
                                                     
                                                ?>
                                                    <tr>
                                                        <td><?= select_table_where('type_sorti','mat_type',$sortie->mat_type_sorti)[0]->nom_type ?></td>
                                                        <td><?= renise_prix($sortie->montant_sortie )?></td>
                                                        <td><?= select_table_where('moyen_paiement','mat_type',$sortie->mat_type_paiement)[0]->nom_type ?></td>
                                                        <td><?= date('d/m/Y', strtotime($sortie->date_at)) ?></td>
                                                        <td>
                                                            <?php if($sortie->is_valide == 2): ?>
                                                                <span class="badge bg-danger">Annulée</span>
                                                            <?php elseif($sortie->is_valide == 1): ?>
                                                                <span class="badge bg-success">Validée</span>
                                                            <?php endif; ?>
                                                            <?php if($sortie->is_valide == 0): ?>
                                                                <span class="badge bg-warning">En attente</span>
                                                            <?php endif; ?>
                                                        </td>
                                                        <td>
                                                            <?php if($sortie->is_valide == 0): ?>
                                                                <form action="valider_sortie_caisse" method="post">
                                                                    <input type="hidden" name="mat_sortie" value="<?= $sortie->mat_sortie ?>">
                                                                    <input type="hidden" name="montant_sortie" value="<?= $sortie->montant_sortie ?>">
                                                                    <input type="hidden" name="mat_shop" value="<?= $sortie->mat_shop ?>">
                                                                    <input type="hidden" name="mat_type_paiement" value="<?= $sortie->mat_type_paiement  ?>">
                                                                    <input type="hidden" name="mat_type_sorti" value="<?= $sortie->mat_type_sorti ?>">
                                                                    <input type="hidden" name="date" value="<?= $sortie->date ?>">
                                                                    <button class="btn btn-success btn-sm m-1"  name="valider_sortie" onclick="return confirm('Voulez-vous vraiment valider cette sortie ?')"><i class="mdi mdi-check"></i> </button>
                                                                    <button class="btn btn-danger btn-sm m-1"  name="annuler_sortie" onclick="return confirm('Voulez-vous vraiment annuler cette sortie ?')"><i class="mdi mdi-delete"></i></button>
            
                                                                </form>
                                                            <?php endif; ?>
                                                        </td>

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