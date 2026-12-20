<x-checkout-layout :layout="$layout" :summary="$summary">
<x-steps :step="2" />
<dl class="review">
  <div><dt>Contacto</dt><dd>{{ $contact }}</dd><dd class="review-action"><a href="/checkout">Cambiar<span class="sr-only"> contacto</span></a></dd></div>
  <div><dt>Enviar a</dt><dd>{{ $address }}</dd><dd class="review-action"><a href="/checkout">Cambiar<span class="sr-only"> dirección</span></a></dd></div>
</dl>
<form class="checkout-form" method="post" action="/checkout/shipping">
  @csrf
  <x-notice />
  <section class="checkout-section">
    <h2>Método de envío</h2>
    @foreach ($groups as $group)
    <fieldset>
      <legend @class(['sr-only' => count($groups) === 1])>{{ $group['legend'] }}</legend>
      <div class="choices">
        @foreach ($group['rates'] as $rate)
        <label class="choice">
          <input type="radio" name="{{ $group['field'] }}" value="{{ $rate['key'] }}" @checked($rate['checked']) required>
          <span class="choice-main"><span>{{ $rate['name'] }}</span>@if ($rate['detail'])<span class="muted">{{ $rate['detail'] }}</span>@endif</span>
          <span class="choice-price">@if ($rate['original'])<s>{{ $rate['original'] }}</s>@endif{{ $rate['price'] }}</span>
        </label>
        @endforeach
      </div>
    </fieldset>
    @endforeach
  </section>
  <button class="button button-lg button-block" type="submit">Continuar con el pago</button>
</form>
</x-checkout-layout>
