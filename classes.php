<?php
/*
 * classes.php - all classes of the Pesten card game
 * Card, Deck, Hand, DiscardPile, and GameLeader
 */

/* ------------------------------------------------------------------ */
/* Chapter 1: The Card class                                           */
/* ------------------------------------------------------------------ */
Class Kaart {
  private $waarde;
  private $teken;

  // Initialize the card value and suit
  function __construct($waarde,$teken){
    $this->waarde = $waarde;
    $this->teken = $teken;
  }

  public function GetWaarde(){return $this->waarde;}
  public function GetTeken(){return $this->teken;}

  // Show the card: front (card image) or back
  public function ShowKaart($Zichtbaar = false){
    if($Zichtbaar){
      // The joker (X) uses XX.svg; all other cards use suit+value (for example, H2.svg)
      if($this->waarde == 'X'){
        echo "<img src='img/XX.svg' />";
      }else{
        echo "<img src='img/" . $this->teken . $this->waarde . ".svg' />";
      }
    }else{
      // Back of the card
      echo "<img src='img/rood.svg' />";
    }
  }
}

/* ------------------------------------------------------------------ */
/* Chapters 1 and 2: The Deck                                          */
/* ------------------------------------------------------------------ */
Class Deck{
  public $Kaarten;
  private $waardes; // ('2' through '10', 'J', 'Q', 'K', 'A')
  private $tekens;  // ('H', 'S', 'R', 'K')

  function __construct(){
    // This code runs when the object is created.
    $this->Kaarten = array();
    $this->waardes = array('2','3','4','5','6','7','8','9','10','J','Q','K','A');
    $this->tekens = array('H', 'S', 'R', 'K');
    $this->maakNieuwDeck();
    $this->Schudden();
  }

  // Create 52 cards (4 suits x 13 values) + 2 joker cards (bonus)
  private function maakNieuwDeck(){
    $nr = 0;
    for($T=0; $T < count($this->tekens); $T++){
      for($W=0; $W < count($this->waardes); $W++){
        $this->Kaarten[$nr] = new Kaart($this->waardes[$W], $this->tekens[$T]);
        $nr++;
      }
    }
    // Bonus: add 2 jokers
    $this->Kaarten[$nr] = new Kaart('X','J');
    $nr++;
    $this->Kaarten[$nr] = new Kaart('X','J');
    $nr++;
  }

  // Show the deck (clicking the deck draws a card)
  public function ShowDeck(){
    echo "<deck onclick='window.location.href=`index.php?Kaart=pakken`;'>";
    foreach ($this->Kaarten as $kaart) {
      echo "<kaart>";
      $kaart->ShowKaart();
      echo "</kaart>";
    }
    echo "</deck>";
  }

  // Draw the top card from the deck
  public function Rapen(){
    $totaal = count($this->Kaarten);              // Count the cards in the deck.
    $bovensteKaart = $this->Kaarten[$totaal-1];   // Select the top card from the deck.
    unset($this->Kaarten[$totaal-1]);             // Remove the selected card from the deck.
    return $bovensteKaart;                        // Return the selected card.
  }

  // Shuffle the deck. shuffle is not perfect, so it is done twice.
  public function Schudden(){
    shuffle($this->Kaarten);
    shuffle($this->Kaarten);
  }
}

