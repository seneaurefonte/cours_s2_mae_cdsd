<?php 
$demandes = [
    [
        "dateDebut" => "2026-02-23",
        "dateFin" => "2026-02-28",
        "dateReservation" => "2026-01-30",
        "statut" => "ACCEPTER",
        "chambre" => [
            "code" => "a1",
            "numero" => 101,
            "type" => "INDIVIDUEL"
        ],
        "client" => [
            "nom" => "Diallo",
            "prenom" => "Ami",
            "tel" => "771001011"
        ]
    ],
    [
        "dateDebut" => "2026-02-24",
        "dateFin" => "2026-02-26",
        "dateReservation" => "2026-01-31",
        "statut" => "REJETER",
        "chambre" => [
            "code" => "a1",
            "numero" => 102,
            "type" => "SUITE"
        ],
        "client" => [
            "nom" => "Diallo",
            "prenom" => "Ami",
            "tel" => "771001011"
        ]
    ],
    [
        "dateDebut" => "2026-02-11",
        "dateFin" => "2026-02-13",
        "dateReservation" => "2026-02-01",
        "statut" => "ENATTENTE",
        "chambre" => [
            "code" => "a1",
            "numero" => 102,
            "type" => "SUITE"
        ],
        "client" => [
            "nom" => "Wane",
            "prenom" => "Baila",
            "tel" => "771001010"
        ]
    ]

];


/**
 * Undocumented function
 * @param string $tel
 * @return array
 */
function rechercherDemandeParClient(string $tel):array{
   global $demandes;
   $demandesUnClient=[];
   foreach ($demandes as  $demande) {
      if ($demande['client']['tel']==$tel) {
       $demandesUnClient[]=$demande;
      }
   }
   return $demandesUnClient;
}



