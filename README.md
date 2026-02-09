# 🐚 PHP-Shell

[![PHP Version](https://img.shields.io/badge/PHP-8.x-777bb4.svg?style=flat-square&logo=php)](https://www.php.net/)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952b3.svg?style=flat-square&logo=bootstrap)](https://getbootstrap.com/)
[![License](https://img.shields.io/badge/License-MIT-green.svg?style=flat-square)](LICENSE)

Documentación técnica y operativa para **PHP-Shell**, una terminal web funcional diseñada para entornos de CTF con una interfaz moderna y estilizada.

---

## 1. 📋 Resumen del Proyecto

Este proyecto es una **Web Shell** moderna basada en PHP. Permite la ejecución remota de comandos en el servidor a través de una interfaz web estilizada, manteniendo el estado del directorio actual (`cwd`) y el historial de comandos mediante sesiones de PHP.

### 🚀 Características Principales:
*   **🎨 Interfaz UpdateUI:** Diseño limpio con tarjetas, sombras y bordes redondeados.
*   **🌓 Modo Oscuro:** Soporte nativo de Bootstrap 5.3 que se adapta a la preferencia del sistema.
*   **💾 Persistencia:** Uso de `session_start()` para mantener el historial y el directorio de trabajo.
*   **🔍 Captura de Salida:** Muestra tanto el `stdout` como el `stderr` de los comandos ejecutados.
*   **🛠️ Comandos Especiales:**
    *   `cd <ruta>`: Cambia de directorio de forma persistente.
    *   `clear`: Reinicia el historial de la sesión.

---

## 2. ⚙️ Instalación y Ejecución

Al ser un script único de PHP, su despliegue es sumamente sencillo.

### Requisitos:
*   Servidor web (Apache, Nginx, etc.) con PHP habilitado.
*   Permisos de ejecución para funciones como `shell_exec`.

### Ejecución Local:
1.  Navegá al directorio del proyecto:
    ```bash
    cd PHP-Shell
    ```
2.  Iniciá el servidor embebido de PHP:
    ```bash
    php -S localhost:8000
    ```
3.  Abrí tu navegador en `http://localhost:8000/shell.php`.

---

## 🛠️ Arquitectura y Funcionamiento

El proyecto implementa el estándar **UpdateUI**:
*   **Sesión:** Se utiliza `$_SESSION` para persistir el historial (`$_SESSION['history']`) y el directorio de trabajo (`$_SESSION['current_dir']`).
*   **Ejecución:** Los comandos se ejecutan mediante `shell_exec($command . ' 2>&1')`.
*   **Interactividad:** JavaScript para autoscroll y gestión automática del foco en el input.

---

## 📽️ Créditos y Comunidad

Este proyecto fue desarrollado por **Juan Gabriel Maioli** (Artes Oscuras).

*   **📺 YouTube:** [Suscribite a Artes Oscuras](https://www.youtube.com/@artes_oscuras)
*   **⚠️ Advertencia:** Esta herramienta es para fines educativos y de seguridad. **No** la utilices en servidores productivos sin la debida autorización.

---

## 📂 Estructura de Archivos

*   `shell.php`: Archivo principal (Lógica + Frontend).
*   `README.md`: Documentación del proyecto.
*   `GEMINI.md`: Guía de contexto para el asistente.
*   `.gitignore`: Archivos ignorados por Git.
