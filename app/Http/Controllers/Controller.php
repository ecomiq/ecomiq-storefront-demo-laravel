<?php

namespace App\Http\Controllers;

use App\Ecomiq\ApiError;
use App\Ecomiq\Storefront;
use App\Shop\BuyerMessage;
use App\Shop\Shop;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;

abstract class Controller
{
    public function __construct(
        protected readonly Storefront $api,
        protected readonly Shop $shop,
    ) {}

    protected function page(string $view, string $title, array $data = [], int $status = 200): Response
    {
        return response()->view($view, ['layout' => $this->shop->layout($title), ...$data], $status);
    }

    protected function message(string $title, string $heading, string $message, int $status): Response
    {
        return $this->page('message', $title, ['heading' => $heading, 'message' => $message], $status);
    }

    protected function rejected(ApiError $error, string $path): RedirectResponse
    {
        if (! $error->isRejection()) {
            throw $error;
        }

        return redirect($path)->with('notice', BuyerMessage::from($error));
    }
}
