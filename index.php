<?php

//1

function initialisationEmployes():array{

$employes = [

0 => ["nom" => "diouf",
      "matricule" => "045",
      "departement" => [
         "nom" =>"city1",
         "code" => "35"
      ],
      "subordonnes" => [1]  
],

1 => ["nom" => "diop",
      "matricule" => "046",
      "departement" => [
         "nom" =>"city1",
         "code" => "35"
      ],
      "subordonnes" => [2,3]
],


2 => ["nom" => "faye",
      "matricule" => "047",
      "departement" => [
         "nom" =>"city3",
         "code" => "37"
      ],
      "subordonnes" =>[]

],


3 => ["nom" => "merlin",
      "matricule" => "048",
      "departement" => [
         "nom" =>"city4",
         "code" => "38"
      ],
      "subordonnes" =>[]

]
];
return $employes;
}
initialisationEmployers();

?>