# 🧱 OrbisTask – Gestor de Tareas con Roles (PHP MVC)

**OrbisTask** es una herramienta web para gestionar tareas con control de usuarios. Desarrollada en **PHP puro** bajo el patrón **MVC**, ofrece una experiencia clara, segura y adaptable para equipos pequeños o uso personal.

---

##  Características principales

-  Autenticación con sesiones y control de acceso por rol (`admin`, `usuario`)
-  CRUD completo de tareas con validación
-  Panel de administración para gestión de usuarios (solo admin)
-  Interfaz responsiva con Bootstrap
-  Seguridad básica: validación de entrada, protección contra inyecciones SQL y XSS

---


##  Estructura del proyecto

/OrbisTask
│
├── /app
│   ├── /controllers       → Controladores: gestionan la lógica entre vistas y modelos
│   │     └── TaskController.php
│   │     └── UserController.php
│   │     └── AuthController.php
│   │
│   ├── /models            → Modelos: interactúan con la base de datos
│   │     └── Task.php
│   │     └── User.php
│   │
│   ├── /views             → Vistas: plantillas HTML con Bootstrap
│         └── /tasks/
│         └── /users/
│         └── /auth/
│         └── layout.php   → Plantilla base
│
├── /config
│   └── database.php       → Configuración de conexión PDO a MySQL
│
├── /public
│   └── index.php          → Punto de entrada del sistema (ruteo inicial)
│   └── /assets/           → CSS, JS, imágenes
│
├── /sql
│   └── database.sql       → Script para crear tablas y datos iniciales
│
└── README.md              → Documentación del proyecto
---


## Instalación

1. Clona el repositorio:
   ```bash
   git clone https://github.com/tuusuario/orbistask.git

2. Configura la base de datos en /config/database.php

3. Importa el archivo database.sql en tu servidor MySQL

4. Asegúrate de tener PHP ≥ 7.4 y un servidor local (XAMPP, Laragon, etc.)

5.  Accede desde tu navegador a http://localhost/orbistask/public




