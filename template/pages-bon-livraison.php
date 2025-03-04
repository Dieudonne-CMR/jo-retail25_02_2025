<?php

ob_start(); // Démarre le tampon de sortie
require_once('tcpdf/tcpdf.php');

// Créer le dossier si nécessaire

// Créer une nouvelle instance de TCPDF
$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

// Informations sur le document
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('Nom de l\'auteur');
$pdf->SetTitle('Titre du document');
$pdf->SetSubject('Sujet du document');
$pdf->SetKeywords('Mots-clés, PDF, TCPDF');

// En-têtes et pieds de page
$pdf->setHeaderData(PDF_HEADER_LOGO, PDF_HEADER_LOGO_WIDTH, PDF_HEADER_TITLE, PDF_HEADER_STRING);
$pdf->setFooterData(array(0,64,0), array(0,64,128));

// Polices pour les en-têtes et pieds de page
$pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
$pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));

// Polices par défaut
$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

// Marges
$pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
$pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);

// Sauts de page automatiques
$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

// Image d'arrière-plan
$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

// Polices
$pdf->SetFont('helvetica', '', 12);

// Ajouter une page
$pdf->AddPage();

// Informations de l'entreprise $logo
$entreprise = "Nom de l'entreprise";
$logo = 'https://akila.blog/jo-retail/assets/images/logo-dark.png';
// $logo = "assets/images/logo-dark.png";
$adresse_entreprise = "Adresse de l'entreprise";
$telephone_entreprise = "Téléphone de l'entreprise";
$email_entreprise = "Email de l'entreprise";


// Produits 
// $produits = [
//     ["image" => "assets/images/users/avatar-7.jpg", "nom" => "Produit 1", "quantite" => 2, "prix" => 5000],
//     ["image" => "assets/images/users/avatar-7.jpg", "nom" => "Produit 2", "quantite" => 1, "prix" => 10000],
//     // Ajoutez d'autres produits ici
// ];

$bon_livraison=$_SESSION[$mat_shop]['livraison'];
// var_dump($bon_livraison['designations']);
$mat_bon=$bon_livraison['mat_bon'];
$mat_client = $bon_livraison['mat_client'];

$client= select_table_where('client','mat_client',$mat_client);

// Informations du client
$client_nom = $client[0]->nom;
$adresse_client = $client[0]->localisation;
$telephone_client = $client[0]->telephone;
// var_dump($client_nom);
// $email_client = "Email du client";

// $produits = $panier;

// Calcul des montants
/*$total = 0;
foreach ($produits as $produit) {
    $total += $produit["quantite"] * $produit["prix"];
}
$remise = 0; // Ajoutez la logique de calcul de la remise ici
$montant_recu = 15000; // Montant reçu du client
$reste_a_payer = $total - $remise - $montant_recu;*/

// Contenu du PDF
$html = '
<img src="https://akila.blog/jo-retail/assets/images/logo-dark.png" width="100  ">
<p><strong> Date:' . date('r') . '</strong><br>
<h1>Facture ['.$mat_bon.']</h1>
<table>
    <tr>
        <th>
            <h2>Informations de l\'entreprise</h2>
            <p><strong>' . $nom_shop . '</strong><br>
            ' . $localisation . '<br>
            Téléphone : ' . $telphone . '<br>
            Email : ' . $email . '</p>
        </th>

         <th style="text-align:right;">
            <h2>Informations du client</h2>
            <p><strong>' . $client_nom . '</strong><br>
            ' . $adresse_client . '<br>
            Téléphone : ' . $telephone_client . '<br>
            </p>
        </th>
    
    </tr> 
</table>
<h2>Détails des produits</h2>
<table border="1" cellpadding="4">
    <thead>
        <tr>
            <th>Designation</th>
            <th>Dimension</th>
            <th>Quantité</th>
            <th>Prix unitaire</th>
            <th>Remise</th>
            <th>Montant</th>
            <th>Livaison</th>

        </tr>
    </thead>
    <tbody>';
    
