<?php 
$recup = $DB->query("SELECT * FROM commandes WHERE 	Mat_Shop = :mat_boutik AND is_paiement = :var2 AND is_livre = :is_livre" , 
    array(
        "mat_boutik" => $mat_shop, 
        "var2"=> 1, 
        'is_livre'=>0
    ));    
?>

<!doctype html>
<html lang="en">


    
<!-- Mirrored from themesdesign.in/morvin/layouts/ecommerce-products.html by HTTrack Website Copier/3.x [XR&CO'2014], Sun, 20 Oct 2024 05:00:53 GMT -->
<head>
        
        
        <meta charset="utf-8" />
       <meta>
       <?php $titre='Accueil pour le gerant'; include_once('includes/meta.php') ?>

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
        <!-- ION Slider -->
        <link href="assets/libs/ion-rangeslider/css/ion.rangeSlider.min.css" rel="stylesheet" type="text/css"/>

        <!-- Bootstrap Css -->
        <link href="assets/css/bootstrap.min.css" id="bootstrap-style" rel="stylesheet" type="text/css" />
        <!-- Icons Css -->
        <link href="assets/css/icons.min.css" rel="stylesheet" type="text/css" />
        <!-- App Css-->
        <link href="assets/css/app.min.css" id="app-style" rel="stylesheet" type="text/css" />
        


    </head>

    
    <body>
    <style>
        .small-frame {
            width: 70px; /* Largeur du cadre */
            height: 55px; /* Hauteur du cadre */
            overflow: hidden; /* Cache les parties de l'image qui dépassent */
        }
        .small-frame img {
            width:100%; /* Adapte la largeur de l'image à celle du cadre */
            height: auto; /* Conserve les proportions de l'image */
        }
    </style>
    <style>
        .bouton-livrer {
            background-color:rgb(28, 38, 185); /* Couleur bleu */
            color: #ffffff; /* Couleur du texte en blanc */
            border: none; /* Supprimer la bordure */
            padding: 10px 20px; /* Espacement interne */
            text-align: center; /* Centrer le texte */
            text-decoration: none; /* Supprimer la décoration du texte (soulignement) */
            display: inline-block; /* Affichage en ligne */
            font-size: 13px; /* Taille de la police */
            border-radius: 5px; /* Coins arrondis */
            cursor: pointer; /* Curseur pointeur */
        }

        .bouton-livrer:hover {
            background-color: #0056b3; /* Couleur bleu foncé au survol */
        }
    </style>

        <!-- Begin page -->
        <div id="layout-wrapper">

            <!-- header  -->
            <?php include_once "includes/header.php" ?>
            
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
                                     <h4>Bon de livraison</h4>
                                         <ol class="breadcrumb m-0">
                                             <li class="breadcrumb-item"><a href="javascript: void(0);">Jo-Retail</a></li>                                            
                                             <li class="breadcrumb-item active">Bon De Livraison</li>
                                         </ol>
                                 </div>
                             </div>
                             <div class="col-sm-6">
                                <div class="float-end d-none d-sm-block">
                                    <button class="btn btn-success" onclick="window.history.back()"> &lt;- Retour</button>
                                    <a href="liste-gerant" class="btn btn-success">Liste des membres</a>
                                </div>
                             </div>
                         </div>
                        </div>
                     </div>
                     <!-- end page title -->    

                     <div class="search-wrap" id="search-wrap">
                        <div class="search-bar">
                            <input class="search-input form-control" placeholder="Search" />
                            <a href="#" class="close-search toggle-search" data-target="#search-wrap">
                                <i class="mdi mdi-close-circle"></i>
                            </a>
                        </div>
                    </div>
                    <div class="container-fluid">

                        <div class="page-content-wrapper">

                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="card">
                                        <div class="card-body  pt-0">
                                            <ul class="nav nav-tabs nav-tabs-custom mb-4">
                                                <!-- romeo/25/02/2025 -->
                                                <li class="nav-item">
                                                    <a class="nav-link fw-bold p-3 active" href="#">Bon de livraison</a>
                                                </li>
                                                <!-- --------------->               
                                                <li class="nav-item">
                                                    <a class="nav-link p-3 fw-bold" href="commandes-livrer">Commandes livrées</a>
                                                </li>
                                                <li class="nav-item">
                                                    <a class="nav-link p-3 fw-bold" href="#">Factures</a>
                                                </li>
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
                                                            <th>ID Devis</th>
                                                            <th>Date</th>
                                                            <th>Nom Client</th>
                                                            <th>Total</th>
                                                            <th>Statut Payement </th>
                                                            <th style="width: 120px;">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                    <?php 
                                                        foreach(array_reverse($recup) as $ky=>$value): 
                                                        $info_status= select_table_where('type_paiement', 'mat_type', $value-> statut_paiement)[0];
                                                        $info_client= select_table_where('client', 'mat_client', $value-> mat_client)[0];
                                                        ?>
                                                        <tr class="<?= $value-> date_payement == date('Y-m-d') ?' bg-success ' :'' ?>">
                                                        
                                                            <td>
                                                                <div class="form-check">
                                                                    <input type="checkbox" class="form-check-input" id="ordercheck1">
                                                                    <label class="form-check-label" for="ordercheck1">&nbsp;</label>
                                                                </div>
                                                            </td>
                                                            
                                                            <td><a href="javascript: void(0);" class="text-dark fw-bold"><?=$value->Mat_Com?></a> </td>
                                                            <td>
                                                            <?=$value->date_payement?>
                                                            </td>
                                                            <td><?= select_table_where('client','mat_client', $value->mat_client)[0]->nom; ?></td>
                                                            
                                                            <td> 
                                                               <?= renise_prix( $value->Montant_recu) ." FCFA";?>
                                                            </td>
                                                            <td>
                                                                <!-- 28/02/2025 -->
                                                                <?php if(reste_a_payer($value->Prix, $value->remise, $value->Montant_recu)==0): ?>
                                                                    <div class="badge badge-soft-success font-size-12"> <?php // echo $info_status -> nom_type ; ?> Paiement Complet</div>
                                                                    <?php else: ?>
                                                                        <div class="badge badge-soft-danger font-size-12"> <?php // echo $info_status -> nom_type ; ?> Avance</div>
                                                                <?php endif ?>
                                                            </td>
                                                            <td>
                                                                

                                                                <!-- Extra Large modal -->
                                                                <?php if(reste_a_payer($value->Prix, $value->remise, $value->Montant_recu)==0): ?>
                                                                    <button type="button" class="btn btn-primary btn-sm waves-effect waves-light" data-bs-toggle="modal" data-bs-target=".<?= $value-> Mat_Com?>">Valider la livraison</button>
                                                                <?php endif ?>
                                                                <!--  Modal content for the above example -->
                                                                <div class="modal fade <?= $value-> Mat_Com?>" tabindex="-1" role="dialog" aria-labelledby="myExtraLargeModalLabel" aria-hidden="true">
                                                                    <div class="modal-dialog modal-xl">
                                                                        <div class="modal-content">
                                                                            <div class="modal-header">
                                                                                <h5 class="modal-title mt-0" id="myExtraLargeModalLabel"> Facture N° <?=$value->Mat_Com?> de  [ <b> <?= $info_client->nom?></b> ] </h5>
                                                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                                                                                    
                                                                                </button>
                                                                            </div>
                                                                            <div class="card">
                                                                                <div class="card-body">
                                                                                    <div class="table-responsive">
                                                                                    
                                                                                        <table class="table table-centered mb-0 table-nowrap">
                                                                                            <thead class="bg-light">
                                                                                            <?php // var_dump($produit_com);?>
                                                                                                <tr>
                                                                                                    <th style="width: 120px">Image</th>
                                                                                                    <th>Nom_ du Produit</th>  
                                                                                                    <th>Prix de Vente</th>
                                                                                                    <th>Quantité</th>
                                                                                                    <th>Total</th>
                                                                                                </tr>
                                                                                            </thead><!-- end thead -->
                                                                                            <tbody>
                                                                                            
                                                                                            <?php
                                                                                            
                                                                                
                                                                                                
                                                                                                //--- initialisation du montant total
                                                                                                $produit_com = explode('/#',$value->Produit_acheter);
                                                                                                // var_dump(sizeof($produit_com));
                
                                                                                                $montant_total= 0;
                                                                                                $info_commande['produit_devic'][$value-> Mat_Com] = [];
                                                                                                for($i=0;$i<sizeof($produit_com)-1; $i++):
                                                                                                    $mat_produ= explode('/q#', $produit_com[$i]);
                                                                                                    // var_dump($mat_produ);
                                                                                                    //matricule du produit
                                                                                                    $mat_produ1=$mat_produ[0];
                
                                                                                                    $quantite= explode('/pu#',@$mat_produ[1]);
                                                                                                    //-quantite de produit
                                                                                                    $quantite1= @$quantite[0];
                                                                                                    //-prix unitaire
                                                                                                    $prix_unitaire= @$quantite[1];
                                                                                                    //-----prix d'achat ;
                                                                                                    $prix= intval(@$quantite[0]) *  intval(@$quantite[1]);
                                                                                                
                                                                                                    $recup_info_produit = @select_table_where('produicts_all', 'mat_produit', $mat_produ[0])[0]; //--- on recupere le nom de chaque type de produit pour l'afficher ensuite 
                                                                                                    // Montant total de la command
                                                                                                    $montant_total = $montant_total + $prix;
                                                                                                    //--- Nom du type de produits
                                                                                                    // les produits 
                                                                                                    //------------------- recuperation des matricule du produits et la quantité
                                                                                                    $info_commande['produit_devic'][$value-> Mat_Com][] = [
                                                                                                        'mat_product'=>$mat_produ1,
                                                                                                        'quantite' =>$quantite1 
                                                                                                    ];
                                                                                                    //----------fin
                
                                                                                                    
                                                                                                    $nom_type= @select_table_where('type_produit', 'mat_type', @$recup_info_produit->mat_type)[0]->nom_type;
                                                                                                ?>
                
                                                                                                    <tr>
                                                                                                        <td>
                                                                                                            <img src="<?= $image_produit . $recup_info_produit -> Img1 ?>" alt="product-img"
                                                                                                                title="product-img" class="avatar-md" />
                                                                                                        </td>
                                                                                                        <td>
                                                                                                            <h5 class="font-size-14 text-truncate"> <?= @$recup_info_produit->nom_produit ?> | <?=  @$recup_info_produit -> nom_gamme ?> | <?= @$recup_info_produit -> dimensions ?> </h5>
                                                                                                        </td>
                                                                                                        
                                                                                                        <!-- Prix de unitaire d'un produits -->
                                                                                                        <td>
                                                                                                            <?= $prix_unitaire ?>
                                                                                                        </td>
                                                                                                        
                                                                                                        <!-- les bouton plus (+) et moin (-) -->
                                                                                                        <td>
                                                                                                            <?=  $quantite1 ?>
                                                                                                        </td>
                                                                                                        
                                                                                                        <!-- Affiche le totale de produit -->
                                                                                                        <td>
                                                                                                            <?=  $prix ?>
                                                                                                        </td>
                                                                                                
                                                                                                    </tr><!-- end tr -->
                                                                                                
                                                                                                    <?php endfor; ?>
                                                                                                
                                                                                                
                                                                                                    <tr class="bg-light text-end">
                                                                                                    
                                                                                                        <th scope="row" colspan="4">
                                                                                                            Total :
                                                                                                        </th>
                                                                                                        <!-- affiche la sommes la somme total du panier  -->
                                                                                                        <td id="total-panier">
                                                                                                            <?= renise_prix($montant_total) ?>  Fcfa
                                                                                                        </td>
                                                                                                    </tr><!-- end tr --> 
                                                                                                    <tr class="bg-light text-end">
                                                                                                    
                                                                                                        <th scope="row" colspan="4">
                                                                                                            Remise  :
                                                                                                        </th>
                                                                                                        <!-- affiche la sommes la somme total du panier  -->
                                                                                                        <td id="total-panier">
                                                                                                            <?= $value-> remise ?> %
                                                                                                        </td>
                                                                                                    </tr><!-- end tr --> 
                                                                                                    <tr class="bg-light text-end">
                                                                                                    
                                                                                                        <th scope="row" colspan="4">
                                                                                                            Montant à payer :
                                                                                                        </th>
                                                                                                        <!-- affiche la sommes la somme total du panier  -->
                                                                                                        <td id="total-panier">
                                                                                                            <?= renise_prix($montant_total, $value-> remise)  ?> Fcfa
                                                                                                        </td>
                                                                                                    </tr><!-- end tr --> 
                
                                                                                            </tbody><!-- end tbody -->
                                                                                        </table><!-- end table -->
                                                                                        <br>
                                                                                        <!-- 28/02/2025 -->
                                                                                        <?php if(reste_a_payer($value->Prix, $value->remise, $value->Montant_recu)==0): ?>
                                                                                            <form method='post' action='livrer'>
                                                                                                <input type="hidden" name='Mat_Com' value='<?=$value->Mat_Com?>'>
                                                                                                <input type='submit' name='livre' class="bouton-livrer" value='Valider la livraison' />
                                                                                            </form>
                                                                                        <?php endif ?>
                                                                                        
                                                                                    </div>
                                                                                </div><!-- end cardbody -->
                                                                            </div><!-- end card -->
                                                                        </div><!-- /.modal-content -->
                                                                    </div><!-- /.modal-dialog -->
                                                                </div><!-- /.modal -->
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

        <!-- Right Sidebar -->
        
        <!-- /Right-bar -->

        <!-- Right bar overlay-->
        <div class="rightbar-overlay"></div>

           <!-- Responsive examples -->
           <script src="assets/libs/datatables.net-responsive/js/dataTables.responsive.min.js"></script>
       

        <!-- JAVASCRIPT -->
         
        <script src="assets/libs/jquery/jquery.min.js"> </script>
        <script src="assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
        <script src="assets/libs/metismenu/metisMenu.min.js"></script>
        <script src="assets/libs/simplebar/simplebar.min.js"></script>
        <script src="assets/libs/node-waves/waves.min.js"></script>

        <!-- Ion Range Slider-->
        <script src="assets/libs/ion-rangeslider/js/ion.rangeSlider.min.js"></script>

        <!-- init js -->
        <script src="assets/js/pages/product-filter-range.init.js"></script>
        
        <script src="assets/js/app.js"></script>
        
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        
        <script src="assets/js/aj-panier.js"></script>

         <!-- Required datatable js -->
         <script src="assets/libs/datatables.net/js/jquery.dataTables.min.js"></script>
         <script src="assets/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js"></script>
         <script src="assets/js/pages/datatables.init.js"></script>   
         <!-- Buttons examples -->
         <script src="assets/libs/datatables.net-buttons/js/dataTables.buttons.min.js"></script>
         <script src="assets/libs/datatables.net-buttons-bs4/js/buttons.bootstrap4.min.js"></script>
         <script src="assets/libs/jszip/jszip.min.js"></script>
         <script src="assets/libs/pdfmake/build/pdfmake.min.js"></script>
         <script src="assets/libs/pdfmake/build/vfs_fonts.js"></script>
         <script src="assets/libs/datatables.net-buttons/js/buttons.html5.min.js"></script>
         <script src="assets/libs/datatables.net-buttons/js/buttons.print.min.js"></script>
         <script src="assets/libs/datatables.net-buttons/js/buttons.colVis.min.js"></script>
      

         <script src="assets/libs/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js"></script>
         <script src="assets/js/pages/ecommerce-datatables.init.js"></script>

          <!-- Datatable init js -->
        <script src="assets/js/app.js"></script>
    <!-- ligne de gestion de l'ajout au pagnier -->
       
    </body>

<!-- Mirrored from themesdesign.in/morvin/layouts/ecommerce-products.html by HTTrack Website Copier/3.x [XR&CO'2014], Sun, 20 Oct 2024 05:01:59 GMT -->
</html>
