# 🚀 Sistema de Tabs Dinámico para Servicios (HU-001)

Solución técnica modular implementada como un **Tema Hijo (Child Theme) nativo para Divi 4**, cumpliendo con las buenas prácticas de desarrollo en WordPress, asegurando la persistencia de los cambios ante actualizaciones del tema padre.

## 📁 Estructura del Entregable

El repositorio contiene exclusivamente los archivos modificados del Child Theme:
* `style.css`: Contiene el encabezado de herencia requerido por WordPress (`Template: Divi`), los estilos del componente y las adaptaciones responsivas.
* `functions.php`: Registro del Custom Post Type, lógica del Shortcode dinámico e inyección segura de scripts.
* `README.md`: Documentación técnica.

## 🛠️ Arquitectura Elegida

* **Backend Centralizado:** Registro de un Custom Post Type (`tab_servicio`) integrado por completo con la API REST de WordPress. Esto permite que el administrador o cliente final gestione los contenidos utilizando el editor nativo de bloques (Gutenberg) de manera modular e independiente, delegando en el core de WordPress la maquetación de textos complejos y rejillas de galerías.
* **Procesamiento Dinámico:** Renderizado del componente mediante un Shortcode exclusivo (`[sistema_tabs]`). El contenido guardado en la base de datos se expone aplicando el filtro `the_content` nativo para garantizar la correcta ejecución de estilos y estructuras de bloques avanzados.

## ⚡ Decisiones Técnicas y Optimización

* **Cero Dependencias (Vanilla JS):** Siguiendo el requerimiento estricto de optimización, la interactividad de navegación no depende de ninguna biblioteca externa pesada (como jQuery UI). Se implementó un script nativo utilizando **delegación de eventos** (`document.addEventListener('click')`), garantizando un tiempo de interactividad óptimo y una ejecución tolerante a retardos de carga en el DOM por parte de constructores visuales.
* **Transiciones por Hardware (CSS Keyframes):** El efecto visual de desvanecimiento (*fade-in* junto con un micro-desplazamiento vertical) está programado íntegramente por CSS mediante reglas `@keyframes`, delegando la animación al procesador gráfico (GPU) para fluidez absoluta.
* **Breakout Responsivo Móvil:** En vistas táctiles, el contenedor rompe con márgenes negativos la caja contenedora estándar de la sección para extenderse de borde a borde (*Edge-to-Edge*), transformando el tabbar en un contenedor horizontal fluido con scroll por gestos de arrastre nativos (`-webkit-overflow-scrolling: touch`).

## 💾 Instalación
1. Comprimir los archivos en un `.zip` o clonar este repositorio dentro de `wp-content/themes/divi-child/`.
2. Activar el tema **Divi Child** desde el panel de apariencia de WordPress.
3. Utilizar el shortcode `[sistema_tabs]` en cualquier sección o módulo de código de Divi.