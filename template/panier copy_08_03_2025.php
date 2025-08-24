<!doctype html>
<html lang="en">   
<!-- Mirrored from themesdesign.in/morvin/layouts/ecommerce-cart.html by HTTrack Website Copier/3.x [XR&CO'2014], Sun, 20 Oct 2024 05:02:42 GMT -->
<head>
        
        
        <meta charset="utf-8" />

        <?php $titre='Panier des produits'; 
            include_once('includes/meta.php') ?>

                        <!-- 20/02/2025  -->
        <link href="assets/libs/select2/css/select2.min.css" rel="stylesheet" type="text/css" />
        <link href="assets/libs/bootstrap-datepicker/css/bootstrap-datepicker.min.css" rel="stylesheet">
        <link href="assets/libs/spectrum-colorpicker2/spectrum.min.css" rel="stylesheet" type="text/css">
        <link href="assets/libs/bootstrap-touchspin/jquery.bootstrap-touchspin.min.css" rel="stylesheet" />

        <link href="assets/libs/bootstrap-touchspin/jquery.bootstrap-touchspin.min.css" rel="stylesheet" />

        <!-- Bootstrap Css -->
        <link href="assets/css/bootstrap.min.css" id="bootstrap-style" rel="stylesheet" type="text/css" />
        <!-- Icons Css -->
        <link href="assets/css/icons.min.css" rel="stylesheet" type="text/css" />
        <!-- App Css-->
        <link href="assets/css/app.min.css" id="app-style" rel="stylesheet" type="text/css" />

         <!-- twitter-bootstrap-wizard css -->
         <link rel="stylesheet" href="assets/libs/twitter-bootstrap-wizard/prettify.css">

    </head>
        <?php include_once "includes/header.php";
                $ok = isset($_SESSION['ok']) ?  $_SESSION['ok']: '' ; unset($_SESSION['ok']);
                ?>
    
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
                                     <h4>Panier</h4>
                                         <ol class="breadcrumb m-0">
                                             <li class="breadcrumb-item"><a href="javascript: void(0);">Ecommerce</a></li>
                                             <li class="breadcrumb-item active">Panier</li>
                                         </ol>
                                 </div>
                             </div>
                             <div class="col-sm-6"> 
                                <div class="float-end d-none d-sm-block">
                                    <!-- <a href  onclick="window.history.back()" class="btn btn-success">Add Widget</a> -->
                                    <button class="btn btn-success" onclick="window.history.back()"> <- Retour</button>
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
                                <div class="col-lg-8">
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="table-responsive">
                                            
                                                <table class="table table-centered mb-0 table-nowrap">
                                                    <thead class="bg-light">
                                                        <tr>
                                                            <th style="width: 120px">Image</th>
                                                            <th>Nom_ du Produit</th>  
                                                            <th>Prix de Vente</th>
                                                            <th>Quantité</th>
                                                            <th>Total</th>
                                                            <th class="text-center">Action</th>
                                                        </tr>
                                                    </thead><!-- end thead -->
                                                    <tbody>
                                                    <?php if (!empty($panier)): ?>
                                                    <?php
                                                    
                                                    // var_dump($panier);
                                                    $totalPanier = 0;
                                                    foreach ($panier as $produit):
                                                        // var_dump($produit);
                                                            $mat_produit = $produit["mat_product"]; //--- matricule de produits 
                                                            $totalProduit = $produit['prix'] * $produit['quantite']; //---- prix total de produits
                                                            $totalPanier += $totalProduit; //---- Prix total du panier
                                                            // var_dump($totalPanier);
                                                            $nom_type = select_table_where('produicts_all', 'mat_produit', $mat_produit)[0] -> nom_produit; //--- on recupere le nom de chaque type de produit pour l'afficher ensuite 

                                                            $tab = select_table_where_2('produits_boutik', 'mat_produit',$mat_produit,'Mat_Shop', $mat_shop);
                                                            $qte_disponible = $tab[0]->quantite; //---qte d'un produit dans une boutik
                                                            $dif_qte = $qte_disponible - $produit['quantite'];

                                            
                                                        // var_dump($tab);
                                                        ?>
                                                        <tr id="produit-<?= $mat_produit; ?>" <?= $dif_qte < 0 ? "class='btn-danger'" :''  ?> >
                                                            <td>
                                                                <img src="<?= $image_produit . $produit['image'] ?>" alt="product-img"
                                                                    title="product-img" class="avatar-md" />
                                                            </td>
                                                            <td>
                                                                <h5 class="font-size-14 text-truncate"><a href="ecommerce-product-detail.html" class="text-reset"><?php echo $nom_type.' - '. $produit['nom'];  ?></a></h5>
                                                            </td>
                                                            
                                                            <!-- Prix de unitaire d'un produits -->
                                                            <td>
                                                                <?php echo $produit['prix']; ?> Fcfa
                                                            </td>
                                                            
                                                            <!-- les bouton plus (+) et moin (-) -->
                                                            <td>
                                                                <button class="modifier-quantite" data-id="<?php echo $mat_produit; ?>" data-action="decrement">-</button>
                                                                <span id="quantite-<?php echo $mat_produit; ?>"><?php echo $produit['quantite']; ?></span>
                                                                <button class="modifier-quantite" data-id="<?php echo $mat_produit; ?>" data-action="increment">+</button>
                                                            </td>
                                                            
                                                            <!-- Affiche le totale de produit -->
                                                            <td id='total-<?php echo $mat_produit; ?>'>
                                                                <?php  echo $totalProduit; ?> Fcfa
                                                            </td>

                                                            <td style="width: 90px;" class="text-center">
                                                                <button class="supprimer" data-id="<?= $produit['mat_product'] ?>" class="action-icon text-danger" title="Supprimer"> 
                                                                    <i class="mdi mdi-trash-can font-size-18"></i>
                                                                </button>
                                                            </td>
                                                    
                                                        </tr><!-- end tr -->
                                                        <?php endforeach; ?>
                                                        <?php else: ?>
                                                            <p>Votre panier est vide.</p>
                                                            <?php $totalPanier = 0; ?>
                                                        <?php endif; ?>
                                                        <tr class="bg-light text-end">
                                                        
                                                            <th scope="row" colspan="5">
                                                                Total :
                                                            </th>
                                                            <!-- affiche la sommes la somme total du panier  -->
                                                            <td id="total-panier">
                                                                 <?= $totalPanier ?> Fcfa
                                                            </td>
                                                        </tr><!-- end tr -->

                                                        <?php /*
                                                        <tr class="bg-light text-end">
                                                            
                                                            <th scope="row" colspan="6">
                                                                Rabais :
                                                            </th>
                                                            
                                                            <td>
                                                                - $ 30
                                                            </td>
                                                        </tr><!-- end tr -->
                                                        <tr class="bg-light text-end">
                                                            
                                                            <th scope="row" colspan="6">
                                                                Frais d'expédition :
                                                            </th>
                                                            
                                                            <td>
                                                                $ 15
                                                            </td>
                                                        </tr><!-- end tr -->
                                                        <tr class="bg-light text-end">
                                                            
                                                            <th scope="row" colspan="6">
                                                                Total :
                                                            </th>
                                                            
                                                            <td>
                                                                $ 1435
                                                            </td>
                                                        </tr><!-- end tr -->
                                                         */?>
                                                         
                                                    </tbody><!-- end tbody -->
                                                </table><!-- end table -->
                                                <div class="col-sm-12 pt-3">
                                                    <div class="float-end d-none d-sm-block">
                                                        <a href="checkout" class="btn btn-success">Valider la commande</a>
                                                    </div>
                                                </div> 
                                            </div>
                                        </div><!-- end cardbody -->
                                    </div><!-- end card -->
                                </div><!-- end col -->

                                <div class="col-lg-4">
                                    <div class="card">
                                        <div class="p-4">
                                            <div class="tab-pane" id="billing-info" >
                                                <h5 class="header-title">Informations du client</h5>
                                                <!-- 05/02/2025 -->
                                                <!-- <button type="button" class="btn btn-primary btn-sm waves-effect waves-light" data-bs-toggle="modal" data-bs-target="#myModal">Ajouter un clients +</button>      -->
                                                <!-- <p>Veuillez remplir le formulaire relatif a votre Commande</p>    -->

                                                <form class='aj_checkout' action='save_devis_commande' method='POST'>
                                                    <div>
                                                        <div>
                                    
                                                            <!-- 05/02/2025 -->
                                                                <div class="row">
                                                                    <div class="mb-4 col-md-12">
                                                                        <label class="form-label" style="display:flex; justify-content:space-between">Choisir le clients <button type="button" class="btn btn-primary btn-sm waves-effect waves-light" data-bs-toggle="modal" data-bs-target="#myModal">Ajouter +</button> </label>
                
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

                                                                <?php /*<div class="mb-4  col-md-12">
                                                                    <label class="form-label">Type de paiemet </label>
                                                                    <select class="form-select" name='mat_type_paiement'  title="Ville" required>
                                                                        <option value="">--Choisir Type--</option>
                                                                        <?php foreach($type_paiement as $value): ?>
                                                                            <option value="<?= $value -> mat_type ?>"><?= $value -> nom_type ?></option>
                                                                        <?php endforeach; ?>
                                                                                                        
                                                                    </select>
                                                                </div> */?>

                                                                
                                                                </div>

                                                            <div class="row">
                                                                <?php /*<div class="mb-4 col-md-12">
                                                                    <label class="form-label" for="billing-address">Montant recu du client</label>
                                                                    <input type='number' class="form-control" name='montant_recu' id="billing-address" rows="3"></input>
                                                                </div> */ ?>

                                                                <div class="mb-4 col-md-12">
                                                                    <label class="form-label" for="billing-address">Remise</label>
                                                                    <input type='number' class="form-control" name='remise' id="remise" onchange="calculerPrixremise()" rows="3"></input>
                                                                </div>

                                                                <?php /*<div class="mb-4 mb-lg-0 col-md-12">
                                                                    <label class="form-label">Moyen de paiement </label>
                                                                    <select class="form-select" name='Moyen_paiement'   required>
                                                                        <option value="Caise">à la caise</option>                              
                                                                        <option value="Gerant">Gerant</option>                              
                                                                        <option value="Mtn_mobile_money">Mtn mobile_money</option>                              
                                                                        <option value="Mtn_mobile_money">Mtn mobile_money</option>                              
                                                                    </select>
                                                                </div> */?>
                                                            </div>
                            
                                                            <input type="hidden" name='prix_total_commande' value='<?= $totalPanier //--- je recupere le prix total de ma commande ?>'>
                                                            <input type="hidden" name='montant_remise' onchange="calculerPrixremise()" id="prix_total_commande"value='<?= 0 //--- je recupere le prix total de ma commande ?>'>
                                                            <input type="hidden" name='mat_produit' value='<?= $mat_produit //---- je recupere le matricule du produit ?>'>
                                                            <?php /*<input type="hidden" name='panier' value='<?= $panier //--- je recupere mon panier ?>'> */?>
                                                            <input type="hidden" name='shop' value='<?= $mat_shop //---- je recupere le matricule de la boutique dans laquelle je suis ?>'>
                                                            <button type='submit' name='soumettre' class="btn btn-primary">
                                                            Valider le devis
                                                            </button> 
                                                        </div>
                                                    </div>
                                                </form><!-- end form -->
                                            </div>
                                        </div> 
                                    </div>
                                </div>
                            </div><!-- end row -->

                        </div>

                         <!-- ---20/02/2025 ----------->
                                    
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
        

        <!-- Bootrstrap touchspin -->
        <script src="assets/libs/bootstrap-touchspin/jquery.bootstrap-touchspin.min.js"></script>

        <script src="assets/js/pages/ecommerce-cart.init.js"></script>

        
        <script src="assets/js/app.js"></script>
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        
        <!-- ecommerce-checkout init -->
        <script src="assets/js/pages/ecommerce-checkout.init.js"></script>
        <!-- ajouter -->
        <script src="assets/libs/select2/js/select2.min.js"></script>
        <script src="assets/libs/bootstrap-datepicker/js/bootstrap-datepicker.min.js"></script>
        <script src="assets/libs/spectrum-colorpicker2/spectrum.min.js"></script>
       
        <script src="assets/libs/bootstrap-maxlength/bootstrap-maxlength.min.js"></script>

        <script src="assets/js/pages/form-advanced.init.js"></script>

<script>
    $(document).ready(function() {
        $('.modifier-quantite').click(function() {
            var mat_produit = $(this).data('id');
            var action = $(this).data('action');

            // console.log(id);
            // console.log(action);
            $.ajax({
                url: 'mettre_a_jour_panier',
                method: 'POST',
                data: {
                    mat_produit: mat_produit,
                    action: action
                },
                success: function(response) {
                    try {
                        var data = JSON.parse(response);
                        console.log(data)
                            
                        if (data.success) {
                            $('#quantite-' + mat_produit).text(data.quantite);
                            $('#total-' + mat_produit).text(data.totalProduit + ' Fcfa');
                            $('#total-panier').text(data.totalPanier + ' Fcfa');

                             if(data.quatiteNegatif==1){

                                $('#produit-' + mat_produit).removeClass('btn-danger');
                            }
                            else{
                                $('#produit-' + mat_produit).addClass('btn-danger');
                            }

                        } else {
                            alert(data.message || 'Erreur lors de la mise à jour.');
                        }
                    } catch (e) {
                        console.error('Erreur lors du traitement de la réponse JSON:', e);
                        alert('Une erreur est survenue. Veuillez réessayer.');
                    }
                }
            });
        });
    });


 // Ajouter un événement de clic à chaque bouton de suppression
    $('.supprimer').click(function() {

       
            const mat_produit = this.getAttribute('data-id');
            // console.log( mat_produit);
            $('#produit-' + mat_produit).remove();
         
         

            $.post('supprimer_panier', {mat_produit: mat_produit} , function(response) {
                var data = JSON.parse(response);
                console.log(data.succes); // Affiche la réponse dans la console'
            if( data.succes){
                $('#total-panier').text(data.totalPanier + ' Fcfa');
            }
            else{
                alert('Erreur lors de la suppression.');
            }
        

        <?php /*

            $.ajax({
                url: 'supprimer_panier',
                method: 'POST',
                data: {
                    mat_produit: mat_produit,
                    // action: action
                },
                success: function(response) {
                    try {
                        var data = JSON.parse(response);
                        console.log(data)
                            
                        if (data.success) {
                            // $('#quantite-' + mat_produit).text(data.quantite);
                            // $('#total-' + mat_produit).text(data.totalProduit + ' Fcfa');
                            // $('#total-panier').text(data.totalPanier + ' Fcfa');
                        } else {
                            // alert(data.message || 'Erreur lors de la mise à jour.');
                        }
                    } catch (e) {
                        // console.error('Erreur lors du traitement de la réponse JSON:', e);
                        // alert('Une erreur est survenue. Veuillez réessayer.');
                    }
                }
                */?>
            });
    })


</script>

    <script>
        // Récupérer les valeurs des champs et calcule de la remise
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
    <?php if ($ok == 'ok'): 

        ?>
        Swal.fire({
            icon: 'success',
            title: 'Succès',
            text: 'Devis effectué !',
        }).then(() => {
            window.open('pages-devis', '_blank');
            window.location.href = 'accueil_sup_ad';
            setTimeout(function() {
                window.location.href = "accueil_sup_ad"; // Remplacez par l'URL de destination
             }, 20000);
            // window.open('accueil_sup_ad',);
        });
    <?php endif ?>
</script>
<!-- ---------------------------------------------------------------------------------------- -->
<?php /*<script>
    // Attendre que la page soit chargée
    document.addEventListener('DOMContentLoaded', function () {
    // Sélectionner tous les boutons de suppression
    const boutonsSupprimer = document.querySelectorAll('.supprimer');

    // Ajouter un événement de clic à chaque bouton de suppression
    boutonsSupprimer.forEach(button => {
        button.addEventListener('click', function () {
            // Récupérer l'ID du produit à partir de l'attribut 'data-id'
            const produitId = this.getAttribute('data-id');
            
            // Créer une nouvelle requête AJAX
            const xhr = new XMLHttpRequest();
            xhr.open('POST', 'supprimer_panier.php', true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

            // Lorsque la réponse est reçue, mettre à jour l'interface
            xhr.onload = function () {
                if (xhr.status === 200) {
                    // Si la suppression est réussie, retirer la ligne du tableau
                    document.getElementById('produit-' + produitId).remove();

                    // Afficher un message de succès
                    document.getElementById('message').innerText = 'Produit supprimé avec succès !';
                } else {
                    // Si une erreur se produit
                    document.getElementById('message').innerText = 'Erreur de suppression.';
                }
            };

            // Envoyer l'ID du produit à supprimer
            xhr.send('produit_id=' + produitId);
        });
    });
});
</script> */
// unset($_SESSION['panier'][$mat_shop]);
// unset($_SESSION[$mat_shop]['mat_com']);
// header("location: home");


?>

    </body>

<!-- Mirrored from themesdesign.in/morvin/layouts/ecommerce-cart.html by HTTrack Website Copier/3.x [XR&CO'2014], Sun, 20 Oct 2024 05:02:43 GMT -->
</html>

