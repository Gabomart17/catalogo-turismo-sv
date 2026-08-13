# 🇸🇻 Catálogo Turístico de El Salvador

Aplicación web desarrollada en **Laravel** siguiendo el patrón arquitectónico **MVC** (Modelo-Vista-Controlador). Permite explorar destinos turísticos de El Salvador, ver el detalle de cada uno, y enviar un formulario de contacto para solicitar más información.

Proyecto realizado como tarea evaluada para **[nombre de tu academia/curso]** — Implementación del Patrón MVC: Mapeo del Ciclo de Vida de una Petición y Flujo de Datos en Laravel.

## 🧰 Tecnologías

- Laravel 13
- PHP 8.3
- Blade (motor de plantillas)
- Docker y Docker Compose
- Datos de prueba en formato JSON (sin base de datos)

## 🚀 Instalación

El proyecto está completamente dockerizado — no necesitás instalar PHP, Composer ni Laravel en tu máquina, solo **Docker Desktop**.

1. Cloná el repositorio:

```bash
   git clone https://github.com/Gabomart17/catalogo-turismo-sv.git
   cd catalogo-turismo-sv
```

2. Construí la imagen de Docker:

```bash
   docker compose build
```

3. Levantá el contenedor:

```bash
   docker compose up
```

4. Abrí en el navegador:
   http://localhost:8000/lugares

> Nota: el proyecto ya viene con las dependencias de Laravel (`vendor/`) instaladas dentro del repositorio, así que no es necesario correr `composer install` por separado.

## 🧭 Rutas disponibles

| Ruta            | Método | Descripción                               |
| --------------- | ------ | ----------------------------------------- |
| `/lugares`      | GET    | Lista todos los lugares turísticos        |
| `/lugares/{id}` | GET    | Muestra el detalle de un lugar específico |
| `/contacto`     | GET    | Muestra el formulario de contacto         |
| `/contacto`     | POST   | Procesa el envío del formulario           |

## 🏗️ Flujo MVC implementado

La aplicación sigue el ciclo de vida estándar de una petición HTTP en Laravel:

Navegador → Request → Router (routes/web.php) → Controller (LugarController)
→ Model (Lugar) → Controller → View (Blade) → Response → Navegador

**Modelo (`app/Models/Lugar.php`)**
En lugar de usar Eloquent con base de datos, el modelo lee y filtra los datos directamente desde un archivo JSON (`storage/app/data/lugares.json`) mediante los métodos `all()` (lista completa) y `find($id)` (búsqueda por id). Esto mantiene la responsabilidad del modelo enfocada solo en el acceso a datos, sin importar el origen.

**Controlador (`app/Http/Controllers/LugarController.php`)**
Coordina las peticiones: solicita los datos al Modelo, valida casos como "lugar no encontrado" (`abort(404)`), procesa los datos del formulario de contacto (`Request`), y decide qué Vista renderizar con qué datos.

**Vistas (`resources/views/lugares/*.blade.php`)**

- `index.blade.php`: listado de lugares en tarjetas.
- `show.blade.php`: detalle de un lugar.
- `contacto.blade.php`: formulario de contacto.
- `contacto-confirmacion.blade.php`: confirmación tras el envío.

**Rutas (`routes/web.php`)**
Define qué URL y método HTTP dispara qué método del controlador, incluyendo el parámetro dinámico `{id}` para el detalle de cada lugar.

## 📂 Datos de prueba

El archivo `storage/app/data/lugares.json` contiene los lugares turísticos usados como fuente de datos, cada uno con: `id`, `titulo`, `departamento`, `categoria`, `precio`, `descripcion` e `imagen`.

## 📸 Capturas de pantalla

### Listado de lugares

![Catalogo](image.png)

### Detalle de un lugar

![Descripcion](image-1.png)

### Formulario de contacto

![Reserva](image-2.png)
![Comprobantre](image-3.png)
