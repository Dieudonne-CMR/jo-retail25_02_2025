<!doctype html>
<html lang="en">

    
<!-- Mirrored from themesdesign.in/morvin/layouts/pages-invoice.html by HTTrack Website Copier/3.x [XR&CO'2014], Sun, 20 Oct 2024 05:02:38 GMT -->
<head>
        
        
        <meta charset="utf-8" />
        <?php $titre='page de devis'; 
            include_once('includes/meta.php') ?>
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
                                     <h4>Invoice</h4>
                                         <ol class="breadcrumb m-0">
                                             <li class="breadcrumb-item"><a href="javascript: void(0);">Morvin</a></li>
                                             <li class="breadcrumb-item"><a href="javascript: void(0);">Pages</a></li>
                                             <li class="breadcrumb-item active">Invoice</li>
                                         </ol>
                                 </div>
                             </div>
                             <div class="col-sm-6">
                                <div class="float-end d-none d-sm-block">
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
                                    <div class="card m-b-30">
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-12">
                                                    <div class="invoice-title">
                                                        <h4 class="float-end font-size-16"><strong>Commande # <?= $_SESSION['mat_com'][$mat_shop] ?></strong></h4>
                                                        <h3 class="m-t-0">
                                                            <img src="assets/images/logo-dark.png" alt="logo" height="18"/>
                                                        </h3>
                                                    </div>
                                                    <hr>
                                                    <div class="row">
                                                        <div class="col-6">
                                                            <address>
                                                                <strong>Boutique: </strong> <?= $nom_shop ?> <br>   
                                                                Localisation:  <?= $localisation ?><br>
                                                                telphone: <?= $telphone ?><br>
                                                                email:  <?= $email?><br>

                                                            </address>
                                                        </div><!-- end col -->
                                                        <div class="col-6 text-end">
                                                            <address>
                                                                Date : <?= date('d-m-Y') ?><br>
                                                                <strong>Client: <?= $_SESSION['client'][$mat_shop]['nom'] ?></strong><br>
                                                                <?= $_SESSION['client'][$mat_shop]['localisation'] ?><br>
                                                                <?= $_SESSION['client'][$mat_shop]['telephone'] ?><br>
                                                                
                                                            </address>
                                                        </div><!-- end col --> 
                                                    </div><!-- end row -->
                                                    <?php /*<div class="row">
                                                        <div class="col-6 m-t-30">
                                                            <address>
                                                                <strong>Payment Method:</strong><br>
                                                                Visa ending **** 4242<br>
                                                                RClemons@email.com
                                                            </address>
                                                        </div><!-- end col -->
                                                        <div class="col-6 m-t-30 text-end">
                                                            <address>
                                                                <strong>Order Date:</strong><br>
                                                                October 7, 2016<br><br>
                                                            </address>
                                                        </div><!-- end col -->
                                                    </div><!-- end row --> */?>
                                                </div>
                                            </div>
            
                                            <div class="row">
                                                <div class="col-12">
                                                    <div class="panel panel-default">
                                                        <div class="p-2">
                                                            <h3 class="panel-title font-size-20"><strong>La Somme de la cammande</strong></h3>
                                                        </div>
                                                        <div>
                                                            <div class="table-responsive">
                                                                <table class="table">
                                                                    <thead>
                                                                        <tr>
                                                                            <td><strong>Photo</strong></td>
                                                                            <td class="text-center"><strong>Produit</strong></td>
                                                                            <td class="text-center"><strong>Quantités</strong>
                                                                            </td>
                                                                            <td class="text-end"><strong>Totals</strong></td>
                                                                        </tr>
                                                                    </thead>
                                                                    <!-- end thead -->
                                                                    <tbody>
                                                                    <!-- foreach ($order->lineItems as $line) or some such thing here -->
                                                                    <?php  $totalPanier = 0;
                                                                    // var_dump($_SESSION['client'][$mat_shop]['montant_remise']);
                                                                        foreach ($panier as $produit):
                                                                            // var_dump($produit);

                                                                            $mat_produit= @$produit['mat_product']; //--- matricule de produits
                                                                            $quantite_commande = $produit['quantite'];
                                                                            $totalProduit = $produit['prix'] * $produit['quantite']; //---- prix total de produits
                                                                            $totalPanier += $totalProduit; //---- Prix total du panier
                                                                            //----- recuperation de la quantite de produits qui se trouve dans la boutique ou l'on est
                                                                            $tab = select_table_where_2('produits_boutik', 'mat_produit',$mat_produit, 'Mat_Shop', $mat_shop);
                                                                            $qte_disponible = $tab[0]->quantite; //---qte d'un produit dans une boutik
                                                                            $dif_qte = $qte_disponible - $quantite_commande; //--- difference de quantite d'un produit disponible dans une boutik et de sa quantite commandee
                                                                            $nom_type = select_table_where('produicts_all', 'mat_produit', $mat_produit)[0] -> nom_produit; //--- on recupere le nom de chaque type de produit pour l'afficher ensuite
                                                                            // var_dump($dif_qte);
                                                                        ?>
                                                                    <tr>
                                                                        <td><img src="<?= $image_produit . $produit['image'] ?>" alt="product-img" title="product-img" class="avatar-md"></td>
                                                                        <td class="text-center"><?php echo $nom_type. ' - ' .$produit['nom'];  ?></td>
                                                                        <td class="text-center"><?= $produit['quantite'] ?></td>
                                                                        <td class="text-end"><?= $totalProduit = $produit['prix'] * $produit['quantite'];?> Fcfa</td>
                                                                    </tr>
                                                                    <?php endforeach; ?>  

                                                                    <tr>
                                                                        <td class="thick-line"></td>
                                                                        <td class="thick-line"></td>
                                                                        <td class="thick-line text-center">
                                                                            <strong>Montant total</strong></td>
                                                                        <td class="thick-line text-end"><?= number_format( $totalPanier , 0, ',', ' ')?> Fcfa </td>
                                                                    </tr>

                                                                    <tr>
                                                                        <td class="thick-line"></td>
                                                                        <td class="thick-line"></td>
                                                                        <td class="thick-line text-center">
                                                                            <strong>Montant remise (<?= intval($_SESSION['client'][$mat_shop]['remise']) ?> %)</strong> </td>
                                                                        <td class="thick-line text-end"><?= number_format(intval(@$_SESSION['client'][$mat_shop]['montant_remise']) , 0, ',', ' ') ?> Fcfa </td>
                                                                    </tr>

                                                                    <tr>
                                                                        <td class="no-line"></td>
                                                                        <td class="no-line"></td>
                                                                        <td class="no-line text-center">
                                                                            <strong>Montant recu </strong></td>
                                                                        <td class="no-line text-end"><?= number_format(intval(@$_SESSION['client'][$mat_shop]['montant_recu']) , 0, ',', ' ')?> Fcfa</td>
                                                                    </tr> 
                                                                    <tr>
                                                                        <td class="no-line"></td>
                                                                        <td class="no-line"></td>
                                                                        <td class="no-line text-center">
                                                                            <strong>Montant à payer </strong></td>
                                                                        <td class="no-line text-end"><h4 class="m-0"> <?= !empty(intval(@$_SESSION['client'][$mat_shop]['montant_remise'])) ? number_format(intval(@$_SESSION['client'][$mat_shop]['montant_remise']) - intval($_SESSION['client'][$mat_shop]['montant_recu']) , 0, ',', ' ') : number_format($totalPanier - intval(@$_SESSION['client'][$mat_shop]['montant_recu']), 0, ',', ' ') ?> Fcfa</h4></td>
                                                                    </tr>
                                                                    </tbody><!-- end tbody -->
                                                                </table><!-- end table -->
                                                            </div>
            
                                                            <div class="d-print-none mo-mt-2">
                                                                <div class="float-end">
                                                                    <a href="javascript:window.print()" class="btn btn-success waves-effect waves-light"><i class="fa fa-print"></i></a>
                                                                    <?php /*<a href="#" class="btn btn-primary waves-effect waves-light ms-1">Send</a> */?>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
            
                                                </div>
                                            </div> <!-- end row -->
            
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

        <script src="assets/js/app.js"></script>

    </body>

<!-- Mirrored from themesdesign.in/morvin/layouts/pages-invoice.html by HTTrack Website Copier/3.x [XR&CO'2014], Sun, 20 Oct 2024 05:02:38 GMT -->
</html>
