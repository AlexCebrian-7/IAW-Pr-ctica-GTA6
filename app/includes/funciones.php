<?php
/**
 * Calcula la recompensa total de un array de misiones.
 * @param array $listaMisiones Array de misiones (cada una con clave 'recompensa').
 * @return int Suma total de recompensas.
 */
function calcularRecompensaTotal(array $listaMisiones): int {
    $total = 0;
    foreach ($listaMisiones as $mision) {
        $total += $mision['recompensa'];
    }
    return $total;
}

/**
 * Filtra misiones por dificultad.
 * @param array $listaMisiones Array completo de misiones.
 * @param string $dificultad Dificultad a filtrar ('Fácil', 'Media', 'Difícil').
 * @return array Subarray con las misiones que coinciden.
 */
function filtrarPorDificultad(array $listaMisiones, string $dificultad): array {
    $resultado = [];
    foreach ($listaMisiones as $mision) {
        if ($mision['dificultad'] == $dificultad) {
            $resultado[] = $mision;
        }
    }
    return $resultado;
}

/**
 * Genera un saludo personalizado para el agente.
 * Nombre del personaje.
 * Mensaje de bienvenida.
 */
function saludarAgente(string $nombre): string {
    return "Agente <strong>" . htmlspecialchars($nombre) . "</strong>, bienvenido a " . CIUDAD . ".";
}
/**
 * Genera una cadena de estrellas según la dificultad de la misión.
 * @param string $dificultad Nivel de dificultad ('Fácil', 'Media', 'Difícil').
 * @return string Cadena con emojis de estrellas.
 */
function generarEstrellas(string $dificultad): string {
    $cantidad = 1;
    if ($dificultad == 'Media') $cantidad = 2;
    if ($dificultad == 'Difícil') $cantidad = 3;

    $estrellas = "";
    for ($i = 0; $i < $cantidad; $i++) {
        $estrellas .= "⭐";
    }
    return $estrellas;
}
/**
 * Devuelve la misión con mayor recompensa de un array de misiones.
 * @param array $listaMisiones Array de misiones.
 * @return array|null La misión más cara o null si el array está vacío.
 */
function obtenerMisionMasCara(array $listaMisiones): ?array {
    if (empty($listaMisiones)) {
        return null;
    }

    $masCara = $listaMisiones[0];
    foreach ($listaMisiones as $mision) {
        if ($mision['recompensa'] > $masCara['recompensa']) {
            $masCara = $mision;
        }
    }
    return $masCara;
}
?>