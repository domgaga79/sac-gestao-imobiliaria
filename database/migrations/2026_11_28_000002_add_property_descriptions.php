<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->text('description')->nullable()->after('title');
        });

        $tenantId = DB::table('tenants')->where('slug', 'asc')->value('id');
        if (!$tenantId) {
            return;
        }

        $examples = [
            'DEMO-ASC-01' => 'Exemplo fictício de apartamento anunciado para venda no bairro da Pituba, em Salvador/BA. Valor demonstrativo: R$ 485.000,00. Este cadastro ilustra como um anúncio aparece na vitrine do SAC. Metragem, número de quartos, vagas, condomínio, endereço completo e demais características ainda não foram informados e devem ser confirmados antes de qualquer negociação.',
            'DEMO-ASC-02' => 'Exemplo fictício de casa anunciada para locação em Itapuã, Salvador/BA. Valor demonstrativo: R$ 2.400,00 por mês. Este cadastro ilustra como um anúncio aparece na vitrine do SAC. Metragem, número de quartos, vagas, endereço completo, encargos e condições de locação ainda não foram informados e devem ser confirmados antes de qualquer negociação.',
        ];

        foreach ($examples as $reference => $description) {
            DB::table('properties')->where('tenant_id', $tenantId)->where('reference', $reference)
                ->where(function ($query) {
                    $query->whereNull('description')->orWhere('description', '');
                })->update(['description' => $description, 'updated_at' => now()]);
        }
    }

    public function down(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->dropColumn('description');
        });
    }
};
