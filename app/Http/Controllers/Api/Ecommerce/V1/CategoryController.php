<?php

namespace App\Http\Controllers\Api\Ecommerce\V1;

use App\Category;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | Empresa autorizada
        |--------------------------------------------------------------------------
        */

        $businessId = (int) $request->attributes->get(
            'ecommerce_business_id'
        );

        /*
        |--------------------------------------------------------------------------
        | Consultar categorías
        |--------------------------------------------------------------------------
        */

        $categories = Category::withTrashed()

            ->where('business_id', $businessId)

            ->where('category_type', 'product')

            ->select([

                'id',
                'name',
                'business_id',
                'short_code',
                'parent_id',
                'category_type',
                'description',
                'slug',
                'deleted_at',
                'created_at',
                'updated_at',

            ])

            ->orderBy('parent_id')

            ->orderBy('id')

            ->get();

        /*
        |--------------------------------------------------------------------------
        | Normalizar respuesta
        |--------------------------------------------------------------------------
        */

        $data = $categories->map(function ($category) {

            return [

                'id' => (int) $category->id,

                'business_id' => (int) $category->business_id,

                'name' => $category->name,

                'short_code' => $category->short_code,

                'parent_id' => (int) $category->parent_id,

                'category_type' => $category->category_type,

                'description' => $category->description,

                'slug' => $category->slug,

                'is_active' => !$category->trashed(),

                'deleted_at' => $category->deleted_at
                    ? $category->deleted_at->toIso8601String()
                    : null,

                'created_at' => $category->created_at
                    ? $category->created_at->toIso8601String()
                    : null,

                'updated_at' => $category->updated_at
                    ? $category->updated_at->toIso8601String()
                    : null,

            ];

        })->values();

        /*
        |--------------------------------------------------------------------------
        | Respuesta
        |--------------------------------------------------------------------------
        */

        return response()->json([

            'status' => 'success',

            'business_id' => $businessId,

            'snapshot' => 'full',

            'total' => $data->count(),

            'active_total' => $data
                ->where('is_active', true)
                ->count(),

            'inactive_total' => $data
                ->where('is_active', false)
                ->count(),

            'generated_at' => now()->toIso8601String(),

            'data' => $data,

        ])->header('Cache-Control', 'no-store');
    }
}