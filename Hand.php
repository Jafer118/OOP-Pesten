<?php

require_once __DIR__ . '/Kaart.php';

// Chapters 2 and 4: Player hands.
class Hand{
  public $Kaarten;
  private $spelerNr;

  function __construct($spelerNr){
    $this->spelerNr = $spelerNr;
    $this->Kaarten = array();
  }

  public function ToevoegenAanHand($kaart){
    array_push($this->Kaarten,$kaart);
  }

  // Show the active player's cards face up and hide the others.
  public function ShowHand($id){
    echo "<hand class='P" . $this->spelerNr . "'>";
    foreach ($this->Kaarten as $key => $kaart) {
      if($this->spelerNr==$id){
        echo "<kaart onclick='window.location.href=`index.php?Kaart=".$key."`;'>";
        $kaart->ShowKaart(true);
      }else{
        echo "<kaart>";
        $kaart->ShowKaart();
      }
      echo "</kaart>";
    }
    echo "</hand>";
  }

  public function VerwijderVanHand($id){
    $kaart = $this->Kaarten[$id];
    unset($this->Kaarten[$id]);
    $this->herschikHand();
    return $kaart;
  }

  // Keep the hand's card indexes consecutive.
  private function herschikHand(){
    $nr=0;
    $tijdelijkDeck = $this->Kaarten;
    $this->Kaarten = array();
    foreach($tijdelijkDeck as $kaart){
      $this->Kaarten[$nr] = $kaart;
      $nr++;
    }
  }
}
