<?php
session_start();
/*
Canvis del juego de Blackjack en PHP con soporte para sesiones.
*/
class Blackjack {
    private $deck;
    private $playerHand;
    private $dealerHand;
    private $gameOver;
    private $message;
    
    public function __construct() {
        if (!isset($_SESSION['deck'])) {
            $this->newGame();
        } else {
            $this->loadGame();
        }
    }
    
    public function newGame() {
        $this->deck = $this->createDeck();
        shuffle($this->deck);
        $this->playerHand = [];
        $this->dealerHand = [];
        $this->gameOver = false;
        $this->message = "Nuevo juego. ¡Buena suerte!";
        
        // Repartir 2 cartas a cada uno
        $this->playerHand[] = array_pop($this->deck);
        $this->dealerHand[] = array_pop($this->deck);
        $this->playerHand[] = array_pop($this->deck);
        $this->dealerHand[] = array_pop($this->deck);
        
        // Comprobar blackjack
        if ($this->getScore($this->playerHand) == 21) {
            $this->gameOver = true;
            $this->message = "¡BLACKJACK! Has ganado";
        }
        
        $this->saveGame();
    }
    
    private function createDeck() {
        $palos = ['Corazones', 'Diamantes', 'Tréboles', 'Picas'];
        $valores = ['A', '2', '3', '4', '5', '6', '7', '8', '9', '10', 'J', 'Q', 'K'];
        $baraja = [];
        
        foreach ($palos as $palo) {
            foreach ($valores as $valor) {
                $baraja[] = ['valor' => $valor, 'palo' => $palo];
            }
        }
        
        return $baraja;
    }
    
    public function getScore($mano) {
        $puntos = 0;
        $ases = 0;
        
        foreach ($mano as $carta) {
            $valor = $carta['valor'];
            
            if ($valor == 'A') {
                $ases++;
                $puntos += 11;
            } elseif ($valor == 'J' || $valor == 'Q' || $valor == 'K') {
                $puntos += 10;
            } else {
                $puntos += (int)$valor;
            }
        }
        
        while ($puntos > 21 && $ases > 0) {
            $puntos -= 10;
            $ases--;
        }
        
        return $puntos;
    }
    
    public function hit() {
        if ($this->gameOver) {
            return;
        }
        
        $this->playerHand[] = array_pop($this->deck);
        $puntos = $this->getScore($this->playerHand);
        
        if ($puntos > 21) {
            $this->gameOver = true;
            $this->message = "Te pasaste de 21. Has perdido";
        }
        
        $this->saveGame();
    }
    
    public function stand() {
        if ($this->gameOver) {
            return;
        }
        
        // Turno del dealer
        while ($this->getScore($this->dealerHand) < 17) {
            $this->dealerHand[] = array_pop($this->deck);
        }
        
        $puntosJugador = $this->getScore($this->playerHand);
        $puntosDealer = $this->getScore($this->dealerHand);
        
        if ($puntosDealer > 21) {
            $this->message = "El dealer se pasó. ¡Has ganado!";
        } elseif ($puntosDealer > $puntosJugador) {
            $this->message = "El dealer gana con $puntosDealer puntos";
        } elseif ($puntosDealer < $puntosJugador) {
            $this->message = "¡Has ganado con $puntosJugador puntos!";
        } else {
            $this->message = "Gana el dealer con $puntosDealer puntos por empate
            ";
        }
        
        $this->gameOver = true;
        $this->saveGame();
    }
    
    private function saveGame() {
        $_SESSION['deck'] = $this->deck;
        $_SESSION['playerHand'] = $this->playerHand;
        $_SESSION['dealerHand'] = $this->dealerHand;
        $_SESSION['gameOver'] = $this->gameOver;
        $_SESSION['message'] = $this->message;
    }
    
    private function loadGame() {
        $this->deck = $_SESSION['deck'];
        $this->playerHand = $_SESSION['playerHand'];
        $this->dealerHand = $_SESSION['dealerHand'];
        $this->gameOver = $_SESSION['gameOver'];
        $this->message = $_SESSION['message'];
    }
    
    public function getPlayerHand() {
        return $this->playerHand;
    }
    
    public function getDealerHand() {
        return $this->dealerHand;
    }
    
    public function isGameOver() {
        return $this->gameOver;
    }
    
    public function getMessage() {
        return $this->message;
    }
    
    public function getScored($mano) {
        return $this->getScore($mano);
    }
}
?>