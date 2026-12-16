<?php


$etudiants = [
    ["nom" => "Zakaria", "note" => 15],
    ["nom" => "Ahmed", "note" => 8],
    ["nom" => "Youssef", "note" => 12],
    ["nom" => "Amine", "note" => 9],
    ["nom" => "Hamza", "note" => 17]
];
/* affichage */
foreach($etudiants as $e){
   echo 'le nom est :' .$e['nom']. ' la note est : '.$e['note'] .'<br/>';
}
       


/* admis ou pas avec    */
function estAdmis($note){

    
    if($note>=10){
        return 'est Admis ';
   
    }else{
        return 'non Admis ';
         


    }
}

/* comptage 
 */


$pasAdmis=0;      
    $admis=0;

    foreach($etudiants as $e){

   if($e['note']>=10){
        
        $admis++;
    }else{
        
        $pasAdmis++;


    }

}
    
/* moyenne */

function calculerMoyenne($etudiants){
    $somme =0;
    foreach($etudiants as $e){
        $somme =$somme +$e['note'];
    }
    $moyenne = $somme/count($etudiants);
    return $moyenne;
}


/*meilleur etudiant */

$meilleur = $etudiants[0];

foreach($etudiants as $e){

    if($e['note'] > $meilleur['note']){

        $meilleur = $e;

    }
}

echo "le meilleur etudiant est : ".$meilleur['nom']."<br>";
echo "Sa note est : ".$meilleur['note'];










?>