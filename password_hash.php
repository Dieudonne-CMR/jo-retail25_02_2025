<?php
//----- la zone pour le mot de passe à hasher
$mot_de_passe = 'votre_mot_de_passe'; 
$hash = password_hash($mot_de_passe, PASSWORD_DEFAULT);
 echo $hash; 

//--------fin 

//----------- la zone pour le mot de passe à verifier 
$mot_de_passe1 = 'votre_mot_de_passe';
$hash = '$2y$10$e0MYzXyjpJS7Pd0RVvHwHeFupQeVh1J1bY1E1E1E1E1E1E1E1E1E'; // Exemple de hash stocké

if (password_verify($mot_de_passe1, $hash)) {
    echo 'Mot de passe valide';
} else {
    echo 'Mot de passe invalide';
}

//-------- fin 
?>

