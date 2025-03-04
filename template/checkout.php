<!doctype html>
<html lang="en">
<?php
// $panier = $_SESSION['panier'][$mat_shop] ?? [];
?>
    
<!-- Mirrored from themesdesign.in/morvin/layouts/ecommerce-checkout.html by HTTrack Website Copier/3.x [XR&CO'2014], Sun, 20 Oct 2024 05:02:43 GMT -->
<head>
        
        
        <meta charset="utf-8" />
            <?php $titre='Checkout commande'; 
                include_once('includes/meta.php') ?>

                <!-- 05/02/2025  -->
        <link href="assets/libs/select2/css/select2.min.css" rel="stylesheet" type="text/css" />
        <link href="assets/libs/bootstrap-datepicker/css/bootstrap-datepicker.min.css" rel="stylesheet">
        <link href="assets/libs/spectrum-colorpicker2/spectrum.min.css" rel="stylesheet" type="text/css">
        <link href="assets/libs/bootstrap-touchspin/jquery.bootstrap-touchspin.min.css" rel="stylesheet" />

        <!-- twitter-bootstrap-wizard css -->
        <link rel="stylesheet" href="assets/libs/twitter-bootstrap-wizard/prettify.css">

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

                <?php include_once "includes/header.php";
                $ok = isset($_SESSION['ok']) ?  $_SESSION['ok']: '' ; unset($_SESSION['ok']);
                ?>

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
                                     <h4>Validation de la commande</h4>
                                         <ol class="breadcrumb m-0">
                                             <li class="breadcrumb-item"><a href="javascript: void(0);">Jo-Retail</a></li>
                                             <li class="breadcrumb-item"><a href="javascript: void(0);">Ecommerce</a></li>
                                             <li class="breadcrumb-item active">Validation de la commande</li>
                                         </ol>
                                 </div>
                             </div>

                             <div class="col-sm-6"> 
                                <div class="float-end d-none d-sm-block">
                                    <!-- <a href  onclick="window.history.back()" class="btn btn-success">Add Widget</a> -->
                                    <button class="btn btn-success" onclick="window.history.back()"> < - Retour</button>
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

                                <div class="col-xl-6">
                                    <div class="card">
                                        <div class="card-body">
                                            <table class="table table-centered mb-0 table-nowrap">
                                                <thead>
                                                    <tr>
                                                        <th class="border-top-0" style="width: 100px;" scope="col">Photo</th>
                                                        <th class="border-top-0" scope="col">Produit</th>
                                                        <th class="border-top-0" scope="col">Total</th>
                                                        
                                                    
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php if (!empty($panier)): 
                                                            
                                                        // var_dump($panier);
                                                        $totalPanier = 0;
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
                                                    
                                                        <tr <?=  ($dif_qte < 0) ?  "class = 'alert alert-danger'" : '' ?>:>
                                                            <td><img src="<?= $image_produit . $produit['image'] ?>" alt="product-img" title="product-img" class="avatar-md"></td>
                                                            <td>
                                                                <h5 class="font-size-16 text-truncate"><a href="ecommerce-product-detail.html" class="text-reset"><?php echo $nom_type. ' - ' .$produit['nom'];  ?></a></h5>
                                                                <p class="font-size-14 mb-0 text-muted"><?php echo $produit['prix']. ' x '. $produit['quantite'];  ?></p>
                                                            </td>
                                                            <td id='total-<?php echo $mat_produit; ?>'>
                                                                <?php echo $totalProduit ?> Fcfa</td>
                                                        </tr>
                                                
                                                    <?php endforeach; ?>  
                                                    
                                                    <tr>
                                                        <td colspan="1">
                                                        </td>
                                                        <td>
                                                            <h6 class="m-0 text-end"> Total:</h6>
                                                        </td>
                                                        <td id="total-panier">
                                                            <?= $totalPanier ?> Fcfa
                                                        </td>
                                                    </tr>  
                                                </tbody><!-- end tbody -->
                                            </table><!-- end table -->
                                        </div><!-- end cardbody -->
                                    </div><!-- end card -->
                                </div><!-- end col -->  


                            <?php if  ($dif_qte >= 0): // si la difference est positive alors affiche il doit afficher le formulaire?>
                                <div class="col-xl-6">
                                    <div class="card">
                                        <div class="card-body">
                                            <div id="checkout-nav-pills-wizard" class="twitter-bs-wizard">
                                                <ul class="twitter-bs-wizard-nav">
                                                    <li class="nav-item chackout-border">
                                                        <a href="#billing-info" class="nav-link" data-toggle="tab">
                                                            <span class="step-number">Infos de paiement</span>
                                                        </a>
                                                    </li>
                                                </ul>
                                                <div class="tab-content twitter-bs-wizard-tab-content">
                                                    <div class="tab-pane" id="billing-info">
                                                        <h5 class="header-title">Informations de paiement</h5>
                                                        <!-- 05/02/2025 -->
                                                        <!-- <button type="button" class="btn btn-primary btn-sm waves-effect waves-light" data-bs-toggle="modal" data-bs-target="#myModal">Ajouter un clients +</button>      -->
                                                        <!-- <p>Veuillez remplir le formulaire relatif a votre Commande</p>    -->

                                                        <form class='aj_checkout' action='save_checkout' method='POST'>
                                                            <div>
                                                                <div>
                                            
                                                                    <!-- 05/02/2025 -->
                                                                     <div class="row">
                                                                         <div class="mb-4 col-md-8">
                                                                             <label class="form-label">Choisir le clients <button type="button" class="btn btn-primary btn-sm waves-effect waves-light" data-bs-toggle="modal" data-bs-target="#myModal">Ajouter +</button> </label>
                     
                                                                             <select name="mat_client" class="select2 form-control select2-multiple"
                                                                                  data-placeholder="Choose ..." required>
                                                                                 <option value="">Choisir le clients</option>
                                                                                 <!-- <optgroup label="Alaskan/Hawaiian Time Zone"> -->
                                                                                     <?php foreach(array_reverse($client) as $value): ?>
                                                                                         <option value="<?= $value ->mat_client ?>"><?= $value ->nom .' Tel:'. $value ->telephone ?></option>
                                                                                     <?php endforeach ?>
     
                                                                                 <!-- </optgroup> -->
                                                                                 
                                                                             </select>
                     
                                                                         </div>

                                                                         <div class="mb-4  col-md-4">
                                                                            <label class="form-label">Type de paiemet </label>
                                                                            <select class="form-select" name='mat_type_paiement'  title="Ville" required>
                                                                                <option value="">--Choisir Type--</option>
                                                                                <?php foreach($type_paiement as $value): ?>
                                                                                    <option value="<?= $value -> mat_type ?>"><?= $value -> nom_type ?></option>
                                                                                <?php endforeach; ?>
                                                                                                                
                                                                            </select>
                                                                        </div>

                                                                        
                                                                     </div>

                                                                    <div class="row">
                                                                        <div class="mb-4 col-md-5">
                                                                            <label class="form-label" for="billing-address">Montant recu du client</label>
                                                                            <input type='number' class="form-control" name='montant_recu' id="billing-address" rows="3"></input>
                                                                        </div>

                                                                        <div class="mb-4 col-md-3">
                                                                            <label class="form-label" for="billing-address">Remise</label>
                                                                            <input type='number' class="form-control" name='remise' id="remise" onchange="calculerPrixremise()" rows="3"></input>
                                                                        </div>

                                                                        <div class="mb-4 mb-lg-0 col-md-4">
                                                                            <label class="form-label">Moyen de paiement </label>
                                                                            <select class="form-select" name='Moyen_paiement'   required>
                                                                                <option value="Caise">à la caise</option>                              
                                                                                <option value="Gerant">Gerant</option>                              
                                                                                <option value="Mtn_mobile_money">Mtn mobile_money</option>                              
                                                                                <option value="Mtn_mobile_money">Mtn mobile_money</option>                              
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                    
                                                                    <input type="hidden" name='prix_total_commande' value='<?= $totalPanier //--- je recupere le prix total de ma commande ?>'>
                                                                    <input type="hidden" name='montant_remise' onchange="calculerPrixremise()" id="prix_total_commande"value='<?= 0 //--- je recupere le prix total de ma commande ?>'>
                                                                    <input type="hidden" name='mat_produit' value='<?= $mat_produit //---- je recupere le matricule du produit ?>'>
                                                                    <?php /*<input type="hidden" name='panier' value='<?= $panier //--- je recupere mon panier ?>'> */?>
                                                                    <input type="hidden" name='shop' value='<?= $mat_shop //---- je recupere le matricule de la boutique dans laquelle je suis ?>'>
                                                                    <button type='submit' name='soumettre' class="btn btn-primary">
                                                                             Soumettre
                                                                    </button> 
                                                                </div>
                                                            </div>
                                                        </form><!-- end form -->
                                                    </div>
                                                </div>  
                                            </div>
                                        </div>
                                    </div>

                                    <?php else : // si au contraire elle est negative, alors il doit afficher ce message?>
                                        <div class="col-xl-6 mt-5">
                                            <div class="alert alert-danger" style="width: 150px, height: 50px;" role="alert">
                                                        Quantite insufisante des produits colores en rouge
                                            </div>
                                        </div> 
                                    <?php endif;?>

                                    <!-- 05/02/2025 -->
                                    
                                        <!-- sample modal content -->
                                        <div id="myModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title mt-0" id="myModalLabel">Ajouter un client</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                                                            
                                                        </button>
                                                    </div>
                                                    <form action="aj_clients" method="post">
                                                        <div class="modal-body">
                                                            <h5 class="font-size-16">Ajouter un nouveaux clients</h5>

                                                            <div class="row">
                                                                <div class="col-lg-4">
                                                                    <div class="mb-4">
                                                                        <label class="form-label" for="billing-name">Nom</label>
                                                                        <input type="text" name='nom_client' class="form-control" id="billing-name" placeholder="Entrez votre nom" required>
                                                                    </div>
                                                                </div><!-- end col -->
                                                                <div class="col-lg-4">
                                                                <div class="mb-4 mb-lg-0">
                                                                        <label class="form-label">Ville</label>
                                                                        <select class="form-select" name='ville_client' title="Ville" required>
                                                                            <option value="0">Selectionner une ville</option>
                                                                            <option value="Douala">Douala</option>
                                                                            <option value="Yaounde">Yaounde</option>
                                                                            <option value="Bafoussam">Bafoussam</option>
                                                                            <option value="Kribi">Kribi</option>
                                                                            <option value="Limbe">Limbe</option>
                                                                            <option value="Dschang">Dschang</option>                                  
                                                                        </select>
                                                                    </div>
                                                                </div><!-- end col -->
                                                                <div class="col-lg-4">
                                                                    <div class="mb-4">
                                                                        <label class="form-label" for="billing-phone">Telephone</label>
                                                                        <input type="number" name='tel_client' class="form-control" id="billing-phone" placeholder="Entrer num. tel." required>
                                                                    </div>
                                                                </div><!-- end col -->
                                                            </div><!-- end row -->
                                                            <div class="row">
                                                                <div class="mb-4 col-md-8">
                                                                    <label class="form-label" for="billing-address">Adresse</label>
                                                                    <input type='text' class="form-control" name='adresse_client' required id="billing-address" rows="3" placeholder="Entrez votre adresse complete"></input>
                                                                </div>
                                                                <div class="mb-4 mb-lg-0 col-md-4">
                                                                    <label class="form-label">type de Client</label>
                                                                    <select class="form-select" name='mat_type_client' title="Ville" required>
                                                                        <option value="">--- Choisir --- </option>
                                                                        <?php foreach($type_client as $value): ?>
                                                                            <option value="<?= $value -> mat_type ?>"><?= $value -> nom_type ?></option>
                                                                        <?php endforeach; ?>
                                                                                                            
                                                                    </select>
                                                                </div>

                                                            </div>
                                                            
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary waves-effect" data-bs-dismiss="modal">Close</button>
                                                            <button type="submit" name="save_client" class="btn btn-primary waves-effect waves-light">Enregister</button>
                                                        </div>
                                                    </form>
                                                    
                                                </div><!-- /.modal-content -->
                                            </div><!-- /.modal-dialog -->
                                        </div><!-- /.modal -->

                                </div>               
                            </div><!-- end row -->
                            <?php else: //---- si le panier est vide
                                        echo 'panier vide';?>
                            <?php endif; ?>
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

         <!-- twitter-bootstrap-wizard js -->
         <script src="assets/libs/twitter-bootstrap-wizard/jquery.bootstrap.wizard.min.js"></script>

         <script src="assets/libs/twitter-bootstrap-wizard/prettify.js"></script>
         <!-- ecommerce-checkout init -->
         <script src="assets/js/pages/ecommerce-checkout.init.js"></script>

        <script src="assets/js/app.js"></script>
        <script src="assets/js/aj_checkout.js"></script>
        <!-- ajoutr -->

        <script src="assets/libs/select2/js/select2.min.js"></script>
        <script src="assets/libs/bootstrap-datepicker/js/bootstrap-datepicker.min.js"></script>
        <script src="assets/libs/spectrum-colorpicker2/spectrum.min.js"></script>
        <script src="assets/libs/bootstrap-touchspin/jquery.bootstrap-touchspin.min.js"></script>
        <script src="assets/libs/bootstrap-maxlength/bootstrap-maxlength.min.js"></script>

        <script src="assets/js/pages/form-advanced.init.js"></script>

        <script>
            // Récupérer les valeurs des champs
            function calculerPrixremise() {
                    const prixAchat = <?= $totalPanier ?> ;
                    const coef = parseFloat(document.getElementById('remise').value) || 0;

                    // Calculer le prix total
                    const prixVente = prixAchat - prixAchat * (coef / 100);
                    console.log(prixVente);
                    // Afficher le résultat dans le champ Prix Total Math.round(nombre * 100) / 100;
                    document.getElementById('total-panier').innerHTML = Math.round((prixVente.toFixed(2)) * 100) / 100;
                    document.getElementById('prix_total_commande').value = Math.round((prixVente.toFixed(2)) * 100) / 100;
                    // document.getElementById('prix_vente').value = prixVente.toFixed(2);
                }
            </script>


        <script> 
            // message d'alerte
            <?php if ( $ok == 'ok'): var_dump($ok) ?>
                Swal.fire({
                    icon: 'success',
                    title: 'Succès',
                    text: 'La commande à été bien Effectuer !',
                }).then(() => {
                    window.open('pages-invoice', '_blank');
                });
            <?php elseif ( $ok == 'non'): ?>
                Swal.fire({
                icon: 'error',
                title: 'Erreur',
                text: 'Cette commander à été effectué !',
            })
            <?php endif ?>

            //=== alerte l'enregistrement du client 05/02/2025
            <?php if ( $ok == 'oui'): ?>
                Swal.fire({
                    icon: 'success',
                    title: 'Succès',
                    text: "Le client vient d'etre ajouté !",
                })
            <?php elseif ( $ok == 'nonn'): ?>
                Swal.fire({
                icon: 'error',
                title: 'Erreur',
                text: 'Le client existe déjà ! Veuillez le rechercher',
            })
            <?php endif ?>
        </script>



    </body>

<!-- Mirrored from themesdesign.in/morvin/layouts/ecommerce-checkout.html by HTTrack Website Copier/3.x [XR&CO'2014], Sun, 20 Oct 2024 05:02:45 GMT -->
</html>
