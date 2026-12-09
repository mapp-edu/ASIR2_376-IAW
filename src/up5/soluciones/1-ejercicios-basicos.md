---
layout: doc
title: "Solución P5.1 — Ejercicios básicos de PHP"
sidebar: true
outline: [2, 3]
aside: true
---

# ✅ Solución P5.1 — Ejercicios básicos de PHP

<script setup>
import { withBase } from 'vitepress'
</script>

<ExportPDF />

::: info-box Cómo usar esta solución
Es **una** solución de referencia: otras configuraciones son válidas si funcionan y se justifican. Enunciado: [P5.1 Ejercicios básicos](../ejercicios/1-ejercicios-basicos).
:::

- **Unidad:** UP5 · RA5 · CE 5a, 5b, 5c, 5d. Práctica individual.
- **Entrega del alumnado:** `.zip` con `ejercicio0.pdf` y `ejercicio1.php` … `ejercicio7.php`.
- **Archivos de la solución** (cada uno genera una página HTML completa):
  - <a :href="withBase('/soluciones/up5/p5.1-ejercicios-basicos/archivos/ejercicio1.php')" download><code>archivos/ejercicio1.php</code></a>: múltiplo de tres.
  - <a :href="withBase('/soluciones/up5/p5.1-ejercicios-basicos/archivos/ejercicio2.php')" download><code>archivos/ejercicio2.php</code></a>: calificación con texto.
  - <a :href="withBase('/soluciones/up5/p5.1-ejercicios-basicos/archivos/ejercicio3.php')" download><code>archivos/ejercicio3.php</code></a>: saludo según la hora.
  - <a :href="withBase('/soluciones/up5/p5.1-ejercicios-basicos/archivos/ejercicio4.php')" download><code>archivos/ejercicio4.php</code></a>: fila de números.
  - <a :href="withBase('/soluciones/up5/p5.1-ejercicios-basicos/archivos/ejercicio5.php')" download><code>archivos/ejercicio5.php</code></a>: tablas de multiplicar.
  - <a :href="withBase('/soluciones/up5/p5.1-ejercicios-basicos/archivos/ejercicio6.php')" download><code>archivos/ejercicio6.php</code></a>: lista de la compra.
  - <a :href="withBase('/soluciones/up5/p5.1-ejercicios-basicos/archivos/ejercicio7.php')" download><code>archivos/ejercicio7.php</code></a>: estadística de temperaturas.

Comprobado con PHP 8.3: los siete archivos pasan `php -l` y se ejecutan sin avisos. Para probarlos basta con copiarlos en `www` de AMPPS o `htdocs` de XAMPP, o ejecutar `php ejercicioN.php` y revisar el HTML que genera.

---

## Ejercicio 0. Los lenguajes de servidor

Tabla de referencia. Las cuotas son de W3Techs (*Usage statistics of server-side programming languages for websites*, consulta del 27/08/2026) y cambian a diario: lo que vale es el dato del día en que se consulte, con su fuente y su fecha. W3Techs mide el porcentaje **de los sitios cuyo lenguaje de servidor se conoce**, y un sitio puede usar varios.

| Lenguaje | Cómo se ejecuta en el servidor | *Framework* destacado | Dos sitios o aplicaciones que lo usan | Cuota (W3Techs) |
|:---------|:-------------------------------|:----------------------|:--------------------------------------|:---------------:|
| **PHP** | Interpretado. El servidor web pasa el script al intérprete (módulo de Apache o PHP-FPM), que lo ejecuta en cada petición y devuelve HTML. | Laravel (también Symfony) | Wikipedia (MediaWiki), WordPress.com | 70,2 % |
| **JavaScript (Node.js)** | El motor V8 ejecuta el código en un proceso que se queda en marcha y atiende las peticiones con un bucle de eventos. Suele ir detrás de Nginx. | Express (también Next.js) | PayPal, Netflix (capa web) | 7,2 % |
| **Java** | Se compila a *bytecode* y lo ejecuta la máquina virtual de Java dentro de un contenedor de *servlets* (Tomcat) o de una aplicación Spring Boot. | Spring | Netflix (servicios internos), LinkedIn | 5,5 % |
| **C# (ASP.NET)** | Se compila a código intermedio que ejecuta .NET, normalmente con IIS o con el servidor Kestrel. | ASP.NET Core | Stack Overflow, Microsoft.com | 4,2 % |
| **Python** | Interpretado. Un servidor de aplicaciones (Gunicorn, uWSGI) mantiene la aplicación cargada y recibe las peticiones del servidor web por WSGI o ASGI. | Django (también Flask) | Instagram, Pinterest | 1,2 % |

