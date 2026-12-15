<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EcommercePermission
{
    public function handle(
        Request $request,
        Closure $next,
        string $permission
    ) {
        $integration = $request->attributes->get(
            'ecommerce_integration'
        );

        if (!$integration) {

            return response()->json([

                'status' => 'error',

                'code' => 'UNAUTHENTICATED',

                'message' => 'Integración no autenticada.',

            ], 401);
        }

        if (!$integration->hasPermission($permission)) {

            return response()->json([

                'status' => 'error',

                'code' => 'FORBIDDEN',

                'message' => 'La integración no tiene permiso para realizar esta operación.',

            ], 403);
        }

        return $next($request);
    }
}