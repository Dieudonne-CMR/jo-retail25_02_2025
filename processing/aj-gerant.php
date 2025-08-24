<?php
// var_dump($_POST);

if (isset($_POST['nom']) and !empty($_POST['nom'])):

    $ismagasiner=$iscaissier=$iscommercial='';

    $nom_member = test_input($_POST['nom']);
    $localisation_gerant = test_input($_POST['localisation_gerant']);
    $telephone_gerant = test_input($_POST['telephone_gerant']);
    $cni= test_input($_POST['cni']);
    $role = test_input($_POST['role']);
    $mat_gerant = 'JO-' . random_int(0, 900000);
    $password = 'Pw-' . random_int(0, 110000);
    $email = test_input($_POST['email']);

    $ismagasiner= test_input(@$_POST['ismagasiner']);
    $iscaissier= test_input(@$_POST['iscaissier']);
    $iscommercial = test_input(@$_POST['iscommercial']);


    // var_dump($role);
    
    $gerant = select_table_where('membre', 'Telephone', $telephone_gerant);
    if (sizeof($gerant) < 1):

        $DB->query(
            "INSERT INTO membre (Nom,Localisation, Telephone,email,Matricule, Numero_CNI,Role, password, iscommercial,iscaisser, ismagasinier) 
        VALUES(:Nom, :Localisation, :Telephone, :email, :Matricule, :Numero_CNI, :Role, :password, :iscommercial, :iscaisser, :ismagasinier)",
            [
                'Nom' => $nom_member,
                'Localisation' => $localisation_gerant,
                'Telephone' => $telephone_gerant,
                'email' => $email,
                'Matricule' => $mat_gerant,
                'Numero_CNI'=>$cni,
                'Role' => $role,
                'password' => $password,
                'iscommercial'=> $iscommercial,
                'iscaisser' => $iscaissier,
                'ismagasinier'=> $ismagasiner,
            ]
        );

        //   
        // header('location: liste-gerant.php');
        $reponse=0;
    else:

        $reponse = 1;
    endif; 
endif;
echo json_encode($reponse); 
