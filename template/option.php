<!doctype html>
<html lang="en">

    
<!-- Mirrored from themesdesign.in/morvin/layouts/ui-cards.html by HTTrack Website Copier/3.x [XR&CO'2014], Sun, 20 Oct 2024 05:03:09 GMT -->
<head>
        
        
        <meta charset="utf-8" />
        <title>Cards | Morvin - Admin & Dashboard Template</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta content="Premium Multipurpose Admin & Dashboard Template" name="description" />
        <meta content="Themesdesign" name="author" />
        <!-- App favicon -->
        <link rel="shortcut icon" href="assets/images/favicon.ico">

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
                                     <h4>Cards</h4>
                                         <ol class="breadcrumb m-0">
                                             <li class="breadcrumb-item"><a href="javascript: void(0);">Option</a></li>
                                             <li class="breadcrumb-item"><a href="javascript: void(0);">Menu</a></li>
                                             <!-- <li class="breadcrumb-item active">Cards</li> -->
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
                            <?php if(isset($mat_shop) || $gest_boutik==1): // zone des gerant de boutique?>
                                <div class="row">
                                    <div class="col-xl-4">
                                        <div class="card card-body">
                                        <?php /*<h4 class="card-title font-size-16 mt-0">Special title treatment</h4>
                                                <p class="card-text">With supporting text below as a natural lead-in to additional
                                                content.</p> */?>
                                            <a href="bon_livraison" class="btn btn-primary waves-effect waves-light"> <i class="dripicons-clipboard"></i> Faire un bon de livraison</a>
                                        </div>
                                    </div>
                
                                    <div class="col-xl-4 ">
                                        <div class="card card-body text-center">
                                            <?php /*<h4 class="card-title font-size-16 mt-0">Special title treatment</h4>
                                                <p class="card-text">With supporting text below as a natural lead-in to additional
                                                content.</p> */?>
                                            <a href="aprovision" class="btn btn-primary waves-effect waves-light"> <i class="dripicons-inbox"></i> Faire pprovisionnement</a>
                                        </div>
                                    </div>
                
                                    <div class="col-xl-4">
                                        <div class="card card-body text-end">
                                        <?php /* <h4 class="card-title font-size-16 mt-0">Special title treatment</h4> */?>
                                       
                                            <a href="modifi-shop" class="btn btn-primary waves-effect waves-light">  <i class="dripicons-box"></i> Modification Boutique</a>
                                        </div>
                                    </div>

                                    <div class="col-xl-3">
                                        <div class="card card-body">
                                        <?php /*<h4 class="card-title font-size-16 mt-0">Special title treatment</h4>
                                                <p class="card-text">With supporting text below as a natural lead-in to additional
                                                content.</p> */?>
                                                <a href="products" class=" waves-effect btn btn-primary waves-effect waves-light"> <i class="dripicons-wallet"></i> <span> Produits en stock</span> </a>
                                        
                                        </div>
                                    </div>

                                    <!-- romeo-26/02/2025 --------------------------- -->
                                    <div class="col-xl-3">
                                        <div class="card card-body">
                                        <?php /*<h4 class="card-title font-size-16 mt-0">Special title treatment</h4>
                                                <p class="card-text">With supporting text below as a natural lead-in to additional
                                                content.</p> */?>
                                                <a href="liste-clients" class=" waves-effect btn btn-primary waves-effect waves-light"> <i class="dripicons-clipboard"></i> <span>Voir liste clients</span> </a>
                                        
                                        </div>
                                    </div>
                                </div>
                            <!-- end row -->
                            <?php endif ?>

                            <?php if($gest_boutik==0 && empty($mat_shop)): ?>
                                <div class="row">
                                    <div class="col-xl-3">
                                        <div class="card card-body">
                                        <?php /*<h4 class="card-title font-size-16 mt-0">Special title treatment</h4>
                                                <p class="card-text">With supporting text below as a natural lead-in to additional
                                                content.</p> */?>
                                                <a href="add-shop" class=" waves-effect btn btn-primary waves-effect waves-light"> <i class="dripicons-wallet"></i> <span> Créé Boutique</span> </a>
                                        
                                        </div>
                                    </div>
                
                                    <div class="col-xl-3 ">
                                        <div class="card card-body text-center">
                                            <?php /*<h4 class="card-title font-size-16 mt-0">Special title treatment</h4>
                                                <p class="card-text">With supporting text below as a natural lead-in to additional
                                                content.</p> */?>
                                                <a href="add-gerant" class=" waves-effect btn btn-primary waves-effect waves-light"><i class="fas fa-people-arrows"></i><span> Ajout Gerant</span></a>
                                        
                                        </div>
                                    </div>
                
                                    <div class="col-xl-3">
                                        <div class="card card-body text-end">
                                        <?php /* <h4 class="card-title font-size-16 mt-0">Special title treatment</h4> */?>
                                        <a href="liste-gerant" class=" waves-effect btn btn-primary waves-effect waves-light"><i class="fas fa-atom"></i><span> Liste des gerants</span></a>
                                            
                                        </div>
                                    </div>

                                    <div class="col-xl-3">
                                        <div class="card card-body text-end">
                                        <?php /* <h4 class="card-title font-size-16 mt-0">Special title treatment</h4> */?>

                                        <a href="shops" class=" waves-effect btn btn-primary waves-effect waves-light"><i class="dripicons-calendar"></i><span> Liste de Boutiques</span></a>
                                        </div>
                                    </div>
                                </div>
                                <!-- end row -->
                            <?php endif ?>
                     
                        </div>
        
                        
                    </div> <!-- container-fluid -->
                </div>
                <!-- End Page-content -->
                
                <?php include_once ('includes/footer.php') ?>
            </div>
            <!-- end main content-->

        </div>
        <!-- END layout-wrapper -->

        <!-- Right Sidebar -->
 
        <!-- /Right-bar -->

        <!-- Right bar overlay-->
        <div class="rightbar-overlay"></div>

        <script src="assets/libs/masonry-layout/masonry.pkgd.min.js"></script>

        <!-- JAVASCRIPT -->
        <script src="assets/libs/jquery/jquery.min.js"></script>
        <script src="assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
        <script src="assets/libs/metismenu/metisMenu.min.js"></script>
        <script src="assets/libs/simplebar/simplebar.min.js"></script>
        <script src="assets/libs/node-waves/waves.min.js"></script>

        <script src="assets/js/app.js"></script>

    </body>

<!-- Mirrored from themesdesign.in/morvin/layouts/ui-cards.html by HTTrack Website Copier/3.x [XR&CO'2014], Sun, 20 Oct 2024 05:03:18 GMT -->
</html>
