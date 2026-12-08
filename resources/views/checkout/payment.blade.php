<x-checkout-layout :layout="$layout" :summary="$summary">
<x-steps :step="3" />
<dl class="review">
  <div><dt>Contacto</dt><dd>{{ $contact }}</dd><dd class="review-action"><a href="/checkout">Cambiar<span class="sr-only"> contacto</span></a></dd></div>
  <div><dt>Enviar a</dt><dd>{{ $address }}</dd><dd class="review-action"><a href="/checkout">Cambiar<span class="sr-only"> dirección</span></a></dd></div>
  @if ($shipping)<div><dt>Envío</dt><dd>{{ $shipping }}</dd><dd class="review-action"><a href="/checkout/shipping">Cambiar<span class="sr-only"> envío</span></a></dd></div>@endif
</dl>
<form class="checkout-form" method="post" action="/checkout/payment">
  @csrf
  <x-notice />
  <section class="checkout-section">
    <h2>Pago</h2>
    <p class="muted">Todas las transacciones son seguras y están cifradas.</p>
    @if ($methods === [])
    <p class="notice">Esta tienda no tiene métodos de pago disponibles para este pedido.</p>
    @else
    <fieldset>
      <legend class="sr-only">Método de pago</legend>
      <div class="choices">
        @foreach ($methods as $method)
        <label class="choice">
          <input type="radio" name="paymentMethodCode" value="{{ $method['code'] }}" @checked($loop->first) required>
          <span class="choice-main"><span>{{ $method['name'] }}</span>@if ($method['description'])<span class="muted">{{ $method['description'] }}</span>@endif</span>
        </label>
        @endforeach
      </div>
    </fieldset>
    @endif
  </section>
  @if ($methods !== [])<button class="button button-lg button-block" type="submit">Confirmar pedido · {{ $summary['total'] }}</button>@endif
</form>
</x-checkout-layout>
