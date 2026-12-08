<x-checkout-layout :layout="$layout" :summary="$summary">
<x-steps :step="1" />
<form class="checkout-form" method="post" action="/checkout" data-geo>
  @csrf
  <x-notice />
  <section class="checkout-section">
    <h2>Contacto</h2>
    <div class="fields">
      <div class="float span-2"><input id="email" type="email" name="email" value="{{ $form['email'] }}" placeholder=" " required autocomplete="email"><label for="email">Correo</label></div>
      <div class="float"><input id="firstName" type="text" name="firstName" value="{{ $form['firstName'] }}" placeholder=" " required autocomplete="given-name"><label for="firstName">Nombre</label></div>
      <div class="float"><input id="lastName" type="text" name="lastName" value="{{ $form['lastName'] }}" placeholder=" " required autocomplete="family-name"><label for="lastName">Apellidos</label></div>
      <div class="float span-2"><input id="phone" type="tel" name="phone" value="{{ $form['phone'] }}" placeholder=" " required autocomplete="tel"><label for="phone">Celular</label></div>
    </div>
  </section>
  <section class="checkout-section">
    <h2>Entrega</h2>
    <div class="fields">
      <div class="float">
        <select id="departmentCode" name="departmentCode" required>
          <option value="">Elige…</option>
          @foreach ($departments as $area)<option value="{{ $area['code'] }}" @selected($area['selected'])>{{ $area['name'] }}</option>@endforeach
        </select>
        <label for="departmentCode">{{ $labels['level1'] }}</label>
      </div>
      <div class="float">
        <select id="provinceCode" name="provinceCode" required>
          <option value="">Elige…</option>
          @foreach ($provinces as $area)<option value="{{ $area['code'] }}" @selected($area['selected'])>{{ $area['name'] }}</option>@endforeach
        </select>
        <label for="provinceCode">{{ $labels['level2'] }}</label>
      </div>
      <div class="float span-2" @if ($districts === []) hidden @endif>
        <select id="districtCode" name="districtCode" @if ($districts !== []) required @endif>
          <option value="">Elige…</option>
          @foreach ($districts as $area)<option value="{{ $area['code'] }}" @selected($area['selected'])>{{ $area['name'] }}</option>@endforeach
        </select>
        <label for="districtCode">{{ $labels['level3'] }}</label>
      </div>
      <div class="float span-2"><input id="address1" type="text" name="address1" value="{{ $form['address1'] }}" placeholder=" " required autocomplete="address-line1"><label for="address1">Dirección</label></div>
      <div class="float span-2"><input id="address2" type="text" name="address2" value="{{ $form['address2'] }}" placeholder=" " autocomplete="address-line2"><label for="address2">Referencia (opcional)</label></div>
    </div>
  </section>
  <button class="button button-lg button-block" type="submit">Continuar con el envío</button>
</form>
</x-checkout-layout>
