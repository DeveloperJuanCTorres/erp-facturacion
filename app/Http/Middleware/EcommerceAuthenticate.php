<?php

namespace App\Http\Middleware;

use App\EcommerceIntegration;
use Closure;
use Illuminate\Http\Request;

class EcommerceAuthenticate
{
    public function handle(Request $request, Closure $next)
    {
        /*
        |--------------------------------------------------------------------------
        | Obtener Bearer Token
        |--------------------------------------------------------------------------
        */

        $token = $request->bearerToken();

        if (
            !$token ||
            !preg_match('/^ftyg_ecom_[a-f0-9]{64}$/D', $token)
        ) {
            return response()->json([

                'status' => 'error',

                'code' => 'UNAUTHENTICATED',

                'message' => 'Credenciales de integración inválidas.',

            ], 401);
        }

        /*
        |--------------------------------------------------------------------------
        | Buscar integración
        |--------------------------------------------------------------------------
        */

        $integration = EcommerceIntegration::query()
            ->with('business')
            ->where(
                'token_hash',
                EcommerceIntegration::hashToken($token)
            )
            ->first();

        /*
        |--------------------------------------------------------------------------
        | Validar credenciales
        |--------------------------------------------------------------------------
        */

        if (
            !$integration ||
            !$integration->is_active ||
            $integration->isExpired() ||
            !$integration->business
        ) {
            return response()->json([

                'status' => 'error',

                'code' => 'UNAUTHENTICATED',

                'message' => 'Credenciales de integración inválidas.',

            ], 401);
        }

        /*
        |--------------------------------------------------------------------------
        | Contexto autorizado
        |--------------------------------------------------------------------------
        */

        $request->attributes->set(
            'ecommerce_integration',
            $integration
        );

        $request->attributes->set(
            'ecommerce_business_id',
            (int) $integration->business_id
        );

        /*
        |--------------------------------------------------------------------------
        | Registrar última conexión
        |--------------------------------------------------------------------------
        */

        if (
            !$integration->last_used_at ||
            $integration->last_used_at->lte(now()->subMinutes(5))
        ) {
            $integration->forceFill([

                'last_used_at' => now(),

            ])->saveQuietly();
        }

        return $next($request);
    }
}