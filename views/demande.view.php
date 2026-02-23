<?php 
function saisieChaine(string $message):string
{
     do {
         $tel = readline($message); 
     } while (trim($tel)=="");
     return $tel;
}

function afficheDemandes(array $demandes):void
{
   foreach ($demandes as  $demande) {
         afficheUneDemande($demande);
   }
}

function afficheUneDemande(array $demande):void{
     echo "Information de la demande\n";
     echo  "Statut : ".$demande['statut']."\n";
     echo  "Date Reservation : ".$demande['dateReservation']."\n";
     echo  "Date de Debut  : ".$demande['dateDebut']."\n";
     echo  "Date de Fin : ".$demande['dateFin']."\n";
}

function afficheClient(array $client):void{
     echo  "Nom : ".$client['nom']."\n";
     echo  "Prenom : ".$client['prenom']."\n";
     echo  "Telephone : ".$client['tel']."\n";       
}

function selectStatut(array $statuts):string
{
do {
    foreach ($statuts as $key => $statut) {
      echo "$key - $statut\n";
   }
   $indexStatut= readline("Veuillez selectionner un statut : ");
} while ($indexStatut <0 || $indexStatut>=count($statuts));
  
   return $statuts[$indexStatut];
}
