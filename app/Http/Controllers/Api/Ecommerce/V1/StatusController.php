<?php

namespace App\Http\Controllers\Api\Ecommerce\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class StatusController extends Controller
{
    public function index(Request $request)
    {
        $integration = $request->attributes->get(
            'ecommerce_integration'
        );

        return response()->json([

            'status' => 'success',

            'message' => 'Conexión establecida correctamente.',

            'api' => [

                'name' => 'FacTyG Ecommerce API',

                'version' => '1.0.0',

                'provider' => 'Grupo TyG Ingenieros',

            ],

            'integration' => [

                'id' => $integration->id,

                'name' => $integration->name,

                'business_id' => $integration->business_id,

                'business_name' => $integration->business->name,

                'permissions' => $integration->permissions,

                'is_active' => $integration->is_active,

            ],

            'server_time' => now()->toIso8601String(),

        ])->header('Cache-Control', 'no-store');
    }
}