// $totalPanier = 0;
// $montant_recu= intval(@$_SESSION['client'][$mat_shop]['montant_recu']);
// $montant_remise = intval(@$_SESSION['client'][$mat_shop]['montant_remise']);  

$prixtotal= $montantotal = $quantitetotal= 0;
for ($i = 0; $i < count($bon_livraison['designations']); $i++) {
    // $mat_produit= @$produit['mat_product']; //--- matricule de produits
    // $nom_type = select_table_where('produicts_all', 'mat_produit', $mat_produit)[0] -> nom_produit; //--- on recupere le nom de chaque type de produit pour l'afficher ensuite
    
    $designations= $bon_livraison['designations'][$i]; //--- matricule de produits 
    $dimension = $bon_livraison['dimensions'][$i];
    $quantite = $bon_livraison['quantites'][$i];
    $prix = $bon_livraison['prixe'][$i];
    $remise = $bon_livraison['remises'][$i];
    $montant = $bon_livraison['montant'][$i];
    $livraison = $bon_livraison['livraisons'][$i];

    $prixtotal = $prixtotal + $prix;
    $montantotal = $montantotal +  $montant;
    $quantitetotal = $quantitetotal + $quantite;

    // $totalProduit = $produit['prix'] * $produit['quantite']; //---- prix total de produits
    // $totalPanier += $totalProduit; //---- Prix total du panier


    $html .= '<tr>
        <td>' . $designations.'</td>
        <td>' . $dimension . '</td>
        <td>' . $quantite . '</td>
        <td>' . $prix . '</td>
        <td>' . $remise . ' Fcfa</td>
        <td>' . $montant . ' Fcfa</td>
        <td>' . $livraison . '</td>
    </tr>';
    }

    $html .= '<tr style="background-color: darksalmon">
        <td> Resumé </td>
        <td></td>
        <td> '.$quantitetotal.'</td>
        <td>' . $prixtotal. '</td>
        <td> </td>
        <td>' . $montantotal . ' Fcfa</td>
        <td> </td>
    </tr>';

    $html .= '</tbody>
    </table>';

// Écrire le contenu HTML dans le PDF
$pdf->writeHTML($html, true, false, true, false, '');

// Spécifiez le chemin du fichier pour stocker le PDF
// $chemin_fichier = __DIR__ . '/template/documents/facture'.$_SESSION['mat_com'][$mat_shop].'.pdf';
// $mat_commande=$_SESSION['mat_com'][$mat_shop];
$nom_facture = 'bon_livraison_'.$mat_bon.'.pdf'; //---- nom de la facture
$chemin_fichier = $chemin_dossier . '/'.$nom_facture; // Utilisez un chemin absolu

// Sortie du PDF dans un fichier
$pdf->Output($chemin_fichier, 'F');
$pdf->Output($chemin_fichier, 'I');

//--mise ajouter la facture de la commande
// update_table_where_2('commande', 'facture', $nom_facture, 'Mat_Com', $mat_commande,'Mat_shop',$mat_shop);

$recup= select_table_where('bon_livraison_pdf','mat_bon',$mat_bon);
if(sizeof($recup)<1){
    $DB->query("INSERT INTO bon_livraison_pdf (mat_shop, mat_member,pdf,mat_client,mat_bon) VALUES (:mat_shop, :mat_member, :pdf,:mat_client,:mat_bon)",
    [
      'mat_shop'=>$mat_shop,
      'mat_member'=>$mat_membre,
      'pdf'=>$nom_facture,
      'mat_client'=>$mat_client,
      'mat_bon'=>$mat_bon
    ]
    );  
}
// Sortie du PDF
// $pdf->Output('facture.pdf', 'I');
// ob_end_clean(); // Vide le tampon de sortie et désactive le tampon de sortie
?>
