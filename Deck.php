<?php

require_once __DIR__ . '/Kaart.php';

// Chapters 1 and 2: Deck creation and drawing.
class Deck{
  public $Kaarten;
  // Values and suits used to build the standard deck.
  private $waardes;
  private $tekens;

  function __construct(){
    $this->Kaarten = array();
    $this->waardes = array('2','3','4','5','6','7','8','9','10','J','Q','K','A');
    $this->tekens = array('H', 'S', 'R', 'K');
    $this->maakNieuwDeck();
    $this->Schudden();
  }

  // Create a standard deck and add the two bonus jokers.
  private function maakNieuwDeck(){
    $nr = 0;
    for($T=0; $T < count($this->tekens); $T++){
      for($W=0; $W < count($this->waardes); $W++){
        $this->Kaarten[$nr] = new Kaart($this->waardes[$W], $this->tekens[$T]);
        $nr++;
      }
    }
    $this->Kaarten[$nr] = new Kaart('X','J');
    $nr++;
    $this->Kaarten[$nr] = new Kaart('X','J');
    $nr++;
  }

  // Show the deck. Clicking it draws a card.
  public function ShowDeck(){
    echo "<deck onclick='window.location.href=`index.php?Kaart=pakken`;'>";
    foreach ($this->Kaarten as $kaart) {
      echo "<kaart>";
      $kaart->ShowKaart();
      echo "</kaart>";
    }
    echo "</deck>";
  }

  // Remove and return the top card.
  public function Rapen(){
    $totaal = count($this->Kaarten);
    $bovensteKaart = $this->Kaarten[$totaal-1];
    unset($this->Kaarten[$totaal-1]);
    return $bovensteKaart;
  }

  // Shuffle twice to improve the mix.
  public function Schudden(){
    shuffle($this->Kaarten);
    shuffle($this->Kaarten);
  }
}
