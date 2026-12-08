@props(['step'])
<nav class="steps" aria-label="Pasos de la compra">
  @foreach (['Carrito' => '/cart', 'Datos' => '/checkout', 'Envío' => '/checkout/shipping', 'Pago' => '/checkout/payment'] as $label => $url)
  @if ($loop->index < $step)<a href="{{ $url }}">{{ $label }}</a>@elseif ($loop->index === $step)<span aria-current="step">{{ $label }}</span>@else<span>{{ $label }}</span>@endif
  @unless ($loop->last)<x-icon name="chevron-right" class="icon-xs" />@endunless
  @endforeach
</nav>
