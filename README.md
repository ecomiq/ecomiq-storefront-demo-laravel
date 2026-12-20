# Tienda de ejemplo en Laravel

Tienda de ejemplo sobre la [Storefront API de Ecomiq](https://docs.ecomiq.pe/es/docs/storefront), hecha con Laravel 13 y Blade. Las páginas se arman en el servidor; el JavaScript solo agrega los botones de cantidad y carga provincias y distritos al elegir la dirección.

Incluye catálogo con búsqueda, ficha de producto, carrito, checkout en tres pasos (datos, envío y pago) y la página del pedido con su estado y cómo pagarlo. El diseño es el del tema Básico de Ecomiq.

No usa base de datos ni Node: la sesión va en una cookie y la caché en archivos.

## Requisitos

- PHP 8.3 o superior y Composer.
- Una tienda en Ecomiq.

## Cómo correrla

```bash
composer run setup
```

Instala las dependencias, crea `.env` y genera `APP_KEY`. Escribe el slug de tu tienda en `ECOMIQ_STORE` dentro de `.env` y arranca:

```bash
php artisan serve
```

La tienda queda en http://127.0.0.1:8000.

## Configuración

| Variable | Qué es | Por defecto |
| --- | --- | --- |
| `ECOMIQ_STORE` | Slug o dominio de la tienda. Va en el header `x-Store-Domain` de cada llamada. | Obligatoria |
| `ECOMIQ_API_URL` | URL de la Storefront API. | `https://storefront.ecomiq.pe` |

## Dónde está cada cosa

- `app/Ecomiq/Storefront.php`: cliente de la Storefront API con el cliente HTTP de Laravel.
- `app/Http/Controllers/`: catálogo, carrito, checkout, pedidos y ubicaciones.
- `app/Shop/`: datos de la tienda y del carrito, formato de precios y mensajes para el comprador.
- `resources/views/`: vistas y componentes Blade.
- `routes/web.php`: rutas.

El carrito vive en la API. La tienda solo guarda su token en la cookie `ecomiq_cart`. Los datos de la tienda se guardan en caché cinco minutos.

## Lo que no hace

- Pagos con tarjeta dentro de la página (`checkoutMode: embedded`): la demo no los muestra.
- Cuentas de cliente, cupones y horarios de entrega.
- Las pasarelas que redirigen devuelven al comprador al dominio principal de la tienda (`/orders/{token}/payment-return`). Para que vuelva a esta demo, publícala en ese dominio.

## Pruebas

```bash
php artisan test
```

Las pruebas simulan la API con `Http::fake()`: no llaman a ninguna tienda.

## Créditos

- Fuente [Instrument Sans](https://github.com/Instrument/instrument-sans), con licencia SIL Open Font License 1.1 (`licenses/instrument-sans.txt`).
- Íconos de [Iconoir](https://iconoir.com), con licencia MIT (`licenses/iconoir.txt`).

## Licencia

Código con licencia [MIT](LICENSE).
