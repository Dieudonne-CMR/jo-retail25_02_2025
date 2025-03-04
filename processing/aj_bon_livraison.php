<?php 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    //   var_dump($_POST['designation']);
    $designations = $_POST['designation'];
    // var_dump($designations); :montant
    $dimensions = $_POST['dimension'];
    $quantites = $_POST['quantite'];
    $prixe = $_POST['prix'];
    $remises = $_POST['remise'];
    $montants = $_POST['montant'];
    $livraisons = $_POST['livraison'];
    $mat_client = $_POST['client'];

    $mat_shop = $mat_shop;
    $mat_member = $mat_membre;
    
    if(!isset($_SESSION[$mat_shop]['bon'])){
        $mat_bon = $_SESSION[$mat_shop]['bon'] = 'bon-'.random_int(0,8000012);
    }else{
        $mat_bon = $_SESSION[$mat_shop]['bon'];
    }

    //-- information pour gener le pdf
    $_SESSION[$mat_shop]['livraison'] = [
        'designations'=>$designations,
        'dimensions'=>$dimensions,
        'quantites'=>$quantites,
        'prixe'=>$prixe,
        'remises'=>$remises,
        'montant'=>$montants,
        'livraisons'=>$livraisons,
        'mat_shop'=>$mat_shop,
        'mat_member'=>$mat_member,
        'mat_bon'=>$mat_bon,
        'mat_client'=>$mat_client,
    ];
    
    //-
    // var_dump($mat_bon); 


    if (!empty($designations) && !empty($prixe)) {
        // Préparer la requête d'insertion
        $stmt = $Db->prepare("INSERT INTO bon_livraison (designation, dimension,quantite,prix,remise,montant,livraison,mat_client,mat_shop,mat_member,mat_bon) 
        VALUES (:designation, :dimension,:quantite,:prix,:remise,:montant,:livraison,:mat_client,:mat_shop,:mat_member,:mat_bon)");

        // Insérer chaque paire nom/email dans la base de données
        for ($i = 0; $i < count($designations); $i++) {
            $designation = test_input($designations[$i]);
            $dimension = test_input($dimensions[$i]);
            $quantite = test_input($quantites[$i]);
            $prix = test_input($prixe[$i]);
            $livraison = test_input($livraisons[$i]);
            $mat_client = test_input($mat_client);
            $remise = test_input($remises[$i]);
            $montant=test_input($montants[$i]);
            $mat_shop  = test_input($mat_shop);
            $mat_member = test_input($mat_member);

            // Exécuter la requête
            $stmt->execute([
                "designation" => $designation, 
                "dimension"=>$dimension,
                "quantite"=>$quantite,
                "prix"=>$prix,
                "remise"=>$remise,
                'montant'=>$montant,
                "livraison"=>$livraison,
                "mat_client"=>$mat_client,
                "mat_shop"=>$mat_shop,
                "mat_member"=>$mat_member,
                "mat_bon"=> $mat_bon
            ]);
            // var_dump($prixe1);
        }  

        echo "<h2>Données insérées avec succès !</h2>";
        // header("location:pages-bon-livraison");
    } else {
        echo "Aucune donnée reçue.";
    }
} else {
    echo "Méthode de requête non autorisée.";
}


?>