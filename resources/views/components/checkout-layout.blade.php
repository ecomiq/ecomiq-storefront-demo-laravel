@props(['layout', 'summary'])
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex">
  <title>{{ $layout['title'] }} · {{ $layout['storeName'] }}</title>
  <link rel="preload" href="/fonts/instrument-sans-latin.woff2" as="font" type="font/woff2" crossorigin>
  <link rel="stylesheet" href="/css/store.css">
</head>
<body class="checkout-body">
  <a class="skip-link" href="#contenido">Saltar al contenido</a>
  <header class="checkout-header">
    <div class="checkout-header-bar">
      <a class="brand" href="/">{{ $layout['storeName'] }}</a>
      <div class="checkout-header-actions">
        <span class="secure"><x-icon name="lock" class="icon-sm" />Compra segura</span>
        <a class="icon-button" href="/cart" aria-label="Volver al carrito"><x-icon name="bag" /></a>
      </div>
    </div>
  </header>
  <details class="summary-toggle">
    <summary>
      <span class="summary-toggle-label"><span class="when-closed">Mostrar resumen del pedido</span><span class="when-open">Ocultar resumen del pedido</span><x-icon name="chevron-down" class="icon-sm" /></span>
      <span class="summary-toggle-total">{{ $summary['total'] }}</span>
    </summary>
    <x-summary :summary="$summary" />
  </details>
  <div class="checkout-grid">
    <main class="checkout-main" id="contenido">
{{ $slot }}
    </main>
    <aside class="checkout-aside" aria-label="Resumen del pedido">
      <x-summary :summary="$summary" />
    </aside>
  </div>
  <script src="/js/store.js" defer></script>
</body>
</html>
