<?php

if (isset($_POST['valider'])):
    $mat_boutik = test_input($_POST['mat-boutik']);
    $Matricule = test_input($_POST['Matricule']);
    $DB->query("UPDATE membre SET Mat_Shop = :Mat_Shop   WHERE Matricule = :Matricule",
        [
            ':Mat_Shop' => $mat_boutik,
            ':Matricule' => $Matricule,
        ]
    );
   
    header("Location: liste-gerant");
    exit();
endif;

if (isset($_POST['role_sub'])):
    $ismagasiner=$iscaissier=$iscommercial='';
    
    $ismagasiner= test_input(@$_POST['ismagasiner']);
    $iscaissier= test_input(@$_POST['iscaissier']);
    $iscommercial = test_input(@$_POST['iscommercial']);

    $role = test_input($_POST['role']);
    $Matricule = test_input($_POST['Matricule']);
    $DB->query("UPDATE membre SET Role = :Role, iscommercial = :iscommercial, iscaisser = :iscaisser, ismagasinier = :ismagasinier  WHERE Matricule = :Matricule",
        [
            ':Role' => $role,
            ':Matricule' => $Matricule,
            'iscommercial' => $iscommercial,
            'iscaisser' => $iscaissier,
            'ismagasinier' => $ismagasiner
        ]
    );
   
    header("Location: liste-gerant");
    exit();
endif;

?>



