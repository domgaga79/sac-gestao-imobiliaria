<?php

use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Config;

Artisan::command('asc:admin {email} {--name=Administrador}', function () {
    $email = strtolower($this->argument('email'));
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || User::where('email', $email)->exists()) {
        $this->error('Informe um e-mail válido ainda não cadastrado.');
        return 1;
    }
    $password = $this->secret('Senha (mínimo 8 caracteres)');
    if (!is_string($password) || strlen($password) < 8 || strlen($password) > 72) {
        $this->error('Informe uma senha de 8 a 72 caracteres.');
        return 1;
    }
    $tenant = DB::table('tenants')->where('slug', 'asc')->first();
    if (!$tenant) {
        $this->error('Execute as migrações do SAC antes de criar o administrador.');
        return 1;
    }
    $name = $this->option('name');
    DB::transaction(function () use ($email, $password, $tenant, $name) {
        $userId = DB::table('users')->insertGetId([
            'name' => $name, 'email' => $email, 'password' => bcrypt($password),
            'role' => 'admin', 'active' => true, 'created_at' => now(), 'updated_at' => now(),
        ]);
        DB::table('tenant_user')->insert([
            'tenant_id' => $tenant->id, 'user_id' => $userId, 'role' => 'admin', 'active' => true,
            'joined_at' => now(), 'created_at' => now(), 'updated_at' => now(),
        ]);
    });
    $this->info('Administrador criado.');
    return 0;
});

Artisan::command('sac:tenant {slug} {name} {admin_email}', function () {
    $slug = strtolower($this->argument('slug'));
    $name = trim($this->argument('name'));
    $email = strtolower($this->argument('admin_email'));
    if (!preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $slug) || strlen($slug) > 80
        || $name === '' || strlen($name) > 180 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $this->error('Informe um slug válido, nome da empresa e e-mail válido.');
        return 1;
    }
    if (DB::table('tenants')->where('slug', $slug)->exists()) {
        $this->error('Este slug já está em uso.');
        return 1;
    }
    $password = null;
    $user = User::where('email', $email)->first();
    if (!$user) {
        $password = $this->secret('Senha inicial (8 a 72 caracteres)');
        if (!is_string($password) || strlen($password) < 8 || strlen($password) > 72) {
            $this->error('Informe uma senha de 8 a 72 caracteres.');
            return 1;
        }
    }
    DB::transaction(function () use ($slug, $name, $email, $password, $user) {
        $tenantId = DB::table('tenants')->insertGetId([
            'name' => $name, 'slug' => $slug, 'status' => 'active',
            'timezone' => 'America/Sao_Paulo', 'created_at' => now(), 'updated_at' => now(),
        ]);
        $userId = $user?->id ?? DB::table('users')->insertGetId([
            'name' => $name.' · Administrador', 'email' => $email, 'password' => bcrypt($password),
            'role' => 'atendimento', 'active' => true, 'created_at' => now(), 'updated_at' => now(),
        ]);
        DB::table('tenant_user')->insert([
            'tenant_id' => $tenantId, 'user_id' => $userId, 'role' => 'admin', 'active' => true,
            'joined_at' => now(), 'created_at' => now(), 'updated_at' => now(),
        ]);
    });
    $this->info('Empresa criada e administrador associado. Slug: '.$slug);
    return 0;
})->purpose('Criar uma imobiliária e associar seu administrador');

