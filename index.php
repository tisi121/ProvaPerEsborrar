<?php
require_once 'game.php';

$game = new Blackjack();

// Procesar acciones
if (isset($_POST['accion'])) {
    if ($_POST['accion'] == 'pedir') {
        $game->hit();
    } elseif ($_POST['accion'] == 'plantar') {
        $game->stand();
    } elseif ($_POST['accion'] == 'nuevo') {
        $game->newGame();
    }
    header("Location: index.php");
    exit();
}

$jugador = $game->getPlayerHand();
$dealer = $game->getDealerHand();
$puntosJugador = $game->getScore($jugador);
$puntosDealer = $game->getScore($dealer);
$juegoTerminado = $game->isGameOver();
$mensaje = $game->getMessage();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blackjack</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="contenedor">
        <h1>BLACKJACK</h1>
        
        <div class="mesa">
            <div class="mano">
                <h2>Dealer</h2>
                <div class="cartas">
                    <?php 
                    foreach ($dealer as $i => $carta) {
                        if ($i == 0 && !$juegoTerminado) {
                            echo '<div class="carta carta-oculta">?</div>';
                        } else {
                            $color = ($carta['palo'] == 'Corazones' || $carta['palo'] == 'Diamantes') ? 'roja' : 'negra';
                            echo '<div class="carta ' . $color . '">';
                            echo '<span class="valor">' . $carta['valor'] . '</span>';
                            echo '<span class="palo">' . substr($carta['palo'], 0, 1) . '</span>';
                            echo '</div>';
                        }
                    }
                    ?>
                </div>
                <p class="puntos">
                    Puntos: <?php echo $juegoTerminado ? $puntosDealer : '?'; ?>
                </p>
            </div>
            
            <div class="mensaje">
                <p><?php echo $mensaje; ?></p>
            </div>
            
            <div class="mano">
                <h2>Jugador</h2>
                <div class="cartas">
                    <?php 
                    foreach ($jugador as $carta) {
                        $color = ($carta['palo'] == 'Corazones' || $carta['palo'] == 'Diamantes') ? 'roja' : 'negra';
                        echo '<div class="carta ' . $color . '">';
                        echo '<span class="valor">' . $carta['valor'] . '</span>';
                        echo '<span class="palo">' . substr($carta['palo'], 0, 1) . '</span>';
                        echo '</div>';
                    }
                    ?>
                </div>
                <p class="puntos">Puntos: <?php echo $puntosJugador; ?></p>
            </div>
        </div>
        
        <div class="botones">
            <form method="POST">
                <?php if (!$juegoTerminado): ?>
                    <button type="submit" name="accion" value="pedir">Pedir Carta</button>
                    <button type="submit" name="accion" value="plantar">Plantarse</button>
                <?php else: ?>
                    <button type="submit" name="accion" value="nuevo">Nuevo Juego</button>
                <?php endif; ?>
            </form>
        </div>
    </div>
</body>
</html>