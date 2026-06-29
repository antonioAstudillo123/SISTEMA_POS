# POS - Sistema de Punto de Venta e Inventario

Sistema de Punto de Venta (POS) desarrollado como proyecto de portafolio, enfocado en la gestión de inventario, ventas y procesos administrativos para pequeñas y medianas empresas (PyMEs).

> ⚠️ Proyecto en desarrollo. La funcionalidad y documentación continúan evolucionando.

## 🚀 Características

### 📦 Gestión de Inventario

* Registro de entradas de inventario.
* Registro de salidas de inventario.
* Ajustes de inventario mediante conteos físicos.
* Historial de movimientos.
* Alertas de stock bajo.
* Consulta de inventario actual.

### 🛒 Gestión de Ventas

* Registro de ventas.
* Gestión de pedidos.
* Consulta de historial de ventas.
* Actualización automática de inventario.

### 👥 Administración

* Gestión de usuarios.
* Gestión de roles y permisos.
* Protección de rutas mediante permisos.
* Bitácora de actividades administrativas.

### 📊 Reportes y Estadísticas

* Reportes de ventas.
* Reportes de inventario.
* Indicadores y métricas operativas.

---

## 🏗️ Arquitectura

El proyecto sigue una arquitectura basada en:

* Casos de Uso (Use Cases)
* DTOs (Data Transfer Objects)
* Servicios de Dominio
* Repositorios
* Principios SOLID
* Responsabilidades separadas por capas

---

## 🛠️ Tecnologías Utilizadas

### Backend

* PHP 8.x
* Laravel 12
* MySQL

### Frontend

* Livewire
* Alpine.js
* Tailwind CSS
* TallStackUI

### Herramientas

* PHPUnit / Pest
* Git
* Composer
* NPM

---

## 📂 Módulos del Sistema

| Módulo              | Estado           |
| ------------------- | ---------------- |
| Inventario          | 🚧 En desarrollo |
| Ventas              | 🚧 En desarrollo |
| Reportes            | 🚧 En desarrollo |
| Usuarios y Permisos | 🚧 En desarrollo |

---

## ⚙️ Instalación

Clonar el repositorio:

```bash
git clone https://github.com/tu-usuario/tu-repositorio.git
```

Entrar al proyecto:

```bash
cd nombre-del-proyecto
```

Instalar dependencias:

```bash
composer install
npm install
```

Crear el archivo de entorno:

```bash
cp .env.example .env
```

Generar la llave de la aplicación:

```bash
php artisan key:generate
```

Configurar las variables de entorno y ejecutar las migraciones:

```bash
php artisan migrate --seed
```

Compilar assets:

```bash
npm run dev
```

Levantar el servidor:

```bash
php artisan serve
```

---

## 🧪 Ejecutar pruebas

```bash
php artisan test
```

o

```bash
php artisan test --filter NombreDelTest
```

---

## 📸 Capturas

> Próximamente.

---

## 🎯 Objetivos del Proyecto

* Aplicar buenas prácticas de desarrollo.
* Simular procesos reales de una PyME.
* Fortalecer conocimientos en Laravel y arquitectura de software.
* Construir un proyecto de portafolio orientado al desarrollo backend.

---

## 📌 Estado Actual

Actualmente el proyecto se encuentra en su primera versión (v1) y continúa en desarrollo.

Las próximas funcionalidades incluyen:

* Finalización del módulo de reportes.
* Mejoras en permisos y seguridad.
* Optimización de la experiencia de usuario.
* Despliegue en producción.

---

## 👨‍💻 Autor

**Antonio Astudillo**

Desarrollador Backend enfocado en PHP, Laravel y MySQL.

LinkedIn: Próximamente
Portafolio: Próximamente
