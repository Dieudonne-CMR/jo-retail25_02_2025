<!doctype html>
<html lang="en">

    
<!-- Mirrored from themesdesign.in/morvin/layouts/form-validation.html by HTTrack Website Copier/3.x [XR&CO'2014], Sun, 20 Oct 2024 05:03:25 GMT -->
<head>
        
        
        <meta charset="utf-8" />
        <?php $titre = 'Faire un Aprovisionnement';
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

    <script>
        // Formulaire Dynamique
        let rowCount = 0;

        function addRow() {
            rowCount++;
            const container = document.getElementById('dynamic-rows');
            const newRow = document.createElement('div');
            newRow.innerHTML = `
               <div class="row">
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label for="validationCustom01" class="form-label">Nom du produits</label>
                            <input type="text" id="nom${rowCount}" name="nom_produit[]" class="form-control">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label for="validationCustom02" class="form-label">Gamme</label>
                            <input type="text" id="gamme${rowCount}" name="gamme[]" class="form-control">
                            
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label for="validationCustom02" class="form-label">Dimensions</label>
                            <input type="text" id="dimension${rowCount}" name="dimension[]" class="form-control"> 
                        </div>
                    </div>


                    <div class="col-md-3">
                        <div class="mb-3">
                            <label for="validationCustom02" class="form-label">Quantité</label>
                            <input type="number" id="quantite${rowCount}" name="quantite[]" class="form-control">
                        </div>
                    </div>

                </div>
            `;
            container.appendChild(newRow);
        }

    </script>

    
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
                                     <h4>Faire approvisionnement</h4>
                                         <ol class="breadcrumb m-0">
                                             <li class="breadcrumb-item"><a href="javascript: void(0);">Menu</a></li>
                                             <li class="breadcrumb-item"><a href="javascript: void(0);">Option</a></li>
                                             <li class="breadcrumb-item active">Approvisionnement,</li>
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
                                        <div class="card-body">
                                            <h4 class="header-title">Formulaire pour faire un Approvisionnement</h4>
                                            <button type="button" onclick="addRow()">Ajouter une ligne +</button>
                                            <p></p>
                                            <?php /*<p class="card-title-desc">For custom Bootstrap form validation messages, you’ll need to add the <code>novalidate</code> boolean attribute to your <code>&lt;form&gt;</code>.</p> */?>
                                            
                                            <form class="needs-validation" action="aj_approvision" method="POST" target="_blank" novalidate>
                                                <!-- formulaire -->
                                                <?php /*<div class="col-lg-4 my-2">
                                                    <label for="validationCustom02" class="form-label">Choisez un client</label>
                                                    <select name="client" id="" class="form-control" >
                                                        <option value="" disabled="disabled">Choisez un client</option>
                                                        <?php foreach($client as $valus): ?>
                                                            <option value="<?=$valus-> mat_client ?>"> <?=$valus-> nom . ' - Tel: '.$valus-> telephone ?></option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div> */?>
                                                <div id="dynamic-rows">
                                                    <div class="row">
                                                        <div class="col-md-3">
                                                            <div class="mb-3">
                                                                <label for="validationCustom01" class="form-label">Nom du produits</label>
                                                                <input type="text" id="nom${rowCount}" name="nom_produit[]" class="form-control">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <div class="mb-3">
                                                                <label for="validationCustom02" class="form-label">Gamme</label>
                                                                <input type="text" id="gamme${rowCount}" name="gamme[]" class="form-control">
                                                                
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <div class="mb-3">
                                                                <label for="validationCustom02" class="form-label">Dimensions</label>
                                                                <input type="text" id="dimension${rowCount}" name="dimension[]" class="form-control"> 
                                                            </div>
                                                        </div>


                                                        <div class="col-md-3">
                                                            <div class="mb-3">
                                                                <label for="validationCustom02" class="form-label">Quantité</label>
                                                                <input type="number" id="quantite${rowCount}" name="quantite[]" class="form-control">
                                                            </div>
                                                        </div>

                                                    </div>
                                                    <!-- Les lignes dynamiques seront ajoutées ici -->
                                                     
                                                </div>

                                                <div style="text-align: end">
                                                    <button class="btn btn-primary" name="approve" type="submit">Validé</button>
                                                </div>
                                            </form>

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

        <script src="assets/libs/parsleyjs/parsley.min.js"></script>

        <script src="assets/js/pages/form-validation.init.js"></script>

        <script src="assets/js/app.js"></script>
        <script>
            function calculerPrixVente() {
            // Récupérer les valeurs des champs
            const quantite = parseFloat(document.getElementById('quantite'+rowCount).value) || 0;
            const prix = parseFloat(document.getElementById('prix'+rowCount).value) || 0;
            const remise = parseFloat(document.getElementById('remise'+rowCount).value) || 0;
            // Calculer le prix total
            if(remise!=0){
                // console.log(remise);

                const prixVente = quantite * prix;
                //prix remise
                const prixremise = prixVente - (prixVente * (remise / 100));
                // Afficher le résultat dans le champ Prix Total Math.round(nombre * 100) / 100;
                document.getElementById('montant'+rowCount).value = Math.round((prixremise.toFixed(2)) * 100) / 100;
            }else{
                const prixremise = quantite * prix ;
                // Afficher le résultat dans le champ Prix Total Math.round(nombre * 100) / 100;
                document.getElementById('montant'+rowCount).value = Math.round((prixremise.toFixed(2)) * 100) / 100;
            }

            // document.getElementById('prix_vente').value = prixVente.toFixed(2);
        }
        console.log(rowCount);
        </script>

    </body>


<!-- Mirrored from themesdesign.in/morvin/layouts/form-validation.html by HTTrack Website Copier/3.x [XR&CO'2014], Sun, 20 Oct 2024 05:03:26 GMT -->
</html>
