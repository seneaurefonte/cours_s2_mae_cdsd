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
     echo  "Date Reservation : ".$demande['dateReservation']."\n";
     echo  "Date de Debut  : ".$demande['dateDebut']."\n";
     echo  "Date de Fin : ".$demande['dateFin']."\n";
}

function afficheClient(array $client):void{
     echo  "Nom : ".$client['nom']."\n";
     echo  "Prenom : ".$client['prenom']."\n";
     echo  "Telephone : ".$client['tel']."\n";       
}

