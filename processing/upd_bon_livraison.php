<?php 
if(isset($_POST['livre'])){
    $Mat_Com=test_input($_POST['Mat_Com']);
    $date_bon_livraison = date("Y-m-d");
    $DB->query("UPDATE commandes SET is_livre = :is_livre, date_bon_livraison = :date_bon_livraison  WHERE Mat_Com = :Mat_Com",
                [
                        'is_livre' => 1,
                        'date_bon_livraison' => $date_bon_livraison,
                        'Mat_Com' => $Mat_Com
                ]
                );
                
                header("Location: liste-bons-livraison");
                exit();
}
?>