**Por qué PHP en el módulo (párrafo de referencia):** según W3Techs, PHP está detrás de algo más de siete de cada diez sitios web cuyo lenguaje de servidor se conoce, muy por encima del siguiente. Gran parte de esa cuota la aportan los gestores de contenidos que se implantan en el módulo (WordPress, Joomla, Drupal, Moodle y Nextcloud), todos escritos en PHP. Funciona en cualquier alojamiento compartido, se integra directamente con Apache y con el HTML, y no necesita compilar ni mantener un proceso propio. Para adaptar esos CMS (UP7) hay que saber leer y modificar PHP.

Los sitios de ejemplo son orientativos: vale cualquiera que se pueda justificar con una fuente.

---

## Ejercicios 1 a 7

### Qué comprobar en cada uno

| Ej. | Estructura de referencia | Casos de prueba | Resultado esperado |
|:---:|:-------------------------|:----------------|:-------------------|
| 1 | `if` con `$numero % 3 === 0` | 12 · 7 · 0 · −9 | múltiplo · no · múltiplo · múltiplo |
| 2 | Validación de rango con `if` + `match` (o `switch`) | 0, 4, 5, 6, 7, 8, 9, 10 · −1 · 11 | Insuficiente…Sobresaliente · aviso en rojo · aviso en rojo |
| 3 | `if/elseif/else` sobre `date('G')` | Forzar `$hora` a 5, 6, 13, 14, 20, 21 | noches · días · días · tardes · tardes · noches |
| 4 | `for` + operador ternario para la clase | 10 · 1 · 0 | 10 celdas con pares coloreados · 1 celda · sin tabla |
| 5 | `foreach` sobre `$tablas` + `for` anidado de 1 a 10 | `[3, 7]` · `[9]` | Dos tablas · una tabla |
| 6 | `foreach ($compra as $producto => $precio)` + acumulador | Datos del enunciado | Total **17,75 €** |
| 7 | `foreach` con suma, máxima y mínima | Datos de la solución | Media 19,1 °C (azul), máx. 22,4, mín. 16,9 |

### Detalles importantes

- **Ejercicio 2.** `match` compara con `===`: si la nota llegara como cadena (`"7"`) no encajaría en ningún brazo y lanzaría `UnhandledMatchError`. Por eso la solución valida antes el rango. Con `switch`, que compara con `==`, no pasa.
- **Ejercicio 3.** Sin `date_default_timezone_set('Europe/Madrid')`, o sin `date.timezone` en `php.ini`, la hora sale en UTC y el saludo cambia una o dos horas antes. El formato pedido se consigue con `date('d/m/Y – H:i')`. `G` da la hora sin cero delante y `H` con él.
- **Ejercicio 6.** El formato `1,10 €` necesita `number_format($precio, 2, ',', '.')`, que el vídeo de la unidad no explica: vale cualquier solución que dé el formato pedido, por ejemplo con `str_replace('.', ',', sprintf('%.2f', $precio))`.
- **Ejercicio 7.** La máxima y la mínima deben empezar con el **primer valor** del array. Empezar en 0 da una mínima errónea si todas las temperaturas son positivas, y una máxima errónea si son negativas. No se pueden usar `max`, `min` ni `array_sum`. `count()` sí está permitido.
- En todos: el código PHP no debe verse en el navegador (archivo con extensión `.php` y servido por Apache, no abierto con doble clic) y la página generada debe ser HTML completo (`<!DOCTYPE html>`, `<html lang>`, `<head>` con `charset`).
