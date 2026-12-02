<?php
// Core classes for the Pesten card game.

// Chapter 1: Card representation.
Class Kaart {
  private $waarde;
  private $teken;

  // Store the card's value and suit.
  function __construct($waarde,$teken){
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

// Chapters 1 and 2: Deck creation and drawing.
Class Deck{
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

// Chapters 2 and 4: Player hands.
Class Hand{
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

// Chapter 3: Discard pile.
Class Aflegstapel{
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

// Chapters 3, 4, and 5: Game management.
Class Spelleider{
  public $Deck;
  public $Aflegstapel;
  public $Spelers;
  private $beurt;
  // True means clockwise; false means counterclockwise.
  private $LR;
  // The winning player's index, or null while the game is active.
  private $winnaar;

  function __construct($SpelersAantal){
    $this->LR = true;
    $this->winnaar = null;
    $this->Deck = new Deck();
    $this->Aflegstapel = new Aflegstapel();
    $this->Spelers = array();
    for($i=0; $i < $SpelersAantal; $i++){
      $this->Spelers[$i] = new Hand($i);
    }
    // Deal seven cards to each player.
    for($k=0; $k < 7; $k++){
      for($i=0; $i < $SpelersAantal; $i++){
        $this->Spelers[$i]->ToevoegenAanHand($this->Deck->Rapen());
      }
    }
    // Start the discard pile with one card.
    $this->Aflegstapel->PlaatsKaart($this->Deck->Rapen());
    // Choose a random starting player.
    $this->beurt = rand(0, $SpelersAantal-1);
  }

  function Show(){
    if($this->winnaar !== null){
      echo "<p>Speler ".($this->winnaar+1)." heeft gewonnen!</p>";
    }else{
      echo "<p>Speler ".($this->beurt+1)." is aan de beurt</p>";
    }
    for ($i=0; $i < count($this->Spelers); $i++) {
      $this->Spelers[$i]->ShowHand($this->beurt);
    }
    echo "<tafel>";
    $this->Deck->ShowDeck();
    $this->Aflegstapel->ShowAflegstapel();
    echo "</tafel>";
  }

  // Play the selected card if it matches the top discard.
  private function speelKaart($kaartid){
    $hand = $this->Spelers[$this->beurt];
    if(!isset($hand->Kaarten[$kaartid])){ return; }

    $speelkaart = $hand->Kaarten[$kaartid];
    $aantalOpStapel = count($this->Aflegstapel->Kaarten);
    $bovenste = $aantalOpStapel > 0
      ? $this->Aflegstapel->Kaarten[$aantalOpStapel-1]
      : null;

    if($this->kaartMagOp($speelkaart, $bovenste)){

      // Prevent the player from finishing on an action card.
      $this->winnen();

      $kaart = $this->Spelers[$this->beurt]->VerwijderVanHand($kaartid);

      // Check whether the player has won.
      if(count($this->Spelers[$this->beurt]->Kaarten) == 0){
        $this->winnaar = $this->beurt;
      }

      switch ($kaart->GetWaarde()) {
        case '2':
          $this->volgendeSpeler();
          $this->kaartPakken();
          $this->kaartPakken();
        break;
        case '8':
          $this->volgendeSpeler();
          $this->volgendeSpeler();
        break;
        case '7':
          // The next player draws one card and loses their turn.
          $this->volgendeSpeler();
          $this->kaartPakken();
          $this->volgendeSpeler();
        break;
        case '10':
          // Each player passes a random card to the player on their right.
          $aantal = count($this->Spelers);
          $doorgegeven = array();
          // Select a random card from each player's hand.
          for($i=0; $i < $aantal; $i++){
            $speler = ($this->beurt + $i) % $aantal;
            $kaarten = count($this->Spelers[$speler]->Kaarten);
            if($kaarten > 0){
              $willekeurig = rand(0, $kaarten-1);
              $doorgegeven[$i] = $this->Spelers[$speler]->VerwijderVanHand($willekeurig);
            }else{
              $doorgegeven[$i] = null;
            }
          }
          // Pass each selected card to the next player on the right.
          for($i=0; $i < $aantal; $i++){
            $ontvanger = ($this->beurt + $i + 1) % $aantal;
            if($doorgegeven[$i] !== null){
              $this->Spelers[$ontvanger]->ToevoegenAanHand($doorgegeven[$i]);
            }
          }
          // End the turn of the player who played the 10.
          $this->volgendeSpeler();
        break;
        case 'K':
          // The same player may play again.
        break;
        case 'A':
          // Reverse the play direction.
          $this->LR = !$this->LR;
          $this->volgendeSpeler();
        break;
        case 'X':
          // The next player draws five cards.
          $this->volgendeSpeler();
          for($i=0; $i < 5; $i++){
            $this->kaartPakken();
          }
        break;
        // Regular cards advance to the next player.
        default:
          $this->volgendeSpeler();
        break;
      }
      $this->Aflegstapel->PlaatsKaart($kaart);
    }
  }

  // Handle a click on a card or the deck.
  public function Klik($waarde){
    // Ignore input after the game has ended.
    if($this->winnaar !== null){ return; }
    if($waarde=="pakken"){
      if(!$this->heeftSpeelbareKaart()){
        $this->kaartPakken();
        $this->volgendeSpeler();
      }
    }else{
      $this->speelKaart($waarde);
    }
  }

  private function kaartMagOp($kaart, $bovenste){
    return $bovenste === null
      || $kaart->GetWaarde()==$bovenste->GetWaarde()
      || $kaart->GetTeken()==$bovenste->GetTeken()
      || $kaart->GetWaarde()=='J'
      || $kaart->GetWaarde()=='X'
      || $bovenste->GetWaarde()=='X';
  }

  private function heeftSpeelbareKaart(){
    $hand = $this->Spelers[$this->beurt];
    $aantalOpStapel = count($this->Aflegstapel->Kaarten);
    $bovenste = $aantalOpStapel > 0
      ? $this->Aflegstapel->Kaarten[$aantalOpStapel-1]
      : null;

    foreach($hand->Kaarten as $kaart){
      if($this->kaartMagOp($kaart, $bovenste)){
        return true;
      }
    }

    return false;
  }

  private function volgendeSpeler(){
    if($this->LR){$this->beurt++;}else{$this->beurt--;}
    if($this->beurt==count($this->Spelers)){$this->beurt=0;}
    if($this->beurt==-1){$this->beurt=count($this->Spelers)-1;}
  }

  // Draw a card and add it to the active player's hand.
  private function kaartPakken(){
    $this->deckAanvullen();
    if(count($this->Deck->Kaarten) > 0){
      $this->Spelers[$this->beurt]->ToevoegenAanHand($this->Deck->Rapen());
    }
    $this->deckAanvullen();
  }

  // Refill and shuffle the deck when fewer than three cards remain.
  private function deckAanvullen(){
    if(count($this->Deck->Kaarten)<3){
      $kaarten = $this->Aflegstapel->GeefAlleKaarten();
      foreach ($kaarten as $kaart) {
        array_push($this->Deck->Kaarten,$kaart);
      }
      $this->Deck->Schudden();
    }
  }

  // Make the player draw two cards if their last card is an action card.
  private function winnen(){
    $hand = $this->Spelers[$this->beurt];
    if(count($hand->Kaarten) == 1){
      $pestkaarten = array('2','7','8','10','J','K','A','X');
      if(in_array($hand->Kaarten[0]->GetWaarde(), $pestkaarten)){
        $this->kaartPakken();
        $this->kaartPakken();
      }
    }
  }
}
