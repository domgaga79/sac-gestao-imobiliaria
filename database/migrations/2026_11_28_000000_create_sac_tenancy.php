<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private array $tenantTables = [
        'people', 'properties', 'opportunities', 'visits', 'proposals', 'prospects',
        'saved_searches', 'cases', 'tasks', 'documents', 'events',
        'legaliza_cases', 'legaliza_records', 'legaliza_files', 'legaliza_events',
    ];

    public function up(): void
    {
        Schema::create('tenants', function (Blueprint $table) {
            $table->id();
            $table->string('name', 180);
            $table->string('slug', 80)->unique();
            $table->string('status', 20)->default('active');
            $table->string('timezone', 80)->default('America/Sao_Paulo');
            $table->json('settings')->nullable();
            $table->timestamps();
        });

        $tenantId = DB::table('tenants')->insertGetId([
            'name' => 'ASC Gestão Imobiliária',
            'slug' => 'asc',
            'status' => 'active',
            'timezone' => 'America/Sao_Paulo',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        Schema::create('tenant_user', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->restrictOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('person_id')->nullable()->constrained('people')->nullOnDelete();
            $table->string('role', 20);
            $table->boolean('active')->default(true);
            $table->timestamp('joined_at')->nullable();
            $table->timestamps();
            $table->unique(['tenant_id', 'user_id']);
            $table->index(['user_id', 'active']);
        });

        foreach ($this->tenantTables as $name) {
            Schema::table($name, function (Blueprint $table) {
                $table->foreignId('tenant_id')->nullable()->constrained('tenants')->restrictOnDelete();
                $table->index(['tenant_id', 'id']);
            });
            DB::table($name)->update(['tenant_id' => $tenantId]);
            Schema::table($name, function (Blueprint $table) {
                $table->foreignId('tenant_id')->nullable(false)->change();
            });
        }

        $memberships = DB::table('users')->get(['id', 'role', 'person_id', 'active']);
        foreach ($memberships as $user) {
            DB::table('tenant_user')->insert([
                'tenant_id' => $tenantId,
                'user_id' => $user->id,
                'person_id' => $user->person_id,
                'role' => in_array($user->role, ['admin', 'atendimento', 'corretor', 'cliente'], true)
                    ? $user->role : 'atendimento',
                'active' => (bool) $user->active,
                'joined_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        Schema::table('lead_assignment_cursors', function (Blueprint $table) {
            $table->foreignId('tenant_id')->nullable()->constrained('tenants')->restrictOnDelete();
        });
        DB::table('lead_assignment_cursors')->update(['tenant_id' => $tenantId]);
        Schema::table('lead_assignment_cursors', function (Blueprint $table) {
            $table->foreignId('tenant_id')->nullable(false)->change();
            $table->dropPrimary();
            $table->primary(['tenant_id', 'channel']);
        });

        Schema::table('properties', function (Blueprint $table) {
            $table->dropUnique(['reference']);
            $table->unique(['tenant_id', 'reference']);
        });
        Schema::table('saved_searches', function (Blueprint $table) {
            // MySQL needs a supporting index for the user_id foreign key before
            // the legacy (user_id, name) unique index can be removed.
            $table->index('user_id', 'saved_searches_tenant_fk_index');
            $table->dropUnique(['user_id', 'name']);
            $table->unique(['tenant_id', 'user_id', 'name']);
        });
        Schema::table('legaliza_cases', function (Blueprint $table) {
            $table->dropUnique(['code']);
            $table->unique(['tenant_id', 'code']);
        });
    }

    public function down(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->dropUnique(['tenant_id', 'reference']);
            $table->unique('reference');
        });
        Schema::table('saved_searches', function (Blueprint $table) {
            $table->index('user_id', 'saved_searches_tenant_rollback_fk_index');
            $table->unique(['user_id', 'name']);
            $table->dropUnique(['tenant_id', 'user_id', 'name']);
            $table->dropIndex('saved_searches_tenant_fk_index');
            $table->dropIndex('saved_searches_tenant_rollback_fk_index');
        });
        Schema::table('legaliza_cases', function (Blueprint $table) {
            $table->dropUnique(['tenant_id', 'code']);
            $table->unique('code');
        });
        Schema::table('lead_assignment_cursors', function (Blueprint $table) {
            $table->dropPrimary();
            $table->primary('channel');
            $table->dropConstrainedForeignId('tenant_id');
        });
        foreach ($this->tenantTables as $name) {
            Schema::table($name, function (Blueprint $table) {
                $table->dropIndex(['tenant_id', 'id']);
                $table->dropConstrainedForeignId('tenant_id');
            });
        }
        Schema::dropIfExists('tenant_user');
        Schema::dropIfExists('tenants');
    }
};
