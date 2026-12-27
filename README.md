# TFG – Videoclub Virtual (PHP + Java + TMDb)

Proyecto desarrollado como **Trabajo Fin de Grado en Desarrollo de Aplicaciones Web**.
Consiste en el diseño e implementación de un **videoclub virtual** que permite la gestión de usuarios, catálogo audiovisual y consumo de información externa mediante la API de **TheMovieDB (TMDb)**.

> **Nota académica:** Este repositorio se conserva como proyecto histórico de TFG con fines educativos y de archivo. **No está pensado para producción** sin refactorizar previamente la capa de autenticación y acceso a datos (consultas preparadas, sesiones PHP, escape de salida HTML y hashing de contraseñas con `password_hash`).

---

## Descripción general

El sistema ofrece una aplicación web para la gestión de un videoclub, incluyendo:

- Gestión de usuarios y administradores
- Catálogo de películas
- Registro de películas vistas
- Enriquecimiento de datos audiovisuales mediante una API externa

El proyecto combina **PHP y Java**, separando responsabilidades y simulando una arquitectura backend realista.

---

## Tecnologías utilizadas

- **PHP** – Aplicación web y lógica de negocio
- **Java** – Módulos/servicios backend
- **MySQL / MariaDB** – Persistencia de datos
- **TheMovieDB (TMDb) API** – Información audiovisual
- **HTML / CSS** – Interfaz básica

---

## Arquitectura

- **Frontend / Web**: PHP
- **Backend**: Java + PHP (según funcionalidad)
- **Base de datos**: esquema relacional incluido
- **API externa**: TMDb para obtención de información de películas

La base de datos se proporciona únicamente como **estructura (schema)**, sin datos reales.

---

## Seguridad y configuración

### 🔐 Gestión de credenciales

Este repositorio **NO incluye datos sensibles**.

Las credenciales y claves se gestionan mediante **variables de entorno**, siguiendo buenas prácticas básicas de seguridad:

- Credenciales de base de datos
- API key de TheMovieDB

Se incluye un archivo de ejemplo en `.env.example`.