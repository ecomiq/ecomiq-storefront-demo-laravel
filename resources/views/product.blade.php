<x-layout :layout="$layout">
<nav class="shell crumbs" aria-label="Ruta">
  <ol>
    <li><a href="/">Inicio</a></li>
    <li aria-hidden="true"><x-icon name="chevron-right" class="icon-xs" /></li>
    <li aria-current="page">{{ $name }}</li>
  </ol>
</nav>
<section class="shell product">
  <div class="gallery">
    @forelse ($images as $image)
    <figure class="gallery-item"><img src="{{ $image }}" alt="{{ $name }}" @if ($loop->first) fetchpriority="high" @else loading="lazy" @endif></figure>
    @empty
    <figure class="gallery-item"></figure>
    @endforelse
  </div>
  <div class="product-info">
    <div class="product-head">
      @if ($brand)<p class="eyebrow">{{ $brand }}</p>@endif
      <h1>{{ $name }}</h1>
      @if ($compareAt)
      <p class="price price-lg price-sale"><span class="sr-only">Precio de oferta</span><span class="sale">{{ $price }}</span><span class="sr-only">Precio normal</span><s>{{ $compareAt }}</s></p>
      @else
      <p class="price price-lg">{{ $price }}</p>
      @endif
    </div>
    <x-notice />
    @if ($canBuy)
    <form class="buy" method="post" action="/cart/items">
      @csrf
      <input type="hidden" name="slug" value="{{ $slug }}">
      @if (count($variants) > 1)
      <div class="float">
        <select id="variantId" name="variantId" required>
          @foreach ($variants as $variant)<option value="{{ $variant['id'] }}" @selected($variant['selected']) @disabled(! $variant['available'])>{{ $variant['label'] }}{{ $variant['available'] ? '' : ' · Agotado' }}</option>@endforeach
        </select>
        <label for="variantId">Opción</label>
      </div>
      @else
      @foreach ($variants as $variant)<input type="hidden" name="variantId" value="{{ $variant['id'] }}">@endforeach
      @endif
      <div class="buy-row">
        <div class="stepper" data-stepper>
          <button type="button" data-step="-1" aria-label="Quitar uno" hidden><x-icon name="minus" class="icon-sm" /></button>
          <input type="number" name="quantity" value="1" min="1" max="99" inputmode="numeric" aria-label="Cantidad">
          <button type="button" data-step="1" aria-label="Agregar uno" hidden><x-icon name="plus" class="icon-sm" /></button>
        </div>
        <button class="button button-lg button-grow" type="submit">Agregar al carrito</button>
      </div>
      <button class="button button-lg button-outline button-block" type="submit" name="buy" value="1">Comprar ahora</button>
    </form>
    @else
    <button class="button button-lg button-block" type="button" disabled>Agotado</button>
    @endif
    @if ($description !== '')
    <details class="disclosure" open>
      <summary>Descripción <x-icon name="chevron-down" class="icon-sm" /></summary>
      <div class="disclosure-body rich">{!! $description !!}</div>
    </details>
    @endif
  </div>
</section>
</x-layout>
