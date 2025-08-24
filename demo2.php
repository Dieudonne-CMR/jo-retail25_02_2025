<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Devis 444Delmas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .invoice-header { border-bottom: 2px solid #333; padding-bottom: 20px; }
        .company-logo { max-height: 100px; margin-right: 30px; }
        .product-description { margin-left: 20px; }
        .total-box { background-color: #f8f9fa; padding: 20px; margin-top: 30px; }
    </style>
</head>
<body class="container mt-4 mb-5">
    <!-- En-tête avec logo -->
    <div class="d-flex invoice-header">
        <!-- Remplacez logo.png par votre fichier logo -->
        <img src="logo.png" alt="Logo entreprise" class="company-logo">
        <div>
            <h2 class="mb-1">MAISON DE LA MOUSSE ET DU IV</h2>
            <h4>MAKEPE TOITURE VERTE</h4>
            <p class="mb-0">DOUALA</p>
            <p>Téléphone: 656 15 66 13 /</p>
        </div>
    </div>

    <h1 class="text-center my-4">FACTURE À FACTURE</h1>

    <!-- Section client et infos facture -->
    <div class="row mb-4">
        <div class="col-md-6">
            <h4>Facture à</h4>
            <p class="mb-1"><strong>DELMAS MBENDANG</strong></p>
            <p class="mb-1">LENDI</p>
            <p class="mb-1">DOUALA</p>
            <p class="mb-1">679 51 81 21</p>
            <p>[Adresse e-mail]</p>
        </div>
        
        <div class="col-md-6">
            <table class="table table-sm float-end">
                <tr><td >Facture #</td><td>001/05/24</td></tr>
                <tr><td>Date</td><td>2024-05-22</td></tr>
                <tr><td>ID client</td><td>3</td></tr>
                <tr><td>Validité</td><td>Net 30 jours</td></tr>
            </table>
        </div>
    </div>

    <!-- Adresse d'expédition -->
    <div class="mb-4">
        <h5>Expédier à :</h5>
        <p>[Nom] [Nom de l'entreprise]<br>
        [Adresse municipale]<br>
        [Ville, ST ZIP]<br>
        [Téléphone]</p>
    </div>

    <!-- Tableau des articles -->
    <table class="table table-bordered">
        <thead class="table-light">
            <tr>
                <th>Description</th>
                <th>Qté</th>
                <th>Prix unitaire</th>
                <th>Quantité</th>
            </tr>
        </thead>
        <tbody>
            <!-- Article 1 -->
            <tr>
                <td>
                    <strong>Matelas à ressort 2 et demi places:</strong>
                    <ul class="product-description">
                        <li>Gamme : Eden</li>
                        <li>Description : matelas à ressorts ensachés</li>
                        <li>Épaisseur 25cm</li>
                        <li>Dimension : 2,5 places (25x160x190)</li>
                        <li>Utilisation : matelas ferme pour prévention/traitement des maladies lombaires</li>
                    </ul>
                </td>
                <td>1</td>
                <td>142 000</td>
                <td>142 000</td>
            </tr>

            <!-- Article 2 -->
            <tr>
                <td>
                    <strong>Matelas à ressort 3 places :</strong>
                    <ul class="product-description">
                        <li>Gamme : Eden</li>
                        <li>Description : matelas à ressorts ensachés</li>
                        <li>Épaisseur 25cm</li>
                        <li>Dimension : 3 places (25x180x190)</li>
                        <li>Utilisation : matelas ferme pour prévention/traitement des maladies lombaires</li>
                    </ul>
                </td>
                <td>1</td>
                <td>162 000</td>
                <td>162 000</td>
            </tr>
        </tbody>
    </table>

    <!-- Total et conditions -->
    <div class="total-box">
        <div class="row">
            <div class="col-md-8">
                <p class="mb-1">Sous-total: 718 000 FCFA</p>
                <p class="mb-1">TVA (19,25%): 0 FCFA</p>
                <h4>Total: 718 000 FCFA</h4>
            </div>
        </div>
    </div>

    <div class="mt-4">
        <h3>Devis arrêté à la présente somme de : SEPT CENT DIX-HUIT MILLE F CFA</h3>
        <p>Délai de validité de l'offre : 30 jours</p>
        <p>Livraison inclus</p>
        <p>Conditions de paiement : 70% à la commande et 30% à la livraison</p>
    </div>

    <!-- Signature -->
    <div class="text-end mt-5">
        <p class="mb-0">Le Gérant</p>
        <div style="width: 250px; border-top: 1px solid #000; margin-top: 60px;"></div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>