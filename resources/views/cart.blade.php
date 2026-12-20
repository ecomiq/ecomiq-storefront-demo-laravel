<x-layout :layout="$layout">
@if ($lines === [])
<section class="shell message">
  <h1>Tu carrito está vacío</h1>
  <p>Explora la tienda y guarda aquí lo que quieras llevar.</p>
  <x-notice />
  <a class="button button-lg" href="/">Ver productos</a>
</section>
@else
<section class="shell cart">
  <div class="cart-main">
    <div class="cart-head">
      <h1 class="page-title">Carrito</h1>
      <p>{{ $count === 1 ? '1 producto' : "{$count} productos" }}</p>
    </div>
    <x-notice />
    <ul class="cart-lines">
      @foreach ($lines as $line)
      <li class="cart-line">
        <a class="cart-thumb" href="{{ $line['url'] }}" tabindex="-1" aria-hidden="true">@if ($line['image'])<img src="{{ $line['image'] }}" alt="" loading="lazy">@else<span></span>@endif</a>
        <div class="cart-line-body">
          <div class="cart-line-top">
            <div class="cart-line-info">
              <a class="cart-line-title" href="{{ $line['url'] }}">{{ $line['title'] }}</a>
              @if ($line['variant'])<p class="muted">{{ $line['variant'] }}</p>@endif
              <p class="muted num">{{ $line['unitPrice'] }}</p>
            </div>
            <p class="cart-line-total">{{ $line['total'] }}</p>
          </div>
          <div class="cart-line-actions">
            <form class="stepper stepper-sm" method="post" action="/cart/items/{{ $line['id'] }}">
              @csrf
              <button type="submit" name="quantity" value="{{ $line['less'] }}" aria-label="Quitar uno de {{ $line['title'] }}" @disabled($line['quantity'] <= 1)><x-icon name="minus" class="icon-sm" /></button>
              <span class="stepper-value"><span class="sr-only">Cantidad: </span>{{ $line['quantity'] }}</span>
              <button type="submit" name="quantity" value="{{ $line['more'] }}" aria-label="Agregar uno de {{ $line['title'] }}"><x-icon name="plus" class="icon-sm" /></button>
            </form>
            <form method="post" action="/cart/items/{{ $line['id'] }}/remove">
              @csrf
              <button class="link-button" type="submit"><x-icon name="xmark" class="icon-sm" />Quitar<span class="sr-only"> {{ $line['title'] }}</span></button>
            </form>
          </div>
        </div>
      </li>
      @endforeach
    </ul>
    <a class="link" href="/">Seguir comprando</a>
  </div>
  <aside class="cart-summary" aria-labelledby="resumen">
    <h2 id="resumen">Resumen</h2>
    <dl class="totals">
      <div><dt>Subtotal</dt><dd>{{ $subtotal }}</dd></div>
      @if ($discount)<div><dt>Descuentos</dt><dd>{{ $discount }}</dd></div>@endif
      @if ($shipping)<div><dt>Envío</dt><dd>{{ $shipping }}</dd>@foreach ($shippingPromotions as $promotion)<dd class="totals-promotion"><span>{{ $promotion['name'] }}</span><span>{{ $promotion['amount'] }}</span></dd>@endforeach</div>@endif
      @if ($tax)<div><dt>Impuestos</dt><dd>{{ $tax }}</dd></div>@endif
      <div class="totals-total"><dt>Total</dt><dd>{{ $total }}</dd></div>
    </dl>
    @if (! $shipping)<p class="muted">Envío e impuestos se calculan al finalizar la compra.</p>@endif
    <a class="button button-lg button-block" href="/checkout">Finalizar compra</a>
  </aside>
</section>
@endif
</x-layout>
