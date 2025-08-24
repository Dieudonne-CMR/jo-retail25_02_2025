
<?php

ob_start(); // Démarre le tampon de sortie
require_once('tcpdf/tcpdf.php');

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

// Informations de l'entreprise
$entreprise = "Nom de l'entreprise";
$logo = "chemin/vers/logo.png";
$adresse_entreprise = "Adresse de l'entreprise";
$telephone_entreprise = "Téléphone de l'entreprise";
$email_entreprise = "Email de l'entreprise";

// Informations du client
$client = "Nom du client";
$adresse_client = "Adresse du client";
$telephone_client = "Téléphone du client";
$email_client = "Email du client";

// Produits
$produits = [
    ["image" => "assets/images/users/avatar-7.jpg", "nom" => "Produit 1", "quantite" => 2, "prix" => 5000],
    ["image" => "assets/images/users/avatar-7.jpg", "nom" => "Produit 2", "quantite" => 1, "prix" => 10000],
    // Ajoutez d'autres produits ici
];

// Calcul des montants
$total = 0;
foreach ($produits as $produit) {
    $total += $produit["quantite"] * $produit["prix"];
}
$remise = 0; // Ajoutez la logique de calcul de la remise ici
$montant_recu = 15000; // Montant reçu du client
$reste_a_payer = $total - $remise - $montant_recu;

// Contenu du PDF
$html = '
<h1>Facture</h1>
<h2>Informations de l\'entreprise</h2>
<p><strong>' . $entreprise . '</strong><br>
' . $adresse_entreprise . '<br>
Téléphone : ' . $telephone_entreprise . '<br>
Email : ' . $email_entreprise . '</p>
<h2>Informations du client</h2>
<p><strong>' . $client . '</strong><br>
' . $adresse_client . '<br>
Téléphone : ' . $telephone_client . '<br>
Email : ' . $email_client . '</p>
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

foreach ($produits as $produit) {
    $html .= '<tr>
        <td><img src="' . $produit["image"] . '" width="50"></td>
        <td>' . $produit["nom"] . '</td>
        <td>' . $produit["quantite"] . '</td>
        <td>' . $produit["prix"] . ' Fcfa</td>
        <td>' . $produit["quantite"] * $produit["prix"] . ' Fcfa</td>
    </tr>';
}

$html .= '</tbody>
</table>
<h2>Montants</h2>
<p>Montant total : ' . $total . ' Fcfa</p>
<p>Montant remise : ' . $remise . ' Fcfa</p>
<p>Montant reçu : ' . $montant_recu . ' Fcfa</p>
<p>Reste à payer : ' . $reste_a_payer . ' Fcfa</p>';

// Écrire le contenu HTML dans le PDF
$pdf->writeHTML($html, true, false, true, false, '');

// Spécifiez le chemin du fichier pour stocker le PDF
$chemin_fichier = __DIR__ . '/documents/kacture.pdf';

// Sortie du PDF dans un fichier
$pdf->Output($chemin_fichier, 'I');
$pdf->Output($chemin_fichier, 'F');

// Sortie du PDF
// $pdf->Output('facture.pdf', 'I');
// ob_end_clean(); // Vide le tampon de sortie et désactive le tampon de sortie
?>
