<!doctype html>
<html lang="en">

    
<!-- Mirrored from themesdesign.in/morvin/layouts/ecommerce-orders.html by HTTrack Website Copier/3.x [XR&CO'2014], Sun, 20 Oct 2024 05:02:38 GMT -->
<head>
        
        
        <meta charset="utf-8" />
        <?php $titre = 'Liste de vente';
            include_once('includes/meta.php') ?>
        <!-- App favicon -->
         <?= isset($a) ? "<base href='../'>": ''?>
        <link rel="shortcut icon" href="assets/images/favicon.ico">

        <!-- DataTables --> 
        <link href="assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css" rel="stylesheet" type="text/css" />

        <!-- Responsive datatable examples -->
        <link href="assets/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css" rel="stylesheet" type="text/css" />  

        <!-- Bootstrap Css -->
        <link href="assets/css/bootstrap.min.css" id="bootstrap-style" rel="stylesheet" type="text/css" />
        <!-- Icons Css -->
        <link href="assets/css/icons.min.css" rel="stylesheet" type="text/css" />
        <!-- App Css-->
        <link href="assets/css/app.min.css" id="app-style" rel="stylesheet" type="text/css" />


    </head>

    
    <body>

        <!-- Begin page -->
        <div id="layout-wrapper">

            <?php include_once "includes/header.php"; ?>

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
                                     <h4>Vente</h4>
                                         <ol class="breadcrumb m-0">
                                             <li class="breadcrumb-item"><a href="javascript: void(0);">Caissier</a></li>
                                             <li class="breadcrumb-item"><a href="javascript: void(0);">Mes Recettesproduits_boutique</a></li>
                                             <li class="breadcrumb-item active">Liste</li>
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
                                <div class="col-lg-12">
                                    <div class="card">
                                        <div class="card-body  pt-0">
                                            <ul class="nav nav-tabs nav-tabs-custom mb-4">
                                                <li class="nav-item">
                                                    <a class="nav-link p-3 fw-bold  <?= isset($a) ? "active": ''?>" href="liste-vente/tj">  Recette du journalière</a>
                                                </li>
                                                <li class="nav-item">
                                                    <a class="nav-link fw-bold p-3  <?= isset($a) ? " ": 'active'?> " href="liste-vente">Toutes les recette</a>
                                                </li>
                                                <li class="nav-item"> 
                                                    <a class="nav-link fw-bold p-3" href="imprimer_liste_vente <?= isset($a) ? '/'.$a: ''?> " target="_blank">imprimer la liste</a>
                                                </li>
                                               <?php /*
                                                <li class="nav-item">
                                                    <a class="nav-link p-3 fw-bold" href="#">Unpaid</a>
                                                </li> */?>
                                            </ul>
                                            <div class="table-responsive">
                                                <table class="table table-centered datatable dt-responsive nowrap " style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                                    <thead class="thead-light">
                                                        <tr>
                                                            <th style="width: 20px;">
                                                                <div class="form-check">
                                                                    <input type="checkbox" class="form-check-input" id="ordercheck">
                                                                    <label class="form-check-label" for="ordercheck">&nbsp;</label>
                                                                </div>
                                                            </th>
                                                            <th>ID Commande</th>
                                                            <?php if(@$gest_boutik ==0 && !isset($mat_shop)):?>
                                                                <th>Nom de la boutique</th>
                                                            <?php endif; ?>
                                                            <th>Date</th>
                                                            <th>Nom clients</th>
                                                            <th>Factures</th>
                                                            <th>Montant reçu </th>
                                                            <th>status</th>
                                                            <th style="width: 120px;">Action</th>

                                                            <?php /*
                                                            <th>Order ID</th>
                                                            <th>Date</th>
                                                            <th>Billing Name</th>
                                                            <th>Total</th>
                                                            <th>Payment Status</th>
                                                            <th>Invoice</th>
                                                            <th style="width: 120px;">Action</th> */?>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php foreach (array_reverse($liste_vente) as  $value) : 
                                                            @$facture = select_table_where('commande','Mat_Com',$value -> mat_commande)[0]->facture;
                                                            ?>
                                                            <tr>
                                                                <td>
                                                                    <div class="form-check">
                                                                        <input type="checkbox" class="form-check-input" id="ordercheck1">
                                                                        <label class="form-check-label" for="ordercheck1">&nbsp;</label>
                                                                    </div>
                                                                </td>
                                                                
                                                                <td><a href="javascript: void(0);" class="text-dark fw-bold"><?php echo $value -> mat_commande ; ?></a> </td>
                                                                
                                                                <?php if(@$gest_boutik ==0 && !isset($mat_shop)):?>
                                                                    <td>
                                                                        <?php echo select_table_where('shop', 'Mat_Shop', $value-> mat_shop)[0] -> Nom_Shop; ?>        
                                                                    </td>
                                                                <?php endif; ?>

                                                                <td>
                                                                    <?php echo $value -> date_at ; ?>
                                                                </td>
                                                                <td>
                                                                    <?= @select_table_where('client','mat_client',$value->mat_client)[0]->nom ?>
                                                                </td>
                                                                <td>
                                                                    <button class="btn btn-light btn-rounded"> <a href="http://<?= $chemin_dossier.'/'. $facture  ?>" target="_blank" >voir devis</a> <i class="mdi mdi-download ms-2"></i></button>
                                                                </td>
                                                                
                                                                <td>
                                                                <?php echo $value -> montant_recu ; ?> Fcfa
                                                                </td>
                                                                <td>
                                                                    <div class="badge badge-soft-success font-size-12"> <?= select_table_where('type_paiement', 'mat_type', $value-> mat_type_paiement)[0] -> nom_type ; ?></div>
                                                                </td>
                                                                <td id="tooltip-container1">
                                                                    <a href="javascript:void(0);" class="me-3 text-primary" data-bs-container="#tooltip-container1" data-bs-toggle="tooltip" data-bs-placement="top" title="Edit"><i class="mdi mdi-pencil font-size-18"></i></a>
                                                                    <a href="javascript:void(0);" class="text-danger" data-bs-container="#tooltip-container1" data-bs-toggle="tooltip" data-bs-placement="top" title="Delete"><i class="mdi mdi-trash-can font-size-18"></i></a>
                                                                </td> 
                                                            </tr>
                                                        <?php endforeach; ?>

                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- end row -->

                        </div>
        
                        
                    </div> <!-- container-fluid -->
                </div>
                <!-- End Page-content -->

              
                <?php include_once ('includes/footer.php') ?>
            </div>
            <!-- end main content-->

        </div>
        <!-- END layout-wrapper -->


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
        
        <!-- Responsive examples -->
        <script src="assets/libs/datatables.net-responsive/js/dataTables.responsive.min.js"></script>
        <script src="assets/libs/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js"></script>

        <script src="assets/js/pages/ecommerce-datatables.init.js"></script>

        <script src="assets/js/app.js"></script>

    </body>

<!-- Mirrored from themesdesign.in/morvin/layouts/ecommerce-orders.html by HTTrack Website Copier/3.x [XR&CO'2014], Sun, 20 Oct 2024 05:02:42 GMT -->
</html>
