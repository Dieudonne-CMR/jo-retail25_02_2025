
<!doctype html>
<html lang="en">

    
<!-- Mirrored from themesdesign.in/morvin/layouts/tables-datatable.html by HTTrack Website Copier/3.x [XR&CO'2014], Sun, 20 Oct 2024 05:03:44 GMT -->
<head>
        
        
        <meta charset="utf-8" />
        <?php $titre='Accueil pour le gerant'; include_once('includes/meta.php') ?>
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
                                     <h4>Liste de produits</h4>
                                         <ol class="breadcrumb m-0">
                                             <li class="breadcrumb-item"><a href="javascript: void(0);">Produits</a></li>
                                             <li class="breadcrumb-item"><a href="javascript: void(0);">choisir les produits</a></li>
                                             <li class="breadcrumb-item active">Produits</li>
                                         </ol>
                                 </div>
                             </div>
                             <div class="col-sm-6">
                                <div class="float-end d-none d-sm-block">
                                    <a href="panier" class="btn btn-success">Panier <i class="dripicons-basket"> <span id="panier"><?= isset($_SESSION['panier'][$mat_shop]) ? sizeof($_SESSION['panier'][$mat_shop]): 0 ?> -></span></i></a>
                                    <a href="vide_panier" class="btn btn-danger">Vider <i class="dripicons-basket"> </i></a>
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
            
                                            <h4 class="header-title">Ajouter les produits dans le devis</h4>
                                            <?php /*<p class="card-title-desc">The Buttons extension for DataTables
                                                provides a common set of options, API methods and styling to display
                                                buttons on a page that will interact with a DataTable. The core library
                                                provides the based framework upon which plug-ins can built.
                                            </p> */?>
            
                                            <!-- <table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;"> -->
                                            <table id="datatable" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                                <thead>
                                                <tr>
                                                    <th>Image</th>
                                                    <th>Type_Produit</th>
                                                    <th>Gamme</th>
                                                    <th>Dimension</th>
                                                    <th>Prix_Produit</th>                                            
                                                    <!-- <th>Date d'Ajout</th> -->
                                                    <th>Ajouter au panier </th>
                                                </tr>
                                                </thead>
            
            
                                                <tbody>
                                                            
                                                    <?php foreach( select_table_where('produits_boutik', 'mat_shop', $mat_shop) as $val):
                                                            $mat_produit = $val->mat_produit; // recuperation des matricules des produits qui sont lies a la boutiques dans laquelle on est
                                                            //var_dump($mat_produit);  ?>

                                                        <?php foreach(select_table_where("produicts_all","mat_produit",$mat_produit) as $value): 
                                                            //$mat_type=$value->nom_type  //-- du produits
                                                            //---nom type produits
                                                            $nom_type=select_table_where('type_produit', 'mat_type', $value -> mat_type)[0]->nom_type;
                                                            $img=[
                                                                '0'=>@$value -> Img1,
                                                                '1'=>@$value -> Img2,
                                                                '2'=>@$value -> Img3,
                                                                
                                                            ]
                                                            ?>
                                                            <tr>
                                                                <td>
                                                                    <img src="<?php echo $image_produit . $value -> Img1 ?>" alt="" class="img-fluid mx-auto d-block" style="width: 5rem;;">
                                                                    <button type="button" class="btn btn-primary btn-sm waves-effect waves-light" data-bs-toggle="modal" data-bs-target=".<?= $mat_produit ?>">
                                                                        Voir 
                                                                    </button>
                                                                </td>
                                                                <td><?= $nom_type ?></td>
                                                                <td><?=  $value -> nom_gamme ?></td>
                                                                <td><?=  $value -> dimensions ?></td>
                                                                <td><?=  number_format( $value -> prix_de_vente ,0, ',', ' ');?> Fcfa </td>
                                                                <!-- <td>2011/04/25</td> -->
                                                                <td><form class='ajpanier' action="aj_panier" method="POST">
                                                                        <input type="hidden" name="mat_product" value="<?php echo @$mat_produit; ?>">
                                                                        <input type="hidden" name="nom" value="<?php echo @$value -> nom_gamme; ?>">
                                                                        <input type="hidden" name="prix" value="<?php echo @$value -> prix_de_vente; ?>">
                                                                        <input type="hidden" name="image" value="<?php echo @$value -> Img1; ?>">
                                                                        <div class="d-grid">
                                                                            <button type="submit" class="btn btn-primary"> <i class="mdi mdi-cart me-2"></i> Ajouter</button>
                                                                        </div>
                                                                    </form>
                                                                </td>
                                                              
                                                            </tr>

                                                            <!-- modal -->

                                                            <div class="modal fade <?= $mat_produit ?>" tabindex="-1" aria-labelledby="#exampleModalFullscreenLabel" style="display: none;" aria-hidden="true">
                                                                <div class="modal-dialog modal-fullscreen">
                                                                    <div class="modal-content">
                                                                        <div class="modal-header">
                                                                            <h5 class="modal-title mt-0" id="exampleModalFullscreenLabel">Details du produits</h5>
                                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                                        </div>
                                                                        <div class="modal-body">
                                                                            <div class="row">
                                                                                    <div class="col-lg-12">
                                                                                        <div class="card">
                                                                                            <div class="card-body">
                                                                                                <div class="row">
                                                                                                    <div class="col-xl-5">
                                                                                                        <div class="product-detail">
                                                                                                            <div class="row">
                                                                                                                <div class="col-3">
                                                                                                                    <div class="nav flex-column nav-pills" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                                                                                                                        <?php for ($i=0; $i < sizeof($img) ; $i++): ?>
                                                                                                                            <?php if(!empty($img[$i])): ?>
                                                                                                                                <a class="nav-link <?= $i==0 ? 'active' : '' ?>" id="product-<?= $i ?>-tab" data-bs-toggle="pill" href="#product-<?= $i ?>" role="tab">
                                                                                                                                    <img src="<?= $image_produit . $img[$i] ?>" alt="" class="img-fluid mx-auto d-block tab-img rounded">
                                                                                                                                </a>
                                                                                                                            <?php endif ?>  
                                                                                                                        <?php endfor ?> 
                                                                                                                    </div>
                                                                                                                </div>
                                                                                                                <div class="col-md-8 col-9">
                                                                                                                    <div class="tab-content" id="v-pills-tabContent">
                                                                                                                    <?php for ($i=0; $i < sizeof($img) ; $i++): ?>
                                                                                                                        <?php if(!empty($img)): ?>
                                                                                                                        <div class="tab-pane fade show <?= $i==0 ? 'active' : '' ?>" id="product-<?= $i ?>" role="tabpanel">
                                                                                                                            <div class="product-img">
                                                                                                                                <img src="<?= $image_produit . $img[$i] ?>" alt="" class="img-fluid mx-auto d-block" data-zoom="<?= $image_produit . $img[$i] ?>">
                                                                                                                            </div>
                                                                                                                        </div>
                                                                                                                        <?php endif ?>  
                                                                                                                    <?php endfor ?>
                                                                                                                    </div>

                                                                                                                </div>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                        <!-- end product img -->
                                                                                                    </div>
                                                                                                    <div class="col-xl-7">
                                                                                                        <div class="mt-4 mt-xl-3">
                                                                                                            <a href="#" class="text-primary"><?= $nom_type ?></a>
                                                                                                            <h5 class="mt-1 mb-3"><?= $nom_type ?> | <?php echo @$value -> nom_gamme; ?> | <?=  $value -> dimensions ?></h5>
                                                        
                                                                                                            <div class="d-inline-flex">
                                                                                                                <div class="text-muted me-3">
                                                                                                                    <span class="mdi mdi-star text-warning"></span>
                                                                                                                    <span class="mdi mdi-star text-warning"></span>
                                                                                                                    <span class="mdi mdi-star text-warning"></span>
                                                                                                                    <span class="mdi mdi-star text-warning"></span>
                                                                                                                    <span class="mdi mdi-star-half text-warning"></span>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                            
                                                                                                            <h5 class="mt-2"><del class="text-muted me-2"><?php echo @$value -> prix_de_vente; ?> Frs</del> <span class="text-danger font-size-12 ms-2">25 % Off</span></h5>
                                                                                                
                                                                                                            <hr class="my-4">

                                                                                                            <div class="mt-4">
                                                                                                                <h6>Description :</h6>

                                                                                                            <div class="mt-4">
                                                                                                                <?= $value -> description_produit ?>
                                                                                                            </div>
                                                                                                            </div>

                                                                                                            <div class="mt-4">

                                                                                                            <form class='ajpanier' action="aj_panier" method="POST">
                                                                                                                <input type="hidden" name="mat_product" value="<?php echo @$mat_produit; ?>">
                                                                                                                <input type="hidden" name="nom" value="<?php echo @$value -> nom_gamme; ?>">
                                                                                                                <input type="hidden" name="prix" value="<?php echo @$value -> prix_de_vente; ?>">
                                                                                                                <input type="hidden" name="image" value="<?php echo @$value -> Img1; ?>">
                                                                                                                <div class="d-grid">
                                                                                                                    <button type="submit" class="btn btn-primary waves-effect waves-light mt-2"> <i class="mdi mdi-cart me-2"></i> Add devis</button>
                                                                                                                </div>
                                                                                                            </form>
                                                                                              
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                                <!-- end row -->
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="modal-footer">
                                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                                        </div>
                                                                    </div><!-- /.modal-content -->
                                                                </div><!-- /.modal-dialog -->
                                                            </div><!-- /.modal -->

                                                        <?php endforeach;    ?>
                                                    <?php endforeach; ?>
                                                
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

              
                
                <?php include_once ('includes/footer.php') ?>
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