/* ------------------------------------------------------------------ */
/* Chapters 2 and 4: A player's Hand                                   */
/* ------------------------------------------------------------------ */
Class Hand{
  public $Kaarten;
  private $spelerNr;

  function __construct($spelerNr){
    $this->spelerNr = $spelerNr;
    $this->Kaarten = array();
  }

  public function ToevoegenAanHand($kaart){
    array_push($this->Kaarten,$kaart); // Add the card to the player's hand
  }

  // $id = number of the player whose turn it is
  public function ShowHand($id){
    echo "<hand class='P" . $this->spelerNr . "'>";
    foreach ($this->Kaarten as $key => $kaart) {
      // Only the cards of the player whose turn it is can be clicked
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
    $kaart = $this->Kaarten[$id];  // Select the card using $id
    unset($this->Kaarten[$id]);    // Remove the selected card from the hand
    $this->herschikHand();
    return $kaart;
  }

  // Keep the indexes of the cards in the hand consecutive
  private function herschikHand(){
    $nr=0;
    $tijdelijkDeck = $this->Kaarten;
    $this->Kaarten = array();       // Empty the Kaarten array
    foreach($tijdelijkDeck as $kaart){
      $this->Kaarten[$nr] = $kaart; // Restore the Kaarten array card by card
      $nr++;
    }
  }
}

/* ------------------------------------------------------------------ */
/* Chapter 3: The DiscardPile                                          */
/* ------------------------------------------------------------------ */
Class Aflegstapel{
  public $Kaarten;

  function __construct(){
    $this->Kaarten = array(); // Initialize fields.
  }

  function PlaatsKaart($kaart){
    array_push($this->Kaarten,$kaart); // Place the card on top of the pile
  }

  // Return all cards except the top card (to replenish the deck)
  function GeefAlleKaarten(){
    $alleKaarten = array();               // Create an empty array.
    $totaal = count($this->Kaarten);
    // Put all cards except the top card into $alleKaarten.
    foreach($this->Kaarten as $nr => $kaart){
      if($nr < $totaal-1){
        $alleKaarten[] = $kaart;
        unset($this->Kaarten[$nr]);       // Remove the selected cards from public $Kaarten.
      }
    }
    // Re-index the remaining card starting at 0, otherwise count()-1 is wrong
    $this->Kaarten = array_values($this->Kaarten);
    return $alleKaarten;                  // Return $alleKaarten.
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

/* ------------------------------------------------------------------ */
/* Chapters 3, 4, and 5: The GameLeader                                */
/* ------------------------------------------------------------------ */
Class Spelleider{
  public $Deck;
  public $Aflegstapel;
  public $Spelers;
  private $beurt;
  private $LR;        // Play direction: true = clockwise, false = counterclockwise
  private $winnaar;   // Winner's number (null until a winner exists)

  function __construct($SpelersAantal){
    // Initialize fields
    $this->LR = true;
    $this->winnaar = null;
    // Create the deck
    $this->Deck = new Deck();
    // Create the discard pile
    $this->Aflegstapel = new Aflegstapel();
    // Create the players
    $this->Spelers = array();
    for($i=0; $i < $SpelersAantal; $i++){
      $this->Spelers[$i] = new Hand($i);
    }
    // Deal cards (7 cards to each player)
    for($k=0; $k < 7; $k++){
      for($i=0; $i < $SpelersAantal; $i++){
        $this->Spelers[$i]->ToevoegenAanHand($this->Deck->Rapen());
      }
    }
    // Draw a card from the deck and place it on the discard pile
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

  // Check whether the card can be played, then play it
  private function speelKaart($kaartid){
    $hand = $this->Spelers[$this->beurt];
    if(!isset($hand->Kaarten[$kaartid])){ return; }

    $speelkaart = $hand->Kaarten[$kaartid];
    $aantalOpStapel = count($this->Aflegstapel->Kaarten);
    $bovenste = $this->Aflegstapel->Kaarten[$aantalOpStapel-1];

    if(empty($this->Aflegstapel->Kaarten)
       || $speelkaart->GetWaarde()==$bovenste->GetWaarde()
       || $speelkaart->GetTeken()==$bovenste->GetTeken()
       || $speelkaart->GetWaarde()=='J'
       || $speelkaart->GetWaarde()=='X'      // A joker can be played on any card
       || $bovenste->GetWaarde()=='X'){      // After a joker, any card can be played

      // Winning: if the player has one card and it is an action card, draw 2 cards
      $this->winnen();

      $kaart = $this->Spelers[$this->beurt]->VerwijderVanHand($kaartid);

      // If the player has no cards left, they are the winner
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
          // The next player draws one card and loses their turn
          $this->volgendeSpeler();
          $this->kaartPakken();
          $this->volgendeSpeler();
        break;
        case '10':
          // Each player gives a random card to the next player
          $aantal = count($this->Spelers);
          $doorgegeven = array();
          // First, each player chooses a random card from their hand
          for($i=0; $i < $aantal; $i++){
            $kaarten = count($this->Spelers[$this->beurt]->Kaarten);
            if($kaarten > 0){
              $willekeurig = rand(0, $kaarten-1);
              $doorgegeven[$i] = $this->Spelers[$this->beurt]->VerwijderVanHand($willekeurig);
            }else{
              $doorgegeven[$i] = null;
            }
            $this->volgendeSpeler();
          }
          // Then, each card goes to the next player
          for($i=0; $i < $aantal; $i++){
            $this->volgendeSpeler();
            if($doorgegeven[$i] !== null){
              $this->Spelers[$this->beurt]->ToevoegenAanHand($doorgegeven[$i]);
            }
          }
          // The turn of the player who played the 10 is over
          $this->volgendeSpeler();
        break;
        case 'K':
          // Nothing: the same player may play again
        break;
        case 'A':
          // Reverse the play direction (LR)
          $this->LR = !$this->LR;
          $this->volgendeSpeler();
        break;
        case 'X':
          // Joker: the next player must draw 5 cards
          $this->volgendeSpeler();
          for($i=0; $i < 5; $i++){
            $this->kaartPakken();
          }
        break;
        default: // These are not action cards
          $this->volgendeSpeler();
        break;
      }
      $this->Aflegstapel->PlaatsKaart($kaart);
    }
  }

  // Click a card (its number in the hand) or the deck ("draw")
  public function Klik($waarde){
    if($this->winnaar !== null){ return; } // The game is over
    if($waarde=="pakken"){
      $this->kaartPakken();
      $this->volgendeSpeler();
    }else{
      $this->speelKaart($waarde);
    }
  }

  private function volgendeSpeler(){
    if($this->LR){$this->beurt++;}else{$this->beurt--;}
    if($this->beurt==count($this->Spelers)){$this->beurt=0;}
    if($this->beurt==-1){$this->beurt=count($this->Spelers)-1;}
  }

  // Draw a card from the pile and add it to the player whose turn it is
  private function kaartPakken(){
    $this->deckAanvullen();
    if(count($this->Deck->Kaarten) > 0){
      $this->Spelers[$this->beurt]->ToevoegenAanHand($this->Deck->Rapen());
    }
    $this->deckAanvullen();
  }

  // If the deck has fewer than 3 cards, take all discard-pile cards except one,
  // add them to the deck, and shuffle the deck.
  private function deckAanvullen(){
    if(count($this->Deck->Kaarten)<3){
      $kaarten = $this->Aflegstapel->GeefAlleKaarten();
      foreach ($kaarten as $kaart) {
        array_push($this->Deck->Kaarten,$kaart);
      }
      $this->Deck->Schudden();
    }
  }

  // A game must never end with an action card:
  // if the player has one card and it is an action card, they must draw 2 cards.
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
