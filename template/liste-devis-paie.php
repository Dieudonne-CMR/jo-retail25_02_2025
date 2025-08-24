
<?php 
$recup_devis_payer= select_table_where('commandes','Mat_Shop',$mat_shop);
$recup_devis= select_table_where_2('commandes','Mat_Shop',$mat_shop,'is_paiement',1);
// var_dump($recup_devis);

?>

<?php 
    // function rest_payer($prixDevis,$remise,$montantRecu){
    //     $val= renise_prix( intval($prixDevis) - intval($remise) - intval($montantRecu));
    //     if($val<0):
    //         $val=0;
    //     else:
    //         $val= $val;
    //     endif;
    //     return $val;
    // }
?>
<!doctype html>
<html lang="en">
    <base href="../">


<!-- Mirrored from themesdesign.in/morvin/layouts/ecommerce-products.html by HTTrack Website Copier/3.x [XR&CO'2014], Sun, 20 Oct 2024 05:00:53 GMT -->
<head>
        
        
        <meta charset="utf-8" />
       <meta>
       <?php $titre='Liste des devis'; include_once('includes/meta.php') ?>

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
                                     <h4><?php echo $titre; ?></h4>
                                         <ol class="breadcrumb m-0">
                                             <li class="breadcrumb-item"><a href="javascript: void(0);">Jo-Retail</a></li>
                                             
                                             <li class="breadcrumb-item active">Nos Devis</li>
                                         </ol>
                                 </div>
                             </div>
                             <div class="col-sm-6">
                                <div class="float-end d-none d-sm-block">
                                    <a href="panier" class="btn btn-success">Panier <i class="dripicons-basket"> <span id="panier"><?= isset($_SESSION['panier'][$mat_shop]) ? sizeof($_SESSION['panier'][$mat_shop]): 0 ?></span></i></a>
                                    <a href="vide_panier" class="btn btn-danger">Vider <i class="dripicons-basket"> </i></a>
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
                                                <li class="nav-item">
                                                    <a class="nav-link fw-bold p-3 " href="liste-devis">Devis effectués</a>
                                                </li>
                                                <li class="nav-item">
                                                    <a class="nav-link p-3 fw-bold active" href="#">Devis payer</a>
                                                </li>
                                                <!-- <li class="nav-item">
                                                    <a class="nav-link p-3 fw-bold" href="#">Factures</a>
                                                </li> -->
                                            </ul>
                                            <div class="table-responsive">
                                            <table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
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
                                                            <th>Voir voir facture</th>
                                                            <th>Montant du devis</th>                                                           
                                                            <th>Montant payer</th>                                                           
                                                            <th>Reste à payer</th>                                             
                                                            <th>Payer</th>
                                                            <?php /*<th style="width: 120px;">Action</th> */?>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php  
                                                            $produitg[$mat_shop]=[]; // Variable qui stocke les informations de produits
                                                            foreach(array_reverse($recup_devis) as $ky=>$value): 
                                                            
                                                            $info_status= select_table_where('type_paiement', 'mat_type', $value-> statut_paiement)[0];
                                                            $info_client= select_table_where('client', 'mat_client', $value-> mat_client)[0];
                                                            ?>
                                                            <tr class=" <?= $value-> date_payement == $date ?'bg-success' :'' ?>">
                                                                <td>
                                                                    <div class="form-check">
                                                                        <input type="checkbox" class="form-check-input" id="ordercheck1">
                                                                        <label class="form-check-label" for="ordercheck1">&nbsp;</label>
                                                                    </div>
                                                                </td>
                                                                
                                                                <td><a href="javascript: void(0);" class="text-dark fw-bold"><?= $value-> Mat_Com ?></a> </td>
                                                                <td>
                                                                    <?= $value-> date_payement ?>
                                                                </td>
                                                                <td><?= $info_client->nom?></td>
                                                                
                                                               <td>
                                                               <button class="btn btn-light btn-rounded"> <a href="<?= $chemin_dossier.'/'. $value -> facture_pdf ?>" target="_blank" rel="noopener noreferrer">voir devis</a></i></button>
                                                               </td>
                                                                <td>
                                                                    <?= renise_prix($value-> Prix, $value-> remise)  ?>
                                                                    
                                                                </td>
                                                                <td>
                                                                    <?= renise_prix($value->Montant_recu)  ?> 
                                                                </td>
                                                                    
                                                                <td>
                                                                    <?= rest_payer($value-> Prix, $value-> remise, $value->Montant_recu)  ?> 
                                                                </td>
                                                                
                                                            
                                                                <td> <?php $rest_payer=reste_a_payer($value-> Prix, $value-> remise, $value->Montant_recu) ?>
                                                                    <?php if($rest_payer >0): ?>
                                                                    <!-- Extra Large modal -->
                                                                    <button type="button" class="btn btn-primary btn-sm waves-effect waves-light" data-bs-toggle="modal" data-bs-target=".<?= $value-> Mat_Com?>">Complet le paiement</button>

                                                                    <!--  Modal content for the above example -->
                                                                    <div class="modal fade <?= $value-> Mat_Com?>" tabindex="-1" role="dialog" aria-labelledby="myExtraLargeModalLabel" aria-hidden="true">
                                                                        <div class="modal-dialog modal-xl">
                                                                            <div class="modal-content">
                                                                                <div class="modal-header">
                                                                                    <h5 class="modal-title mt-0" id="myExtraLargeModalLabel">Paiement du la Facture de  [ <b> <?= $info_client->nom?></b> ] </h5>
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
                                                                                                                Montant de la facture avec remise de :  <?= $value-> remise ?> 
                                                                                                            </th>
                                                                                                            <!-- affiche la sommes la somme total du panier  -->
                                                                                                            <td id="total-panier">
                                                                                                                <?=  $montant_total -  $value-> remise ?>  Fcfa
                                                                                                            </td>
                                                                                                        </tr><!-- end tr --> 
                                                                                                     
                                                                                                        <tr class="bg-light text-end">
                                                                                                        
                                                                                                            <th scope="row" colspan="4">
                                                                                                                Reste à payer :
                                                                                                            </th>
                                                                                                            <!-- affiche la sommes la somme total du panier  -->
                                                                                                            <td id="total-panier">
                                                                                                                <?= $value-> Prix - ($value-> remise + $value->Montant_recu) ?>
                                                                                                                Fcfa
                                                                                                            </td>
                                                                                                        </tr><!-- end tr --> 

                                                                                                </tbody><!-- end tbody -->
                                                                                            </table><!-- end table -->
                                                                                            <br>
                                                                                            <h5 class="modal-title mt-0" id="myExtraLargeModalLabel">Information de paiement </h5>
                                                                                            <hr>
                                                                                            <form action="save_paiemet_devis" method="post">
                                                                                                <div class="row">
                                                                                                    <div class="col-lg-4">
                                                                                                        <div class="mb-4">
                                                                                                            <label class="form-label">Moyen de paiement </label>
                                                                                                           <select class="form-select" name='Moyen_paiement'   required>
                                                                                                                <option value="">-- Choisir moyen de paiement -- </option>                                                           
                                                                                                                <?php foreach($mayen_paiements as $mayen_paiement): ?>
                                                                                                                    <option value=" <?= $mayen_paiement->mat_type ?>"><?= $mayen_paiement->nom_type ?></option>                              
                                                                                                                <?php endforeach ?>                             
                                                                                                            </select>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                    <!-- end col -->
                                                                                                  
                                                                                                    <!-- end col -->
                                                                                                    <div class="col-lg-4">
                                                                                                        <h5 class="font-size-14 mb-4">Type de paiement</h5>

                                                                                                        <div class="form-check mb-3">
                                                                                                            <input type="radio" class="radio-btn" id="radio2" value="<?= $type_paiement[1]-> mat_type ?>" name='mat_type_paiement' required>
                                                                                                            <label for="radio2"><?= $type_paiement[1]-> nom_type ?></label>
                                                                                                        </div>

                                                                                                        <div class="form-check mb-3">
                                                                                                            <input type="radio" class="radio-btn" id="radio1" value="<?= $type_paiement[0]-> mat_type ?>"  name='mat_type_paiement' required>
                                                                                                            <label for="radio1"><?= $type_paiement[0]-> nom_type ?></label>
                                                                                                        </div>
                                                                                                            
                                                                                                    </div>
                                                                                                    <!-- end col -->
                                                                                                    <div class="col-lg-4" id="div_pays">
                                                                                                        <div class="mb-3">
                                                                                                            <label class="form-label" for="nombre">Montant à Verser</label>
                                                                                                            <input id="nombre_<?= $value-> Mat_Com?>" name='montant_recu' type="number" value="<?=$value-> Prix - ($value-> remise + $value->Montant_recu)  ?>" class="form-control" placeholder="Entrer le montant">
                                                                                                        </div>
                                                                                                    </div>
                                                                                                    <!-- end col -->
                                                                                                </div>

                                                                                                <input type="hidden" name='montant_commande' value='<?= $montant_total  //--- je recupere le prix total de ma commande ?>'>
                                                                                                <input type="hidden" name='mat_commande' value='<?= $value-> Mat_Com //---- je recupere de la commande ?>'>
                                                                                                
                                                                                                <input type="hidden" name='shop' value='<?= $mat_shop //---- je recupere le matricule de la boutique dans laquelle je suis ?>'>
                                                                                                <input type="hidden" name='mat_client' value='<?= $value-> mat_client //---- je recupere le matricule de la boutique dans laquelle je suis ?>'>
                                                                                                <?php foreach($info_commande['produit_devic'][$value-> Mat_Com] as $info_commandes ): ?>
                                                                                                    <input type="hidden" name='mat_produits[]' value='<?= $info_commandes['mat_product'] //---- je recupere le matricule des produits commander ?>'>
                                                                                                    <input type="hidden" name='quantites[]' value='<?= $info_commandes['quantite'] //---- je recupere les quantites des produits commander ?>'>
                                                                                                <?php endforeach?>
                                                                                                <div class="col-lg-12">
                                                                                                    <input type="submit" id="monBouton_<?= $value-> Mat_Com?>"  name="payer"  class="btn btn-success" value="Payer la facture">
                                                                                                </div>
  
                                                                                            </form>

                                                                                             <!-- script js permet de verifier que le montant entrer n'est pas supperieur au mantant de la commande -->
                                                                                            
                                                                                            <!-- script js permet de verifier que le montant entrer n'est pas supperieur au mantant de la commande -->
                                                                                            <script>
                                                                                                    document.addEventListener("DOMContentLoaded", function() {
                                                                                                    const limite = <?= $montant_total - ($montant_total * $value-> remise)/100  ?>; // Limite maximale
                                                                                                    const inputNombre = document.getElementById("nombre_<?= $value-> Mat_Com?>");
                                                                                                    const message = document.getElementById("message");
                                                                                                    const bouton = document.getElementById("monBouton_<?= $value-> Mat_Com?>");

                                                                                                    inputNombre.addEventListener("input", function() {
                                                                                                        const valeur = parseInt(inputNombre.value, 10);

                                                                                                        if (valeur > limite) {
                                                                                                            message.textContent = "Le Montant ne doit pas dépasser " + limite + ". Fcfa";
                                                                                                            inputNombre.style.border = "2px solid red"; // Encadrer en rouge
                                                                                                            bouton.style.display = "none"; // Cache le bouton
                                                                                                        } else {
                                                                                                            message.textContent = ""; // Effacer le message d'erreur
                                                                                                            inputNombre.style.border = "2px solid green"; // Encadrer en vert
                                                                                                            bouton.style.display = "block"; // Cache le bouton
                                                                                                        }
                                                                                                    });
                                                                                                });
                                                                                            </script>
                                                                                            
                                                                                        </div>
                                                                                    </div><!-- end cardbody -->
                                                                                </div><!-- end card -->
                                                                            </div><!-- /.modal-content -->
                                                                        </div><!-- /.modal-dialog -->
                                                                    </div><!-- /.modal -->
                                                                 <?php else: ?>
                                                                    <span class="text-success"> Paiement effectué</span>
                                                                    <?php endif ?>
                                                                </td>

                                                               <?php /* <td id="tooltip-container1">
                                                                    <a href="javascript:void(0);" class="me-3 text-primary" data-bs-container="#tooltip-container1" data-bs-toggle="tooltip" data-bs-placement="top" title="Edit"><i class="mdi mdi-pencil font-size-18"></i></a>
                                                                    <a href="javascript:void(0);" class="text-danger" data-bs-container="#tooltip-container1" data-bs-toggle="tooltip" data-bs-placement="top" title="Delete"><i class="mdi mdi-trash-can font-size-18"></i></a>
                                                                </td> */?>
                                                            </tr>                                             

                                                        <?php endforeach ?>                                              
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

        <script>
            $(document).ready(function() {
                // Event handler for the button click
                $("#toggleRadioBtn").click(function() {
                    // Loop through each radio button and toggle its checked state
                    $(".radio-btn").each(function() {
                        var isChecked = $(this).prop("checked");
                        $(this).prop("checked", !isChecked);
                    });
                });
            });
        </script>
         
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
    <!-- ligne de gestion de l'ajout au pagnier -->
          <!-- Required datatable js -->
          <script src="assets/libs/node-waves/waves.min.js"></script> 
          <script src="assets/libs/jquery/jquery.min.js"></script>
          
        <script src="assets/libs/datatables.net/js/jquery.dataTables.min.js"></script>
        <script src="assets/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js"></script>
        
        <!-- Responsive examples -->
        <script src="assets/js/pages/ecommerce-datatables.init.js"></script>


        
        <script>
            $("#radio2").click(function(){
                $("#div_pays").hide();
                });

                $("#radio1").click(function(){
                $("#div_pays").show();
                });
            
        </script>

          <script>
            // message d'alerte
            /* lorque le paiement est effectué, envoi un message de succes, 
                - recuper le matricule de la commande dans la session $_SESSION['ok']['mat_commande']
                - puis le supprimer une fois le message afficher
                - 

            */
            
            <?php if ( @$_SESSION['ok']['mat_commande']): ?>
                Swal.fire({
                    icon: 'success',
                    title: 'Succès',
                    text: 'Paiement effectué avec succès !',
                }).then(() => {
                    
                    window.open('pages-facture/<?= $_SESSION['ok']['mat_commande'] ?>', '_blank');
                });
            
            <?php endif; unset($_SESSION['ok']['mat_commande']); ?>
        </script>
        
          <!-- Datatable init js -->
  
 
          
          <?php /*


    
        <script src="assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
        <script src="assets/libs/metismenu/metisMenu.min.js"></script>
        <script src="assets/libs/simplebar/simplebar.min.js"></script>
        */?>

   
    </body>

<!-- Mirrored from themesdesign.in/morvin/layouts/ecommerce-products.html by HTTrack Website Copier/3.x [XR&CO'2014], Sun, 20 Oct 2024 05:01:59 GMT -->
</html>
