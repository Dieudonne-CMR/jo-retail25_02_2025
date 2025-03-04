<?php 
if(isset($_POST['approve'])):
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        var_dump($_POST);
        $nom_produit= $_POST['nom_produit'];
        $gamme = $_POST['gamme'];
        $dimension = $_POST['dimension'];
        $quantite = $_POST['quantite'];
        $mat_shop = $mat_shop;
        $mat_member = $mat_membre;
        // var_dump($mat_shop);

        
        if(!isset($_SESSION[$mat_shop]['appro'])){
            $mat_aprov = $_SESSION[$mat_shop]['appro'] = 'appro-'.random_int(0,8000012);
        }else{
            $mat_aprov = $_SESSION[$mat_shop]['appro'];
        }

        //-- information pour gener le pdf
        $_SESSION[$mat_shop]['appro'] = [
            'nom_produit'=>$nom_produit,
            'gamme'=> $gamme,
            'dimension'=>$dimension,
            'quantite'=>$quantite,
            'mat_shop'=>$mat_shop,
            'mat_member'=>$mat_member,
            'mat_aprov'=>$mat_aprov
        ]; 
        
        //-
        // var_dump($mat_bon); 

        if (!empty($nom_produit) && !empty($quantite)) {
            // Préparer la requête d'insertion
            $stmt = $Db->prepare("INSERT INTO approvision (	nom_produits, gammes, dimensions,quantite,mat_shop,mat_member, :mat_aprov) VALUES (:nom_produits, :gammes, :dimensions, :quantite, :mat_shop, :mat_member,:mat_aprov)");

            // Insérer chaque paire nom/email dans la base de données
            for ($i = 0; $i < count($nom_produit); $i++) {
                $nom_produits = test_input($nom_produit[$i]);
                $gammes = test_input($gamme[$i]);
                $dimensions = test_input($dimension[$i]);
                $quantites =test_input($quantite[$i]);
                $mat_shop = $mat_shop;
                $mat_member = $mat_member;
                $mat_aprov=$mat_aprov;

                // Exécuter la requête
                $stmt->execute([
                    "nom_produits" => $nom_produits, 
                    "gammes"=>$dimensions,
                    "dimensions"=>$dimensions,
                    "quantite"=>$quantites, 
                    "mat_shop"=>$mat_shop,
                    "mat_member"=>$mat_member,
                    'mat_aprov'=>$mat_aprov
                ]);
                // var_dump($prixe1);
            }  

            echo "<h2>Données insérées avec succès !</h2>";
            header("location:pages-approvision");
        } else {
            echo "Aucune donnée reçue.";
        }
    } else {
        echo "Méthode de requête non autorisée.";

    }
endif

?>