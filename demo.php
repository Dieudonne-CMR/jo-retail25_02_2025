<?php
ob_start(); // Démarre le tampon de sortie

require('fpdf186/fpdf.php');

class PDF extends FPDF
{
    // En-tête
    function Header()
    {
        global $entreprise, $logo, $adresse_entreprise, $telephone_entreprise, $email_entreprise;

        // Logo
        $this->Image($logo, 10, 6, 30);
        $this->SetFont('Arial', 'B', 12);
        // Nom de l'entreprise
        $this->Cell(0, 10, $entreprise, 0, 1, 'C');
        // Adresse de l'entreprise
        $this->SetFont('Arial', '', 10);
        $this->Cell(0, 10, $adresse_entreprise, 0, 1, 'C');
        $this->Cell(0, 10, 'Téléphone : ' . $telephone_entreprise, 0, 1, 'C');
        $this->Cell(0, 10, 'Email : ' . $email_entreprise, 0, 1, 'C');
        $this->Ln(10);
    }

    // Pied de page
    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $this->Cell(0, 10, 'Page ' . $this->PageNo(), 0, 0, 'C');
    }

    // Tableau des produits
    function ProductTable($header, $produits)
    {
        $this->SetFont('Arial', 'B', 12);
        foreach ($header as $col) {
            $this->Cell(40, 7, $col, 1);
        }
        $this->Ln();
        $this->SetFont('Arial', '', 10);
        foreach ($produits as $produit) {
            $this->Cell(40, 6, $this->Image($produit['image'], $this->GetX(), $this->GetY(), 10), 1);
            $this->Cell(40, 6, $produit['nom'], 1);
            $this->Cell(40, 6, $produit['quantite'], 1);
            $this->Cell(40, 6, $produit['prix'], 1);
            $this->Ln();
        }
    }
}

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
    ["image" => "chemin/vers/image1.png", "nom" => "Produit 1", "quantite" => 2, "prix" => 5000],
    ["image" => "chemin/vers/image2.png", "nom" => "Produit 2", "quantite" => 1, "prix" => 10000],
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

// Création du PDF
$pdf = new PDF();
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 10, 'Facture pour : ' . $client, 0, 1, 'C');
$pdf->SetFont('Arial', '', 10);
$pdf->Cell(0, 10, $adresse_client, 0, 1, 'C');
$pdf->Cell(0, 10, 'Téléphone : ' . $telephone_client, 0, 1, 'C');
$pdf->Cell(0, 10, 'Email : ' . $email_client, 0, 1, 'C');
$pdf->Ln(10);

// En-tête du tableau
$header = ['Image', 'Nom du produit', 'Quantité', 'Prix unitaire'];
$pdf->ProductTable($header, $produits);

// Montants
$pdf->Ln(10);
$pdf->Cell(0, 10, 'Montant total : ' . $total . ' Fcfa', 0, 1, 'C');
$pdf->Cell(0, 10, 'Montant remise : ' . $remise . ' Fcfa', 0, 1, 'C');
$pdf->Cell(0, 10, 'Montant reçu : ' . $montant_recu . ' Fcfa', 0, 1, 'C');
$pdf->Cell(0, 10, 'Reste à payer : ' . $reste_a_payer . ' Fcfa', 0, 1, 'C');

$pdf->Output('facture.pdf', 'I');
ob_end_clean(); // Vide le tampon de sortie et désactive le tampon de sortie 

?>
