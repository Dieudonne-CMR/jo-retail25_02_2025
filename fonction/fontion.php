<?php 

//------------------- traitement des inputs
function test_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}


//======== Traitement des images et insertion dans un dossier 

function traiter_image($chemin, $FILES)
{
    $name_file = $FILES['name'];
    $file_size = $FILES['size'];
    $chemin_temp = $FILES['tmp_name'];
    $list_extension = ['png', 'jpg', 'jpeg', 'gif','pdf','doc'];
    $extension_file = strtolower(pathinfo($name_file, PATHINFO_EXTENSION));
    $size_max = 10000000;


    $name_file = substr($name_file, 0, 5);
    $name_file = date('y-m-d-s') . 'akila_blog' . random_int(0,945). '.' . $extension_file;

    if (isset($name_file)):
        if ($file_size < $size_max):
            if (in_array($extension_file, $list_extension)):
                if (move_uploaded_file($chemin_temp, $chemin . $name_file)):
                    $results = $name_file;
                else:
                    $results = 0;
                endif;
            else:
                $results = 0;
            endif;
        else:
            $results = 0;
        endif;
    else:
        $results = 0;
    endif;

    return $results;
}

//==== traitement d'image multiple
function traite_image_multiple($dossier_image,$name_fille){
    $uploadedImages = [];
    if (!empty($_FILES[$name_fille]['name'][0])) {
        foreach ($_FILES[$name_fille]['name'] as $key => $name) {
            $tmpName = $_FILES[$name_fille]['tmp_name'][$key];
            $newName = uniqid('img_', true) . '.' . pathinfo($name, PATHINFO_EXTENSION);
            $filePath = $dossier_image . $newName;

            if (move_uploaded_file($tmpName, $filePath)) {
                $uploadedImages[] = $newName;
            } else {
                // echo json_encode(["message" => "Erreur lors du téléchargement des images."]);
                // exit;
            }
        }
    }
    return $uploadedImages;
}


//======= supprimer les images dans un dossier
function delect_file($pash, $name_file)
{
    $file = $pash . $name_file;
    @unlink($file);
    return 'ok';
}
//==========fonction de suppression
function supprimer_data($Nom_table, $Nom_champ,$value){
    global $DB;
    $data = $DB->query("DELETE FROM $Nom_table WHERE $Nom_champ ='$value' LIMIT 1");
    return $data;
}

//==========fonction de transformation des premiers mots de chaque phrase en majuscule'

function majuscule_Premiere_lettre($phrase){
    return ucwords(strtolower($phrase));
}

// fonction qui limite le nombre de mots dans un texte
function limiterNombreMots($texte, $limite) {
    $mots = explode(' ', $texte);
    if (count($mots) > $limite) {
        $texte = implode(' ', array_slice($mots, 0, $limite)) . '...';
    }
    return $texte;
}


// 04/02/2025

/*= -Cette fonction permet de recuperer les donnees d'une table
    - Elle prend comme parametre le nom de la table 
    Exple: $nom_table= 'membre'

*/

function select_table($nom_table)
{
    global $DB;
    $recup = $DB->query("SELECT * FROM $nom_table ");
    return $recup;
}

//======= recuper les donner d'une table lorsque $nom_champ== $val
function select_table_where($nom_table, $nom_champ, $val)
{
    global $DB;

    $recup = $DB->query("SELECT * FROM $nom_table WHERE $nom_champ = :var", array("var" => $val));
    return $recup;
}
//======== Traitement des images et insertion dans un dossier 

//======= recuper les donner d'une table lorsque $nom_champ== $val
function select_table_where_2($nom_table, $nom_champ1, $val1, $nom_champ2, $val2)
{
    global $DB;

    $recup = $DB->query("SELECT * FROM $nom_table WHERE $nom_champ1 = :var1 AND $nom_champ2 = :var2" , 
    array("var1" => $val1, "var2"=> $val2));
    return $recup;
}


//=========== requete pour modifier la valeur d'un champ
function update_table_where($nom_table ,$nom_champ, $val_champ_modifier, $champ_unique_table, $val_champ_unique)
{
    global $DB;
    $DB->query("UPDATE $nom_table SET $nom_champ = :val_champ_modifier WHERE $champ_unique_table = :val_champ_unique limit 1",
            [
                'val_champ_modifier' => $val_champ_modifier,
                'val_champ_unique' => $val_champ_unique,
            ]
        );
    return true;
}

//=========== requete pour modifier la valeur d'un champ
function update_table_where_2($nom_table ,$nom_champ, $val_champ_modifier, $champ_unique_table, $val_champ_unique,$nom_champ2, $val_champ_unique2 )
{
    global $DB;
    $DB->query("UPDATE $nom_table SET $nom_champ = :val_champ_modifier WHERE $champ_unique_table = :val_champ_unique AND $nom_champ2= :val_champ_unique2 limit 1",
            [
                'val_champ_modifier' => $val_champ_modifier,
                'val_champ_unique' => $val_champ_unique,
                'val_champ_unique2' => $val_champ_unique2,
            ]
        );
    return true;
}
// -----calcule remise
function renise_prix($prix,$remise=null){
   $montant = $prix - $remise;
   return number_format(intval($montant) , 0, ',', ' ').' Fcfa';
}

//------- Calcule le reste à payer
/*
    $prixDevis : le prix total du devis
    $remise : la remise appliquée (en valeur absolue)
    $montantRecu : le montant déjà reçu
    Retourne le montant restant à payer (ne peut pas être négatif)
    reste_a_payer: retourne un entier {0, 1000, 2500, ...}
*/
function reste_a_payer($prixDevis,$remise,$montantRecu){
    $val= (intval($prixDevis) -  (intval($remise)  + intval($montantRecu)));
    if($val<0):
        $val=0;
    else:
        $val= $val;
    endif;
    return $val;
}
//------- Calcule le reste à payer avec la remise deja en prix
/*
    rest_payer: retourne une chaine de carractaire {0 frs, 1000 Frs, 2500 Frs, ...}
*/
 function rest_payer($prixDevis,$remise,$montantRecu){
        $val= renise_prix( intval($prixDevis) - intval($remise) - intval($montantRecu));
        if($val<0):
            $val=0;
        else:
            $val= $val;
        endif;
        return $val;
    }
