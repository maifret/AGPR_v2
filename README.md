# AGPR
Proyecto Progra Web

## Arrancar con Docker

Requisitos: Docker, con el comando `docker compose`.

En esta carpeta:

```bash
docker compose up --build -d
```

La tienda queda en http://localhost:8080

El panel está en http://localhost:8080/admin.php con `admin@agpr.local` / `AdminAgpr2026`. La plantilla de muestra usa `valeria.rios@agpr.local`, `diego.salinas@agpr.local`, `mariana.cruz@agpr.local` y `hector.nava@agpr.local`, todas con la clave `RutaAgpr2026`.

## Pagos

Copia `.env.example` a `.env` cuando tengas llaves:

```bash
cp .env.example .env
```

- `STRIPE_SECRET_KEY`: clave secreta de Stripe (`sk_test_...` o `sk_live_...`). Con ella, el checkout crea una Checkout Session y redirige a Stripe.
- `MP_ACCESS_TOKEN`: access token de Mercado Pago. Con él, el checkout crea una preferencia de Checkout Pro.
- `APP_BASE_URL`: dirección pública de la tienda, por ejemplo `http://localhost:8080`, para las URLs de regreso.

Sin esas variables el pago abre una pantalla de prueba de Stripe o de Mercado Pago, guarda el pedido en MySQL y, al confirmar, vuelve al resumen con la guía y el mapa. En cuanto las llaves están en `.env` y reinicias los contenedores, el mismo botón abre la pasarela real.

```bash
docker compose up --build -d
```

Ese comando levanta PHP (puerto 8080) y MySQL. La primera vez crea la base `agpr_v2_db`, aplica `sql/esquema.sql` y, si aún no hay empleados, el administrador inicial: `admin@agpr.local` / `AdminAgpr2026`.

Para detenerlo, en la misma carpeta:

```bash
docker compose down
```

Los contenedores se apagan y los datos de MySQL se conservan.
