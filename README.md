# Pesten

A PHP card game for 2 to 6 players. The game uses sessions to save progress and follows the assignment requirements.

## Running with WampServer

1. Place the `OOP-Pesten` project folder in WampServer's `www` directory.
2. Start WampServer and wait until its icon turns green.
3. Open [http://localhost/OOP-Pesten/](http://localhost/OOP-Pesten/) in your browser.

## Changing the number of players

Open `index.php` and change the value of `$aantalSpelers`:

```php
$aantalSpelers = 4;
```

Choose a number between 2 and 6. The game starts a new round automatically if the configured number does not match the current session.

## How to play

- Each player receives seven cards. One card is then placed face up on the discard pile, and a random player starts.
- Only the active player's cards are shown face up. The other players' hands are hidden.
- Click a card to play it. It must match the value or suit of the top card on the discard pile. A Jack (`J`) can be played at any time.
- If you cannot play a card, click the deck to draw one. You cannot draw if you have a playable card.
- The game is saved between turns. Click **Reset Game** to start a new game.
- The first player to get rid of all their cards wins. You cannot finish on a penalty card; if your last card is a penalty card, you must draw two cards first.

## Special cards

| Card | Rule |
| --- | --- |
| `2` | The next player draws two cards. |
| `7` | Bonus card: the next player draws one card and misses their turn. |
| `8` | The next player misses their turn. |
| `10` | Each player passes a random card to the player on their right. |
| `J` | Can be played on any card. The suit of the Jack then applies. |
| `K` | The same player may play another card. |
| `A` | Reverses the direction of play. |
| `X` (Joker) | Can be played on any card. The next player draws five cards; after a Joker, any card can be played. |

## Files

- `index.php` starts the game, processes clicks, and manages the session and page layout.
- `classes.php` loads the game classes in dependency order.
- `Kaart.php`, `Deck.php`, `Hand.php`, `Aflegstapel.php`, and `Spelleider.php` each contain one game class.
- `img/` contains the card images.
