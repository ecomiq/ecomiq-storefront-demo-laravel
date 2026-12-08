<?php

namespace App\Providers;

use App\Ecomiq\Storefront;
use App\Shop\Shop;
use Illuminate\Support\ServiceProvider;
use RuntimeException;
use Symfony\Component\HtmlSanitizer\HtmlSanitizer;
use Symfony\Component\HtmlSanitizer\HtmlSanitizerConfig;
use Symfony\Component\HtmlSanitizer\HtmlSanitizerInterface;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(Storefront::class, function (): Storefront {
            $store = config('services.ecomiq.store');
            if (! is_string($store) || $store === '') {
                throw new RuntimeException('Falta ECOMIQ_STORE. Copia .env.example a .env y escribe el slug de tu tienda.');
            }

            return new Storefront(config('services.ecomiq.url'), $store);
        });

        $this->app->scoped(Shop::class);

        $this->app->singleton(HtmlSanitizerInterface::class, fn (): HtmlSanitizer => new HtmlSanitizer(
            (new HtmlSanitizerConfig)->allowSafeElements(),
        ));
    }
}
