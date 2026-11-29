# Práctica Guiada PHP: Los Santos Online (GTA VI)

## Enlace al repositorio GitHub
- **Repositorio:** https://github.com/AlexCebrian-7/IAW-Pr-ctica-GTA6

## Resumen de la práctica
En esta práctica he montado una pequeña aplicación web en PHP tematizada en GTA VI (Los Santos Online) corriendo sobre un contenedor Docker con Nginx y PHP 8.3. La web permite registrar un agente mediante un formulario ('POST'), elegir protagonista y dificultad, validar que los campos no vayan vacíos y redirigir ('GET') a una pantalla de resultados donde se filtran las misiones correspondientes y se suma el dinero total que te llevas.

## Elementos no realizados
- Está hecha tanto la práctica base como todas las mejoras propuestas al final.

## Problemas encontrados y su solución
Ningunod

## Mejoras realizadas
1. **Función `generarEstrellas()`:** Saqué el bucle `for` que pintaba las estrellas de dificultad en `resultados.php` y lo metí en una función dentro de `includes/funciones.php` para dejar el HTML más limpio.
2. **Más personajes:** Añadí a Lucía Caminos y Jason Duval al array `$personajes` en `includes/datos.php`.
3. **Misión más cara (`obtenerMisionMasCara()`):** Creé una función que recorre las misiones filtradas para sacar cuál paga más y mostrarla en el resumen económico.
4. **Campo de comentarios:** Añadí un input de texto en `index.php` para poner notas de la misión, validándolo en `procesar.php` y escapándolo con `htmlspecialchars()` al imprimirlo.
5. **Ordenar por recompensa (`usort`):** Ordené las misiones filtradas de mayor a menor dinero usando `usort()` y el operador `<=>` antes de pintarlas en pantalla.

## Elementos destacables del desarrollo
- **Código separado por carpetas (`includes/`):** Tener por un lado las plantillas (`header.php`, `footer.php`), por otro los datos (`datos.php`, `config.php`) y por otro las funciones hace que sea mucho más fácil tocar cualquier cosa sin romper el resto.

- **Flujo POST-Redirect-GET:** Validar en `procesar.php` y mandar los datos limpios por URL con `http_build_query()` evita problemas al recargar la página de resultados.

## Conclusiones personales
La práctica me ha servido bastante para entender cómo estructurar un proyecto en PHP sin meter todo el código mezclado en un mismo archivo. También viene bien ver en un caso real por qué se usa `require_once` para la configuración y `include` para las vistas, además de que me ha venido hacerlo para practicar para el examen.