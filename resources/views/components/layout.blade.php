@props(['layout'])
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $layout['title'] }} · {{ $layout['storeName'] }}</title>
  <link rel="preload" href="/fonts/instrument-sans-latin.woff2" as="font" type="font/woff2" crossorigin>
  <link rel="stylesheet" href="/css/store.css">
</head>
<body>
  <a class="skip-link" href="#contenido">Saltar al contenido</a>
  <header class="header">
    <div class="shell header-bar">
      <a class="brand" href="/">{{ $layout['storeName'] }}</a>
      <nav class="header-actions" aria-label="Tienda">
        <a class="icon-button" href="/#buscar" aria-label="Buscar"><x-icon name="search" /></a>
        <a class="icon-button" href="/cart" aria-label="Carrito, {{ $layout['cartCount'] === 1 ? '1 producto' : $layout['cartCount'].' productos' }}"><x-icon name="bag" />@if ($layout['cartCount'] > 0)<span class="cart-count" aria-hidden="true">{{ $layout['cartCount'] }}</span>@endif</a>
      </nav>
    </div>
  </header>
  <main id="contenido">
{{ $slot }}
  </main>
  <footer class="footer">
    <div class="shell footer-main">
      <a class="brand" href="/">{{ $layout['storeName'] }}</a>
      <p class="muted">Tienda de ejemplo hecha con la <a class="link" href="https://docs.ecomiq.pe/es/docs/storefront">Storefront API de Ecomiq</a>.</p>
    </div>
    <div class="footer-bottom">
      <div class="shell muted">© {{ $layout['year'] }} {{ $layout['storeName'] }}</div>
    </div>
  </footer>
  <script src="/js/store.js" defer></script>
</body>
</html>