Artisan::command('sac:import-asc {source_host} {source_database} {source_username} {--port=3306}', function () {
    $tenant = DB::table('tenants')->where('slug', 'asc')->where('status', 'active')->first();
    if (!$tenant) {
        $this->error('Tenant piloto ASC não encontrado. Execute as migrações do SAC.');
        return 1;
    }
    $tables = [
        'people', 'properties', 'opportunities', 'visits', 'proposals', 'prospects', 'saved_searches',
        'cases', 'tasks', 'documents', 'events', 'legaliza_cases', 'legaliza_records', 'legaliza_files', 'legaliza_events',
    ];
    if (DB::table('tenant_user')->where('tenant_id', $tenant->id)->exists()) {
        $this->error('O tenant ASC já tem membros. Importe somente para um tenant SAC vazio.');
        return 1;
    }
    foreach ($tables as $table) {
        if (DB::table($table)->where('tenant_id', $tenant->id)->exists()) {
            $this->error('A tabela '.$table.' já tem dados no tenant ASC. A importação foi cancelada.');
            return 1;
        }
    }
    $password = $this->secret('Senha do usuário somente leitura do banco ASC de origem');
    if (!is_string($password) || $password === '') {
        $this->error('Informe a senha do banco de origem.');
        return 1;
    }
    if (!$this->confirm('Copiar os dados da origem para o tenant ASC na base SAC nova? A origem será somente leitura.', false)) {
        $this->info('Importação cancelada; nenhum dado foi copiado.');
        return 0;
    }

    Config::set('database.connections.asc_source', [
        'driver' => 'mysql', 'host' => $this->argument('source_host'),
        'port' => (string) $this->option('port'), 'database' => $this->argument('source_database'),
        'username' => $this->argument('source_username'), 'password' => $password,
        'charset' => 'utf8mb4', 'collation' => 'utf8mb4_unicode_ci', 'prefix' => '',
        'prefix_indexes' => true, 'strict' => true, 'engine' => null,
    ]);
    DB::purge('asc_source');
    try {
        $source = DB::connection('asc_source');
        $source->getPdo();
        foreach ([...$tables, 'lead_assignment_cursors'] as $table) {
            if (!$source->getSchemaBuilder()->hasTable($table)) {
                throw new RuntimeException('A origem não contém a tabela requerida: '.$table);
            }
        }
        $this->line('Origem conectada. Lendo as tabelas para cópia...');
        DB::transaction(function () use ($source, $tables, $tenant) {
            foreach (['people', 'users', 'properties', 'legaliza_cases', 'opportunities', 'visits', 'proposals',
                'prospects', 'saved_searches', 'cases', 'tasks', 'documents', 'events', 'legaliza_records',
                'legaliza_files', 'legaliza_events'] as $table) {
                $source->table($table)->orderBy('id')->chunk(200, function ($rows) use ($table, $tenant) {
                    $batch = [];
                    foreach ($rows as $row) {
                        $record = (array) $row;
                        $record['tenant_id'] = $tenant->id;
                        $batch[] = $record;
                    }
                    if ($batch) {
                        DB::table($table)->insert($batch);
                    }
                });
                $this->line('Copiado: '.$table);
            }

            $users = $source->table('users')->get(['id', 'role', 'person_id', 'active']);
            foreach ($users->chunk(200) as $chunk) {
                $memberships = [];
                foreach ($chunk as $user) {
                    $memberships[] = [
                        'tenant_id' => $tenant->id, 'user_id' => $user->id, 'person_id' => $user->person_id,
                        'role' => in_array($user->role, ['admin', 'atendimento', 'corretor', 'cliente'], true) ? $user->role : 'atendimento',
                        'active' => (bool) $user->active, 'joined_at' => now(), 'created_at' => now(), 'updated_at' => now(),
                    ];
                }
                if ($memberships) {
                    DB::table('tenant_user')->insert($memberships);
                }
            }

            DB::table('lead_assignment_cursors')->where('tenant_id', $tenant->id)->delete();
            foreach ($source->table('lead_assignment_cursors')->get() as $cursor) {
                DB::table('lead_assignment_cursors')->insert([
                    'tenant_id' => $tenant->id, 'channel' => $cursor->channel,
                    'last_user_id' => $cursor->last_user_id, 'created_at' => $cursor->created_at,
                    'updated_at' => $cursor->updated_at,
                ]);
            }
        }, 1);
    } catch (Throwable $error) {
        DB::purge('asc_source');
        $this->error('Importação interrompida: '.$error->getMessage());
        $this->line('A transação da base SAC foi revertida; a origem permaneceu somente leitura.');
        return 1;
    }
    DB::purge('asc_source');
    $this->info('Importação concluída no tenant ASC da base SAC. Banco de origem não foi alterado.');
    return 0;
})->purpose('Copiar uma vez os dados ASC para o tenant piloto em uma base SAC vazia');

