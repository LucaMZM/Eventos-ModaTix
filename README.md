# ModaTix - Eventos de moda

![PHP](https://img.shields.io/badge/PHP-MVC-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-Database-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-Frontend-F7DF1E?style=for-the-badge&logo=javascript&logoColor=111)
![Leaflet](https://img.shields.io/badge/Leaflet-Maps-199900?style=for-the-badge&logo=leaflet&logoColor=white)
![Swiper](https://img.shields.io/badge/Swiper-Carousels-6332F6?style=for-the-badge&logo=swiper&logoColor=white)
[![All Rights Reserved](https://img.shields.io/badge/License-All_Rights_Reserved-344966)](LICENSE)

ModaTix es una aplicacion web para descubrir, filtrar y consultar eventos de moda en distintas ciudades. El proyecto combina una arquitectura PHP MVC con una base de datos MySQL relacional, componentes dinamicos en JavaScript, mapas interactivos con Leaflet y carruseles visuales con Swiper.

La app esta pensada como una experiencia de agenda y shop de eventos: desde el home se pueden explorar eventos destacados, ciudades, marcas, modelos y eventos populares; desde el shop se pueden aplicar filtros dependientes, ordenar resultados, ver eventos en mapa, abrir detalles completos y descubrir eventos relacionados.

## Despliegue con Docker

### Requisitos previos

Instala **Git** y **Docker Compose v2**, disponible con Docker Desktop o como complemento de Docker Engine. PHP y MySQL se ejecutan en los contenedores. Puedes prescindir de instalar PHP, MySQL y XAMPP en tu equipo. Las imágenes son públicas y se descargan sin iniciar sesión en GitHub.

### Puesta en marcha con las imágenes publicadas

```bash
git clone https://github.com/LucaMZM/Eventos-ModaTix.git
cd Eventos-ModaTix
cp .env.example .env
docker compose pull
docker compose up -d --no-build
docker compose ps
```

1. `git clone` descarga el repositorio en tu equipo.
2. `cd Eventos-ModaTix` entra en la carpeta del proyecto.
3. `cp .env.example .env` copia la configuración local de ejemplo. En PowerShell, usa `Copy-Item .env.example .env`.
4. `docker compose pull` descarga de GHCR las imágenes de la aplicación y la base de datos para tu arquitectura (AMD64 o ARM64).
5. `docker compose up -d --no-build` inicia los servicios en segundo plano usando las imágenes descargadas.
6. `docker compose ps` muestra el estado de los servicios.

Cuando MySQL termine de cargar los datos y Apache arranque, la aplicación estará disponible en [http://localhost:8080](http://localhost:8080). En **Shop**, filtra por Valencia y abre un evento para ver su galería. Las imágenes remotas, los mapas y las bibliotecas de los CDN requieren conexión a Internet.

El archivo `.env.example` incluye credenciales de demostración listas para ejecutar la práctica en local. Son públicas y no son adecuadas para producción.

### Detener, volver a arrancar y consultar los logs

Ejecuta estos comandos desde la carpeta del proyecto.

- `docker compose down` detiene y elimina los contenedores del proyecto y conserva los datos de MySQL.
- `docker compose up -d --no-build` vuelve a arrancar el proyecto en segundo plano.
- `docker compose logs app db` muestra los registros de la aplicación y de MySQL.

### Cómo se conectan los dos servicios

- `app` usa PHP 8.4 con Apache y `pdo_mysql`. El puerto 8080 del equipo apunta al puerto 80 de Apache.
- `db` usa MySQL 8.4. PHP usa `db` como nombre de host en la red privada que crea Compose. El puerto de MySQL queda dentro de Docker.
- El healthcheck consulta la tabla `events` por TCP con el usuario de la aplicación. Compose arranca `app` cuando `db` llega a `healthy`.
- El volumen `mysql_data` conserva la base al ejecutar `docker compose down`. Al arrancar de nuevo, MySQL reutiliza los datos y las credenciales creadas en el primer inicio.

### Construir desde el código

Tras clonar el repositorio y copiar la plantilla a `.env`, puedes construir las imágenes para la arquitectura de tu equipo.

```bash
docker compose up -d --build --wait
```

### Publicar imágenes multiarquitectura

El workflow [Docker validation and publish](.github/workflows/docker.yml) construye y comprueba ambos servicios en cada pull request y push a main. Valida la sintaxis PHP, la página principal y el catálogo de eventos conectado a MySQL.

Para publicar una versión nueva, crea una etiqueta semántica desde main tras comprobar el CI:

```bash
git tag v1.1.0
git push origin v1.1.0
```

Tras superar la validación, GitHub Actions publica ambas imágenes para AMD64 y ARM64 en GHCR con la etiqueta `1.1.0`. La versión `1.0` del compose actual no se sobrescribe automáticamente. Para usar la nueva versión, actualiza las dos referencias `image:` de `compose.yml` al mismo número. El repositorio debe tener permiso de escritura sobre ambos paquetes de GHCR.

#### Publicación manual

Desde la raíz del proyecto, inicia sesión en GHCR con un token clásico de GitHub con permiso `write:packages` y publica las dos imágenes con Docker Buildx. Después, abre **Package settings** en cada paquete y elige **Change visibility → Public** para habilitar las descargas anónimas. La etiqueta OCI `org.opencontainers.image.source` vincula cada imagen con este repositorio. [Autenticación en GHCR](https://docs.github.com/en/packages/working-with-a-github-packages-registry/working-with-the-container-registry#authenticating-to-the-container-registry) · [Visibilidad de paquetes](https://docs.github.com/en/packages/learn-github-packages/configuring-a-packages-access-control-and-visibility)

```bash
docker login ghcr.io -u lucamzm
docker buildx build --platform linux/amd64,linux/arm64 --push -t ghcr.io/lucamzm/modatix-app:1.0 .
docker buildx build --platform linux/amd64,linux/arm64 --push -t ghcr.io/lucamzm/modatix-db:1.0 -f DB/Dockerfile .
```

## Indice

- [Despliegue con Docker](#despliegue-con-docker)
- [Caracteristicas principales](#caracteristicas-principales)
- [Stack tecnologico](#stack-tecnologico)
- [Estructura del proyecto](#estructura-del-proyecto)
- [Modelo de datos](#modelo-de-datos)
- [Rutas principales](#rutas-principales)
- [Flujo funcional](#flujo-funcional)
- [Scripts SQL incluidos](#scripts-sql-incluidos)
- [Archivos clave](#archivos-clave)
- [Proximas mejoras](#proximas-mejoras)
- [Autor](#autor)

## Caracteristicas principales

### Home dinamico

- Hero principal con carrusel de eventos.
- Salto directo desde el carrusel principal al detalle del evento seleccionado.
- Seccion de proximos eventos.
- Carrusel de eventos mas populares usando contador de visitas.
- Carrusel de modelos destacados.
- Seccion de ciudades con acceso directo al shop filtrado por ciudad.
- Seccion de marcas con acceso directo al shop filtrado por marca.

### Shop de eventos

- Listado de eventos con tarjetas visuales.
- Paginacion de 6 eventos por pagina.
- Contador visible de eventos encontrados.
- Contador visible de filtros activos.
- Filtros dependientes por ciudad, modelo, tipo de evento, marca y rango de precio.
- Ordenacion por fecha, precio, nombre y ciudad.
- Mapa Leaflet con marcadores de eventos.
- Popup de mapa con carrusel de imagenes del evento.
- Persistencia temporal de filtros y ordenacion mediante `localStorage`.

### Detalle de evento

- Vista completa de un evento.
- Carrusel de imagenes del evento.
- Datos principales: ciudad, venue, fecha, precio, temporada, marca, dress code y estado destacado.
- Extras asociados al evento.
- Categorias y modelos participantes.
- Mapa Leaflet centrado en la ubicacion exacta del evento.
- Contador oculto de visitas por evento.
- Seccion "Mas eventos en la misma ciudad" con boton "Ver mas" en bloques de 3 eventos.

### Buscador global

- Boton `Search` disponible en el header.
- Popup superior profesional.
- Autocompletado de ciudades.
- Filtros dependientes dentro del popup.
- Redireccion al shop con filtros ya aplicados.

## Stack tecnologico

| Area | Tecnologia |
| --- | --- |
| Backend | PHP |
| Arquitectura | MVC por modulos |
| Base de datos | MySQL |
| Conexion DB | PDO |
| Frontend dinamico | JavaScript y jQuery |
| Estilos | Tailwind CDN y CSS propio |
| Carruseles | Swiper |
| Mapas | Leaflet y OpenStreetMap |
| Iconos | Material Symbols y Font Awesome |
| Entorno local | Docker Compose, con Apache y MySQL 8.4 |

## Estructura del proyecto

```text
Eventos ModaTix/
├── DB/
│   ├── DB.sql
│   ├── ADD_EVENT_EXTRAS.sql
│   ├── ADD_EVENT_GEO_FILTER.sql
│   ├── ADD_EVENT_PRICE_FILTER.sql
│   ├── ADD_EVENTS_PAGINATION_SCROLL.sql
│   ├── UPDATE_IMAGE_URLS.sql
│   └── Dockerfile
├── Dockerfile
├── compose.yml
├── .env.example
├── index.php
├── model/
│   └── connect.php
├── module/
│   ├── home/
│   │   ├── controller/controller_home.php
│   │   ├── model/DAOHome.php
│   │   ├── model/controller_home.js
│   │   └── view/home.html
│   ├── search/
│   │   ├── controller/controller_search.php
│   │   ├── model/DAOSearch.php
│   │   └── model/controller_search.js
│   └── shop/
│       ├── controller/controller_shop.php
│       ├── model/DAOShop.php
│       ├── model/controller_shop.js
│       └── view/shop.html
├── view/
│   ├── css/style.css
│   ├── img/
│   ├── inc/
│   │   ├── header.html
│   │   ├── pages.php
│   │   ├── top_page.html
│   │   ├── top_page_home.html
│   │   ├── bottom_page.html
│   │   └── footer.html
│   └── js/promises.js
└── README.md
```

## Modelo de datos

La base de datos se llama `modatix` por defecto. MySQL la crea a partir de `MYSQL_DATABASE` y carga los seis scripts de `DB/` al inicializar el volumen.

Tablas principales:

| Tabla | Funcion |
| --- | --- |
| `cities` | Ciudades disponibles para eventos y filtros |
| `venues` | Espacios fisicos donde se celebran eventos |
| `event_types` | Tipos de evento: desfile, gala, presentacion, showroom |
| `categories` | Categorias esteticas o comerciales |
| `brands` | Marcas o empresas organizadoras |
| `models` | Modelos/artistas participantes |
| `model_images` | Imagenes asociadas a modelos |
| `events` | Tabla central de eventos |
| `event_images` | Galeria de imagenes por evento |
| `event_models` | Relacion N:M entre eventos y modelos |
| `event_categories` | Relacion N:M entre eventos y categorias |
| `extras` | Extras disponibles como WiFi, catering o parking |
| `event_extras` | Relacion N:M entre eventos y extras |

Campos importantes de `events`:

| Campo | Uso |
| --- | --- |
| `ticket_price` | Filtrado y ordenacion por precio |
| `lat` | Latitud usada por Leaflet |
| `lon` | Longitud usada por Leaflet |
| `visits` | Contador oculto para calcular eventos populares |
| `featured` | Marca eventos destacados |
| `event_date` | Ordenacion y visualizacion de fechas |

## Rutas principales

| Ruta | Vista |
| --- | --- |
| `index.php?page=homepage` | Home principal |
| `index.php?page=shop` | Shop/listado de eventos |
| `index.php?page=shop` con estado interno | Detalle de evento gestionado desde JS |

La entrada principal es `index.php`, que decide que cabecera cargar y delega el contenido a `view/inc/pages.php`.

## Flujo funcional

### Home a shop con filtros

1. El usuario pulsa una ciudad, marca o modelo en el home.
2. `controller_home.js` guarda el filtro en `localStorage` con la clave `filtros`.
3. El navegador redirige a `index.php?page=shop`.
4. `controller_shop.js` lee los filtros guardados.
5. El shop pinta el listado ya filtrado.

### Home a detalle de evento

1. El usuario pulsa un evento del hero, proximos eventos o populares.
2. `controller_home.js` guarda el `id_event` en `localStorage` con la clave `shop_direct_event_id`.
3. El navegador entra en el shop.
4. `controller_shop.js` detecta ese id pendiente.
5. Se abre directamente el detalle del evento.

### Buscador global

1. El usuario pulsa `Search` en el header.
2. `controller_search.js` abre el popup.
3. El usuario selecciona ciudad y otros filtros dependientes.
4. Al pulsar `Ver resultados`, los filtros se guardan en `localStorage`.
5. El shop se abre con los resultados filtrados.

### Popularidad de eventos

1. Al entrar al detalle de un evento, el shop llama a la operacion `add_visit`.
2. `DAOShop.php` incrementa el campo `visits`.
3. El home consulta los eventos populares desde `DAOHome.php`.
4. Se muestran los 3 eventos con mas visitas.

### Eventos relacionados

1. En el detalle de un evento se usa la ciudad del evento actual.
2. `controller_shop.js` filtra eventos de esa misma ciudad.
3. Se excluye el evento que se esta viendo.
4. Se muestran 3 eventos relacionados.
5. El boton `Ver mas` carga otros 3 hasta terminar la lista.

## Scripts SQL incluidos

El Dockerfile de MySQL copia los seis scripts a `/docker-entrypoint-initdb.d/` con prefijos numéricos. MySQL los ejecuta en este orden al inicializar un volumen vacío.

| Orden | Archivo | Qué hace |
| --- | --- | --- |
| 01 | `DB/DB.sql` | Crea las tablas principales y carga los tres eventos base con sus relaciones. |
| 02 | `DB/ADD_EVENT_PRICE_FILTER.sql` | Comprueba la columna de precio y adapta valores de esquemas anteriores. |
| 03 | `DB/ADD_EVENT_GEO_FILTER.sql` | Comprueba las columnas de latitud y longitud y completa coordenadas. |
| 04 | `DB/ADD_EVENT_EXTRAS.sql` | Crea las tablas de extras y vincula los extras a los eventos base. |
| 05 | `DB/UPDATE_IMAGE_URLS.sql` | Actualiza las imágenes de los datos base. |
| 06 | `DB/ADD_EVENTS_PAGINATION_SCROLL.sql` | Añade 15 eventos con sus relaciones, portadas y galerías. |

## Archivos clave

| Archivo | Responsabilidad |
| --- | --- |
| `index.php` | Punto de entrada de la aplicacion |
| `view/inc/pages.php` | Enrutado basico por parametro `page` |
| `view/inc/header.html` | Header general y popup visual del buscador |
| `view/inc/top_page.html` | Dependencias generales para paginas internas |
| `view/inc/top_page_home.html` | Dependencias especificas del home |
| `module/home/view/home.html` | Maquetacion del home |
| `module/home/model/controller_home.js` | Pintado dinamico del home y saltos al shop |
| `module/home/model/DAOHome.php` | Consultas SQL del home |
| `module/search/model/controller_search.js` | Popup de search, autocompletado y filtros dependientes |
| `module/search/model/DAOSearch.php` | Consultas SQL del search |
| `module/shop/view/shop.html` | Maquetacion base del shop y detalle |
| `module/shop/model/controller_shop.js` | Filtros, cards, mapa, detalle, paginacion y relacionados |
| `module/shop/model/DAOShop.php` | Consultas SQL del shop y contador de visitas |
| `view/css/style.css` | Ajustes visuales propios |
| `model/connect.php` | Conexion PDO a MySQL |

## Proximas mejoras

- Panel de administracion para crear y editar eventos desde la web.
- Login real con roles de usuario.
- Reserva o compra de entradas.
- Subida de imagenes desde formulario.
- Validaciones extra en backend.
- Tests automaticos para filtros, busqueda y detalle.

## Autor

Proyecto desarrollado por Luca Maz para la gestion y visualizacion de eventos de moda.

Repositorio:

```text
https://github.com/LucaMZM/Eventos-ModaTix
```

## Licencia

**All Rights Reserved — código propietario.** El código original de este proyecto es público para revisión de portfolio, pero no se autoriza copiarlo, modificarlo, redistribuirlo ni utilizarlo comercialmente sin permiso previo por escrito. Consulta [LICENSE](LICENSE). Los componentes de terceros conservan sus propias licencias.
