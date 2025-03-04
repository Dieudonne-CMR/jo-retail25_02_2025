<?php 
    if(isset($_POST['appovisionnement'])):
        $mat_produit= test_input( $_POST['mat_produit']);
        $quatite= test_input( $_POST['quatite']);
        $mat_shop; // matricule de la boutique.;
        $date = date('Y-m-d');

        $recupe= $DB->query('SELECT NbreApprovisionnement,quantite  FROM produits_boutik WHERE Mat_shop =:Mat_shop AND mat_produit =:mat_produit',
        [
            'Mat_shop'=>$mat_shop,
            'mat_produit'=>$mat_produit
        ]
    );
    // var_dump($recupe);
    $nbrappro='';
    $n=1;
    if(empty($recupe[0]->NbreApprovisionnement)):
        $quantite=$quatite;
        $nbrappro = $n.'D'.$date.'Q'.$quantite.'/';
    else:
       $data= explode('D',$recupe[0]->NbreApprovisionnement);
       $nbr= intval(@$data[0])+1;
       $autredate= @$data[1].$date.'Q'.$quatite.'/';
       $nbrappro = $nbr.'D'.$autredate;
    endif;
    // $recupe[0]->NbreApprovisionnement; nbre_modification D(separateur) Date Q(separateur)quantite /(separateur)
    var_dump($nbrappro);
    

        $DB->query("UPDATE produits_boutik SET quantite = quantite+$quatite, date_aj=:date_aj, NbreApprovisionnement=:nbrappro WHERE Mat_shop =:Mat_shop AND mat_produit =:mat_produit",
        [
            'date_aj'=>$date,
            'Mat_shop'=>$mat_shop,
            'mat_produit'=>$mat_produit,
            'nbrappro'=> $nbrappro
        ]
    );
    $_SESSION['ok']= 'ok';
        // var_dump($_POST);
        
    endif;
    header("location:products");
?>