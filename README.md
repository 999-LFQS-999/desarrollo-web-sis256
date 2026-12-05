<div align="center">

<img src="https://capsule-render.vercel.app/api?type=waving&color=0:0F172A,50:0284C7,100:2563EB&height=200&section=header&text=Desarrollo%20Web%20SIS-256&fontSize=42&fontColor=F8FAFC&desc=HTML5%2C%20CSS3%2C%20JavaScript%20Fetch%20API%20%28AJAX%29%2C%20PHP%208%20%2B%20MySQL&descSize=16&descColor=DBEAFE" width="100%" />

# 🌐 Desarrollo Web — SIS-256 (USFX · 01-2026)

[![PHP](https://img.shields.io/badge/Backend-PHP%208%20%28mysqli::prepare%29-777BB4?logo=php&logoColor=white&style=for-the-badge)](https://www.php.net/) [![MySQL](https://img.shields.io/badge/Database-MySQL-4479A1?logo=mysql&logoColor=white&style=for-the-badge)](https://www.mysql.com/) [![JavaScript](https://img.shields.io/badge/Frontend-Vanilla%20JS%20Fetch%20AJAX-F7DF1E?logo=javascript&logoColor=black&style=for-the-badge)](https://developer.mozilla.org/) [![HTML5](https://img.shields.io/badge/Markup-HTML5%20%2B%20CSS3-E34F26?logo=html5&logoColor=white&style=for-the-badge)](#estructura-del-repositorio)

</div>

---

### 🌟 Resumen Ejecutivo & Fundamentos Full-Stack

Repositorio académico limpio de **Desarrollo Web (SIS-256 · USFX)** con la progresión completa desde maquetación semántica y DOM hasta aplicaciones cliente-servidor con **PHP 8 (`mysqli::prepare`)**, sesiones/roles en **MySQL** y actualizaciones asíncronas sin recarga mediante **JavaScript `Fetch API` (AJAX)**.

---

## 🏛️ Arquitectura Web de los Proyectos Principales

```mermaid
flowchart LR
    UI["Navegador (HTML5 + CSS3 + JS Fetch AJAX)"] -->|Peticiones HTTP / JSON| PHP["PHP 8 (Validación de Sesión + mysqli::prepare)"]
    PHP -->|SQL Parametrizado| DB1[("bd_veterinaria26.sql (Lab 3: CRUD + Roles)")]
    PHP -->|SQL Parametrizado| DB2[("bd_recetas.sql (Tarea 6: Catálogo + Imágenes)")]

    classDef ui fill:#1E293B,stroke:#38BDF8,stroke-width:2px,color:#F1F5F9;
    classDef php fill:#311042,stroke:#EC4899,stroke-width:2px,color:#F1F5F9;
    classDef db fill:#064E3B,stroke:#10B981,stroke-width:2px,color:#F1F5F9;

    class UI ui;
    class PHP php;
    class DB1,DB2 db;
```

---

## 📂 Estructura del Repositorio

```text
desarrollo-web-sis256/
├── ejercicios-en-clases/            # Estructuras (pilas, tablas, palabras cruzadas) + JS DOM
├── laboratorios/
│   ├── laboratorio_1/               # Maquetación HTML5 y CSS3
│   ├── laboratorio_2/               # Formularios y reportes en PHP
│   ├── laboratorio_3/               # ⭐ CRUD Veterinaria (PHP + MySQL + Sesiones/Roles)
│   └── laboratorio_4/               # JavaScript: DOM, eventos y validación
└── tareas/
    ├── ejercicios_del_parcial/      # 13 ejercicios integrados (menú, cola, Fibonacci, etc.)
    ├── tarea_1/ .. tarea_5/         # Evolución progresiva HTML5 + CSS3
    └── tarea_6/                     # ⭐ Gestor de Recetas con AJAX fetch.js + PHP/MySQL
```

---

## ⭐ Mini-Proyectos Destacados

| Proyecto | Ruta | Stack y Capacidades |
| :--- | :--- | :--- |
| **CRUD Veterinaria** | `laboratorios/laboratorio_3/` | PHP 8 + MySQL (`bd_veterinaria26.sql`), autenticación con niveles (`validar_sesion.php`), sentencias preparadas y reporte por especies (`reporte_especies.php`). |
| **Gestor de Recetas AJAX** | `tareas/tarea_6/` | PHP 8 + MySQL (`bd_recetas.sql`) + `fetch.js`, carga asíncrona de catálogo/galería, temas dinámicos y subida de fotografías. |

---

## 🚀 Ejecución Local (XAMPP / Laragon)

1. Copia el repositorio dentro de `htdocs/` (XAMPP) o `www/` (Laragon) e inicia **Apache** y **MySQL**.
2. Importa `laboratorios/laboratorio_3/bd_veterinaria26.sql` y `tareas/tarea_6/bd_recetas.sql` en phpMyAdmin.
3. Abre `http://localhost/desarrollo-web-sis256/`.
