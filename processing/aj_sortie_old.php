<?php 
    // var_dump($DB);
if(isset($_POST['sortir'])):

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // var_dump($_POST);
        $motif= test_input($_POST['mat_motif']);
        $montant = test_input($_POST['montant']);

        $mat_shop = $mat_shop;
        $mat_member = $mat_membre;
        $date=$date;

        $motiff= $mat_member.'mo/'.$motif.'mont/'.$montant.'dat/'.$date.'#/';
        
        $recupre = select_table_where_2('sortie_caisse','mat_shop',$mat_shop,'date',$date_sans_jour) ;
            
        if(sizeof($recupre) < 1):

            $mat_sortie=  'sort'.random_int(0,8000012);
            $stmt = $Db->prepare("INSERT INTO sortie_caisse (mat_shop, mat_member, mat_sortie ,montant_sortie ,matif_sortie,date) 
            VALUES (:mat_shop, :mat_member, :mat_sortie, :montant_sortie, :matif_sortie,:date)");

                // Exécuter la requête
                $stmt->execute([
                    "mat_shop" => $mat_shop, 
                    "mat_member" => $mat_member, 
                    "mat_sortie" => $mat_sortie, 
                    "montant_sortie" => $montant,
                    'matif_sortie' => $motiff,
                    'date' => $date_sans_jour
                    
                ]);
            else:
                $matifs=$recupre[0]->matif_sortie.$motiff;

                $DB->query("UPDATE sortie_caisse set matif_sortie=:matif_sortie, montant_sortie=montant_sortie + $montant, etat_caisse=etat_caisse-$montant
                WHERE mat_shop=:mat_shop AND date=:date",[
                    'matif_sortie'=>$matifs,
                    'mat_shop'=>$mat_shop,
                    'date'=>$date_sans_jour
                ]);

            endif;

    } else {
        echo "Aucune donnée reçue.";
    }

endif;
header('Location: sortie_caisse');

?>