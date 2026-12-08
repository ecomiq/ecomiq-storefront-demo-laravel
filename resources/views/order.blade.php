<x-layout :layout="$layout">
<section class="shell order">
  <div class="order-inner">
    <div class="order-head">
      <p class="eyebrow muted">Pedido {{ $number }}</p>
      <h1>{{ $title }}</h1>
      @if ($date)<p class="muted">{{ $date }}</p>@endif
    </div>
    @if ($progress !== [])
    <ol class="progress" aria-label="Estado del pedido">
      @foreach ($progress as $step)<li @class(['done' => $step['done']]) @if ($step['current']) aria-current="step" @endif>{{ $step['label'] }}</li>@endforeach
    </ol>
    @endif
    @if ($due)
    <section class="pay-box" aria-labelledby="saldo">
      <div class="pay-box-head">
        <h2 id="saldo">Saldo pendiente</h2>
        <p class="price">{{ $due }}</p>
      </div>
      @if ($instructions)
      <div class="pay-method">
        <p class="pay-method-name">{{ $instructions['method'] }}</p>
        @if ($instructions['description'])<p class="muted">{{ $instructions['description'] }}</p>@endif
        @if ($instructions['accounts'] !== [])<ul class="accounts">@foreach ($instructions['accounts'] as $account)<li>{{ $account }}</li>@endforeach</ul>@endif
        @if ($instructions['phone'])<p>Número: <strong>{{ $instructions['phone'] }}</strong></p>@endif
        @if ($instructions['holder'])<p>Titular: {{ $instructions['holder'] }}</p>@endif
        @if ($instructions['code'])<p>Código de pago: <strong>{{ $instructions['code'] }}</strong></p>@endif
        @if ($instructions['qr'])<img class="qr" src="{{ $instructions['qr'] }}" alt="Código QR para pagar">@endif
        @if ($instructions['expires'])<p class="muted">Vence el {{ $instructions['expires'] }}</p>@endif
        @if ($instructions['link'])<a class="button" href="{{ $instructions['link'] }}">Ir a pagar</a>@endif
      </div>
      @else
      <p class="muted">Escríbenos para coordinar el pago.</p>
      @endif
    </section>
    @endif
    <ul class="order-items" aria-label="Productos">
      @foreach ($lines as $line)
      <li class="order-item">
        <div class="order-thumb">@if ($line['image'])<img src="{{ $line['image'] }}" alt="" loading="lazy">@else<span></span>@endif</div>
        <div class="order-item-body">
          @if ($line['url'])<a class="order-item-title" href="{{ $line['url'] }}">{{ $line['title'] }}</a>@else<p class="order-item-title">{{ $line['title'] }}</p>@endif
          @if ($line['variant'])<p class="muted">{{ $line['variant'] }}</p>@endif
          <p class="muted">Cantidad: {{ $line['quantity'] }}</p>
        </div>
        <p class="order-item-total">{{ $line['total'] }}</p>
      </li>
      @endforeach
    </ul>
    <div class="order-cards">
      @if ($shipTo)
      <section class="order-card">
        <h2 class="order-card-title"><x-icon name="map-pin" class="icon-sm" />Envío</h2>
        @if ($shipTo['name'] !== '')<p>{{ $shipTo['name'] }}</p>@endif
        <p class="muted">{{ $shipTo['address'] }}</p>
      </section>
      @endif
      <dl class="order-card totals">
        <div><dt>Subtotal</dt><dd>{{ $subtotal }}</dd></div>
        @if ($discount)<div><dt>Descuento</dt><dd>{{ $discount }}</dd></div>@endif
        <div><dt>Envío</dt><dd>{{ $shipping }}</dd></div>
        @if ($tax)<div><dt>Impuestos</dt><dd>{{ $tax }}</dd></div>@endif
        <div class="totals-total"><dt>Total</dt><dd>{{ $total }}</dd></div>
        @if ($due)<div><dt>Por pagar</dt><dd>{{ $due }}</dd></div>@endif
      </dl>
    </div>
    <div class="actions">
      <a class="button button-outline" href="/orders/{{ $token }}">Actualizar estado</a>
      <a class="button" href="/">Seguir comprando</a>
    </div>
  </div>
</section>
</x-layout>
