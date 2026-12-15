<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ecommerce_integrations', function (Blueprint $table) {

            $table->id();

            /*
            |--------------------------------------------------------------------------
            | Empresa autorizada
            |--------------------------------------------------------------------------
            */

            $table->unsignedInteger('business_id');

            $table->foreign('business_id')
                ->references('id')
                ->on('business')
                ->cascadeOnDelete();

            /*
            |--------------------------------------------------------------------------
            | Información de la integración
            |--------------------------------------------------------------------------
            */

            $table->string('name', 191);

            $table->string('domain', 255)
                ->nullable();

            $table->text('description')
                ->nullable();

            /*
            |--------------------------------------------------------------------------
            | Credenciales
            |--------------------------------------------------------------------------
            */

            $table->string('token_hash', 64)
                ->unique();

            $table->string('token_prefix', 16)
                ->nullable();

            /*
            |--------------------------------------------------------------------------
            | Permisos
            |--------------------------------------------------------------------------
            */

            $table->json('permissions')
                ->nullable();

            /*
            |--------------------------------------------------------------------------
            | Estado y vigencia
            |--------------------------------------------------------------------------
            */

            $table->boolean('is_active')
                ->default(true);

            $table->timestamp('expires_at')
                ->nullable();

            $table->timestamp('last_used_at')
                ->nullable();

            $table->timestamps();

            /*
            |--------------------------------------------------------------------------
            | Índices
            |--------------------------------------------------------------------------
            */

            $table->index([
                'business_id',
                'is_active',
            ]);

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ecommerce_integrations');
    }
};