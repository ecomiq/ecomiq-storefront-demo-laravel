<x-layout :layout="$layout">
<section class="catalog-head">
  <div class="shell">
    <h1 class="page-title">{{ $heading }}</h1>
    @if ($query === '')<div class="catalog-intro muted"><p>Explora todo nuestro catálogo.</p></div>@endif
    <form class="search" action="/" method="get" role="search">
      <x-icon name="search" class="icon-sm" />
      <label class="sr-only" for="buscar">Buscar productos</label>
      <input id="buscar" type="search" name="q" value="{{ $query }}" placeholder="Buscar en la tienda" autocomplete="off">
    </form>
  </div>
</section>
<section class="shell catalog" aria-label="Productos">
  <div class="catalog-bar muted">
    <p><strong>{{ $count }}</strong> {{ $count === 1 ? 'producto' : 'productos' }}</p>
  </div>
  @if ($products === [])
  <p class="empty">No encontramos productos{{ $query === '' ? '' : " para «{$query}»" }}. Prueba con otra búsqueda.</p>
  @else
  <ul class="product-grid">
    @foreach ($products as $product)
    <li>
      <article @class(['card', 'card-sold-out' => $product['soldOut']])>
        <div class="card-media">
          @if ($product['image'])<img src="{{ $product['image'] }}" alt="{{ $product['name'] }}" @if ($product['eager']) fetchpriority="high" @else loading="lazy" @endif>@endif
          @if ($product['soldOut'])<span class="badge">Agotado</span>@endif
        </div>
        <div class="card-body">
          @if ($product['brand'])<p class="card-brand muted">{{ $product['brand'] }}</p>@endif
          <h2 class="card-name"><a href="{{ $product['url'] }}">{{ $product['name'] }}</a></h2>
          @if ($product['compareAt'])
          <p class="price price-sale"><span class="sr-only">Precio de oferta</span><span class="sale">{{ $product['price'] }}</span><span class="sr-only">Precio normal</span><s>{{ $product['compareAt'] }}</s></p>
          @else
          <p class="price">{{ $product['price'] }}</p>
          @endif
        </div>
      </article>
    </li>
    @endforeach
  </ul>
  @endif
  @if ($pages !== [])
  <nav class="pagination" aria-label="Páginas">
    @if ($previousUrl)<a class="page-arrow" href="{{ $previousUrl }}" aria-label="Página anterior"><x-icon name="chevron-left" class="icon-sm" /></a>@endif
    @foreach ($pages as $link)
    @if ($link['url'])<a href="{{ $link['url'] }}" @if ($link['current']) aria-current="page" @endif>{{ $link['label'] }}</a>@else<span aria-hidden="true">{{ $link['label'] }}</span>@endif
    @endforeach
    @if ($nextUrl)<a class="page-arrow" href="{{ $nextUrl }}" aria-label="Página siguiente"><x-icon name="chevron-right" class="icon-sm" /></a>@endif
  </nav>
  @endif
</section>
</x-layout>
