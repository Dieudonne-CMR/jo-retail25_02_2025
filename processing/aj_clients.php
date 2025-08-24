<?php

// var_dump($_POST);
// if(isset($_POST["save_client"])):
    if(!empty($_POST['nom_client'])): 

      $nom_client = test_input($_POST['nom_client']);   
      $tel_client = test_input($_POST['tel_client']);
      $localisation = test_input($_POST['ville_client'].', '.$_POST['adresse_client']);
      $mat_type_client = test_input($_POST['mat_type_client']);
      $mat_client= 'C-'.random_int(0,9000).'-'.$mat_shop;

      $recup = select_table_where('client','telephone',$tel_client);

      if(sizeof($recup)<1):
        // $DB->query('INSERT INTO client (nom, telephone, localisation, mat_shop, mat_type_client, mat_client,mat_member)
        //   VALUES (:nom, :telephone, :localisation, :mat_shop, :mat_type_client,:mat_client,:mat_member)',
        //   [
        //       "nom"=>$nom_client, 
        //       "telephone"=> $tel_client, 
        //       "localisation"=>$localisation, 
        //       "mat_shop" => $mat_shop,
        //       "mat_type_client"=>$mat_type_client, 
        //       "mat_client"=>$mat_client,
        //       "mat_member"=>$mat_membre
        //   ]
        //   );
          // echo 'oui';
          $error=0;
          // header("location: checkout");
        else:
          $error = 1;
        endif;
        echo json_encode($error);
        // $_SESSION['ok']= $error;
        // header("location: checkout");
    endif;
// endif;


?>