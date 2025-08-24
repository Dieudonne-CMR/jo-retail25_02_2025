<?php
    if(isset($_POST['enregistrer']) ):
         //---recuper les nom des images  sous la forme name_fille[n+1] avec n=0
        $name_fille=traite_image_multiple($image_produit,'images');


        $name_fille1=$name_fille2=$name_fille3='';

            @$name_fille1=$name_fille[0]; //----------nom image 1
            @$name_fille2=$name_fille[1]; //----------nom image 3
            @$name_fille3=$name_fille[2]; //----------nom image 3
            //=====================================================
            
            $prix_achat = test_input($_POST['prix_achat']);
            $Coef_vente = test_input($_POST['coef_vente']);
            $prix_de_vente = test_input($_POST['prix_vente']);
            // $mat_produit='p-'.random_int(0,80000);
            $mat_type = test_input($_POST['mat_type']);
            //===========================================================
            $nom_type = test_input($_POST['nom_type']);
            // $mat_gamme = test_input($_POST['mat_gamme']);
            $nom_dim = test_input($_POST['nom_dim']);
            $nom_gamme = test_input($_POST['nom_gamme']);
            $nom_epaisseur = test_input($_POST['epaisseur']);
            $description = test_input($_POST['description']);
            $remise = test_input($_POST['remise']); 
            $mat_produit = test_input($_POST['mat_produit']);  
            // $taie = test_input($_POST['taie']);  
            //---26/02/2025------
            $nom_produitt = test_input($_POST['nom_produit']);  
            
            var_dump($name_fille1,$name_fille2,$name_fille3);
            if(!empty($name_fille1)):
              $DB->query(" UPDATE produicts_all set Img1 = :Img1 where mat_produit = '$mat_produit'",
              [
                'Img1'=>$name_fille1,
              ]);
            endif;
              if(!empty($name_fille2)):
                $DB->query(" UPDATE produicts_all set Img2 = :Img2 where mat_produit = '$mat_produit'",
                [
                  'Img2'=>$name_fille2,
                ]);
            endif;

            if(!empty($name_fille3)):
              $DB->query(" UPDATE produicts_all set Img3 = :Img3 where mat_produit = '$mat_produit'",
              [
                'Img3'=>$name_fille3,
              ]);
            endif;
            
            // if($mat_type == 'type-190'):  //Oreillers :condition pour specifier que ces champs sont vides dans la BD
            //   $nom_dim = $taie = $nom_epaisseur ='';
            // endif;

            $DB->query(" UPDATE produicts_all set  nom_produit = :nom_produit, nom_gamme = :nom_gamme, nom_du_produit = :nom_du_produit, mat_produit = :mat_produit, dimensions = :dimensions, epaisseur = :epaisseur, prix_achat = :prix_achat, Coef_vente = :Coef_vente, prix_de_vente = :prix_de_vente, description_produit = :description_produit, remise = :remise where mat_produit = '$mat_produit'",
            [
              // 'mat_type'=> $mat_type,
              'nom_produit'=>$nom_type,
              // 'mat_gamme'=> $mat_gamme,
              'nom_du_produit'=> $nom_produitt,
              'mat_produit'=>$mat_produit,
              'nom_gamme'=> $nom_gamme,
              'dimensions'=> $nom_dim,
              'epaisseur'=> $nom_epaisseur,
              'prix_achat'=>$prix_achat,
              'Coef_vente'=>$Coef_vente,
              'prix_de_vente'=>$prix_de_vente,
              'description_produit'=> $description,
              'remise'=> $remise
      
            ]);

          $_SESSION['ok']= 'ok';
          // var_dump($_SESSION['ok'], $nom_banniere );
          // header("location:add-shop");
          //$_SESSION['ok']='ok';
          header("location:aj_produit_admin/$mat_type");






    endif;




















?>