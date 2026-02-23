<?php 
/*
__DIR__: le dossier parent du fichier en cours
*/
require_once __DIR__."/views/demande.view.php";
require_once __DIR__."/services/demande.service.php";

function main():void {

    do {
        //menu
        echo("1 - Faire une demande de réservation \n");
        echo("2 - Lister les demandes de réservation d'un client \n");
        echo("3 - Lister les demandes de réservation d'un client par type \n");
        echo("4 - Voir les details d'une demande");
        echo("5 - Quiter \n");
        $choix = readline("Faites votre choix: ");

        switch ($choix) {
            case '1':
                # code...
                break;
            case '2':
                 $tel=saisieChaine("Entrer le telephone");
                  $demandesUnClient=rechercherDemandeParClient($tel);
                  if (count($demandesUnClient)>0) {
                       echo "Information du client\n";
                       afficheClient($demandesUnClient[0]["client"]);
                       afficheDemandes($demandesUnClient);
                  }else{
                      echo "Aun client ne correspond a ce numero\n";
                  }
                
                break;

            case '3':
                # code...
             
                 $tel=saisieChaine("Entrer le telephone");
                 $statuts= getStatuts();
                 $statut= selectStatut($statuts);
                 $demandesUnClient=rechercherDemandesParClientEtStatut($tel,$statut);
                 if (count($demandesUnClient)>0) {
                       echo "Information du client\n";
                       afficheClient($demandesUnClient[0]["client"]);
                       afficheDemandes($demandesUnClient);
                  }else{
                      echo "Aun client ne correspond a ce numero\n";
                  }
                break;

            case '4':

                # code...

                break;



            case '5':

                echo("Au revoir");

                break;

            

            default:

                echo("Saisir un nombre entre 1 et 5");

                break;

        }

    } while ($choix != 5);

}



main();