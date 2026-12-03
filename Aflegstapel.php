<?php

require_once __DIR__ . '/Kaart.php';

// Chapter 3: Discard pile.
class Aflegstapel{
  public $Kaarten;

  function __construct(){
    $this->Kaarten = array();
  }

  function PlaatsKaart($kaart){
    array_push($this->Kaarten,$kaart);
  }

  // Return every discard except the top card.
  function GeefAlleKaarten(){
    $alleKaarten = array();
    $totaal = count($this->Kaarten);
    foreach($this->Kaarten as $nr => $kaart){
      if($nr < $totaal-1){
        $alleKaarten[] = $kaart;
        unset($this->Kaarten[$nr]);
      }
    }
    // Re-index the remaining top card.
    $this->Kaarten = array_values($this->Kaarten);
    return $alleKaarten;
  }

  function ShowAflegstapel(){
    echo "<aflegstapel>";
    foreach($this->Kaarten as $kaart){
      echo "<kaart>";
      $kaart->ShowKaart(true);
      echo "</kaart>";
    }
    echo "</aflegstapel>";
  }
}
