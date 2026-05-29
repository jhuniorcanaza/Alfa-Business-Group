# 📋 Módulo de Trabajo: Unificación Estética del Menú Responsivo y Remoción de Duplicidades

**Asignado a:** Roger Rojas (@rojasroger)
**Estatus:** Asignado / En Progreso 🚀

---

## 🎯 Objetivo de la Tarea

Optimizar la experiencia de usuario (UX/UI) en dispositivos móviles consolidadizando el menú de navegación y eliminando elementos visuales redundantes. Actualmente, al visualizar la aplicación en un celular se perciben múltiples barras y menús, además de mostrarse dos logotipos corporativos idénticos al mismo tiempo.

---

## 🔍 Detalles del Problema & Solución

### 1. ⚠️ Redundancia de Logos (Doble Logo en Móvil)
*   **Problema:** Al abrir el menú lateral (hamburguesa) en modo móvil, se muestra el logo "Alfa" en la barra fija de arriba y vuelve a aparecer otro logo grande "Alfa Business" dentro del cajón deslizante. Esto satura visualmente la pantalla.
*   **Solución:** Eliminar el logo del interior del cajón móvil desplegable, o bien simplificar la cabecera móvil para que la marca se lea de forma unificada y limpia una sola vez en el menú.

### 2. 📱 Menús Superpuestos (Sensación de 3 menús)
*   **Problema:** En móviles conviven:
    1.  La barra de navegación móvil (superior fija).
    2.  El panel deslizante (drawer que sale de la izquierda).
    3.  Las pestañas internas de navegación de la página (ej. las 4 pestañas de Director o las de Asesor).
*   **Solución:** Integrar y unificar estilos. Asegurar que las pestañas internas del panel (ej. las de dirección) en pantallas pequeñas se adapten con un scroll horizontal fluido (`overflow-x-auto` con scrollbar oculto) o se transformen en un menú desplegable (`<select>`) elegante en pantallas muy pequeñas, evitando que las opciones queden apretadas.

---

## 🛠️ Archivos a Modificar

Deberás trabajar principalmente en el siguiente archivo del sistema de plantillas Blade:
1.  **`resources/views/components/dashboard-layout.blade.php`**
    *   Aquí está definida la estructura de la barra móvil (`HEADER MÓVIL`), el cajón deslizante (`SIDEBAR MÓVIL`) y el menú lateral de escritorio (`SIDEBAR DESKTOP`).
    *   Deberás inspeccionar las líneas del `SIDEBAR MÓVIL` y retirar el bloque del logo duplicado, ajustando el espaciado superior (`padding-top`) para que la información del usuario no quede cortada por la barra superior fija.

---

## ✅ Criterios de Aceptación (Definición de "Terminado")

Para dar por aprobada esta tarea, se debe verificar en el navegador (usando la vista de dispositivo móvil del Inspector de Chrome/Firefox) que:
*   [ ] **Un solo Logo:** Al abrir el cajón móvil, no se duplican marcas visuales.
*   [ ] **Cierre de Menú Limpio:** El botón hamburguesa y el tap exterior de cierre funcionan de forma fluida.
*   [ ] **Pestañas Adaptables:** Las pestañas de "Panel Consolidado", "Auditoría de Reportes", etc., no se enciman ni se rompen en pantallas pequeñas (por ejemplo, en un iPhone SE o Galaxy S20).
*   [ ] **Consistencia de Estilos:** Se mantienen las clases nativas de Tailwind CSS (`indigo-600`, `slate-500`, tipografía Figtree) sin dañar la navegación en computadoras de escritorio.

---

## 🚀 Flujo de Trabajo Recomendado para Roger

1.  Asegúrate de estar trabajando en esta rama (`rojasroger`).
2.  Levanta tu entorno local con `php artisan serve` y `npm run dev`.
3.  Realiza los cambios visuales correspondientes en `dashboard-layout.blade.php`.
4.  Prueba el resultado en tu teléfono celular o simulando dispositivos en tu navegador.
5.  Realiza un commit con tus cambios:
    ```bash
    git add resources/views/components/dashboard-layout.blade.php
    git commit -m "style: unificar cabecera movil y remover logotipo duplicado"
    ```
6.  Sube la rama a GitHub:
    ```bash
    git push origin rojasroger
    ```
7.  Abre un **Pull Request (PR)** hacia la rama `main` en el repositorio para que sea revisado por la dirección.
