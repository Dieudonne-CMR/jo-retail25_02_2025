<!doctype html>
<html lang="en">


<!-- Mirrored from themesdesign.in/morvin/layouts/tables-editable.html by HTTrack Website Copier/3.x [XR&CO'2014], Sun, 20 Oct 2024 05:03:52 GMT -->

<head>


    <?php $titre = 'Liste des gerants';
    include_once('includes/meta.php') ?>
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
    <link href="assets/libs/datatables.net-autoFill-bs4/css/autoFill.bootstrap4.min.html" rel="stylesheet" type="text/css" />
    <link href="assets/libs/datatables.net-keytable-bs4/css/keyTable.bootstrap4.min.css" rel="stylesheet" type="text/css" />

    <!-- Responsive datatable examples -->
    <link href="assets/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css" rel="stylesheet" type="text/css" />

    <style>
        .bouton-livrer {
            background-color: rgb(28, 38, 185);
            /* Couleur bleu */
            color: #ffffff;
            /* Couleur du texte en blanc */
            border: none;
            /* Supprimer la bordure */
            padding: 10px 20px;
            /* Espacement interne */
            text-align: center;
            /* Centrer le texte */
            text-decoration: none;
            /* Supprimer la décoration du texte (soulignement) */
            display: inline-block;
            /* Affichage en ligne */
            font-size: 13px;
            /* Taille de la police */
            border-radius: 5px;
            /* Coins arrondis */
            cursor: pointer;
            /* Curseur pointeur */
        }

        .bouton-livrer:hover {
            background-color: #0056b3;
            /* Couleur bleu foncé au survol */
        }
    </style>
</head>


<body>

    <!-- Begin page -->
    <div id="layout-wrapper">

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
                                    <h4>Editable Table</h4>
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">Jo-manager</a></li>
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">Tables</a></li>
                                        <li class="breadcrumb-item active">Editable Table</li>
                                    </ol>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="float-end d-none d-sm-block">
                                    <button class="btn btn-success" onclick="window.history.back()"> <- Retour</button>
                                    <a href="add-gerant" class="btn btn-success">Gérant +</a>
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

                                        <h4 class="header-title">Liste des gérants</h4>
                                        <p class="card-title-desc">Ici vous avez la possibilité de consulter la liste de tous les gérants des boutiques de la plateforme.</p>
                                      <!--------------------------------------Romeo-02-2025 affectatio -->
                                        <div class="table-responsive">
                                            <table id="datatable" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">

                                                <thead>
                                                    <tr>
                                                        <th>ID</th>
                                                        <th>Nom</th>
                                                        <th>Localisation</th>
                                                        <th>Téléphone</th>
                                                        <th>Boutique</th>
                                                        <th></th>
                                                        <th>Role</th>
                                                        <th>Commercial| Caissier| Magasiner</th>
                                                        <th></th>
                                                        <th>Matricule/Password</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php $i = 0;
                                                    foreach (select_table('membre') as $valu): $i++; ?>

                                                        <tr>
                                                            <td><?php echo $i; ?></td>
                                                            <td><?php echo $valu->Nom; ?></td>
                                                            <td><?php echo $valu->Localisation; ?></td>
                                                            <td><?php echo $valu->Telephone; ?></td>
                                                            <form method='post' action='upd-boutique-gerant'>
                                                                <td>
                                                                    <select class="form-control select2 " name="mat-boutik" required>
                                                                        <option selected="selected" disabled="disabled" value="Choisir..." hidden>Choisir...</option>
                                                                        <option value="0">Retirer</option>
                                                                        <?php foreach (select_table('shop') as $value): ?>
                                                                            <option <?php if ($valu->Mat_Shop == $value->Mat_Shop): ?> selected='' <?php endif; ?> value="<?= $value->Mat_Shop ?>"><?= $value->Nom_Shop ?></option>
                                                                        <?php endforeach ?>
                                                                    </select>
                                                                </td>
                                                                <td >
                                                                    <input type='hidden' name='Matricule' value='<?= $valu->Matricule ?>'>
                                                                    <input type='submit' name='valider' class='bouton-livrer' value='Valider' />
                                                                </td>
                                                            </form>
                                                            <form action="upd-boutique-gerant" method="post">
                                                                <td>
                                                                    <select class="form-control select2" required name="role">
                                                                        <option selected="" disabled="" value="">--Sélectionner--</option>
                                                                        <?php foreach (select_table('role') as $value): ?>
                                                                            <option value="<?= $value->id ?>" <?= $value->id == $valu->Role ?  'selected' : '' ?>><?= $value->role ?></option>
                                                                        <?php endforeach ?>
                                                                    </select>
                                                                </td>
                                                                <td>
                                                                    <div class="d-flex col-sm-10" >
                                                                        <div class="square-switch">
                                                                            
                                                                            <input type="checkbox" name="iscommercial" id="square-switch<?= $i ?>a" switch="none" <?= @$valu->iscommercial=='on'? 'checked' :'' ?> >
                                                                            <label for="square-switch<?= $i ?>a" data-on-label="OUi" data-off-label="Non"></label> 
                                                                        </div>
                                                                        <div class="square-switch">
                                                                            
                                                                            <input type="checkbox" name="iscaissier" id="square-switch<?= $i ?>b" switch="info" <?= @$valu->iscaisser =='on'? 'checked' :'' ?> > 
                                                                            <label for="square-switch<?= $i ?>b" data-on-label="OUI" data-off-label="Non"></label>  
                                                                        </div>
                                                                        <div class="square-switch">
                                                                            
                                                                            <input type="checkbox" name="ismagasiner" id="square-switch<?= $i ?>c" switch="bool" <?= @$valu->ismagasinier =='on'? 'checked' :'' ?> > 
                                                                            <label for="square-switch<?= $i ?>c" data-on-label="OUI" data-off-label="Non"></label> 
                                                                        </div>
                                                                    
                                                                    </div>
                                                                </td>
                                                                <td>
                                                                    <input type='hidden' name='Matricule' value='<?= $valu->Matricule ?>'>
                                                                    <input type='submit' name='role_sub' class='bouton-livrer' value='Valider' />
                                                                </td>
                                                            </form>
                                                            <td><?php echo $valu->Matricule . "/" . $valu->password; ?></td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div> <!-- end col -->
                        </div> <!-- end row -->

                    </div>


                </div> <!-- container-fluid -->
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


    <!-- Table Editable plugin -->
    <script src="assets/libs/table-edits/build/table-edits.min.js"></script>

    <script src="assets/js/pages/table-editable.init.js"></script>

    <script src="assets/js/app.js"></script>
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
    <script src="assets/libs/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="assets/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js"></script>


    <script src="assets/js/aj-panier.js"></script>

</body>

<!-- Mirrored from themesdesign.in/morvin/layouts/tables-editable.html by HTTrack Website Copier/3.x [XR&CO'2014], Sun, 20 Oct 2024 05:03:54 GMT -->

</html>