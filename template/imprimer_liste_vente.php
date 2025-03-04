<?php

ob_start(); // Démarre le tampon de sortie
require_once('tcpdf/tcpdf.php');

// Créer le dossier si nécessaire

// Créer une nouvelle instance de TCPDF
$pdf = new TCPDF('L', PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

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
$date = "Date"; 
// $entreprise = "Nom de l'entreprise"; 
$logo = 'https://akila.blog/jo-retail/assets/images/logo-dark.png';
// $logo = "assets/images/logo-dark.png";
$adresse_entreprise = "Adresse de l'entreprise";
$telephone_entreprise = "Téléphone de l'entreprise";
$email_entreprise = "Email de l'entreprise";

$html = '
<img src="https://akila.blog/jo-retail/assets/images/logo-dark.png" width="100  ">
<p><strong> Date:' . date('r') . '</strong><br>
<h1>'.$tittre.' </h1>
<table>
    <tr>
        <th>
            <p>Annee :' . @explode('-',@explode(' ',@$liste_vente[0]-> date_at)[0])[0]. '<br>
            Mois : ' . @explode('-',@explode(' ',@$liste_vente[0]-> date_at)[0])[1] .' / '. @explode('-',@explode(' ',@$liste_vente[0]-> date_at)[0])[2] .'<br>
            Boutique : '. $nom_shop . '</p>
        </th>
    </tr>
</table>
<h2>Détails des produits</h2>
<table border="1" cellpadding="4">
    <thead>
        <tr>
            <th>Date</th>
            <th>Montant</th>
            <th>Montant en Lettre</th>
            <th>signatire Gerant</th>
            <th>Visa Recouvreur</th>
        </tr>
    </thead>
    <tbody>';
    
foreach ($liste_vente as $value){

    $html .= '<tr>
        <td>'. explode(' ',$value -> date_at)[0].'</td>
        <td>'. number_format(intval(@$value -> montant_recu) , 0, ',', ' ').' Fcfa</td>
        <td> </td>
        <td></td>
        <td> </td>
    </tr>';
    }
    

    $html .= '</tbody>
    </table>';

// Écrire le contenu HTML dans le PDF
$pdf->writeHTML($html, true, false, true, false, '');

// Spécifiez le chemin du fichier pour stocker le PDF
// $chemin_fichier = __DIR__ . '/template/documents/facture'.$_SESSION['mat_com'][$mat_shop].'.pdf';
// Sortie du PDF dans un fichier
$pdf->Output( 'F');
$pdf->Output('I');

// Sortie du PDF
// $pdf->Output('facture.pdf', 'I');
// ob_end_clean(); // Vide le tampon de sortie et désactive le tampon de sortie
?>
