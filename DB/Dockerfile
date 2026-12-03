FROM mysql:8.4

LABEL org.opencontainers.image.source="https://github.com/LucaMZM/Eventos-ModaTix"

# MySQL ejecuta estos archivos en orden al inicializar un volumen vacío.
COPY DB/DB.sql /docker-entrypoint-initdb.d/01-schema.sql
COPY DB/ADD_EVENT_PRICE_FILTER.sql /docker-entrypoint-initdb.d/02-prices.sql
COPY DB/ADD_EVENT_GEO_FILTER.sql /docker-entrypoint-initdb.d/03-coordinates.sql
COPY DB/ADD_EVENT_EXTRAS.sql /docker-entrypoint-initdb.d/04-extras.sql
COPY DB/UPDATE_IMAGE_URLS.sql /docker-entrypoint-initdb.d/05-images.sql
COPY DB/ADD_EVENTS_PAGINATION_SCROLL.sql /docker-entrypoint-initdb.d/06-events.sql
