# Alfa Business Group - Sistema de Gestión de Rendimiento (CRM)

¡Bienvenido al ecosistema tecnológico de **Alfa Business Group**! Este sistema es una plataforma CRM unificada y robusta construida con **Laravel 12**, **Tailwind CSS** y **MySQL**, diseñada para gestionar y potenciar el rendimiento comercial de asesores inmobiliarios, supervisores de equipo (Team Líderes) y la directiva global (Director).

---

## 🚀 Características Clave por Rol

### 💼 1. Módulo del Asesor
*   **Envío de Parte Diario:** Registro ágil de los 6 KPIs clave de rendimiento diario:
    1.  Visitas Realizadas.
    2.  Llamadas de Captación Realizadas.
    3.  Captaciones con Letrero.
    4.  Captaciones en Exclusiva.
    5.  Cierres Concretados.
    6.  Propiedades Subidas al Sistema (AlphaX).
*   **Seguridad y Validación Estricta:** 
    *   Campos 100% numéricos enteros (visitas, llamadas, captaciones, cierres, propiedades).
    *   **Registro Telefónico Obligatorio:** Si reporta más de 0 llamadas, el sistema exige ingresar exactamente la misma cantidad de números telefónicos contactados (separados por coma).
    *   **Inmutabilidad de Reportes:** Solo es editable el reporte del día en curso. Los reportes de fechas anteriores quedan estrictamente bloqueados.
*   **Visualización de Acumulado Semanal:** Seguimiento dinámico de metas.
*   **Semáforo de Captaciones:** Cálculo en tiempo real (Verde, Amarillo, Rojo) basado en los umbrales configurados por la dirección.

### 👑 2. Módulo de Team Líder (Monitoreo de Equipos)
*   **Panel de Monitoreo:** Visualización consolidada del equipo asignado.
*   **Reportes de Alerta:** Muestra quién reportó hoy y quién tiene pendiente el envío de su parte diario.
*   **Historial de Asesores:** Acceso rápido a auditorías detalladas e historial de KPIs con semaforización de cada miembro de su equipo.

### 📊 3. Módulo de Director (Control Total y Operaciones)
*   **Panel Directivo Global:** Métricas consolidadas de todas las sucursales (Equipetrol, Santa Cruz Central, etc.) con filtros dinámicos (Día, Semana, Mes o Rango Personalizado).
*   **Talent Profiling Automático:** Identificación automática de candidatos ideales para ascenso a Team Líder basándose en desempeños sobresalientes sostenidos (ej. >=8 captaciones o >=3 cierres semanales).
*   **Gestión Integral de Red (CRUD):** 
    *   Creación, edición y suspensión (activar/desactivar) de Asesores, Team Líderes y Directores.
    *   Creación y edición de Oficinas/Sucursales.
    *   Vinculación estructural: Asignar Team Líderes a Sucursales y Asesores a Equipos.
*   **Configuración Paramétrica de KPIs:** Control dinámico de las metas semanales y los porcentajes límites de los semáforos rojo y amarillo.
*   **Auditoría Histórica:** Tabla de reportes avanzada con visor de números llamados en popover y **exportación instantánea a Microsoft Excel (CSV compatible)** con codificación UTF-8 e inclusión de todos los filtros aplicados.

---

## 🛠️ Requisitos de Instalación

Asegúrate de contar con los siguientes elementos instalados en tu máquina local:
*   **PHP 8.2 o superior**
*   **Composer**
*   **Node.js & NPM**
*   **MySQL Server**

---

## 💻 Guía de Instalación Paso a Paso

### 1. Clonar el Repositorio
```bash
git clone https://github.com/jhuniorcanaza/Alfa-Business-Group.git
cd Alfa-Business-Group
```

### 2. Instalar Dependencias del Backend (PHP)
```bash
composer install
```

### 3. Instalar Dependencias del Frontend (JS/CSS)
```bash
npm install
```

### 4. Configurar el Archivo de Entorno
Copia el archivo de plantilla `.env.example` para crear tu `.env`:
```bash
cp .env.example .env
```
Abre el archivo `.env` recién creado y configura tus credenciales de base de datos MySQL, credenciales de WhatsApp Cloud API y Groq AI para automatizaciones futuras:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=alfa_pre_crm
DB_USERNAME=root
DB_PASSWORD=tu_contraseña
```

### 5. Generar la Clave de la Aplicación
```bash
php artisan key:generate
```

### 6. Ejecutar Migraciones y Poblado de Datos (Seeders)
Ejecuta las migraciones estructurales y crea los usuarios iniciales de demostración:
```bash
php artisan migrate --seed
```

> **Nota Alternativa:** Si prefieres importar la base de datos manualmente a través de consola o herramienta gráfica, puedes utilizar el volcado SQL localizado en:
> `database/basedeDatos.sql`

---

## ⚡ Ejecución del Proyecto en Desarrollo

Para ejecutar y compilar el proyecto localmente en tiempo real, debes abrir **dos terminales diferentes** y ejecutar los siguientes comandos de forma simultánea:

### **Terminal 1: Servidor Backend de Laravel**
```bash
php artisan serve
```
*Esto iniciará la aplicación en `http://127.0.0.1:8000`.*

### **Terminal 2: Servidor Frontend de Vite**
```bash
npm run dev
```
*Esto compilará los estilos CSS con Tailwind y scripts JS en tiempo real.*

---

## 🔐 Cuentas de Acceso de Prueba (Demo)

El sistema viene pre-poblado con los siguientes usuarios de demostración para pruebas rápidas:

| Rol | Correo Electrónico | Contraseña |
|---|---|---|
| **Director** | `director@alfa.com` | `password` |
| **Team Líder** | `lider@alfa.com` | `password` |
| **Asesor** | `asesor@alfa.com` | `password` |

---

## 📁 Tecnologías Utilizadas

*   **Framework principal:** Laravel 12
*   **Frontend Engine:** Vite 6 + Tailwind CSS
*   **Base de Datos:** MySQL (Motores InnoDB robustos con llaves foráneas para mantener integridad referencial completa)
*   **Integración Multicanal:** Meta WhatsApp Cloud API Cloud Service + Llama 3 AI (Groq API) configurada para procesamiento de reportes autónomos en segundo plano.

---
*Desarrollado para Alfa Business Group. Todos los derechos reservados. 🚀*
