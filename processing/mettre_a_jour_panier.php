<?php

// Activer l'affichage des erreurs pour le débogage
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mat_produit = $_POST['mat_produit'] ?? null;
    $action = $_POST['action'] ?? null;

        if (isset($_SESSION['panier'][$mat_shop][$mat_produit])) {
            if ($action === 'increment') {
                $_SESSION['panier'][$mat_shop][$mat_produit]['quantite'] += 1;
            } elseif ($action === 'decrement' && $_SESSION['panier'][$mat_shop][$mat_produit]['quantite'] > 1) {
                $_SESSION['panier'][$mat_shop][$mat_produit]['quantite'] -= 1;
            }

            // Calcul des totaux
            $totalProduit = $_SESSION['panier'][$mat_shop][$mat_produit]['prix'] * $_SESSION['panier'][$mat_shop][$mat_produit]['quantite'];
            $totalPanier = array_reduce($_SESSION['panier'][$mat_shop], function($total, $produit) {
                return $total + ($produit['prix'] * $produit['quantite']);
            }, 0);

            //-------------- Cette partie nous permet de verifier si la quantier de produit commander est supperier à la quantit
            
            $quantite_commande = $_SESSION['panier'][$mat_shop][$mat_produit]['quantite'];

            $tab = select_table_where('produits_boutik', 'mat_produit', $mat_produit);
            $qte_disponible = $tab[0]->quantite;

            if($qte_disponible >= $quantite_commande):
                $quatiteNegatif=1;
            else:
                $quatiteNegatif=0;
            endif;
            
            $_SESSION['panier'][$mat_shop][$mat_produit]['quatiteNegatif']=$quatiteNegatif;

             //-------------- Cette partie nous permet de verifier si la quantier de produit commander est supperier à la quantité disponible
            
                // $quantite_commande = $_SESSION['panier'][$mat_shop][$mat_product]['quantite'];

                // $tab = select_table_where_2('produits_boutik', 'mat_produit',$mat_produit, 'Mat_Shop', $mat_shop);
                // $qte_disponible = $tab[0]->quantite;
                // $dif_qte = $qte_disponible-$quantite_commande;
                
                // $_SESSION['panier'][$mat_shop][$mat_produit]['quatiteNegatif']=$dif_qte;
           // ----------
            //----------

            echo json_encode([
                'success' => true,
                'quantite' => $_SESSION['panier'][$mat_shop][$mat_produit]['quantite'],
                'totalProduit' => $totalProduit,
                'totalPanier' => $totalPanier,
                'quatiteNegatif'=>$quatiteNegatif
            ]);
            exit;
        } var_dump($_SESSION['panier'][$mat_shop][$mat_produit]['quantite']);
        
        echo json_encode(['success' => false, 'message' => 'Produit introuvable']);
        exit;
}

echo json_encode(['success' => false, 'message' => 'Requete invalide']);
exit;

