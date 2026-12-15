<?php

namespace App\Console\Commands;

use App\Business;
use App\EcommerceIntegration;
use Illuminate\Console\Command;

class CreateEcommerceIntegration extends Command
{
    protected $signature = 'ecommerce:integration-create
                            {business_id : ID de la empresa}
                            {name : Nombre de la integración}
                            {--domain= : Dominio de la tienda}';

    protected $description =
        'Genera credenciales seguras para una integración e-commerce';

    public function handle()
    {
        $businessId = (int) $this->argument('business_id');

        $business = Business::find($businessId);

        if (!$business) {

            $this->error('La empresa indicada no existe.');

            return self::FAILURE;
        }

        $this->info('Empresa: ' . $business->name);

        $this->info('Business ID: ' . $business->id);

        if (!$this->confirm(
            '¿Deseas crear las credenciales para esta empresa?'
        )) {

            return self::FAILURE;
        }

        /*
        |--------------------------------------------------------------------------
        | Generar credenciales
        |--------------------------------------------------------------------------
        */

        $token = EcommerceIntegration::generateToken();

        $integration = EcommerceIntegration::create([

            'business_id' => $business->id,

            'name' => $this->argument('name'),

            'domain' => $this->option('domain'),

            'token_hash' => EcommerceIntegration::hashToken($token),

            'token_prefix' => substr($token, 0, 16),

            'permissions' => [

                'status.read',

                'categories.read',

            ],

            'is_active' => true,

        ]);

        /*
        |--------------------------------------------------------------------------
        | Mostrar credenciales
        |--------------------------------------------------------------------------
        */

        $this->newLine();

        $this->info('Integración creada correctamente.');

        $this->table(

            ['Campo', 'Valor'],

            [

                ['Integración ID', $integration->id],

                ['Empresa', $business->name],

                ['Business ID', $business->id],

                ['Nombre', $integration->name],

                ['Estado', 'Activa'],

            ]

        );

        $this->newLine();

        $this->warn(
            'Guarda el siguiente token en un lugar seguro.'
        );

        $this->warn(
            'No podrá recuperarse posteriormente.'
        );

        $this->newLine();

        $this->line($token);

        $this->newLine();

        return self::SUCCESS;
    }
}