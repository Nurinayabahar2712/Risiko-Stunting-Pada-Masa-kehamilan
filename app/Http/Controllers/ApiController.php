<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;

class ApiController extends Controller
{
    protected function validateAppKey(Request $request)
    {
        $headerKey = $request->header('X-APP-KEY');
        $configKey = Config::get('app.key');
        $envKey = env('APP_KEY_API');

        if (!$headerKey || ($headerKey !== $configKey && $headerKey !== $envKey)) {
            abort(response()->json(['message' => 'Unauthorized.'], 401));
        }
    }
}