Artisan::command('legaliza:demo {admin_email}', function () {
    $admin = User::where('email', $this->argument('admin_email'))->where('role', 'admin')->where('active', true)->first();
    if (!$admin) {
        $this->error('Informe o e-mail de um administrador ativo.');
        return 1;
    }

    $database = Illuminate\Support\Facades\DB::class;
    $storage = Illuminate\Support\Facades\Storage::disk('local');
    $membership = $database::table('tenant_user')->join('tenants', 'tenants.id', '=', 'tenant_user.tenant_id')
        ->where('tenant_user.user_id', $admin->id)->where('tenant_user.role', 'admin')
        ->where('tenant_user.active', true)->where('tenants.status', 'active')->first(['tenant_user.tenant_id', 'tenants.timezone']);
    if (!$membership) {
        $this->error('O administrador não está associado a uma empresa ativa.');
        return 1;
    }
    $tenantId = (int) $membership->tenant_id;
    $tenantTimezone = (string) ($membership->timezone ?? 'America/Sao_Paulo');
    if ($database::table('legaliza_cases')->where('tenant_id', $tenantId)->where('code', 'LEGALIZA-DEMO-001')->exists()) {
        $this->info('O processo de demonstração já existe.');
        return 0;
    }
    $fixtures = json_decode(file_get_contents(database_path('fixtures/legaliza-demo.json')), true, flags: JSON_THROW_ON_ERROR);
    $proof = file_get_contents(database_path('fixtures/comprovante-ficticio.pdf'));
    $finishPhase = function (int $case, int $phase, int $actor) use ($database, $tenantId, $tenantTimezone): void {
        $records = $database::table('legaliza_records')->where('tenant_id', $tenantId)->where('case_id', $case)->orderBy('id')->get()
            ->each(fn ($r) => $r->data = json_decode($r->data, true, flags: JSON_THROW_ON_ERROR));
        $evidence = $database::table('legaliza_files')->where('tenant_id', $tenantId)->whereNull('deleted_at')
            ->whereIn('record_id', $records->pluck('id'))->pluck('record_id');
        $errors = App\Legaliza\Workflow::blockers($phase, $records->groupBy('type'), $evidence, $tenantTimezone);
        if ($errors) {
            throw new RuntimeException(implode(' ', $errors));
        }
        $database::table('legaliza_cases')->where('tenant_id', $tenantId)->where('id', $case)->update(['phase' => $phase + 1, 'updated_at' => now()]);
        $database::table('legaliza_events')->insert([
            'tenant_id' => $tenantId, 'case_id' => $case, 'actor_id' => $actor, 'created_at' => now(),
            'message' => 'Simulação concluída: '.config('legaliza.phases')[$phase],
        ]);
    };
    $paths = [];
    try {
        $case = $database::transaction(function () use ($database, $admin, $fixtures, $proof, $storage, $finishPhase, &$paths, $tenantId) {
            $case = $database::table('legaliza_cases')->insertGetId([
                'tenant_id' => $tenantId,
                'code' => 'LEGALIZA-DEMO-001', 'name' => 'Núcleo Horizonte (fictício)', 'municipality' => 'Salvador / BA (simulação)',
                'assignee_id' => $admin->id, 'phase' => 0, 'demo' => true, 'created_at' => now(), 'updated_at' => now(),
            ]);
            $phase = 0;
            $references = [];
            foreach ($fixtures as $fixture) {
                $step = config('legaliza.types')[$fixture['type']][1];
                if ($step !== $phase) {
                    $finishPhase($case, $phase++, $admin->id);
                }
                $data = $fixture['data'];
                foreach (['lot_id', 'registry_id'] as $key) {
                    if (isset($data[$key])) {
                        $data[$key] = $references[$data[$key]];
                    }
                }
                $id = $database::table('legaliza_records')->insertGetId([
                    'tenant_id' => $tenantId, 'case_id' => $case, 'type' => $fixture['type'], 'label' => $fixture['label'],
                    'data' => json_encode($data, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE),
                    'actor_id' => $admin->id, 'created_at' => now(), 'updated_at' => now(),
                ]);
                if ($fixture['type'] === 'registry') {
                    $references['@origem'] = $id;
                }
                if ($fixture['type'] === 'lot') {
                    $references['@'.$data['code']] = $id;
                }
                if ($fixture['evidence']) {
                    $path = 'tenants/'.$tenantId.'/legaliza/'.$case.'/demo-'.$id.'-'.Illuminate\Support\Str::uuid().'.pdf';
                    $storage->put($path, $proof);
                    $paths[] = $path;
                    $database::table('legaliza_files')->insert([
                        'tenant_id' => $tenantId, 'record_id' => $id, 'actor_id' => $admin->id, 'name' => 'comprovante-ficticio.pdf',
                        'path' => $path, 'version' => 1, 'created_at' => now(),
                    ]);
                }
            }
            $finishPhase($case, $phase, $admin->id);
            return $case;
        });
    } catch (\Throwable $error) {
        $storage->delete($paths);
        throw $error;
    }

    $this->info('Processo fictício concluído: LEGALIZA-DEMO-001 (#'.$case.').');
    return 0;
})->purpose('Carregar um caso inteiramente fictício de homologação do Legaliza');


