<?php

ob_start(); // Démarre le tampon de sortie
require_once('tcpdf/tcpdf.php');
$tab = select_table_where_2('commandes', 'Mat_Shop', $mat_shop, 'Mat_Com', $mat_commande);
// var_dump($tab);
$produit_acheter = $tab[0]->Produit_acheter;
$mat_client = $tab[0]->mat_client;
$Montant_recu = $tab[0]->Montant_recu;
$statut_paiement = $tab[0]->statut_paiement;
$date_payement = $tab[0]->date_payement;
$remise = $tab[0]->remise;
$moyen_paiement = $tab[0]->moyen_paiement;
$mantant_devis = intval($tab[0]->Prix) - (intval($tab[0]->Prix)*$remise)/100; //-- avec remise
$reste_a_payer =  $mantant_devis - $Montant_recu < 0 ? 0 : $mantant_devis - $Montant_recu ;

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

// Informations du client
//---information du client
$recup = select_table_where('client','mat_client',$mat_client);
//var_dump($nom_produits);    // on recupere les informations du panier envoyees via notre formulaire
$client = $recup[0]->nom; // on recupere le nom du client
$adresse_client = $localisation = $recup[0]->localisation; // on recupere la localisation du client
$telephone_client = $recup[0]->telephone; // on recupere le telephone du client
$email_client = "Email du client";

// Produits 
// $produits = [
//     ["image" => "assets/images/users/avatar-7.jpg", "nom" => "Produit 1", "quantite" => 2, "prix" => 5000],
//     ["image" => "assets/images/users/avatar-7.jpg", "nom" => "Produit 2", "quantite" => 1, "prix" => 10000],
//     // Ajoutez d'autres produits ici
// ];


    //----------fin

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
<h1>Facture-['.$mat_commande.']</h1>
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
            <p><strong>' . $client . '</strong><br>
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
            <th>Image</th>
            <th>Nom du produit</th>
            <th>Quantité</th>
            <th>Prix unitaire</th>
            <th>Total</th>
        </tr>
    </thead>
    <tbody>';

   
    $produit_com = explode('/#',$produit_acheter);
    // var_dump(sizeof($produit_com));

    $montant_total= 0;
    
    for($i=0;$i<sizeof($produit_com)-1; $i++):
        $mat_produ= explode('/q#', $produit_com[$i]);
        // var_dump($mat_produ);
        //matricule du produit
        $mat_produ1=$mat_produ[0];
    
        $quantite= explode('/pu#',@$mat_produ[1]);
        //-quantite de produit
        $quantite1= @$quantite[0];
        //-prix unitaire
        $prix_unitaire= @$quantite[1];
        //-----prix d'achat ;
        $prix= intval(@$quantite[0]) *  intval(@$quantite[1]);
    
        $recup_info_produit = @select_table_where('produicts_all', 'mat_produit', $mat_produ[0])[0]; //--- on recupere le nom de chaque type de produit pour l'afficher ensuite 
        // Montant total de la command
        $montant_total = $montant_total + $prix;
        //--- Nom du type de produits
        // les produits 
        //------------------- recuperation des matricule du produits et la quantité
    
    
        $nom_type= @select_table_where('type_produit', 'mat_type', @$recup_info_produit->mat_type)[0]->nom_type;
    
    $html .= '<tr>
        <td><img src="' .$image_produit . $recup_info_produit -> Img1. '" width="50"></td>
        <td>' . @$recup_info_produit->nom_produit .'|'. @$recup_info_produit -> nom_gamme .'|'.@$recup_info_produit -> dimensions .'</td>
        <td>' . $quantite1. '</td>
        <td>' . $prix_unitaire . ' Fcfa</td>
        <td>' . $prix. ' Fcfa</td>
    </tr>';

endfor;
 $html .= '</tbody>
    </table> <br>';

    
  

    $html .= ' 
    <tbody style="">
        <table  border="0" cellpadding="4">
            <tr style="background-color: #f0f0f0; text-align: center; border: none;">
                <th colspan="5"> Mode de paiement: <b>'.$moyen_paiement.' </b> </th>

            </tr>
        
         <tr style="background-color: #f0f0f0; text-align: right; border: none;">
            <th colspan="4"> Total Facture <b> </b> </th>
            <th> '. number_format( $montant_total , 0, ',', ' ').' Fcfa</th>
        </tr>
        
        <tr style="background-color: #f0f0f0; text-align: right; border: none;">
            <th colspan="4"> Remise : </th>
            
            <th> '.$remise.' % </th>
        </tr>
        
         <tr style="background-color: #f0f0f0; text-align: right; border: none;">
            <th colspan="4"> Net à payer <b> </b> </th>
            <th> '. number_format( $mantant_devis , 0, ',', ' ').' Fcfa</th>
        </tr>
        <tr style="background-color: #f0f0f0; text-align: right; border: none;">
            <th colspan="4"> Monttant recu <b> </b> </th>
            <th> '.number_format(intval($Montant_recu) , 0, ',', ' ').' Fcfa</th>
        </tr>
        <tr style="background-color: #f0f0f0; text-align: right; border: none;">
            <th colspan="4" > Net à payer : </th>
          
            <th> '. number_format(intval($reste_a_payer) , 0, ',', ' ') . '  Fcfa</th>
        </tr>

            ';

    $html .= '</tbody>
    </table> ';

    $html .=' 
        <p class="fw-bold"> Facture Etablir par: <strong> '. $nom_membre.' </strong></p>     
';

// Écrire le contenu HTML dans le PDF
$pdf->writeHTML($html, true, false, true, false, '');

// Spécifiez le chemin du fichier pour stocker le PDF
// $chemin_fichier = __DIR__ . '/template/documents/facture'.$_SESSION['mat_com'][$mat_shop].'.pdf';
$facture_pdf = 'facture_'. $mat_commande.'.pdf'; //---- nom de la facture
$chemin_fichier = $chemin_dossier . '/'.$facture_pdf; // Utilisez un chemin absolu

// Sortie du PDF dans un fichier
$pdf->Output($chemin_fichier, 'F');
$pdf->Output($chemin_fichier, 'I');

//--mise ajouter la facture de la commande
update_table_where_2('commandes', 'facture_pdf', $facture_pdf, 'Mat_Com', $mat_commande,'Mat_shop',$mat_shop);

// Sortie du PDF
// $pdf->Output('facture.pdf', 'I');
// ob_end_clean(); // Vide le tampon de sortie et désactive le tampon de sortie
?>
