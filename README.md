# 🌐 Desarrollo Web — SIS-256 (USFX · 01-2026)

Repositorio académico con el avance completo de la asignatura **Desarrollo Web (SIS-256)** de 5.º semestre de **Ingeniería en Ciencias de la Computación (USFX)** — estructurado de forma limpia, ligera y multiplataforma.

- **Estudiante:** Luis Fernando Quispe Sullca
- **Stack cubierto:** `HTML5`, `CSS3`, `JavaScript (DOM & Fetch API)`, `PHP 8`, `MySQL`

---

## 📂 Estructura del Repositorio

```text
desarrollo-web-sis256/
├── ejercicios-en-clases/
│   ├── ejercicio_1/                   # Formularios HTML y tablas dinámicas en PHP
│   ├── ejercicio_2/                   # Pila (Stack) en PHP con sesiones/formularios
│   ├── ejercicio_3_formulario_y_dia/  # Lógica condicional con formularios
│   ├── ejercicio_4_tabla_intercalado/ # Generación de tablas con estilos alternados
│   ├── ejercicio_4_js_06_05_26/       # 5 ejercicios prácticos en JavaScript
│   └── ejercicio_5_palabras_cruzadas/ # Cruce de palabras en matriz PHP
├── laboratorios/
│   ├── laboratorio_1/                 # Maquetación HTML5 y CSS3 (presentación y tienda)
│   ├── laboratorio_2/                 # Formularios, catálogo y reportes en PHP
│   ├── laboratorio_3/                 # ⭐ CRUD Veterinaria (PHP + MySQL + Sesiones/Roles)
│   └── laboratorio_4/                 # JavaScript: DOM, eventos, arrays/objetos y validación
└── tareas/
    ├── ejercicios_del_parcial/        # 13 ejercicios integrados (menú general, cola, Fibonacci, etc.)
    ├── tarea_1/ .. tarea_5/           # Evolución progresiva de sitio personal (HTML5 + CSS3)
    └── tarea_6/                       # ⭐ App Web de Recetas (PHP + MySQL + AJAX fetch.js)
```

> **Nota sobre multimedia:** Los videos `.mp4` y fotos crudas pesadas usadas localmente durante las prácticas (`tarea_1` a `tarea_5` y pruebas de subida en `tarea_6/images/`) fueron excluidos del historial Git para mantener el repositorio liviano y portable (`< 1 MB`).

---

## ⭐ Mini-Proyectos Destacados del Curso

### 1. Sistema CRUD de Veterinaria (`laboratorios/laboratorio_3/`)
- **Tecnologías:** PHP, MySQL (`bd_veterinaria26.sql`), HTML/CSS.
- **Funcionalidades:** Autenticación de usuarios con sesiones y control de niveles (`validar_sesion.php`), alta/baja/edición/listado de registros con sentencias preparadas (`mysqli::prepare`) y reporte agrupado por especies (`reporte_especies.php`).

### 2. Gestor de Recetas con AJAX (`tareas/tarea_6/`)
- **Tecnologías:** PHP, MySQL (`bd_recetas.sql`), JavaScript (`fetch.js`), CSS3.
- **Funcionalidades:** Carga asíncrona de catálogo y galería mediante `Fetch API`, cambio dinámico de temas, subida de fotografías de recetas y persistencia en MySQL con sentencias preparadas.

---

## 🚀 Cómo ejecutar los módulos PHP + MySQL localmente

1. Copia el repositorio en el directorio raíz de tu servidor local (ej. `htdocs/` en XAMPP o `www/` en Laragon).
2. Inicia **Apache** y **MySQL**.
3. Importa el script SQL correspondiente en phpMyAdmin:
   - `laboratorios/laboratorio_3/bd_veterinaria26.sql`
   - `tareas/tarea_6/bd_recetas.sql`
4. Ajusta credenciales en `conexion.php` si tu MySQL usa usuario/contraseña distintos a los valores locales por defecto y abre el proyecto en `http://localhost/desarrollo-web-sis256/`.