Artisan::command('sac:anexar-fotos-demo', function () {
    $tenant = DB::table('tenants')->where('slug', 'asc')->where('status', 'active')->first(['id']);
    if (!$tenant) {
        $this->error('Tenant ASC ativo não encontrado.');
        return 1;
    }

    $userId = DB::table('tenant_user')->join('users', 'users.id', '=', 'tenant_user.user_id')
        ->where('tenant_user.tenant_id', $tenant->id)->where('tenant_user.role', 'admin')
        ->where('tenant_user.active', true)->where('users.active', true)->value('tenant_user.user_id');
    if (!$userId) {
        $this->error('Não há administrador ativo associado ao tenant ASC para registrar os anexos.');
        return 1;
    }

    $examples = [
        'DEMO-ASC-01' => ['file' => 'catalog-demo-apartamento-v1.webp', 'name' => 'DEMO-ASC-01-apartamento-demonstracao.webp'],
        'DEMO-ASC-02' => ['file' => 'catalog-demo-casa-v1.webp', 'name' => 'DEMO-ASC-02-casa-demonstracao.webp'],
    ];
    $storage = Illuminate\Support\Facades\Storage::disk('local');

    foreach ($examples as $reference => $example) {
        $property = DB::table('properties')->where('tenant_id', $tenant->id)->where('reference', $reference)->first(['id']);
        if (!$property) {
            $this->warn('Imóvel '.$reference.' não encontrado; ignorado.');
            continue;
        }

        $documentQuery = DB::table('documents')->where('tenant_id', $tenant->id)
            ->where('property_id', $property->id)->where('name', $example['name']);
        if ((clone $documentQuery)->exists()) {
            $this->line('A imagem de '.$reference.' já está registrada; nada foi alterado.');
            continue;
        }
        if (DB::table('documents')->where('tenant_id', $tenant->id)->where('property_id', $property->id)
            ->whereNull('deleted_at')->count() >= 100) {
            $this->error('Limite de 100 anexos atingido no imóvel '.$reference.'.');
            return 1;
        }

        $source = public_path($example['file']);
        if (!is_file($source)) {
            $this->error('Arquivo de demonstração ausente: '.$example['file'].'. Reinstale o patch da vitrine antes de continuar.');
            return 1;
        }

        $path = 'tenants/'.$tenant->id.'/properties/'.$property->id.'/demo-'.strtolower($reference).'-'.Illuminate\Support\Str::uuid().'.webp';
        if (!$storage->put($path, file_get_contents($source))) {
            $this->error('Não foi possível copiar a imagem de '.$reference.' para o armazenamento privado.');
            return 1;
        }
        try {
            DB::transaction(function () use ($tenant, $property, $reference, $example, $path, $userId) {
                $version = (int) DB::table('documents')->where('tenant_id', $tenant->id)
                    ->where('property_id', $property->id)->where('name', $example['name'])->max('version') + 1;
                DB::table('documents')->insert([
                    'tenant_id' => $tenant->id, 'property_id' => $property->id, 'case_id' => null,
                    'user_id' => $userId, 'name' => $example['name'], 'version' => $version,
                    'path' => $path, 'created_at' => now(), 'updated_at' => now(),
                ]);
                DB::table('events')->insert([
                    'tenant_id' => $tenant->id, 'user_id' => $userId, 'module' => 'properties',
                    'record_id' => $property->id, 'description' => 'Imagem demonstrativa anexada · '.$reference,
                    'created_at' => now(),
                ]);
            });
        } catch (Throwable $error) {
            $storage->delete($path);
            throw $error;
        }
        $this->info('Imagem anexada ao imóvel '.$reference.'.');
    }

    return 0;
})->purpose('Anexar as imagens ilustrativas aos dois imóveis de demonstração da ASC');
