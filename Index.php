<?php
// The classes must be loaded BEFORE session_start(), otherwise PHP cannot restore the Game object from the session
include 'classes.php';
session_start();

// Reset link: destroy the session and start again
if(isset($_GET['reset'])){session_destroy();header("location:index.php");exit;}

// Number of players: adjust this in one place
$aantalSpelers = 4;
if($aantalSpelers < 2 || $aantalSpelers > 6){
  throw new InvalidArgumentException('The number of players must be between 2 and 6.');
}

// Get the game from the session or create a new game
if(isset($_SESSION['Game']) && count($_SESSION['Game']->Spelers) == $aantalSpelers){
  $Game = $_SESSION['Game'];
}else{
  $Game = new Spelleider($aantalSpelers);
}
// Process the player's click (play a card or draw a card)
if(isset($_GET['Kaart'])){
  $Game->Klik($_GET['Kaart']);
  // Save the game and reload the page without ?Kaart=... so a refresh does not repeat the move
  $_SESSION['Game'] = $Game;
  header("location:index.php");
  exit;
}

// Extra data for the CSS
$D = count($Game->Deck->Kaarten);if($D>21){$D=21;}
$A = count($Game->Aflegstapel->Kaarten);if($A>21){$A=21;}
?>
<html>
<head>
<title>Pesten</title>
<style type="text/css">
body{background-color:green;min-width:1000px;min-height:700px;}
kaart img{height:154px;}hand{width:300px;height:200px;display:block;position:absolute;}
hand kaart{display:block;position:inherit;bottom:0px;}hand kaart:hover{top:0px;}
deck,aflegstapel{width:125px;left:250px;height:175px;float:left;display:block;}
deck kaart{left:<?php echo $D;?>px;bottom:<?php echo $D;?>px;position:absolute;}
aflegstapel kaart{left:<?php echo $A+125;?>px;bottom:<?php echo $A;?>px;position:absolute;}
<?php for($d=$D;$d>0;$d--){?>deck kaart:nth-child(<?php echo $d;?>)
{left:<?php echo $d;?>px;bottom:<?php echo $d;?>px;}<?php }?>
<?php for($a=$A;$a>0;$a--){?>aflegstapel kaart:nth-child(<?php echo $a;?>)
{left:<?php echo $a+125;?>px;bottom:<?php echo $a;?>px;}<?php }?>
<?php for($s=0;$s<$aantalSpelers;$s++){
$hoek=deg2rad(90+($s*360/$aantalSpelers));
$x=round(cos($hoek)*330);
$y=round(sin($hoek)*230);
$draai=$s*360/$aantalSpelers;
echo ".P".$s."{left:calc(50% + ".$x."px);top:calc(50% + ".$y."px);transform:translate(-50%,-50%) rotate(".$draai."deg);}";
}?>
tafel{width:250px;left:50%;top:50%;transform:translate(-50%,-50%);position:absolute;}
<?php for ($s=0; $s < $aantalSpelers; $s++)
{$kaartaantal = count($Game->Spelers[$s]->Kaarten);
if($kaartaantal>15){$graden=150;}else{$graden=80;}for ($k=1; $k <= $kaartaantal; $k++) {
echo ".P".$s." kaart:nth-child(".$k."){transform: rotate(".((($graden/$kaartaantal)*$k)-($graden/2))."deg);left:".(50+(($graden/$kaartaantal)*$k))."px;}";}}?>
</style>
</head>
<body>
<a href="index.php?reset=">Reset Game</a>
<?php
$Game->Show();
$_SESSION['Game'] = $Game;
?>
</body>
</html>
