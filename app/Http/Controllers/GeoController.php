<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GeoController extends Controller
{
    public function provinces(Request $request): JsonResponse
    {
        $country = $this->shop->store()['countryCode'];

        return self::areas($this->api->provinces($country, $request->string('departmentCode')->value()));
    }

    public function districts(Request $request): JsonResponse
    {
        $country = $this->shop->store()['countryCode'];

        return self::areas($this->api->districts($country, $request->string('provinceCode')->value()));
    }

    private static function areas(array $areas): JsonResponse
    {
        return response()->json(array_map(fn (array $area): array => [
            'code' => $area['code'],
            'name' => $area['name'],
        ], $areas));
    }
}
