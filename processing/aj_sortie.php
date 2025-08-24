<?php 
    // var_dump($DB);
if(isset($_POST['sortir'])):

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // var_dump($_POST);
        $motif= test_input($_POST['mat_motif']);
        $montant = test_input($_POST['montant']);
        $moyenpaiement= test_input($_POST['moyenpaiement']);

        $mat_shop = $mat_shop;
        $mat_member = $mat_membre;
        $date=$date;
        

            $mat_sortie=  'sort'.random_int(0,8000012);
            $stmt = $Db->prepare("INSERT INTO sortie_caisse_new (mat_shop, mat_member, mat_sortie ,montant_sortie, mat_type_sorti, mat_type_paiement ,date) 
            VALUES (:mat_shop, :mat_member, :mat_sortie, :montant_sortie, :mat_type_sorti, :mat_type_paiement, :date)");

                // Exécuter la requête
                $stmt->execute([
                    "mat_shop" => $mat_shop, 
                    "mat_member" => $mat_member, 
                    "mat_sortie" => $mat_sortie, 
                    "montant_sortie" => $montant,
                    "mat_type_sorti"=> $motif,
                    "mat_type_paiement" => $moyenpaiement,
                    "date" => $date_sans_jour
                    ]);
        

    } else {
        echo "Aucune donnée reçue.";
    }

endif;
header('Location: sortie_caisse');

?>