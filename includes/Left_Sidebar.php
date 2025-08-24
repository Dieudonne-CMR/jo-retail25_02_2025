<!-- ========== Left Sidebar Start ========== -->
<div class="vertical-menu">

    <div data-simplebar class="h-100">


        <div class="user-sidebar text-center">
            <div class="dropdown">
                <div class="user-img">
                    <img src="assets/images/users/avatar-7.jpg" alt="" class="rounded-circle">
                    <span class="avatar-online bg-success"></span>
                </div>
                <div class="user-info">
                    <h5 class="mt-3 font-size-16 text-white"><?= explode(' ',$nom_membre)[0] ?></h5>
                    <span class="font-size-13 text-white-50"><?= $role_membre ?> ( <?= @$nom_shop ?>)</span>
                </div>
            </div>
        </div>



        <!--- Sidemenu -->
        <div id="sidebar-menu">
            <!-- Left Menu Start -->
            <ul class="metismenu list-unstyled" id="side-menu">
                <li class="menu-title">Menu</li>

                <?php /*<li>
                    <a href="accueil_sup_ad" class="waves-effect">
                        <i class="dripicons-home"></i><span class="badge rounded-pill bg-info float-end">3</span>
                        <span>Dashboard</span>
                    </a>
                </li> */?>

                <?php /*<li>
                    <a href="products" class="waves-effect">
                        <i class="dripicons-calendar"></i>
                        <span>Produits en stock</span>
                    </a>
                </li>  */?>

                <?php if(empty($mat_shop) AND $gest_boutik==0): // zone du commercial de boutique?>
                    <li>
                        <a href='Dashbord-admin' class='waves-effect'>
                            <i class='dripicons-home'></i><span class='badge rounded-pill bg-info float-end'></span>
                            <span>Dashboard</span>
                        </a>
                    </li>
                <?php endif ?>
 
                 <?php if(!empty($mat_shop) || $gest_boutik==1): // zone du commercial de boutique?>
                 <!-- ---------- romeo-27-02-2025------- Ajout du bouton Dashbord pour toutes les boutiques -------->
                   <li>
                        <a href='Dashbord' class='waves-effect'>
                            <i class='dripicons-home'></i><span class='badge rounded-pill bg-info float-end'></span>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <!-- 28/02/3/2025 -->
                    <li>
                        <a href="suivis-commande" class="waves-effect">
                            <i class="dripicons-view-list-large"></i>
                            <span>Suivis devis</span>
                        </a>
                    </li>
                    <!-- 27/03/2025 -->
                    <?php if( $iscommercial=='on' || $id_role== '1'):?>
                        <li>
                            <a href="panier" class="waves-effect">
                                <i class="dripicons-cart"></i>
                                <span>Etablir un devis</span>
                            </a>
                        </li>
                        <li>
                            <a href="home" class="waves-effect">
                                <i class="dripicons-view-apps"></i><span class="badge rounded-pill bg-info float-end">3</span>
                                <span>Produits</span>
                            </a>
                        </li>
                    <?php endif ?>

                    <!-- 23/02/25 -->
                    <?php if( $iscaisser=='on' || $id_role==1):?>
                        <li class="menu-title">Caissier</li>
        
                        <?php /*<li>
                            <a href="achat" class="waves-effect">
                                <i class="dripicons-archive"></i>
                                <span>Liste des devis</span>
                            </a>
                        </li> */?>
        
                        <!----------- 20/02/2025 -->
                        <li>
                            <a href="liste-devis" class="waves-effect">
                                <i class="dripicons-clipboard"></i>
                                <span>Devis effectués</span>
                            </a>
                        </li>
        
                        <li>
                            <a href="liste-vente/tj" class="waves-effect">
                            <i class="mdi mdi-speedometer-slow"></i>
                                <!-- <i class="mdi-account-cash"></i> --> 
                                <span>Mes recettes</span>
                            </a>
                        </li>
                            <!---------- 09/03/2025------- -->
                        <li>
                            <a href="sortie_caisse" class="waves-effect">
                            <i class="mdi mdi-speedometer-slow"></i>
                                <!-- <i class="mdi-account-cash"></i> --> 
                                <span>Sortie de caisse</span>
                            </a>
                        </li>
                   
                        <li>
                            <?php //------ 21/08/2025 ?>
                            <a href="gestion-finance" >
                                <i class="dripicons-archive"></i>
                                <span>Gestion de finance</span> 
                            </a>
                        </li>
                    <?php endif ?>

                <?php endif ?>

                <!-- 23/02/25 -->
                <?php if($ismagasinier=='on' || $id_role==1):?>
                    <li class="menu-title">Magasinier</li>

                    <li>
                        <a href="liste-bons-livraison" class="waves-effect">
                            <i class="dripicons-export"></i>
                            <span>Bon de livraison</span>
                        </a>
                    </li>
                <?php endif ?>
                <!-- ------------ -->

                <!-- zone de gestion des prospects par le gerant -->
                <?php if($gest_boutik==1 || isset($mat_shop)): // zone des gerant de boutique?>
                    <li>
                        <a href="javascript: void(0);" class="has-arrow waves-effect">
                            <i class="dripicons-phone"></i>
                            <span>Prospects</span>
                        </a>
                        <ul class="sub-menu" aria-expanded="false">
                            <li><a href="add-prospect">Ajout Prospect</a></li>
                            <li><a href="liste_prospects">Voir Prospects</a></li>
                            
                        </ul>
                    </li>
                <?php endif ?>

                <!-- permission admin -->
                <?php if($gest_boutik==0 && empty($mat_shop)): ?>

                <!-- // 14/04/2025 mise a jour -->
                <li>
                    <a href="products" class="waves-effect">
                        <i class="dripicons-calendar"></i>
                        <span>Produits ajouter </span>
                    </a>
                </li>  
                 <!-- zone d'ajout des produits -->
                    <li>
                        <a href="javascript: void(0);" class="has-arrow waves-effect">
                            <i class="ti-plus"></i>
                            <span>Ajout de produits</span>
                        </a>
                        <ul class="sub-menu" aria-expanded="false">
                            
                            <li><a><u> <b> Type de produits</b> </u></a></li>
                            <?php foreach(select_table('type_produit') as $value): ?>
                                <li><a href="aj_produit_admin/<?= $value->mat_type; ?>"><?php echo $value->nom_type; ?></a></li>
                            <?php endforeach;?>    
                        </ul>
                    </li>  
                    
                <?php endif ?>
                
                <!-- ------------------------------------------------- -->
                <!-- ajouter 03/02/2023 -->
                <?php  if($ismagasinier=='on' || $id_role== '1' || $iscaisser=='on' || $iscommercial=='on'): ?>
                    <li class="menu-title">Paramettre</li>
                
                    <?php if($gest_boutik==1 || !empty($mat_shop)): // zone des gerant de boutique?>

                            <!-- zone de selection des produits par un gerant pour sa boutique -->
                    <li>
                        <a href="javascript: void(0);" class="has-arrow waves-effect">
                            <i class="ti-plus"></i>
                            <span>Selection Produits</span>
                        </a>
                        <ul class="sub-menu" aria-expanded="false">
                            <?php foreach(select_table('type_produit') as $value): ?>
                                <li><a href="add-product/<?= $value->mat_type; ?>"><?php echo $value-> nom_type ?></a></li>
                            <?php endforeach;?>    
                        </ul>
                    </li>
                                <!-- - option--------------------------------------------------------- -->

                    <li>
                        
                        <?php /* <a href="modifi-shop" class=" waves-effect">
                            <i class="fas fa-cog"></i>
                            <span>Modification Boutique</span>
                        </a> */?>
                    </li>
                    
                    
                    <?php endif ?>
                   
                        <li> 
                            <a href="option" class=" waves-effect">
                                <i class="fas fa-cog"></i>
                                <span>Options</span>
                            </a>
                        </li>
                <?php endif?>
                    

            </ul>
        </div>
        <!-- Sidebar -->
    </div>
</div>
<!-- Left Sidebar End -->