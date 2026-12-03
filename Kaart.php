<?php

// Chapter 1: Card representation.
class Kaart {
  private $waarde;
  private $teken;

  // Store the card's value and suit.
  function __construct($waarde, $teken){
    $this->waarde = $waarde;
    $this->teken = $teken;
  }

  public function GetWaarde(){return $this->waarde;}
  public function GetTeken(){return $this->teken;}

  // Show the card face or back.
  public function ShowKaart($Zichtbaar = false){
    if($Zichtbaar){
      // Jokers use XX.svg; other cards use their suit and value.
      if($this->waarde == 'X'){
        echo "<img src='img/XX.svg' />";
      }else{
        echo "<img src='img/" . $this->teken . $this->waarde . ".svg' />";
      }
    }else{
      // Show the card back.
      echo "<img src='img/rood.svg' />";
    }
  }
}
